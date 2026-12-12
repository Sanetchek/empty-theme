<?php
/**
 * Smoke tests for Admin Access denylist + settings page wiring.
 *
 * Run from theme directory:
 *   php tests/smoke/AdminAccessSmokeTest.php
 *
 * @package emptytheme
 */

declare(strict_types=1);

$themeDir = dirname(__DIR__, 2);
$failed   = false;

$hooksPath = $themeDir . '/inc/__hooks.php';
$hooks     = @file_get_contents( $hooksPath );

if ( false === $hooks ) {
	fwrite( STDERR, "Cannot read inc/__hooks.php\n" );
	exit( 1 );
}

$hooksNeedles = array(
	'function emptytheme_user_can_access_wp_admin',
	'emptytheme_get_blocked_admin_roles',
	"add_action( 'admin_init'",
	"add_filter( 'login_redirect'",
	"add_filter( 'show_admin_bar'",
	'DOING_AJAX',
	'DOING_CRON',
	'wp_safe_redirect',
	'administrator',
);

foreach ( $hooksNeedles as $needle ) {
	if ( false === strpos( $hooks, $needle ) ) {
		fwrite( STDERR, "__hooks.php should contain {$needle}.\n" );
		$failed = true;
	}
}

if ( false !== strpos( $hooks, 'wpseo_manager' )
	|| false !== strpos( $hooks, "'editor',\n\t\t'wpseo" ) ) {
	fwrite( STDERR, "__hooks.php must not use the old hardcoded allowlist.\n" );
	$failed = true;
}

$accessPath = $themeDir . '/inc/settings-pages/admin-access.php';
$access     = @file_get_contents( $accessPath );

if ( false === $access ) {
	fwrite( STDERR, "Cannot read inc/settings-pages/admin-access.php\n" );
	exit( 1 );
}

$accessNeedles = array(
	'function emptytheme_get_blocked_admin_roles',
	'function emptytheme_default_blocked_admin_roles',
	'function emptytheme_sanitize_admin_access_options',
	'function emptytheme_admin_access_settings_page',
	"subscriber",
	"customer",
	'wp_roles()',
	'emptytheme_user_can_view_settings_page',
	'blocked_roles',
	'admin-access-roles',
	'admin-access-role--locked',
	'admin-access-role--blocked',
	'admin-access-role--allowed',
	"administrator",
);

foreach ( $accessNeedles as $needle ) {
	if ( false === strpos( $access, $needle ) ) {
		fwrite( STDERR, "admin-access.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$settings = @file_get_contents( $themeDir . '/inc/__settings.php' );
$settingsNeedles = array(
	'settings-pages/admin-access.php',
	'emptytheme_get_theme_settings_pages',
);

foreach ( $settingsNeedles as $needle ) {
	if ( false === $settings || false === strpos( $settings, $needle ) ) {
		fwrite( STDERR, "__settings.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$registry = @file_get_contents( $themeDir . '/inc/settings-pages/settings-access.php' );
if ( false === $registry
	|| false === strpos( $registry, 'emptytheme-admin-access' )
	|| false === strpos( $registry, 'emptytheme_admin_access_settings_page' ) ) {
	fwrite( STDERR, "Theme settings registry should include Admin Access page.\n" );
	$failed = true;
}

$reorder = @file_get_contents( $themeDir . '/inc/__post-types.php' );
if ( false === $reorder || false === strpos( $reorder, 'emptytheme_get_theme_settings_pages' ) ) {
	fwrite( STDERR, "__post-types.php reorder should use emptytheme_get_theme_settings_pages.\n" );
	$failed = true;
}

$scss = @file_get_contents( $themeDir . '/assets/scss/parts/_admin.scss' );
$scssNeedles = array(
	'.admin-access-roles',
	'.admin-access-role',
	'.admin-access-role--locked',
	'.admin-access-role--blocked',
);

foreach ( $scssNeedles as $needle ) {
	if ( false === $scss || false === strpos( $scss, $needle ) ) {
		fwrite( STDERR, "_admin.scss should contain {$needle}.\n" );
		$failed = true;
	}
}

if ( $failed ) {
	fwrite( STDERR, "AdminAccessSmokeTest FAILED\n" );
	exit( 1 );
}

echo "AdminAccessSmokeTest OK\n";
exit( 0 );
