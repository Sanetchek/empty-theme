<?php
// Enqueue styles for admin
add_action('admin_enqueue_scripts', 'emptytheme_admin_styles');
function emptytheme_admin_styles($hook) {
    if (strpos($hook, 'emptytheme-') !== false) {
        $version = defined('_S_VERSION') ? _S_VERSION : '1.0';
        wp_enqueue_style('emptytheme-admin', get_template_directory_uri() . '/assets/css/admin.min.css', array(), $version);
    }
}

/**
 * Theme Settings submenu tabs (same order as emptytheme_reorder_theme_settings_menu).
 *
 * @return array<int, array{slug: string, label: string}>
 */
function emptytheme_get_settings_tabs(): array {
    return array(
        array(
            'slug'  => 'emptytheme-general-settings',
            'label' => __('General', 'emptytheme'),
        ),
        array(
            'slug'  => 'emptytheme-preloader-settings',
            'label' => __('Preloader', 'emptytheme'),
        ),
        array(
            'slug'  => 'emptytheme-scripts-settings',
            'label' => __('Scripts', 'emptytheme'),
        ),
        array(
            'slug'  => 'emptytheme-social-share',
            'label' => __('Social Share', 'emptytheme'),
        ),
    );
}

/**
 * Render shared Theme Settings page header (title, intro, in-page tabs).
 */
function emptytheme_render_settings_header(string $title, string $description = ''): void {
    $current = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : 'emptytheme-general-settings';
    $tabs    = emptytheme_get_settings_tabs();
    ?>
    <h1><?php echo esc_html($title); ?></h1>
    <?php if ('' !== $description) : ?>
        <p class="theme-settings__intro"><?php echo esc_html($description); ?></p>
    <?php endif; ?>
    <nav class="theme-settings-tabs" aria-label="<?php esc_attr_e('Theme settings sections', 'emptytheme'); ?>">
        <ul class="theme-settings-tabs__list">
            <?php foreach ($tabs as $tab) : ?>
                <?php
                $is_active = ($current === $tab['slug']);
                $url       = menu_page_url($tab['slug'], false);
                ?>
                <li class="theme-settings-tabs__item">
                    <a
                        class="theme-settings-tabs__link<?php echo $is_active ? ' is-active' : ''; ?>"
                        href="<?php echo esc_url($url); ?>"
                        <?php echo $is_active ? ' aria-current="page"' : ''; ?>
                    ><?php echo esc_html($tab['label']); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
}

/**
 * Render a field description with optional shortcode chips.
 *
 * @param string        $text  Help text (already translated).
 * @param array<string> $codes Shortcode strings to show as chips.
 */
function emptytheme_settings_field_hint(string $text, array $codes = []): void {
    ?>
    <p class="theme-settings-hint description">
        <span class="theme-settings-hint__text"><?php echo esc_html($text); ?></span>
        <?php if (!empty($codes)) : ?>
            <span class="theme-settings-hint__codes">
                <span class="theme-settings-hint__label"><?php esc_html_e('Shortcode:', 'emptytheme'); ?></span>
                <?php foreach ($codes as $code) : ?>
                    <code class="theme-settings-hint__code"><?php echo esc_html($code); ?></code>
                <?php endforeach; ?>
            </span>
        <?php endif; ?>
    </p>
    <?php
}

// Register top-level menu
add_action('admin_menu', 'emptytheme_settings_menu');
function emptytheme_settings_menu() {
    // Top-level menu
    add_menu_page(
        'Theme Settings',           // page_title
        'Theme Settings',           // menu_title
        'edit_posts',                    // capability
        'emptytheme-general-settings',   // menu_slug
        null,                            // callback
        'dashicons-admin-generic',       // icon_url
        2                                // position
    );

    // General Settings subpage (default)
    add_submenu_page(
        'emptytheme-general-settings',
        'General Settings',
        'General',
        'edit_posts',
        'emptytheme-general-settings',
        'emptytheme_general_settings_page',
        1
    );

    // Preloader subpage
    add_submenu_page(
        'emptytheme-general-settings',
        'Preloader Settings',
        'Preloader',
        'edit_posts',
        'emptytheme-preloader-settings',
        'emptytheme_preloader_settings_page',
        2
    );

    // Scripts & Snippets subpage
    add_submenu_page(
        'emptytheme-general-settings',
        'Scripts & Snippets',
        'Scripts',
        'edit_posts',
        'emptytheme-scripts-settings',
        'emptytheme_scripts_settings_page',
        5
    );

    // Social Share subpage
    add_submenu_page(
        'emptytheme-general-settings',
        'Social Share Settings',
        'Social Share',
        'edit_posts',
        'emptytheme-social-share',
        'emptytheme_social_share_settings_page',
        10
    );
}

// Register settings for General Settings
require_once get_template_directory() . '/inc/settings-pages/general.php';

// Scripts Settings page
require_once get_template_directory() . '/inc/settings-pages/scripts.php';

// Preloader Settings page
require_once get_template_directory() . '/inc/settings-pages/preloader.php';

// Social Share Settings page
require_once get_template_directory() . '/inc/settings-pages/social-share.php';