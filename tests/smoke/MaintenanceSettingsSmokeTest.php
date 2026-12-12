<?php
/**
 * Smoke tests for Maintenance logo + contact settings wiring.
 *
 * Run from theme directory:
 *   php tests/smoke/MaintenanceSettingsSmokeTest.php
 *
 * @package emptytheme
 */

declare(strict_types=1);

$themeDir = dirname( __DIR__, 2 );
$failed   = false;

$requiredFiles = array(
	'inc/settings-pages/general.php',
	'template-parts/maintenance.php',
	'assets/js/options-page.js',
	'inc/__theme-options.php',
);

foreach ( $requiredFiles as $rel ) {
	if ( ! is_readable( $themeDir . '/' . $rel ) ) {
		fwrite( STDERR, "Missing or unreadable: {$rel}\n" );
		$failed = true;
	}
}

$general = @file_get_contents( $themeDir . '/inc/settings-pages/general.php' );
$generalNeedles = array(
	'maintenance_logo_id',
	'maintenance_logo_max_width',
	'maintenance_logo_max_height',
	'maintenance_contact',
	'emptytheme_maintenance_logo_field_callback',
	'emptytheme_maintenance_logo_max_width_field_callback',
	'emptytheme_maintenance_logo_max_height_field_callback',
	'emptytheme_maintenance_contact_field_callback',
	'emptytheme_sanitize_preloader_image_max_size',
	'maintenance-field',
	'wp_editor',
	'wp_kses_post',
	'upload_maintenance_logo_button',
	'remove_maintenance_logo_button',
);

foreach ( $generalNeedles as $needle ) {
	if ( false === $general || false === strpos( $general, $needle ) ) {
		fwrite( STDERR, "general.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$template = @file_get_contents( $themeDir . '/template-parts/maintenance.php' );
$templateNeedles = array(
	'maintenance_logo_id',
	'maintenance_logo_max_width',
	'maintenance_logo_max_height',
	'--maintenance-logo-max-width',
	'maintenance-logo--forced-light',
	'maintenance_contact',
	'show_logo',
	'wp_kses_post',
	'wpautop',
	'wp_strip_all_tags',
);

foreach ( $templateNeedles as $needle ) {
	if ( false === $template || false === strpos( $template, $needle ) ) {
		fwrite( STDERR, "maintenance.php should contain {$needle}.\n" );
		$failed = true;
	}
}

$adminJs = @file_get_contents( $themeDir . '/assets/js/options-page.js' );
$jsNeedles = array(
	'upload_maintenance_logo_button',
	'remove_maintenance_logo_button',
	'maintenance_logo_id',
	'maintenance_logo_preview',
	"maintenance-field').show()",
	'reinitMaintenanceContactEditor',
	'mceRemoveEditor',
	'mceAddEditor',
	'tinymce.triggerSave',
);

foreach ( $jsNeedles as $needle ) {
	if ( false === $adminJs || false === strpos( $adminJs, $needle ) ) {
		fwrite( STDERR, "options-page.js should contain {$needle}.\n" );
		$failed = true;
	}
}

$scss = @file_get_contents( $themeDir . '/assets/scss/parts/_maintenance.scss' );
if ( false === $scss || false === strpos( $scss, '.maintenance-contact' ) || false === strpos( $scss, '0.75rem' ) ) {
	fwrite( STDERR, "_maintenance.scss should style .maintenance-contact rich text spacing.\n" );
	$failed = true;
}
if ( false === $scss
	|| false === strpos( $scss, '&--forced-light .header-logo-image' )
	|| false === strpos( $scss, 'brightness(0) invert(1)' ) ) {
	fwrite( STDERR, "_maintenance.scss should scope invert filter under --forced-light only.\n" );
	$failed = true;
}

$builtCss = @file_get_contents( $themeDir . '/assets/css/maintenance.min.css' );
if ( false === $builtCss || false === strpos( $builtCss, '.maintenance-contact p' ) ) {
	fwrite( STDERR, "maintenance.min.css should include .maintenance-contact p rules.\n" );
	$failed = true;
}
if ( false === $builtCss || false === strpos( $builtCss, 'maintenance-logo--forced-light' ) ) {
	fwrite( STDERR, "maintenance.min.css should include .maintenance-logo--forced-light filter rule.\n" );
	$failed = true;
}

$themeOptions = @file_get_contents( $themeDir . '/inc/__theme-options.php' );
if ( false === $themeOptions || false === strpos( $themeOptions, 'wp_enqueue_editor' ) ) {
	fwrite( STDERR, "__theme-options.php should enqueue the editor for General settings.\n" );
	$failed = true;
}

if ( ! $failed ) {
	fwrite( STDOUT, "MaintenanceSettingsSmokeTest: OK\n" );
}

exit( $failed ? 1 : 0 );
