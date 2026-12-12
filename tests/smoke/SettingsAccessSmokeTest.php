<?php
/**
 * Smoke tests for Theme Settings page ACL (Settings Access) + registry.
 *
 * Run from theme directory:
 *   php tests/smoke/SettingsAccessSmokeTest.php
 *
 * @package emptytheme
 */

declare(strict_types=1);

$themeDir = dirname( __DIR__, 2 );
$failed   = false;

$accessPath = $themeDir . '/inc/settings-pages/settings-access.php';
$access     = @file_get_contents( $accessPath );

if ( false === $access ) {
	fwrite( STDERR, "Cannot read inc/settings-pages/settings-access.php\n" );
	exit( 1 );
}

$accessNeedles = array(
	'function emptytheme_get_theme_settings_pages',
	'function emptytheme_get_theme_settings_page_defs',
	'function emptytheme_user_can_view_settings_page',
	'function emptytheme_sanitize_settings_access_options',
	'function emptytheme_settings_access_settings_page',
	'function emptytheme_enforce_settings_page_access',
	'function emptytheme_prune_theme_settings_menu',
	'function emptytheme_get_settings_option_group_map',
	'function emptytheme_get_settings_page_capability',
	'function emptytheme_map_settings_page_caps',
	'user_has_cap',
	'option_page_capability_',
	'emptytheme_preloader_settings_group',
	'emptytheme_theme_settings_pages',
	'emptytheme_settings_access_options',
	'settings-access-screen',
	'settings-access-role',
	'settings-access-role--open',
	'settings-access-role--closed',
	'settings-access-role--locked',
	'emptytheme-settings-access',
	'emptytheme-admin-access',
	'administrator',
);

foreach ( $accessNeedles as $needle ) {
	if ( false === strpos( $access, $needle ) ) {
		fwrite( STDERR, "settings-access.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$settings = @file_get_contents( $themeDir . '/inc/__settings.php' );
$settingsNeedles = array(
	'settings-pages/settings-access.php',
	'emptytheme_get_theme_settings_pages',
	'emptytheme_user_can_view_settings_page',
);

foreach ( $settingsNeedles as $needle ) {
	if ( false === $settings || false === strpos( $settings, $needle ) ) {
		fwrite( STDERR, "__settings.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$reorder = @file_get_contents( $themeDir . '/inc/__post-types.php' );
if ( false === $reorder || false === strpos( $reorder, 'emptytheme_get_theme_settings_pages' ) ) {
	fwrite( STDERR, "__post-types.php reorder should use emptytheme_get_theme_settings_pages.\n" );
	$failed = true;
}

$scss = @file_get_contents( $themeDir . '/assets/scss/parts/_admin.scss' );
$scssNeedles = array(
	'.settings-access-screen',
	'.settings-access-role',
	'.settings-access-role--open',
	'.settings-access-role--locked',
);

foreach ( $scssNeedles as $needle ) {
	if ( false === $scss || false === strpos( $scss, $needle ) ) {
		fwrite( STDERR, "_admin.scss should contain {$needle}.\n" );
		$failed = true;
	}
}

if ( $failed ) {
	fwrite( STDERR, "SettingsAccessSmokeTest FAILED\n" );
	exit( 1 );
}

echo "SettingsAccessSmokeTest OK\n";
exit( 0 );
