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
			'capability'        => emptytheme_get_settings_page_capability( 'emptytheme-preloader-settings' ),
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
		'preloader_delay',
		__( 'Minimum Display Time', 'emptytheme' ),
		'emptytheme_preloader_delay_field_callback',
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
		'preloader_image_max_width',
		__( 'Image Max Width', 'emptytheme' ),
		'emptytheme_preloader_image_max_width_field_callback',
		'emptytheme-preloader-settings',
		'emptytheme_preloader_section',
		array( 'class' => 'preloader-field' )
	);

	add_settings_field(
		'preloader_image_max_height',
		__( 'Image Max Height', 'emptytheme' ),
		'emptytheme_preloader_image_max_height_field_callback',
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

	$frequency_allowed            = array( 'always', 'once_per_session', 'once_per_day', 'once_per_week', 'once_ever', 'for_styling' );
	$frequency                    = isset( $input['preloader_frequency'] ) ? sanitize_key( $input['preloader_frequency'] ) : 'always';
	$clean['preloader_frequency'] = in_array( $frequency, $frequency_allowed, true ) ? $frequency : 'always';

	$delay                      = isset( $input['preloader_delay'] ) ? absint( $input['preloader_delay'] ) : 0;
	$clean['preloader_delay']   = min( 60, $delay );

	$clean['preloader_image_id'] = isset( $input['preloader_image_id'] ) ? absint( $input['preloader_image_id'] ) : 0;

	$clean['preloader_image_max_width']  = emptytheme_sanitize_preloader_image_max_size(
		isset( $input['preloader_image_max_width'] ) ? $input['preloader_image_max_width'] : 0,
		0
	);
	$clean['preloader_image_max_height'] = emptytheme_sanitize_preloader_image_max_size(
		isset( $input['preloader_image_max_height'] ) ? $input['preloader_image_max_height'] : 60,
		60
	);

	$clean['preloader_text_before'] = isset( $input['preloader_text_before'] )
		? sanitize_text_field( $input['preloader_text_before'] )
		: '';
	$clean['preloader_text_after']  = isset( $input['preloader_text_after'] )
		? wp_kses_post( $input['preloader_text_after'] )
		: '';

	return $clean;
}

/**
 * Sanitize preloader image max size. 0 = no limit (auto); otherwise 40–800 px.
 *
 * @param mixed $value   Raw value.
 * @param int   $default Fallback when the field is omitted.
 * @return int
 */
function emptytheme_sanitize_preloader_image_max_size( $value, $default = 0 ) {
	if ( '' === $value || null === $value ) {
		return (int) $default;
	}

	$size = absint( $value );
	if ( 0 === $size ) {
		return 0;
	}

	return max( 40, min( 800, $size ) );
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
			<label class="preloader-choice">
				<input type="radio"
					   name="emptytheme_preloader_options[preloader_display]"
					   value="<?php echo esc_attr( $value ); ?>"
					   class="preloader-display-radio"
					   <?php checked( $display, $value ); ?> />
				<span class="preloader-choice__ui" aria-hidden="true"></span>
				<span class="preloader-choice__text"><?php echo esc_html( $label ); ?></span>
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
	<div class="preloader-pages-picker">
		<?php if ( ! empty( $pages ) ) : ?>
			<label class="screen-reader-text" for="preloader_pages_search">
				<?php esc_html_e( 'Search pages', 'emptytheme' ); ?>
			</label>
			<input type="search"
				   id="preloader_pages_search"
				   class="preloader-pages-search"
				   placeholder="<?php echo esc_attr__( 'Search pages…', 'emptytheme' ); ?>"
				   autocomplete="off" />
		<?php endif; ?>
		<div id="preloader_pages" class="preloader-pages-list">
			<?php if ( empty( $pages ) ) : ?>
				<p class="preloader-pages-list__empty">
					<?php esc_html_e( 'No pages found.', 'emptytheme' ); ?>
				</p>
			<?php else : ?>
				<?php foreach ( $pages as $page ) : ?>
					<label class="preloader-page-option">
						<input type="checkbox"
							   name="emptytheme_preloader_options[preloader_pages][]"
							   value="<?php echo esc_attr( (string) $page->ID ); ?>"
							   <?php checked( in_array( (int) $page->ID, $selected, true ) ); ?> />
						<span class="preloader-page-option__ui" aria-hidden="true"></span>
						<span class="preloader-page-option__text"><?php echo esc_html( $page->post_title ); ?></span>
					</label>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $pages ) ) : ?>
			<p class="preloader-pages-list__no-match" hidden>
				<?php esc_html_e( 'No matching pages.', 'emptytheme' ); ?>
			</p>
		<?php endif; ?>
	</div>
	<p class="description">
		<?php esc_html_e( 'Click to select one or more pages. Used only when “Selected pages” is chosen above.', 'emptytheme' ); ?>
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
		'for_styling'      => __( 'Always (for styling)', 'emptytheme' ),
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
		<?php esc_html_e( 'How often the preloader is shown for the same visitor. “Always (for styling)” never auto-hides.', 'emptytheme' ); ?>
	</p>
	<?php
}

function emptytheme_preloader_delay_field_callback() {
	$delay = absint( emptytheme_get_preloader_option( 'preloader_delay', 0 ) );
	if ( $delay > 60 ) {
		$delay = 60;
	}
	?>
	<input type="number"
		   id="preloader_delay"
		   name="emptytheme_preloader_options[preloader_delay]"
		   value="<?php echo esc_attr( (string) $delay ); ?>"
		   min="0"
		   max="60"
		   step="1"
		   class="small-text" />
	<span><?php esc_html_e( 'seconds', 'emptytheme' ); ?></span>
	<p class="description">
		<?php esc_html_e( 'Keep the preloader visible at least this long, even if the page loads faster. 0 = hide as soon as the page is ready.', 'emptytheme' ); ?>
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
				// Original URL only — liteimage WebP srcset hides/breaks GIF animation.
				$preview_url = wp_get_attachment_url( $image_id );
				if ( $preview_url ) :
					?>
					<img src="<?php echo esc_url( $preview_url ); ?>"
						 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
				<?php endif; ?>
			<?php else : ?>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-dark.svg' ); ?>"
					 alt="<?php esc_attr_e( 'Default dark logo for preloader', 'emptytheme' ); ?>" />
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
			<?php esc_html_e( 'Optional image between the texts. If none is set, the site logo from General Settings is used (then the dark theme logo for the light preloader). Use Max Width / Max Height below to control display size.', 'emptytheme' ); ?>
		</p>
	</div>
	<?php
}

function emptytheme_preloader_image_max_width_field_callback() {
	$width = emptytheme_sanitize_preloader_image_max_size(
		emptytheme_get_preloader_option( 'preloader_image_max_width', 0 ),
		0
	);
	?>
	<input type="number"
		   id="preloader_image_max_width"
		   name="emptytheme_preloader_options[preloader_image_max_width]"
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

function emptytheme_preloader_image_max_height_field_callback() {
	$height = emptytheme_sanitize_preloader_image_max_size(
		emptytheme_get_preloader_option( 'preloader_image_max_height', 60 ),
		60
	);
	?>
	<input type="number"
		   id="preloader_image_max_height"
		   name="emptytheme_preloader_options[preloader_image_max_height]"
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
