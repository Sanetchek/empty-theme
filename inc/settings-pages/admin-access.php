<?php
/**
 * Admin Access settings — block selected roles from wp-admin.
 *
 * @package emptytheme
 */

declare(strict_types=1);

/**
 * Default roles blocked from wp-admin when the option is unset.
 *
 * @return array<int, string>
 */
function emptytheme_default_blocked_admin_roles(): array {
	return array( 'subscriber', 'customer' );
}

/**
 * Roles currently blocked from wp-admin.
 *
 * @return array<int, string>
 */
function emptytheme_get_blocked_admin_roles(): array {
	$options = get_option( 'emptytheme_admin_access_options', false );

	if ( false === $options ) {
		return emptytheme_default_blocked_admin_roles();
	}

	if ( ! is_array( $options ) || ! isset( $options['blocked_roles'] ) || ! is_array( $options['blocked_roles'] ) ) {
		return emptytheme_default_blocked_admin_roles();
	}

	$blocked = array();
	foreach ( $options['blocked_roles'] as $role ) {
		$role = sanitize_key( (string) $role );
		if ( '' === $role || 'administrator' === $role ) {
			continue;
		}
		$blocked[] = $role;
	}

	return array_values( array_unique( $blocked ) );
}

/**
 * Sanitize Admin Access options.
 *
 * @param mixed $input Raw option input.
 * @return array{blocked_roles: array<int, string>}
 */
function emptytheme_sanitize_admin_access_options( $input ): array {
	$valid_roles = array_keys( wp_roles()->roles );
	$blocked     = array();

	if ( is_array( $input ) && isset( $input['blocked_roles'] ) && is_array( $input['blocked_roles'] ) ) {
		foreach ( $input['blocked_roles'] as $role ) {
			$role = sanitize_key( (string) $role );
			if ( 'administrator' === $role ) {
				continue;
			}
			if ( in_array( $role, $valid_roles, true ) ) {
				$blocked[] = $role;
			}
		}
	}

	return array(
		'blocked_roles' => array_values( array_unique( $blocked ) ),
	);
}

add_action( 'admin_init', 'emptytheme_admin_access_settings_init' );
/**
 * Register Admin Access setting.
 */
function emptytheme_admin_access_settings_init(): void {
	register_setting(
		'emptytheme_admin_access_settings_group',
		'emptytheme_admin_access_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'emptytheme_sanitize_admin_access_options',
			'default'           => array(
				'blocked_roles' => emptytheme_default_blocked_admin_roles(),
			),
			'capability'        => emptytheme_get_settings_page_capability( 'emptytheme-admin-access' ),
		)
	);
}

/**
 * Admin Access settings page.
 */
function emptytheme_admin_access_settings_page(): void {
	if ( ! emptytheme_user_can_view_settings_page( 'emptytheme-admin-access' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'emptytheme' ) );
	}

	$blocked   = emptytheme_get_blocked_admin_roles();
	$all_roles = wp_roles()->get_names();
	$roles     = $all_roles;
	unset( $roles['administrator'] );

	?>
	<div class="wrap theme-settings">
		<?php
		emptytheme_render_settings_header(
			__( 'Admin Access', 'emptytheme' ),
			__( 'Choose which roles cannot open the WordPress admin. Everyone else keeps access. Blocked users are sent to the homepage after login.', 'emptytheme' )
		);
		?>

		<p class="admin-access-note">
			<?php esc_html_e( 'Turn a role on to block it from wp-admin. Administrator is always allowed (lock-out protection).', 'emptytheme' ); ?>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'emptytheme_admin_access_settings_group' ); ?>

			<section class="admin-access-screen" aria-labelledby="admin-access-roles-heading">
				<header class="admin-access-screen__header">
					<h2 id="admin-access-roles-heading" class="admin-access-screen__title">
						<?php esc_html_e( 'Roles', 'emptytheme' ); ?>
					</h2>
				</header>

				<div class="admin-access-roles">
					<div class="admin-access-role admin-access-role--locked">
						<label class="toggle-switch admin-access-role__toggle">
							<input type="checkbox" checked disabled />
							<span class="toggle-slider" aria-hidden="true"></span>
						</label>
						<div class="admin-access-role__meta">
							<span class="admin-access-role__name"><?php esc_html_e( 'Administrator', 'emptytheme' ); ?></span>
							<code class="admin-access-role__slug">administrator</code>
						</div>
						<span class="admin-access-role__status"><?php esc_html_e( 'Locked', 'emptytheme' ); ?></span>
					</div>

					<?php foreach ( $roles as $role_slug => $role_name ) : ?>
						<?php
						$role_slug  = (string) $role_slug;
						$is_blocked = in_array( $role_slug, $blocked, true );
						$id         = 'admin-access-role-' . $role_slug;
						$mod        = $is_blocked ? 'admin-access-role--blocked' : 'admin-access-role--allowed';
						?>
						<div class="admin-access-role <?php echo esc_attr( $mod ); ?>">
							<label class="toggle-switch admin-access-role__toggle" for="<?php echo esc_attr( $id ); ?>">
								<input
									type="checkbox"
									id="<?php echo esc_attr( $id ); ?>"
									name="emptytheme_admin_access_options[blocked_roles][]"
									value="<?php echo esc_attr( $role_slug ); ?>"
									<?php checked( $is_blocked ); ?>
								/>
								<span class="toggle-slider" aria-hidden="true"></span>
								<span class="screen-reader-text">
									<?php
									printf(
										/* translators: %s: role display name */
										esc_html__( 'Block %s from wp-admin', 'emptytheme' ),
										esc_html( translate_user_role( $role_name ) )
									);
									?>
								</span>
							</label>
							<div class="admin-access-role__meta">
								<span class="admin-access-role__name"><?php echo esc_html( translate_user_role( $role_name ) ); ?></span>
								<code class="admin-access-role__slug"><?php echo esc_html( $role_slug ); ?></code>
							</div>
							<span class="admin-access-role__status admin-access-role__status--blocked"><?php esc_html_e( 'Blocked', 'emptytheme' ); ?></span>
							<span class="admin-access-role__status admin-access-role__status--allowed"><?php esc_html_e( 'Allowed', 'emptytheme' ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<?php submit_button( __( 'Save Settings', 'emptytheme' ) ); ?>
		</form>
	</div>
	<?php
}
