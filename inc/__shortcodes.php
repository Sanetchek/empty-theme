<?php
/**
 * Theme Shortcodes
 *
 * @package emptytheme
 */

// Logo shortcode
add_shortcode('theme_logo', 'emptytheme_logo_shortcode');
function emptytheme_logo_shortcode($atts) {
    $atts = shortcode_atts(array(
        'size' => 'full',
        'class' => '',
        'alt' => get_bloginfo('name')
    ), $atts, 'theme_logo');

    $logo_id = emptytheme_get_option('logo_id');

    if (empty($logo_id)) {
        return '';
    }

    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';
    $alt = esc_attr($atts['alt']);

    // Use liteimage for better optimization if plugin is available
    return function_exists('liteimage') ? liteimage($logo_id, [
        'thumb' => $atts['size'],
        'args' => ['class' => $atts['class'], 'alt' => $alt]
    ]) : get_image($logo_id, $atts['size'], ['class' => $atts['class'], 'alt' => $alt]);
}

// Phone shortcode
add_shortcode('theme_phone', 'emptytheme_phone_shortcode');
function emptytheme_phone_shortcode($atts) {
    $atts = shortcode_atts(array(
        'class' => '',
        'text' => '',
        'show_icon' => 'true'
    ), $atts, 'theme_phone');

    $phone = emptytheme_get_option('phone');

    if (empty($phone)) {
        return '';
    }

    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';
    $text = !empty($atts['text']) ? $atts['text'] : $phone;
    $icon = $atts['show_icon'] === 'true' ? '<i class="icon-phone"></i> ' : '';

    return sprintf(
        '<a href="tel:%s"%s>%s%s</a>',
        esc_attr($phone),
        $class,
        $icon,
        esc_html($text)
    );
}

// Email shortcode
add_shortcode('theme_email', 'emptytheme_email_shortcode');
function emptytheme_email_shortcode($atts) {
    $atts = shortcode_atts(array(
        'class' => '',
        'text' => '',
        'show_icon' => 'true'
    ), $atts, 'theme_email');

    $email = emptytheme_get_option('email');

    if (empty($email)) {
        return '';
    }

    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';
    $text = !empty($atts['text']) ? $atts['text'] : $email;
    $icon = $atts['show_icon'] === 'true' ? '<i class="icon-email"></i> ' : '';

    return sprintf(
        '<a href="mailto:%s"%s>%s%s</a>',
        esc_attr($email),
        $class,
        $icon,
        esc_html($text)
    );
}

// Address shortcode
add_shortcode('theme_address', 'emptytheme_address_shortcode');
function emptytheme_address_shortcode($atts) {
    $atts = shortcode_atts(array(
        'class' => '',
        'show_icon' => 'true'
    ), $atts, 'theme_address');

    $address = emptytheme_get_option('address');

    if (empty($address)) {
        return '';
    }

    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';
    $icon = $atts['show_icon'] === 'true' ? '<i class="icon-location"></i> ' : '';

    return sprintf(
        '<span%s>%s%s</span>',
        $class,
        $icon,
        wp_kses_post($address)
    );
}

// Copyright shortcode
add_shortcode('theme_copyright', 'emptytheme_copyright_shortcode');
function emptytheme_copyright_shortcode($atts) {
    $atts = shortcode_atts(array(
        'class' => ''
    ), $atts, 'theme_copyright');

    $copyright = emptytheme_get_option('copyright');

    if (empty($copyright)) {
        return '';
    }

    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';

    return sprintf(
        '<span%s>%s</span>',
        $class,
        esc_html($copyright)
    );
}

// Footer text shortcode
add_shortcode('theme_footer_text', 'emptytheme_footer_text_shortcode');
function emptytheme_footer_text_shortcode($atts) {
    $atts = shortcode_atts(array(
        'class' => ''
    ), $atts, 'theme_footer_text');

    $footer_text = emptytheme_get_option('footer_text');

    if (empty($footer_text)) {
        return '';
    }

    $class = !empty($atts['class']) ? ' class="' . esc_attr($atts['class']) . '"' : '';

    return sprintf(
        '<div%s>%s</div>',
        $class,
        wp_kses_post($footer_text)
    );
}

// Social share shortcode
add_shortcode( 'theme_social_share', 'emptytheme_social_share_shortcode' );
function emptytheme_social_share_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'url'   => '',
			'title' => '',
			'class' => '',
			'color' => '#000',
			'size'  => '16',
		),
		$atts,
		'theme_social_share'
	);

	if ( ! function_exists( 'emptytheme_get_social_share' ) ) {
		return '';
	}

	return emptytheme_get_social_share(
		$atts['url'],
		$atts['title'],
		$atts['class'],
		$atts['color'],
		$atts['size']
	);
}

// Preloader shortcode
add_shortcode( 'theme_preloader', 'emptytheme_preloader_shortcode' );
function emptytheme_preloader_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'class'     => '',
			'frequency' => '',
		),
		$atts,
		'theme_preloader'
	);

	$frequency = $atts['frequency'];
	if ( '' === $frequency && function_exists( 'emptytheme_get_preloader_option' ) ) {
		$frequency = emptytheme_get_preloader_option( 'preloader_frequency', 'always' );
	}

	$allowed_frequencies = array( 'always', 'once_per_session', 'once_per_day', 'once_per_week', 'once_ever', 'for_styling' );
	if ( ! in_array( $frequency, $allowed_frequencies, true ) ) {
		$frequency = 'always';
	}

	$delay = 0;
	if ( function_exists( 'emptytheme_get_preloader_option' ) ) {
		$delay = absint( emptytheme_get_preloader_option( 'preloader_delay', 0 ) );
		if ( $delay > 60 ) {
			$delay = 60;
		}
	}

	$classes = array( 'site-preloader' );
	if ( ! empty( $atts['class'] ) ) {
		$classes[] = sanitize_html_class( $atts['class'] );
	}

	$text_before = function_exists( 'emptytheme_get_preloader_option' )
		? (string) emptytheme_get_preloader_option( 'preloader_text_before', '' )
		: '';
	$text_after  = function_exists( 'emptytheme_get_preloader_option' )
		? (string) emptytheme_get_preloader_option( 'preloader_text_after', '' )
		: '';

	if ( '' === trim( $text_before ) ) {
		$text_before = function_exists( 'emptytheme_preloader_default_text_before' )
			? emptytheme_preloader_default_text_before()
			: 'Welcome to';
	}
	if ( '' === trim( wp_strip_all_tags( $text_after ) ) ) {
		$text_after = function_exists( 'emptytheme_preloader_default_text_after' )
			? emptytheme_preloader_default_text_after()
			: __( 'Thoughtfully crafted', 'emptytheme' );
	}

	$image_id = function_exists( 'emptytheme_get_preloader_option' )
		? absint( emptytheme_get_preloader_option( 'preloader_image_id', 0 ) )
		: 0;
	if ( ! $image_id && function_exists( 'emptytheme_get_option' ) ) {
		$image_id = absint( emptytheme_get_option( 'logo_id' ) );
	}

	$max_width  = 0;
	$max_height = 60;
	if ( function_exists( 'emptytheme_sanitize_preloader_image_max_size' ) ) {
		$max_width  = emptytheme_sanitize_preloader_image_max_size(
			emptytheme_get_preloader_option( 'preloader_image_max_width', 0 ),
			0
		);
		$max_height = emptytheme_sanitize_preloader_image_max_size(
			emptytheme_get_preloader_option( 'preloader_image_max_height', 60 ),
			60
		);
	}
	// 0 = no limit on that axis (overrides SCSS fallbacks with none).
	$logo_style = sprintf(
		'max-width:%s;max-height:%s;width:auto;height:auto;',
		$max_width > 0 ? ( (int) $max_width ) . 'px' : 'none',
		$max_height > 0 ? ( (int) $max_height ) . 'px' : 'none'
	);

	$logo_alt  = get_bloginfo( 'name' );
	$logo_html = '';

	if ( $image_id ) {
		if ( function_exists( 'emptytheme_get_attachment_id_translated' ) ) {
			$image_id = emptytheme_get_attachment_id_translated( $image_id );
		}

		// Original file URL — liteimage WebP srcset breaks GIF animation.
		$logo_src = wp_get_attachment_url( (int) $image_id );
		if ( $logo_src ) {
			$logo_html = '<img class="preloader-logo" src="' . esc_url( $logo_src ) . '" alt="' . esc_attr( $logo_alt ) . '" style="' . esc_attr( $logo_style ) . '" loading="eager" decoding="async" />';
		}
	}

	if ( empty( $logo_html ) ) {
		// White logo.svg disappears on the light preloader; use dark default.
		$logo_src  = function_exists( 'assets' ) ? assets( 'images/logo-dark.svg' ) : get_template_directory_uri() . '/assets/images/logo-dark.svg';
		$logo_html = '<img class="preloader-logo" src="' . esc_url( $logo_src ) . '" alt="' . esc_attr( $logo_alt ) . '" style="' . esc_attr( $logo_style ) . '" loading="eager" decoding="async" />';
	}

	$content  = '<p class="preloader-text preloader-text--before">' . esc_html( $text_before ) . '</p>';
	$content .= $logo_html;
	$content .= '<div class="preloader-text preloader-text--after">' . wp_kses_post( $text_after ) . '</div>';

	$html  = '<div id="preloader" class="' . esc_attr( implode( ' ', $classes ) ) . '" data-frequency="' . esc_attr( $frequency ) . '" data-delay="' . esc_attr( (string) $delay ) . '" role="status" aria-live="polite" aria-busy="true">';
	$html .= '<div class="preloader-progress"><div class="preloader-progress-bar"></div></div>';
	$html .= '<div class="preloader-content">' . $content . '</div>';
	$html .= '</div>';

	return $html;
}