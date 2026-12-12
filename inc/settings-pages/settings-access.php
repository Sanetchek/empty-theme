<?php
/**
 * Settings Access — which roles may open which Theme Settings pages.
 *
 * @package emptytheme
 */

declare(strict_types=1);

/**
 * Theme Settings page registry (menu, tabs, Settings Access).
 *
 * Add a page here (or via emptytheme_theme_settings_pages filter) and it appears
 * in the menu, tabs, and Settings Access UI automatically.
 *
 * @return array<int, array{slug: string, label: string, page_title: string, callback: string, position: int}>
 */
function emptytheme_get_theme_settings_pages(): array {
	$pages = array(
		array(
			'slug'       => 'emptytheme-general-settings',
			'label'      => __( 'General', 'emptytheme' ),
			'page_title' => __( 'General Settings', 'emptytheme' ),
			'callback'   => 'emptytheme_general_settings_page',
			'position'   => 1,
		),
		array(
			'slug'       => 'emptytheme-preloader-settings',
			'label'      => __( 'Preloader', 'emptytheme' ),
			'page_title' => __( 'Preloader Settings', 'emptytheme' ),
			'callback'   => 'emptytheme_preloader_settings_page',
			'position'   => 2,
		),
		array(
			'slug'       => 'emptytheme-scripts-settings',
			'label'      => __( 'Scripts', 'emptytheme' ),
			'page_title' => __( 'Scripts & Snippets', 'emptytheme' ),
			'callback'   => 'emptytheme_scripts_settings_page',
			'position'   => 5,
		),
		array(
			'slug'       => 'emptytheme-social-share',
			'label'      => __( 'Social Share', 'emptytheme' ),
			'page_title' => __( 'Social Share Settings', 'emptytheme' ),
			'callback'   => 'emptytheme_social_share_settings_page',
			'position'   => 10,
		),
		array(
			'slug'       => 'emptytheme-admin-access',
			'label'      => __( 'Admin Access', 'emptytheme' ),
			'page_title' => __( 'Admin Access', 'emptytheme' ),
			'callback'   => 'emptytheme_admin_access_settings_page',
			'position'   => 15,
		),
		array(
			'slug'       => 'emptytheme-settings-access',
			'label'      => __( 'Settings Access', 'emptytheme' ),
			'page_title' => __( 'Settings Access', 'emptytheme' ),
			'callback'   => 'emptytheme_settings_access_settings_page',
			'position'   => 20,
		),
	);

	/**
	 * Filter Theme Settings page registry.
	 *
	 * @param array<int, array{slug: string, label: string, page_title: string, callback: string, position: int}> $pages Pages.
	 */
	$pages = apply_filters( 'emptytheme_theme_settings_pages', $pages );

	if ( ! is_array( $pages ) ) {
		return array();
	}

	$clean = array();
	foreach ( $pages as $page ) {
		if ( ! is_array( $page ) || empty( $page['slug'] ) || empty( $page['callback'] ) ) {
			continue;
		}
		$slug = sanitize_key( (string) $page['slug'] );
		if ( '' === $slug ) {
			continue;
		}
		$label = isset( $page['label'] ) ? (string) $page['label'] : $slug;
		$clean[] = array(
			'slug'       => $slug,
			'label'      => $label,
			'page_title' => isset( $page['page_title'] ) ? (string) $page['page_title'] : $label,
			'callback'   => (string) $page['callback'],
			'position'   => isset( $page['position'] ) ? (int) $page['position'] : 50,
		);
	}

	return $clean;
}

/**
 * Theme Settings page definitions (slug => label).
 *
 * @return array<string, string>
 */
function emptytheme_get_theme_settings_page_defs(): array {
	$defs = array();
	foreach ( emptytheme_get_theme_settings_pages() as $page ) {
		$defs[ $page['slug'] ] = $page['label'];
	}
	return $defs;
}

/**
 * Theme Settings page slugs.
 *
 * @return array<int, string>
 */
function emptytheme_get_theme_settings_page_slugs(): array {
	return array_keys( emptytheme_get_theme_settings_page_defs() );
}

/**
 * Settings API option group => Theme Settings page slug.
 *
 * @return array<string, string>
 */
function emptytheme_get_settings_option_group_map(): array {
	return array(
		'emptytheme_general_settings_group'        => 'emptytheme-general-settings',
		'emptytheme_preloader_settings_group'      => 'emptytheme-preloader-settings',
		'emptytheme_scripts_settings_group'        => 'emptytheme-scripts-settings',
		'emptytheme_social_share_settings_group'   => 'emptytheme-social-share',
		'emptytheme_admin_access_settings_group'   => 'emptytheme-admin-access',
		'emptytheme_settings_access_settings_group' => 'emptytheme-settings-access',
	);
}

/**
 * Capability required to save a Theme Settings page.
 */
function emptytheme_get_settings_page_capability( string $slug ): string {
	return 'emptytheme_settings_' . sanitize_key( $slug );
}

/**
 * Grant emptytheme_settings_{slug} when the user may view that settings page.
 *
 * @param array<string, bool> $allcaps All capabilities.
 * @param array<int, string>  $caps    Required caps being checked.
 * @param array<int, mixed>   $args    Arguments to current_user_can.
 * @param \WP_User            $user    User object.
 * @return array<string, bool>
 */
function emptytheme_map_settings_page_caps( $allcaps, $caps, $args, $user ) {
	foreach ( (array) $caps as $cap ) {
		if ( 0 !== strpos( (string) $cap, 'emptytheme_settings_' ) ) {
			continue;
		}

		$slug = substr( (string) $cap, strlen( 'emptytheme_settings_' ) );
		if ( '' === $slug ) {
			continue;
		}

		if ( emptytheme_user_can_view_settings_page( $slug, $user ) ) {
			$allcaps[ $cap ] = true;
		}
	}

	return $allcaps;
}
add_filter( 'user_has_cap', 'emptytheme_map_settings_page_caps', 10, 4 );

/**
 * Point options.php capability checks at ACL-backed caps.
 */
function emptytheme_register_settings_option_page_capabilities(): void {
	foreach ( emptytheme_get_settings_option_group_map() as $group => $slug ) {
		$cap = emptytheme_get_settings_page_capability( $slug );
		add_filter(
			"option_page_capability_{$group}",
			static function () use ( $cap ) {
				return $cap;
			}
		);
	}
}
add_action( 'admin_init', 'emptytheme_register_settings_option_page_capabilities', 1 );

/**
 * Allowed roles per settings page (default A: empty = administrator only).
 *
 * @return array<string, array<int, string>>
 */
function emptytheme_get_settings_page_access_map(): array {
	$defs    = emptytheme_get_theme_settings_page_defs();
	$options = get_option( 'emptytheme_settings_access_options', false );
	$map     = array();

	foreach ( array_keys( $defs ) as $slug ) {
		$map[ $slug ] = array();
	}

	if ( ! is_array( $options ) || ! isset( $options['pages'] ) || ! is_array( $options['pages'] ) ) {
		return $map;
	}

	$valid_roles = array_keys( wp_roles()->roles );

	foreach ( $options['pages'] as $slug => $roles ) {
		$slug = sanitize_key( (string) $slug );
		if ( ! isset( $defs[ $slug ] ) || ! is_array( $roles ) ) {
			continue;
		}

		$clean = array();
		foreach ( $roles as $role ) {
			$role = sanitize_key( (string) $role );
			if ( '' === $role || 'administrator' === $role ) {
				continue;
			}
			if ( in_array( $role, $valid_roles, true ) ) {
				$clean[] = $role;
			}
		}
		$map[ $slug ] = array_values( array_unique( $clean ) );
	}

	return $map;
}

/**
 * Whether the user may view a Theme Settings page.
 *
 * @param string        $slug Settings page slug.
 * @param \WP_User|null $user User or null for current.
 */
function emptytheme_user_can_view_settings_page( string $slug, $user = null ): bool {
	$slug = sanitize_key( $slug );
	$defs = emptytheme_get_theme_settings_page_defs();
	if ( ! isset( $defs[ $slug ] ) ) {
		return false;
	}

	if ( ! ( $user instanceof \WP_User ) ) {
		$user = wp_get_current_user();
	}

	if ( ! $user->exists() || empty( $user->roles ) ) {
		return false;
	}

	if ( in_array( 'administrator', (array) $user->roles, true ) ) {
		return true;
	}

	$map     = emptytheme_get_settings_page_access_map();
	$allowed = isset( $map[ $slug ] ) ? $map[ $slug ] : array();

	return (bool) array_intersect( $allowed, (array) $user->roles );
}

/**
 * First Theme Settings page the user may open, or empty string.
 *
 * @param \WP_User|null $user User or null for current.
 */
function emptytheme_get_first_allowed_settings_page( $user = null ): string {
	foreach ( emptytheme_get_theme_settings_page_slugs() as $slug ) {
		if ( emptytheme_user_can_view_settings_page( $slug, $user ) ) {
			return $slug;
		}
	}

	return '';
}

/**
 * Sanitize Settings Access options.
 *
 * @param mixed $input Raw input.
 * @return array{pages: array<string, array<int, string>>}
 */
function emptytheme_sanitize_settings_access_options( $input ): array {
	$defs        = emptytheme_get_theme_settings_page_defs();
	$valid_roles = array_keys( wp_roles()->roles );
	$pages       = array();

	foreach ( array_keys( $defs ) as $slug ) {
		$pages[ $slug ] = array();
	}

	if ( ! is_array( $input ) || ! isset( $input['pages'] ) || ! is_array( $input['pages'] ) ) {
		return array( 'pages' => $pages );
	}

	foreach ( $input['pages'] as $slug => $roles ) {
		$slug = sanitize_key( (string) $slug );
		if ( ! isset( $defs[ $slug ] ) || ! is_array( $roles ) ) {
			continue;
		}

		$clean = array();
		foreach ( $roles as $role ) {
			$role = sanitize_key( (string) $role );
			if ( '' === $role || 'administrator' === $role ) {
				continue;
			}
			if ( in_array( $role, $valid_roles, true ) ) {
				$clean[] = $role;
			}
		}
		$pages[ $slug ] = array_values( array_unique( $clean ) );
	}

	return array( 'pages' => $pages );
}

add_action( 'admin_init', 'emptytheme_settings_access_settings_init' );
/**
 * Register Settings Access option.
 */
function emptytheme_settings_access_settings_init(): void {
	register_setting(
		'emptytheme_settings_access_settings_group',
		'emptytheme_settings_access_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'emptytheme_sanitize_settings_access_options',
			'default'           => array( 'pages' => array() ),
			'capability'        => emptytheme_get_settings_page_capability( 'emptytheme-settings-access' ),
		)
	);
}

/**
 * Settings Access admin page.
 */
function emptytheme_settings_access_settings_page(): void {
	if ( ! emptytheme_user_can_view_settings_page( 'emptytheme-settings-access' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'emptytheme' ) );
	}

	$defs      = emptytheme_get_theme_settings_page_defs();
	$map       = emptytheme_get_settings_page_access_map();
	$all_roles = wp_roles()->get_names();
	$roles     = $all_roles;
	unset( $roles['administrator'] );

	$screen_count = count( $defs );
	$role_count   = count( $all_roles );

	?>
	<div class="wrap theme-settings">
		<?php
		emptytheme_render_settings_header(
			__( 'Settings Access', 'emptytheme' ),
			__( 'Choose which roles can open each Theme Settings screen. Administrator always sees every page.', 'emptytheme' )
		);
		?>

		<div class="settings-access-summary" aria-hidden="true">
			<span class="settings-access-summary__stat">
				<strong><?php echo esc_html( (string) $screen_count ); ?></strong>
				<?php esc_html_e( 'screens', 'emptytheme' ); ?>
			</span>
			<span class="settings-access-summary__stat">
				<strong><?php echo esc_html( (string) $role_count ); ?></strong>
				<?php esc_html_e( 'roles', 'emptytheme' ); ?>
			</span>
		</div>

		<p class="settings-access-note">
			<?php esc_html_e( 'Administrator is always open on every screen (lock-out protection).', 'emptytheme' ); ?>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'emptytheme_settings_access_settings_group' ); ?>

			<?php foreach ( $defs as $slug => $label ) : ?>
				<section class="settings-access-screen" aria-labelledby="settings-access-heading-<?php echo esc_attr( $slug ); ?>">
					<header class="settings-access-screen__header">
						<h2 id="settings-access-heading-<?php echo esc_attr( $slug ); ?>" class="settings-access-screen__title">
							<?php echo esc_html( $label ); ?>
						</h2>
						<code class="settings-access-screen__slug"><?php echo esc_html( $slug ); ?></code>
					</header>

					<div class="settings-access-roles">
						<div class="settings-access-role settings-access-role--locked">
							<label class="toggle-switch settings-access-role__toggle">
								<input type="checkbox" checked disabled />
								<span class="toggle-slider" aria-hidden="true"></span>
							</label>
							<div class="settings-access-role__meta">
								<span class="settings-access-role__name"><?php esc_html_e( 'Administrator', 'emptytheme' ); ?></span>
								<code class="settings-access-role__slug">administrator</code>
							</div>
							<span class="settings-access-role__status"><?php esc_html_e( 'Locked', 'emptytheme' ); ?></span>
						</div>

						<?php foreach ( $roles as $role_slug => $role_name ) : ?>
							<?php
							$role_slug = (string) $role_slug;
							$checked  = in_array( $role_slug, $map[ $slug ], true );
							$id        = 'settings-access-' . $slug . '-' . $role_slug;
							$mod       = $checked ? 'settings-access-role--open' : 'settings-access-role--closed';
							?>
							<div class="settings-access-role <?php echo esc_attr( $mod ); ?>">
								<label class="toggle-switch settings-access-role__toggle" for="<?php echo esc_attr( $id ); ?>">
									<input
										type="checkbox"
										id="<?php echo esc_attr( $id ); ?>"
										name="emptytheme_settings_access_options[pages][<?php echo esc_attr( $slug ); ?>][]"
										value="<?php echo esc_attr( $role_slug ); ?>"
										<?php checked( $checked ); ?>
									/>
									<span class="toggle-slider" aria-hidden="true"></span>
									<span class="screen-reader-text">
										<?php
										printf(
											/* translators: 1: role name, 2: settings page label */
											esc_html__( 'Allow %1$s to open %2$s', 'emptytheme' ),
											esc_html( translate_user_role( $role_name ) ),
											esc_html( $label )
										);
										?>
									</span>
								</label>
								<div class="settings-access-role__meta">
									<span class="settings-access-role__name"><?php echo esc_html( translate_user_role( $role_name ) ); ?></span>
									<code class="settings-access-role__slug"><?php echo esc_html( $role_slug ); ?></code>
								</div>
								<span class="settings-access-role__status settings-access-role__status--open"><?php esc_html_e( 'Open', 'emptytheme' ); ?></span>
								<span class="settings-access-role__status settings-access-role__status--closed"><?php esc_html_e( 'Closed', 'emptytheme' ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</section>
			<?php endforeach; ?>

			<?php submit_button( __( 'Save Settings', 'emptytheme' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Block direct access to Theme Settings pages the user may not view.
 */
add_action( 'admin_init', 'emptytheme_enforce_settings_page_access', 1 );
function emptytheme_enforce_settings_page_access(): void {
	if ( ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		return;
	}

	if ( ! is_admin() || ! isset( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	$page = sanitize_key( wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! in_array( $page, emptytheme_get_theme_settings_page_slugs(), true ) ) {
		return;
	}

	if ( emptytheme_user_can_view_settings_page( $page ) ) {
		return;
	}

	$fallback = emptytheme_get_first_allowed_settings_page();
	if ( '' !== $fallback ) {
		wp_safe_redirect( admin_url( 'admin.php?page=' . $fallback ) );
		exit;
	}

	wp_die(
		esc_html__( 'You do not have permission to access Theme Settings.', 'emptytheme' ),
		esc_html__( 'Access denied', 'emptytheme' ),
		array( 'response' => 403 )
	);
}

/**
 * Remove Theme Settings menu items the current user cannot view.
 */
add_action( 'admin_menu', 'emptytheme_prune_theme_settings_menu', 1000 );
function emptytheme_prune_theme_settings_menu(): void {
	global $submenu;

	$pages = emptytheme_get_theme_settings_pages();
	if ( empty( $pages ) ) {
		return;
	}

	$parent = $pages[0]['slug'];
	if ( ! isset( $submenu[ $parent ] ) || ! is_array( $submenu[ $parent ] ) ) {
		return;
	}

	$allowed = array();
	foreach ( $submenu[ $parent ] as $item ) {
		if ( ! isset( $item[2] ) ) {
			continue;
		}
		$slug = (string) $item[2];
		if ( emptytheme_user_can_view_settings_page( $slug ) ) {
			$allowed[] = $item;
		}
	}

	if ( empty( $allowed ) ) {
		remove_menu_page( $parent );
		unset( $submenu[ $parent ] );
		return;
	}

	$submenu[ $parent ] = $allowed;
}
