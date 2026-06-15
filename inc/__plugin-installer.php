<?php
/**
 * Required plugin auto-installation on theme switch.
 *
 * @package emptytheme
 */

add_action( 'after_switch_theme', 'emptytheme_install_required_plugins' );

function emptytheme_install_required_plugins() {
	if ( ! is_admin() || ! current_user_can( 'install_plugins' ) ) {
		return;
	}

	emptytheme_install_liteimage_plugin();
	emptytheme_install_acf_plugin();
}

function emptytheme_install_liteimage_plugin() {
	if ( function_exists( 'liteimage' ) ) {
		return;
	}

	add_action(
		'admin_notices',
		static function() {
			echo '<div class="notice notice-info"><p><strong>emptytheme Theme:</strong> Installing LiteImage plugin...</p></div>';
		}
	);

	emptytheme_plugin_install_notices(
		'LiteImage',
		emptytheme_install_plugin_from_repo( 'liteimage', 'liteimage/liteimage.php' )
	);
}

function emptytheme_install_acf_plugin() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	add_action(
		'admin_notices',
		static function() {
			echo '<div class="notice notice-info"><p><strong>emptytheme Theme:</strong> Installing Advanced Custom Fields plugin...</p></div>';
		}
	);

	emptytheme_plugin_install_notices(
		'Advanced Custom Fields',
		emptytheme_install_plugin_from_repo( 'advanced-custom-fields', 'advanced-custom-fields/acf.php' )
	);
}

function emptytheme_plugin_install_notices( $label, $result ) {
	add_action(
		'admin_notices',
		static function() use ( $label, $result ) {
			if ( $result ) {
				echo '<div class="notice notice-success"><p><strong>emptytheme Theme:</strong> '
					. esc_html( $label )
					. ' plugin successfully installed and activated!</p></div>';
				return;
			}

			echo '<div class="notice notice-error"><p><strong>emptytheme Theme:</strong> Error installing '
				. esc_html( $label )
				. ' plugin. Please install it manually.</p></div>';
		}
	);
}

function emptytheme_install_plugin_from_repo( $slug, $plugin_basename ) {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return false;
	}

	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	if ( is_plugin_active( $plugin_basename ) ) {
		return true;
	}

	if ( ! function_exists( 'download_url' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}

	if ( ! function_exists( 'plugins_api' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
	}

	if ( ! class_exists( 'Plugin_Upgrader' ) ) {
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	}

	$api = plugins_api(
		'plugin_information',
		array(
			'slug'   => $slug,
			'fields' => array(
				'short_description' => false,
				'sections'          => false,
				'requires'          => false,
				'rating'            => false,
				'ratings'           => false,
				'downloaded'        => false,
				'last_updated'      => false,
				'added'             => false,
				'tags'              => false,
				'compatibility'     => false,
				'homepage'          => false,
				'donate_link'       => false,
			),
		)
	);

	if ( is_wp_error( $api ) ) {
		return false;
	}

	$skin     = new Automatic_Upgrader_Skin();
	$upgrader = new Plugin_Upgrader( $skin );
	$installed = $upgrader->install( $api->download_link );

	if ( is_wp_error( $installed ) || ! $installed ) {
		return false;
	}

	$plugin_path = WP_PLUGIN_DIR . '/' . $plugin_basename;
	if ( ! file_exists( $plugin_path ) ) {
		return false;
	}

	$activate = activate_plugin( $plugin_basename );

	if ( is_wp_error( $activate ) ) {
		return false;
	}

	return true;
}
