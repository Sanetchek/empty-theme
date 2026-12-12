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
	'settings-pages/preloader.php',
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
	|| false === strpos( $registry, 'emptytheme-preloader-settings' )
	|| false === strpos( $registry, 'emptytheme_preloader_settings_page' ) ) {
	fwrite( STDERR, "Theme settings registry should include Preloader page.\n" );
	$failed = true;
}

$reorder = @file_get_contents( $themeDir . '/inc/__post-types.php' );
if ( false === $reorder || false === strpos( $reorder, 'emptytheme_get_theme_settings_pages' ) ) {
	fwrite( STDERR, "__post-types.php reorder should use emptytheme_get_theme_settings_pages.\n" );
	$failed = true;
}

$preloader = @file_get_contents( $themeDir . '/inc/settings-pages/preloader.php' );
$preloaderNeedles = array(
	'emptytheme_migrate_preloader_data',
	'emptytheme_sanitize_preloader_options',
	'emptytheme_get_preloader_option',
	'preloader_image_id',
	'preloader_image_max_width',
	'preloader_image_max_height',
	'emptytheme_sanitize_preloader_image_max_size',
	'wp_get_attachment_url',
	'preloader_text_before',
	'preloader_text_after',
	'preloader_delay',
	'for_styling',
	'preloader-choice',
	'preloader-pages-list',
	'preloader-page-option',
	'preloader-pages-picker',
	'preloader_pages_search',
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
	'preloader_image_max_width',
	'preloader_image_max_height',
	'wp_get_attachment_url',
	'max-width:',
	'data-delay',
	'for_styling',
	'esc_html( $text_before )',
	'wp_kses_post( $text_after )',
);

// Preloader media must not call liteimage( (GIF → WebP srcset).
if ( false !== $shortcode && preg_match( '/function emptytheme_preloader_shortcode[\s\S]*?\n}/', $shortcode, $m ) ) {
	if ( preg_match( '/\bliteimage\s*\(/', $m[0] ) ) {
		fwrite( STDERR, "Preloader shortcode must not call liteimage.\n" );
		$failed = true;
	}
}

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
if ( false === $adminJs || false === strpos( $adminJs, 'filterPreloaderPages' ) || false === strpos( $adminJs, 'preloader_pages_search' ) ) {
	fwrite( STDERR, "options-page.js should filter preloader pages search.\n" );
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
if ( false === $scss || false === strpos( $scss, 'max-height: 60px' ) ) {
	fwrite( STDERR, "_preloader.scss should soft-default .preloader-logo max-height to 60px.\n" );
	$failed = true;
}

$adminScss = @file_get_contents( $themeDir . '/assets/scss/parts/_admin.scss' );
if ( false === $adminScss
	|| false === strpos( $adminScss, 'max-height: 200px' )
	|| false === strpos( $adminScss, 'object-fit: contain' )
	|| false !== strpos( $adminScss, "height: 60px" ) ) {
	fwrite( STDERR, "_admin.scss .logo-preview img should use contain max-height, not fixed height 60px.\n" );
	$failed = true;
}
if ( false === $scss || false === strpos( $scss, 'transition: width linear' ) || false !== strpos( $scss, 'emptytheme-preloader-progress' ) ) {
	fwrite( STDERR, "_preloader.scss should use JS-driven width transition, not infinite keyframes.\n" );
	$failed = true;
}

$preloaderJs = @file_get_contents( $themeDir . '/assets/js/scripts/preloader.js' );
$jsNeedles   = array(
	'for_styling',
	'data-delay',
	'showForStyling',
	'setBarWidth',
);
foreach ( $jsNeedles as $needle ) {
	if ( false === $preloaderJs || false === strpos( $preloaderJs, $needle ) ) {
		fwrite( STDERR, "preloader.js should contain {$needle}.\n" );
		$failed = true;
	}
}

$builtJs = @file_get_contents( $themeDir . '/assets/js/scripts.min.js' );
if ( false === $builtJs || false === strpos( $builtJs, 'for_styling' ) || false === strpos( $builtJs, 'data-delay' ) ) {
	fwrite( STDERR, "scripts.min.js should include for_styling and data-delay logic.\n" );
	$failed = true;
}

if ( ! $failed ) {
	fwrite( STDOUT, "PreloaderSettingsSmokeTest: OK\n" );
}

exit( $failed ? 1 : 0 );
