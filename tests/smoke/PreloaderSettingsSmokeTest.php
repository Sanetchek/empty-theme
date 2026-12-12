<?php
/**
 * Smoke tests for Preloader settings page wiring.
 *
 * Run from theme directory:
 *   php tests/smoke/PreloaderSettingsSmokeTest.php
 *
 * @package emptytheme
 */

declare(strict_types=1);

$themeDir = dirname(__DIR__, 2);
$failed   = false;

$requiredFiles = array(
	'inc/settings-pages/preloader.php',
	'assets/scss/parts/_preloader.scss',
);

foreach ( $requiredFiles as $rel ) {
	if ( ! is_readable( $themeDir . '/' . $rel ) ) {
		fwrite( STDERR, "Missing or unreadable: {$rel}\n" );
		$failed = true;
	}
}

$settings = @file_get_contents( $themeDir . '/inc/__settings.php' );
$settingsNeedles = array(
	'emptytheme-preloader-settings',
	'settings-pages/preloader.php',
	'emptytheme_preloader_settings_page',
);

foreach ( $settingsNeedles as $needle ) {
	if ( false === $settings || false === strpos( $settings, $needle ) ) {
		fwrite( STDERR, "__settings.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$reorder = @file_get_contents( $themeDir . '/inc/__post-types.php' );
if ( false === $reorder || false === strpos( $reorder, 'emptytheme-preloader-settings' ) ) {
	fwrite( STDERR, "__post-types.php reorder whitelist should include emptytheme-preloader-settings.\n" );
	$failed = true;
}

$preloader = @file_get_contents( $themeDir . '/inc/settings-pages/preloader.php' );
$preloaderNeedles = array(
	'emptytheme_migrate_preloader_data',
	'emptytheme_sanitize_preloader_options',
	'emptytheme_get_preloader_option',
	'preloader_image_id',
	'preloader_text_before',
	'preloader_text_after',
	'emptytheme_preloader_default_text_before',
	'emptytheme_preloader_default_text_after',
	'sanitize_text_field',
	'wp_kses_post',
	'wp_editor',
);

foreach ( $preloaderNeedles as $needle ) {
	if ( false === $preloader || false === strpos( $preloader, $needle ) ) {
		fwrite( STDERR, "preloader.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$general = @file_get_contents( $themeDir . '/inc/settings-pages/general.php' );
if ( false !== $general && false !== strpos( $general, 'preloader_enabled' ) ) {
	fwrite( STDERR, "general.php should no longer register preloader fields.\n" );
	$failed = true;
}

$shortcode = @file_get_contents( $themeDir . '/inc/__shortcodes.php' );
$shortcodeNeedles = array(
	'preloader-text--before',
	'preloader-text--after',
	'emptytheme_get_preloader_option',
	'preloader_image_id',
	'esc_html( $text_before )',
	'wp_kses_post( $text_after )',
);

foreach ( $shortcodeNeedles as $needle ) {
	if ( false === $shortcode || false === strpos( $shortcode, $needle ) ) {
		fwrite( STDERR, "__shortcodes.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$adminJs = @file_get_contents( $themeDir . '/assets/js/options-page.js' );
if ( false === $adminJs || false === strpos( $adminJs, 'upload_preloader_image_button' ) ) {
	fwrite( STDERR, "options-page.js should bind preloader image upload.\n" );
	$failed = true;
}

$themeOptions = @file_get_contents( $themeDir . '/inc/__theme-options.php' );
if ( false === $themeOptions || false === strpos( $themeOptions, 'wp_enqueue_editor' ) ) {
	fwrite( STDERR, "__theme-options.php should enqueue editor on preloader screen.\n" );
	$failed = true;
}

$scss = @file_get_contents( $themeDir . '/assets/scss/parts/_preloader.scss' );
if ( false === $scss || false === strpos( $scss, 'flex-direction: column' ) || false === strpos( $scss, 'preloader-text--after' ) ) {
	fwrite( STDERR, "_preloader.scss should define vertical stack and after-text styles.\n" );
	$failed = true;
}

if ( ! $failed ) {
	fwrite( STDOUT, "PreloaderSettingsSmokeTest: OK\n" );
}

exit( $failed ? 1 : 0 );
