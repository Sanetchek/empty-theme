<?php
// Register settings
add_action('admin_init', 'emptytheme_social_settings_init');
function emptytheme_social_settings_init() {
    // Social Share Settings
    register_setting(
        'emptytheme_social_share_settings_group',
        'emptytheme_social_share_options',
        array(
            'type'       => 'array',
            'capability' => emptytheme_get_settings_page_capability( 'emptytheme-social-share' ),
        )
    );

    add_settings_section(
        'emptytheme_social_share_section',
        __('Social Media Platforms', 'emptytheme'),
        null,
        'emptytheme-social-share'
    );

    $platforms = array(
        'facebook' => __('Facebook', 'emptytheme'),
        'twitter' => __('Twitter', 'emptytheme'),
        'whatsapp' => __('WhatsApp', 'emptytheme'),
        'linkedin' => __('LinkedIn', 'emptytheme'),
        'pinterest' => __('Pinterest', 'emptytheme'),
        'reddit' => __('Reddit', 'emptytheme'),
        'telegram' => __('Telegram', 'emptytheme'),
        'email' => __('Email', 'emptytheme'),
        'tumblr' => __('Tumblr', 'emptytheme'),
    );

    foreach ($platforms as $key => $label) {
        add_settings_field(
            "emptytheme_social_share_{$key}",
            $label,
            'emptytheme_social_share_checkbox_callback',
            'emptytheme-social-share',
            'emptytheme_social_share_section',
            array(
                'platform' => $key,
                'label'    => $label,
                'class'    => 'theme-settings-row--toggle',
            )
        );
    }
}

// Social Share Settings page callback
function emptytheme_social_share_settings_page() {
    ?>
    <div class="wrap theme-settings">
        <?php
        emptytheme_render_settings_header(
            __('Social Share Settings', 'emptytheme'),
            __('Choose which social platforms appear in the share buttons.', 'emptytheme')
        );

        emptytheme_settings_field_hint(
            __('Horizontal share icons for the current page (default: black, 16×16). Optional url, title, class, color, size.', 'emptytheme'),
            array(
                '[theme_social_share]',
                '[theme_social_share color="#000" size="16"]',
                '[theme_social_share class="my-class" color="#2271b1" size="24"]',
            )
        );
        ?>

        <form method="post" action="options.php">
            <?php
            settings_fields('emptytheme_social_share_settings_group');
            do_settings_sections('emptytheme-social-share');
            submit_button(__('Save Settings', 'emptytheme'));
            ?>
        </form>
    </div>
    <?php
}

// Checkbox callback for social share
function emptytheme_social_share_checkbox_callback($args) {
    $options  = get_option('emptytheme_social_share_options');
    $platform = isset($args['platform']) ? (string) $args['platform'] : '';
    $label    = isset($args['label']) ? (string) $args['label'] : $platform;
    $checked  = isset($options[$platform]) ? $options[$platform] : 0;
    ?>
    <div class="theme-settings-toggle-cell">
        <label class="toggle-switch">
            <input type="checkbox"
                   name="emptytheme_social_share_options[<?php echo esc_attr($platform); ?>]"
                   value="1"
                   <?php checked($checked, 1); ?> />
            <span class="toggle-slider" aria-hidden="true"></span>
            <span class="screen-reader-text"><?php echo esc_html($label); ?></span>
        </label>
    </div>
    <?php
}

/**
 * Sanitize social share icon color (hex only).
 *
 * @param string $color Raw color.
 * @return string Hex color, default #000000.
 */
function emptytheme_sanitize_social_share_color($color) {
    $color = is_string($color) ? trim($color) : '';
    if ('#000' === $color || 'black' === strtolower($color)) {
        return '#000000';
    }
    $sanitized = sanitize_hex_color($color);
    return $sanitized ? $sanitized : '#000000';
}

/**
 * Sanitize social share icon size in pixels.
 *
 * @param mixed $size Raw size.
 * @return int Size between 8 and 96, default 16.
 */
function emptytheme_sanitize_social_share_size($size) {
    $size = absint($size);
    if ($size < 1) {
        return 16;
    }
    return max(8, min(96, $size));
}

/**
 * Build social share HTML for a URL/title.
 *
 * @param string $url         URL to share.
 * @param string $title       Title to share.
 * @param string $extra_class Optional extra class on the outer wrapper.
 * @param string $color       Icon color (hex). Default black.
 * @param mixed  $size        Icon size in px. Default 16.
 * @return string
 */
function emptytheme_social_share($url, $title, $extra_class = '', $color = '#000', $size = 16) {
    $options = get_option('emptytheme_social_share_options');

    // Validate inputs
    if (empty($url) || empty($title)) {
        return '';
    }

    $color = emptytheme_sanitize_social_share_color($color);
    $size  = emptytheme_sanitize_social_share_size($size);

    // URL encode the parameters
    $encoded_url = rawurlencode($url);
    $encoded_title = rawurlencode($title);
    $encoded_text = rawurlencode($title . ' ' . $url);

    $wrapper_classes = array('social_share');
    if ('' !== $extra_class) {
        foreach (preg_split('/\s+/', $extra_class) as $class_part) {
            $class_part = sanitize_html_class($class_part);
            if ('' !== $class_part) {
                $wrapper_classes[] = $class_part;
            }
        }
    }

    $style = sprintf(
        '--social-share-color:%1$s;--social-share-size:%2$dpx',
        $color,
        $size
    );

    $output = '<div class="' . esc_attr(implode(' ', $wrapper_classes)) . '" style="' . esc_attr($style) . '"><div class="article-social">';

    $platforms = array(
        'facebook' => array(
            'url' => "https://www.facebook.com/sharer/sharer.php?u={$encoded_url}",
            'title' => 'Facebook',
            'icon' => 'facebook'
        ),
        'twitter' => array(
            'url' => "https://twitter.com/intent/tweet?text={$encoded_title}&url={$encoded_url}",
            'title' => 'Twitter',
            'icon' => 'twitter'
        ),
        'whatsapp' => array(
            'url' => "https://api.whatsapp.com/send?text={$encoded_text}",
            'title' => 'WhatsApp',
            'icon' => 'whatsapp'
        ),
        'linkedin' => array(
            'url' => "https://www.linkedin.com/sharing/share-offsite/?url={$encoded_url}",
            'title' => 'LinkedIn',
            'icon' => 'linkedin'
        ),
        'pinterest' => array(
            'url' => "https://pinterest.com/pin/create/button/?url={$encoded_url}&description={$encoded_title}",
            'title' => 'Pinterest',
            'icon' => 'pinterest2'
        ),
        'reddit' => array(
            'url' => "https://reddit.com/submit?url={$encoded_url}&title={$encoded_title}",
            'title' => 'Reddit',
            'icon' => 'reddit'
        ),
        'telegram' => array(
            'url' => "https://t.me/share/url?url={$encoded_url}&text={$encoded_title}",
            'title' => 'Telegram',
            'icon' => 'telegram'
        ),
        'email' => array(
            'url' => "mailto:?subject={$encoded_title}&body={$encoded_text}",
            'title' => 'Email',
            'icon' => 'envelope'
        ),
        'tumblr' => array(
            'url' => "https://www.tumblr.com/widgets/share/tool?posttype=link&title={$encoded_title}&caption={$encoded_title}&content={$encoded_url}&canonicalUrl={$encoded_url}&shareSource=tumblr_share_button",
            'title' => 'Tumblr',
            'icon' => 'tumblr'
        )
    );

    foreach ($platforms as $key => $platform) {
        if (isset($options[$key]) && $options[$key]) {
            $href = esc_url($platform['url'], array('http', 'https', 'mailto'));
            $sprite = function_exists('social_sprite') ? social_sprite($platform['icon']) : '';
            $output .= '<a class="social_share_link social_share_' . esc_attr($key) . '" href="' . $href . '" aria-label="' . esc_attr($platform['title']) . '" rel="nofollow noopener" target="_blank">';
            $output .= '<span class="social_share_svg"><svg aria-hidden="true" width="' . esc_attr((string) $size) . '" height="' . esc_attr((string) $size) . '" focusable="false"><use xlink:href="' . esc_url($sprite) . '"></use></svg></span>';
            $output .= '</a>';
        }
    }

    $output .= '</div></div>';
    return $output;
}

/**
 * Get social share links for current post
 *
 * @param string $url         Optional URL to share (defaults to current post URL)
 * @param string $title       Optional title to share (defaults to current post title)
 * @param string $extra_class Optional extra class on the outer wrapper
 * @param string $color       Icon color (hex). Default black.
 * @param mixed  $size        Icon size in px. Default 16.
 * @return string HTML output for social share links
 */
function emptytheme_get_social_share($url = '', $title = '', $extra_class = '', $color = '#000', $size = 16) {
    // If no URL provided, get current post URL
    if (empty($url)) {
        $url = get_permalink();
    }

    // If no title provided, get current post title
    if (empty($title)) {
        $title = get_the_title();
    }

    // Fallback if still empty
    if (empty($url)) {
        $url = home_url();
    }

    if (empty($title)) {
        $title = get_bloginfo('name');
    }

    return emptytheme_social_share($url, $title, $extra_class, $color, $size);
}
