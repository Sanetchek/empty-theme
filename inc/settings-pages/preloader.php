<?php
/**
 * Preloader Settings
 *
 * @package emptytheme
 */

/**
 * Default plain text above the preloader image.
 *
 * @return string
 */
function emptytheme_preloader_default_text_before() {
	return __( 'Welcome to', 'emptytheme' );
}

/**
 * Default HTML below the preloader image.
 *
 * @return string
 */
function emptytheme_preloader_default_text_after() {
	return __( 'Thoughtfully crafted', 'emptytheme' );
}

// Migrate preloader data from general options (runs on front too so settings keep working before first admin visit).
add_action( 'init', 'emptytheme_migrate_preloader_data', 5 );
function emptytheme_migrate_preloader_data() {
	$preloader_options = get_option( 'emptytheme_preloader_options' );
	$general_options   = get_option( 'emptytheme_general_options' );

	if ( ! empty( $preloader_options ) || empty( $general_options ) || ! is_array( $general_options ) ) {
		return;
	}

	$keys = array(
		'preloader_enabled',
		'preloader_display',
		'preloader_pages',
		'preloader_frequency',
	);

	$new_options = array();
	foreach ( $keys as $key ) {
		if ( isset( $general_options[ $key ] ) ) {
			$new_options[ $key ] = $general_options[ $key ];
		}
	}

	if ( empty( $new_options ) ) {
		return;
	}

	update_option( 'emptytheme_preloader_options', $new_options );

	foreach ( $keys as $key ) {
		unset( $general_options[ $key ] );
	}
	update_option( 'emptytheme_general_options', $general_options );
}

add_action( 'admin_init', 'emptytheme_preloader_settings_init' );
function emptytheme_preloader_settings_init() {
	register_setting(
		'emptytheme_preloader_settings_group',
		'emptytheme_preloader_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'emptytheme_sanitize_preloader_options',
			'default'           => array(),
		)
	);

	add_settings_section(
		'emptytheme_preloader_section',
		__( 'Preloader', 'emptytheme' ),
		'emptytheme_preloader_section_callback',
		'emptytheme-preloader-settings'
	);

	add_settings_field(
		'preloader_enabled',
		__( 'Custom Preloader', 'emptytheme' ),
		'emptytheme_preloader_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section'
	);

	add_settings_field(
		'preloader_display',
		__( 'Preloader Display', 'emptytheme' ),
		'emptytheme_preloader_display_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field' )
	);

	add_settings_field(
		'preloader_pages',
		__( 'Preloader Pages', 'emptytheme' ),
		'emptytheme_preloader_pages_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field preloader-pages-field' )
	);

	add_settings_field(
		'preloader_frequency',
		__( 'Preloader Frequency', 'emptytheme' ),
		'emptytheme_preloader_frequency_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field' )
	);

	add_settings_field(
		'preloader_image_id',
		__( 'Preloader Image', 'emptytheme' ),
		'emptytheme_preloader_image_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field' )
	);

	add_settings_field(
		'preloader_text_before',
		__( 'Text Before Logo', 'emptytheme' ),
		'emptytheme_preloader_text_before_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field' )
	);

	add_settings_field(
		'preloader_text_after',
		__( 'Text After Logo', 'emptytheme' ),
		'emptytheme_preloader_text_after_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field' )
	);
}

/**
 * Sanitize preloader options.
 *
 * @param mixed $input Raw options from the settings form.
 * @return array
 */
function emptytheme_sanitize_preloader_options( $input ) {
	$existing = get_option( 'emptytheme_preloader_options', array() );
	if ( ! is_array( $existing ) ) {
		$existing = array();
	}
	if ( ! is_array( $input ) ) {
		$input = array();
	}

	$clean = $existing;

	$clean['preloader_enabled'] = ! empty( $input['preloader_enabled'] ) ? 1 : 0;

	$display_allowed            = array( 'entire_site', 'front_page', 'selected_pages' );
	$display                    = isset( $input['preloader_display'] ) ? sanitize_key( $input['preloader_display'] ) : 'entire_site';
	$clean['preloader_display'] = in_array( $display, $display_allowed, true ) ? $display : 'entire_site';

	$pages = array();
	if ( ! empty( $input['preloader_pages'] ) && is_array( $input['preloader_pages'] ) ) {
		foreach ( $input['preloader_pages'] as $page_id ) {
			$page_id = absint( $page_id );
			if ( $page_id > 0 ) {
				$pages[] = $page_id;
			}
		}
	}
	$clean['preloader_pages'] = array_values( array_unique( $pages ) );

	$frequency_allowed            = array( 'always', 'once_per_session', 'once_per_day', 'once_per_week', 'once_ever' );
	$frequency                    = isset( $input['preloader_frequency'] ) ? sanitize_key( $input['preloader_frequency'] ) : 'always';
	$clean['preloader_frequency'] = in_array( $frequency, $frequency_allowed, true ) ? $frequency : 'always';

	$clean['preloader_image_id'] = isset( $input['preloader_image_id'] ) ? absint( $input['preloader_image_id'] ) : 0;

	$clean['preloader_text_before'] = isset( $input['preloader_text_before'] )
		? sanitize_text_field( $input['preloader_text_before'] )
		: '';
	$clean['preloader_text_after']  = isset( $input['preloader_text_after'] )
		? wp_kses_post( $input['preloader_text_after'] )
		: '';

	return $clean;
}

function emptytheme_preloader_section_callback() {
	echo '<p>' . esc_html__( 'Configure the site preloader: where it shows, how often, and the text around your logo.', 'emptytheme' ) . '</p>';
}

function emptytheme_preloader_field_callback() {
	$preloader_enabled = (bool) emptytheme_get_preloader_option( 'preloader_enabled' );
	?>
	<label class="toggle-switch">
		<input type="checkbox"
			   id="preloader_enabled"
			   name="emptytheme_preloader_options[preloader_enabled]"
			   value="1"
			   <?php checked( $preloader_enabled, true ); ?> />
		<span class="toggle-slider"></span>
	</label>
	<span class="toggle-label">
		<?php esc_html_e( 'Enable custom preloader', 'emptytheme' ); ?>
	</span>
	<p class="description">
		<?php esc_html_e( 'When enabled, a loading screen with your logo appears while the page loads.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_display_field_callback() {
	$display = emptytheme_get_preloader_option( 'preloader_display', 'entire_site' );
	$choices = array(
		'entire_site'    => __( 'Entire site', 'emptytheme' ),
		'front_page'     => __( 'Front page only', 'emptytheme' ),
		'selected_pages' => __( 'Selected pages', 'emptytheme' ),
	);
	?>
	<fieldset class="preloader-display-options">
		<?php foreach ( $choices as $value => $label ) : ?>
			<label style="display:block;margin-bottom:8px;">
				<input type="radio"
					   name="emptytheme_preloader_options[preloader_display]"
					   value="<?php echo esc_attr( $value ); ?>"
					   class="preloader-display-radio"
					   <?php checked( $display, $value ); ?> />
				<?php echo esc_html( $label ); ?>
			</label>
		<?php endforeach; ?>
	</fieldset>
	<p class="description">
		<?php esc_html_e( 'Choose where the preloader should appear.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_pages_field_callback() {
	$selected = emptytheme_get_preloader_option( 'preloader_pages', array() );
	if ( ! is_array( $selected ) ) {
		$selected = array();
	}
	$selected = array_map( 'absint', $selected );
	$pages    = get_pages(
		array(
			'sort_column' => 'post_title',
			'sort_order'  => 'ASC',
		)
	);
	?>
	<select id="preloader_pages"
			name="emptytheme_preloader_options[preloader_pages][]"
			multiple
			size="8"
			style="min-width:280px;max-width:100%;">
		<?php foreach ( $pages as $page ) : ?>
			<option value="<?php echo esc_attr( (string) $page->ID ); ?>" <?php selected( in_array( (int) $page->ID, $selected, true ) ); ?>>
				<?php echo esc_html( $page->post_title ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p class="description">
		<?php esc_html_e( 'Hold Ctrl/Cmd to select multiple pages. Used only when “Selected pages” is chosen above.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_frequency_field_callback() {
	$frequency = emptytheme_get_preloader_option( 'preloader_frequency', 'always' );
	$choices   = array(
		'always'           => __( 'Every visit', 'emptytheme' ),
		'once_per_session' => __( 'Once per browser session', 'emptytheme' ),
		'once_per_day'     => __( 'Once per day', 'emptytheme' ),
		'once_per_week'    => __( 'Once per week', 'emptytheme' ),
		'once_ever'        => __( 'Only once (until browser data is cleared)', 'emptytheme' ),
	);
	?>
	<select id="preloader_frequency" name="emptytheme_preloader_options[preloader_frequency]">
		<?php foreach ( $choices as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $frequency, $value ); ?>>
				<?php echo esc_html( $label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<p class="description">
		<?php esc_html_e( 'How often the preloader is shown for the same visitor.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_image_field_callback() {
	$image_id = absint( emptytheme_get_preloader_option( 'preloader_image_id', 0 ) );
	if ( $image_id && function_exists( 'emptytheme_get_attachment_id_translated' ) ) {
		$image_id = emptytheme_get_attachment_id_translated( $image_id );
	}
	?>
	<div class="logo-upload-field preloader-image-upload-field">
		<input type="hidden"
			   id="preloader_image_id"
			   name="emptytheme_preloader_options[preloader_image_id]"
			   value="<?php echo esc_attr( (string) $image_id ); ?>" />
		<div id="preloader_image_preview" class="logo-preview">
			<?php if ( $image_id ) : ?>
				<?php
				echo function_exists( 'liteimage' )
					? liteimage(
						$image_id,
						array(
							'thumb' => array( 0, 60 ),
							'args'  => array( 'alt' => get_bloginfo( 'name' ) ),
						)
					)
					: wp_get_attachment_image( $image_id, array( 200, 60 ), false, array( 'alt' => get_bloginfo( 'name' ) ) );
				?>
			<?php else : ?>
				<img height="60"
					 src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>"
					 alt="<?php esc_attr_e( 'Uses site logo by default', 'emptytheme' ); ?>" />
			<?php endif; ?>
		</div>
		<div class="logo-upload-buttons">
			<button type="button" class="button button-secondary" id="upload_preloader_image_button">
				<?php echo $image_id ? esc_html__( 'Change Image', 'emptytheme' ) : esc_html__( 'Upload Image', 'emptytheme' ); ?>
			</button>
			<?php if ( $image_id ) : ?>
				<button type="button" class="button button-link-delete" id="remove_preloader_image_button">
					<?php esc_html_e( 'Remove Image', 'emptytheme' ); ?>
				</button>
			<?php endif; ?>
		</div>
		<p class="description">
			<?php esc_html_e( 'Optional image between the texts. If none is set, the site logo from General Settings is used (then the theme default logo).', 'emptytheme' ); ?>
		</p>
	</div>
	<?php
}

function emptytheme_preloader_text_before_field_callback() {
	$value = (string) emptytheme_get_preloader_option( 'preloader_text_before', '' );
	if ( '' === trim( $value ) ) {
		$value = emptytheme_preloader_default_text_before();
	}
	?>
	<input type="text"
		   id="preloader_text_before"
		   name="emptytheme_preloader_options[preloader_text_before]"
		   value="<?php echo esc_attr( $value ); ?>"
		   class="regular-text" />
	<p class="description">
		<?php esc_html_e( 'Text shown above the image. Defaults to “Welcome to” when empty.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_text_after_field_callback() {
	$value = (string) emptytheme_get_preloader_option( 'preloader_text_after', '' );
	if ( '' === trim( wp_strip_all_tags( $value ) ) ) {
		$value = emptytheme_preloader_default_text_after();
	}

	wp_editor(
		$value,
		'preloader_text_after',
		array(
			'textarea_name' => 'emptytheme_preloader_options[preloader_text_after]',
			'textarea_rows' => 5,
			'media_buttons' => false,
			'teeny'         => true,
			'quicktags'     => true,
		)
	);
	?>
	<p class="description">
		<?php esc_html_e( 'Rich text shown below the image. Defaults to “Thoughtfully crafted” when empty.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_settings_page() {
	?>
	<div class="wrap theme-settings">
		<?php
		emptytheme_render_settings_header(
			__( 'Preloader Settings', 'emptytheme' ),
			__( 'Control the loading screen that appears while your site loads.', 'emptytheme' )
		);
		?>

		<form method="post" action="options.php">
			<?php
			settings_fields( 'emptytheme_preloader_settings_group' );
			do_settings_sections( 'emptytheme-preloader-settings' );
			submit_button( __( 'Save Settings', 'emptytheme' ) );
			?>
		</form>
	</div>
	<?php
}

/**
 * Fetch a preloader option.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function emptytheme_get_preloader_option( $key, $default = '' ) {
	$options = get_option( 'emptytheme_preloader_options', array() );
	if ( ! is_array( $options ) ) {
		$options = array();
	}

	return isset( $options[ $key ] ) ? $options[ $key ] : $default;
}
