<?php
/**
 * Smoke tests for Theme Settings shared header / in-page tabs.
 *
 * Run from theme directory:
 *   php tests/smoke/ThemeSettingsHeaderSmokeTest.php
 *
 * @package emptytheme
 */

declare(strict_types=1);

$themeDir = dirname(__DIR__, 2);
$failed   = false;

$settingsPath = $themeDir . '/inc/__settings.php';
$settings     = @file_get_contents($settingsPath);

if (false === $settings) {
	fwrite(STDERR, "Cannot read inc/__settings.php\n");
	exit(1);
}

$helperNeedles = array(
	'function emptytheme_get_settings_tabs',
	'function emptytheme_render_settings_header',
	'function emptytheme_settings_field_hint',
	'theme-settings-tabs',
	'aria-current="page"',
	'sanitize_key',
	'esc_url',
	'esc_html',
	'_S_VERSION',
);

foreach ($helperNeedles as $needle) {
	if (false === strpos($settings, $needle)) {
		fwrite(STDERR, "__settings.php should contain {$needle}.\n");
		$failed = true;
	}
}

$registryPath = $themeDir . '/inc/settings-pages/settings-access.php';
$registry     = @file_get_contents($registryPath);
$tabSlugs     = array(
	'emptytheme-general-settings',
	'emptytheme-preloader-settings',
	'emptytheme-scripts-settings',
	'emptytheme-social-share',
	'emptytheme-admin-access',
	'emptytheme-settings-access',
);

if (false === $registry || false === strpos($registry, 'function emptytheme_get_theme_settings_pages')) {
	fwrite(STDERR, "settings-access.php should define emptytheme_get_theme_settings_pages.\n");
	$failed = true;
}

foreach ($tabSlugs as $slug) {
	if (false === $registry || false === strpos($registry, "'{$slug}'")) {
		fwrite(STDERR, "Theme settings registry should include {$slug}.\n");
		$failed = true;
	}
}

if (false === strpos($settings, 'emptytheme_get_theme_settings_page_defs')
	&& false === strpos($settings, 'emptytheme_user_can_view_settings_page')) {
	fwrite(STDERR, "__settings.php tabs should use settings page ACL helpers.\n");
	$failed = true;
}

$pageFiles = array(
	'inc/settings-pages/general.php',
	'inc/settings-pages/preloader.php',
	'inc/settings-pages/scripts.php',
	'inc/settings-pages/social-share.php',
	'inc/settings-pages/admin-access.php',
	'inc/settings-pages/settings-access.php',
);

foreach ($pageFiles as $rel) {
	$path    = $themeDir . '/' . $rel;
	$contents = @file_get_contents($path);
	if (false === $contents || false === strpos($contents, 'emptytheme_render_settings_header')) {
		fwrite(STDERR, "{$rel} should call emptytheme_render_settings_header.\n");
		$failed = true;
	}
}

$scss = @file_get_contents($themeDir . '/assets/scss/parts/_admin.scss');
if (false === $scss || false === strpos($scss, '.theme-settings-tabs') || false === strpos($scss, '--ts-accent')) {
	fwrite(STDERR, "_admin.scss should define tabs and design tokens under .theme-settings.\n");
	$failed = true;
}

$cssNeedles = array(
	'assets/css/admin.min.css',
	'assets/css/admin-rtl.min.css',
);

foreach ($cssNeedles as $rel) {
	$css = @file_get_contents($themeDir . '/' . $rel);
	if (false === $css || false === strpos($css, 'theme-settings-tabs')) {
		fwrite(STDERR, "{$rel} should include compiled theme-settings-tabs styles.\n");
		$failed = true;
	}
}

// Static check: active class wiring in header helper.
if (!preg_match('/is-active.*?aria-current="page"|aria-current="page".*?is-active/s', $settings)
	&& (false === strpos($settings, 'is-active') || false === strpos($settings, 'aria-current="page"'))) {
	fwrite(STDERR, "Header helper should mark the active tab with is-active and aria-current.\n");
	$failed = true;
}

if (!$failed) {
	fwrite(STDOUT, "ThemeSettingsHeaderSmokeTest: OK\n");
}

exit($failed ? 1 : 0);
