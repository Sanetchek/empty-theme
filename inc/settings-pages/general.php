<?php

// Register settings
add_action('admin_init', 'emptytheme_general_settings_init');
function emptytheme_general_settings_init() {
    // General Settings
    register_setting(
        'emptytheme_general_settings_group',
        'emptytheme_general_options',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'emptytheme_sanitize_general_options',
            'default'           => array(),
            'capability'        => emptytheme_get_settings_page_capability( 'emptytheme-general-settings' ),
        )
    );

    add_settings_section(
        'emptytheme_general_section',
        __('General Settings', 'emptytheme'),
        null,
        'emptytheme-general-settings'
    );

    // Logo field
    add_settings_field(
        'logo_id',
        __('Logo', 'emptytheme'),
        'emptytheme_logo_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Header button field
    add_settings_field(
        'header_button',
        __('Header Button', 'emptytheme'),
        'emptytheme_header_button_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Phone field
    add_settings_field(
        'phone',
        __('Phone Number', 'emptytheme'),
        'emptytheme_phone_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Email field
    add_settings_field(
        'email',
        __('Email Address', 'emptytheme'),
        'emptytheme_email_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Address field
    add_settings_field(
        'address',
        __('Address', 'emptytheme'),
        'emptytheme_address_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Footer text field
    add_settings_field(
        'footer_text',
        __('Footer Text', 'emptytheme'),
        'emptytheme_footer_text_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Copyright field
    add_settings_field(
        'copyright',
        __('Copyright', 'emptytheme'),
        'emptytheme_copyright_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    // Maintenance mode field
    add_settings_field(
        'maintenance_mode',
        __('Maintenance Mode', 'emptytheme'),
        'emptytheme_maintenance_mode_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section'
    );

    add_settings_field(
        'maintenance_logo_id',
        __('Maintenance Logo', 'emptytheme'),
        'emptytheme_maintenance_logo_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section',
        array( 'class' => 'maintenance-field' )
    );

    add_settings_field(
        'maintenance_logo_max_width',
        __('Logo Max Width', 'emptytheme'),
        'emptytheme_maintenance_logo_max_width_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section',
        array( 'class' => 'maintenance-field' )
    );

    add_settings_field(
        'maintenance_logo_max_height',
        __('Logo Max Height', 'emptytheme'),
        'emptytheme_maintenance_logo_max_height_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section',
        array( 'class' => 'maintenance-field' )
    );

    add_settings_field(
        'maintenance_contact',
        __('Maintenance Contact', 'emptytheme'),
        'emptytheme_maintenance_contact_field_callback',
        'emptytheme-general-settings',
        'emptytheme_general_section',
        array( 'class' => 'maintenance-field' )
    );
}

/**
 * Sanitize general theme options.
 *
 * @param mixed $input Raw options from the settings form.
 * @return array
 */
function emptytheme_sanitize_general_options( $input ) {
	$existing = get_option( 'emptytheme_general_options', array() );
	if ( ! is_array( $existing ) ) {
		$existing = array();
	}
	if ( ! is_array( $input ) ) {
		$input = array();
	}

	$clean = $existing;

	$clean['logo_id'] = isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0;

	$clean['header_button_title'] = isset( $input['header_button_title'] )
		? sanitize_text_field( $input['header_button_title'] )
		: '';
	$clean['header_button_url'] = isset( $input['header_button_url'] )
		? esc_url_raw( $input['header_button_url'] )
		: '';

	$clean['phone'] = isset( $input['phone'] ) ? sanitize_text_field( $input['phone'] ) : '';
	$clean['email'] = isset( $input['email'] ) ? sanitize_email( $input['email'] ) : '';

	$allowed_html = array(
		'a'      => array(
			'href'   => array(),
			'title'  => array(),
			'target' => array(),
			'rel'    => array(),
		),
		'br'     => array(),
		'em'     => array(),
		'strong' => array(),
		'p'      => array(),
		'span'   => array(
			'class' => array(),
		),
	);
	$clean['address']     = isset( $input['address'] ) ? wp_kses( $input['address'], $allowed_html ) : '';
	$clean['footer_text'] = isset( $input['footer_text'] ) ? wp_kses( $input['footer_text'], $allowed_html ) : '';
	$clean['copyright']   = isset( $input['copyright'] ) ? sanitize_text_field( $input['copyright'] ) : '';

	$clean['maintenance_mode'] = ! empty( $input['maintenance_mode'] ) ? 1 : 0;
	$clean['maintenance_logo_id'] = isset( $input['maintenance_logo_id'] )
		? absint( $input['maintenance_logo_id'] )
		: 0;
	$clean['maintenance_logo_max_width'] = function_exists( 'emptytheme_sanitize_preloader_image_max_size' )
		? emptytheme_sanitize_preloader_image_max_size(
			isset( $input['maintenance_logo_max_width'] ) ? $input['maintenance_logo_max_width'] : 0,
			0
		)
		: absint( $input['maintenance_logo_max_width'] ?? 0 );
	$clean['maintenance_logo_max_height'] = function_exists( 'emptytheme_sanitize_preloader_image_max_size' )
		? emptytheme_sanitize_preloader_image_max_size(
			isset( $input['maintenance_logo_max_height'] ) ? $input['maintenance_logo_max_height'] : 60,
			60
		)
		: absint( $input['maintenance_logo_max_height'] ?? 60 );
	$clean['maintenance_contact'] = isset( $input['maintenance_contact'] )
		? wp_kses_post( $input['maintenance_contact'] )
		: '';

	return $clean;
}

// Field callbacks
function emptytheme_logo_field_callback() {
    $options = get_option('emptytheme_general_options');
    $logo_id = isset($options['logo_id']) ? $options['logo_id'] : '';
    if (function_exists('emptytheme_get_attachment_id_translated')) {
        $logo_id = emptytheme_get_attachment_id_translated($logo_id);
    }
    ?>
    <div class="logo-upload-field">
        <input type="hidden" id="logo_id" name="emptytheme_general_options[logo_id]" value="<?php echo esc_attr($logo_id); ?>" />
        <div id="logo_preview" class="logo-preview">
            <?php if ($logo_id) : ?>
                <?php echo function_exists('liteimage') ? liteimage($logo_id, [
                    'thumb' => [0, 200],
                    'args' => ['alt' => get_bloginfo('name')]
                ]) : get_image($logo_id, [0, 200], ['alt' => get_bloginfo('name')]); ?>
            <?php else : ?>
                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="<?php esc_attr_e('Default Logo', 'emptytheme'); ?>" />
            <?php endif; ?>
        </div>
        <div class="logo-upload-buttons">
            <button type="button" class="button button-secondary" id="upload_logo_button">
                <?php echo $logo_id ? __('Change Logo', 'emptytheme') : __('Upload Logo', 'emptytheme'); ?>
            </button>
            <?php if ($logo_id) : ?>
                <button type="button" class="button button-link-delete" id="remove_logo_button">
                    <?php _e('Remove Logo', 'emptytheme'); ?>
                </button>
            <?php endif; ?>
        </div>
    <?php
    emptytheme_settings_field_hint(
        __('Upload your site logo. Recommended size: 200x60px.', 'emptytheme'),
        array('[theme_logo]', '[theme_logo size="thumbnail" class="custom-class"]')
    );
    ?>
    </div>
    <?php
}

function emptytheme_header_button_field_callback() {
    $button_title = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('header_button_title', __('Connect', 'emptytheme')) : __('Connect', 'emptytheme');
    $button_url = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('header_button_url', '#') : '#';
    ?>
    <div class="header-button-fields">
        <div class="header-button-fields__row">
            <label for="header_button_title" class="header-button-fields__label">
                <?php esc_html_e('Button Text', 'emptytheme'); ?>
            </label>
            <input type="text"
                   id="header_button_title"
                   name="emptytheme_general_options[header_button_title]"
                   value="<?php echo esc_attr($button_title); ?>"
                   class="regular-text"
                   placeholder="<?php esc_attr_e('Connect', 'emptytheme'); ?>" />
        </div>
        <div class="header-button-fields__row">
            <label for="header_button_url" class="header-button-fields__label">
                <?php esc_html_e('Button URL', 'emptytheme'); ?>
            </label>
            <input type="url"
                   id="header_button_url"
                   name="emptytheme_general_options[header_button_url]"
                   value="<?php echo esc_url($button_url); ?>"
                   class="regular-text"
                   placeholder="<?php esc_attr_e('https://example.com', 'emptytheme'); ?>" />
        </div>
    </div>
    <?php emptytheme_settings_field_hint(__('Configure the header button that appears in the main navigation.', 'emptytheme')); ?>
    <?php
}

function emptytheme_phone_field_callback() {
    $phone = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('phone', '') : '';
    ?>
    <input type="tel"
           id="phone"
           name="emptytheme_general_options[phone]"
           value="<?php echo esc_attr($phone); ?>"
           class="regular-text"
           placeholder="<?php esc_attr_e('+1 (555) 123-4567', 'emptytheme'); ?>" />
    <?php
    emptytheme_settings_field_hint(
        __('Enter your phone number. It will be displayed as a clickable link.', 'emptytheme'),
        array('[theme_phone]', '[theme_phone class="custom-class" text="Custom Text"]')
    );
    ?>
    <?php
}

function emptytheme_email_field_callback() {
    $email = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('email', '') : '';
    ?>
    <input type="email"
           id="email"
           name="emptytheme_general_options[email]"
           value="<?php echo esc_attr($email); ?>"
           class="regular-text"
           placeholder="<?php esc_attr_e('info@example.com', 'emptytheme'); ?>" />
    <?php
    emptytheme_settings_field_hint(
        __('Enter your email address. It will be displayed as a clickable mailto link.', 'emptytheme'),
        array('[theme_email]', '[theme_email class="custom-class" text="Custom Text"]')
    );
    ?>
    <?php
}

function emptytheme_address_field_callback() {
    $address = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('address', '') : '';
    ?>
    <textarea id="address"
              name="emptytheme_general_options[address]"
              rows="3"
              class="large-text"
              placeholder="<?php esc_attr_e('Enter your business address', 'emptytheme'); ?>"><?php echo esc_textarea($address); ?></textarea>
    <?php
    emptytheme_settings_field_hint(
        __('Enter your business address. Basic HTML is allowed.', 'emptytheme'),
        array('[theme_address]', '[theme_address class="custom-class"]')
    );
    ?>
    <?php
}

function emptytheme_footer_text_field_callback() {
    $footer_text = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('footer_text', '') : '';
    ?>
    <textarea id="footer_text"
              name="emptytheme_general_options[footer_text]"
              rows="4"
              class="large-text"
              placeholder="<?php esc_attr_e('Enter your footer text content here...', 'emptytheme'); ?>"><?php echo esc_textarea($footer_text); ?></textarea>
    <?php
    emptytheme_settings_field_hint(
        __('Enter your footer text content. Basic HTML is allowed.', 'emptytheme'),
        array('[theme_footer_text]', '[theme_footer_text class="custom-class"]')
    );
    ?>
    <?php
}

function emptytheme_copyright_field_callback() {
    $copyright = function_exists('emptytheme_get_option_translated') ? emptytheme_get_option_translated('copyright', '') : '';
    ?>
    <input type="text"
           id="copyright"
           name="emptytheme_general_options[copyright]"
           value="<?php echo esc_attr($copyright); ?>"
           class="regular-text"
           placeholder="<?php esc_attr_e('© 2024 Your Company Name. All rights reserved.', 'emptytheme'); ?>" />
    <?php
    emptytheme_settings_field_hint(
        __('Enter your copyright notice.', 'emptytheme'),
        array('[theme_copyright]', '[theme_copyright class="custom-class"]')
    );
    ?>
    <?php
}

function emptytheme_maintenance_mode_field_callback() {
    $options = get_option('emptytheme_general_options');
    $maintenance_mode = isset($options['maintenance_mode']) ? $options['maintenance_mode'] : false;
    ?>
    <label class="toggle-switch">
        <input type="checkbox"
               id="maintenance_mode"
               name="emptytheme_general_options[maintenance_mode]"
               value="1"
               <?php checked($maintenance_mode, 1); ?> />
        <span class="toggle-slider"></span>
    </label>
    <span class="toggle-label">
        <?php _e('Enable maintenance mode (Site under construction)', 'emptytheme'); ?>
    </span>
    <?php
    emptytheme_settings_field_hint(
        __('When enabled, visitors will see a "Site under construction" page. Logged-in users and administrators can still access the site normally.', 'emptytheme')
    );
    ?>
    <?php
}

function emptytheme_maintenance_logo_field_callback() {
	$options = get_option( 'emptytheme_general_options' );
	$logo_id = isset( $options['maintenance_logo_id'] ) ? $options['maintenance_logo_id'] : '';
	if ( function_exists( 'emptytheme_get_attachment_id_translated' ) ) {
		$logo_id = emptytheme_get_attachment_id_translated( $logo_id );
	}
	?>
	<div class="logo-upload-field">
		<input type="hidden" id="maintenance_logo_id" name="emptytheme_general_options[maintenance_logo_id]" value="<?php echo esc_attr( $logo_id ); ?>" />
		<div id="maintenance_logo_preview" class="logo-preview">
			<?php if ( $logo_id ) : ?>
				<?php
				echo function_exists( 'liteimage' ) ? liteimage(
					$logo_id,
					array(
						'thumb' => array( 0, 200 ),
						'args'  => array( 'alt' => get_bloginfo( 'name' ) ),
					)
				) : get_image( $logo_id, array( 0, 200 ), array( 'alt' => get_bloginfo( 'name' ) ) );
				?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="<?php esc_attr_e( 'Default Logo', 'emptytheme' ); ?>" />
			<?php endif; ?>
		</div>
		<div class="logo-upload-buttons">
			<button type="button" class="button button-secondary" id="upload_maintenance_logo_button">
				<?php echo $logo_id ? esc_html__( 'Change Logo', 'emptytheme' ) : esc_html__( 'Upload Logo', 'emptytheme' ); ?>
			</button>
			<?php if ( $logo_id ) : ?>
				<button type="button" class="button button-link-delete" id="remove_maintenance_logo_button">
					<?php esc_html_e( 'Remove Logo', 'emptytheme' ); ?>
				</button>
			<?php endif; ?>
		</div>
		<?php
		emptytheme_settings_field_hint(
			__( 'Optional logo for the dark maintenance page. Leave empty to use the site logo. Use Max Width / Max Height below to control display size.', 'emptytheme' )
		);
		?>
	</div>
	<?php
}

function emptytheme_maintenance_logo_max_width_field_callback() {
	$width = function_exists( 'emptytheme_sanitize_preloader_image_max_size' )
		? emptytheme_sanitize_preloader_image_max_size( emptytheme_get_option( 'maintenance_logo_max_width', 0 ), 0 )
		: absint( emptytheme_get_option( 'maintenance_logo_max_width', 0 ) );
	?>
	<input type="number"
		   id="maintenance_logo_max_width"
		   name="emptytheme_general_options[maintenance_logo_max_width]"
		   value="<?php echo esc_attr( (string) $width ); ?>"
		   min="0"
		   max="800"
		   step="1"
		   class="small-text" />
	<span><?php esc_html_e( 'px', 'emptytheme' ); ?></span>
	<p class="description">
		<?php esc_html_e( 'Maximum width on the front end. 0 = auto (no width limit). Default 0.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_maintenance_logo_max_height_field_callback() {
	$height = function_exists( 'emptytheme_sanitize_preloader_image_max_size' )
		? emptytheme_sanitize_preloader_image_max_size( emptytheme_get_option( 'maintenance_logo_max_height', 60 ), 60 )
		: absint( emptytheme_get_option( 'maintenance_logo_max_height', 60 ) );
	?>
	<input type="number"
		   id="maintenance_logo_max_height"
		   name="emptytheme_general_options[maintenance_logo_max_height]"
		   value="<?php echo esc_attr( (string) $height ); ?>"
		   min="0"
		   max="800"
		   step="1"
		   class="small-text" />
	<span><?php esc_html_e( 'px', 'emptytheme' ); ?></span>
	<p class="description">
		<?php esc_html_e( 'Maximum height on the front end. 0 = auto (no height limit). Default 60.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_maintenance_contact_field_callback() {
	$value = (string) emptytheme_get_option( 'maintenance_contact', '' );

	wp_editor(
		$value,
		'maintenance_contact',
		array(
			'textarea_name' => 'emptytheme_general_options[maintenance_contact]',
			'textarea_rows' => 5,
			'media_buttons' => false,
			'teeny'         => true,
			'quicktags'     => true,
		)
	);
	?>
	<p class="description">
		<?php esc_html_e( 'Optional contact info shown on the maintenance page. Leave empty to use phone and email from General Settings.', 'emptytheme' ); ?>
	</p>
	<?php
}

// General Settings page callback
function emptytheme_general_settings_page() {
    ?>
    <div class="wrap theme-settings">
        <?php
        emptytheme_render_settings_header(
            __('Theme General Settings', 'emptytheme'),
            __('Configure your theme\'s general settings, logo, contact information, and more.', 'emptytheme')
        );

        $current_lang = apply_filters('wpml_current_language', null);
        $default_lang = apply_filters('wpml_default_language', null);
        $is_non_default_lang = ($current_lang && $default_lang && $current_lang !== $default_lang);
        if ($is_non_default_lang) {
            echo '<div class="notice notice-info"><p>' . esc_html__('You are editing translations for this language. Saving will update WPML String Translation entries for this language only.', 'emptytheme') . '</p></div>';
        }
        ?>

        <form method="post" action="options.php">
            <?php
            settings_fields('emptytheme_general_settings_group');
            // Preserve current language on POST so WPML can pick it up during options.php
            if (!empty($current_lang)) {
                echo '<input type="hidden" name="lang" value="' . esc_attr($current_lang) . '" />';
            }
            do_settings_sections('emptytheme-general-settings');
            submit_button(__('Save Settings', 'emptytheme'));
            ?>
        </form>
    </div>
    <?php
}

// Helper function to easily fetch options
function emptytheme_get_option($key, $default = '') {
    // Use WPML-aware function if available
    if (function_exists('emptytheme_get_option_translated')) {
        return emptytheme_get_option_translated($key, $default);
    }

    // Fallback to original function
    $options = get_option('emptytheme_general_options', array());
    return isset($options[$key]) ? $options[$key] : $default;
}