<?php
/**
 * Maintenance Mode Template
 *
 * @package emptytheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$maintenance_logo_id = absint( emptytheme_get_option( 'maintenance_logo_id', 0 ) );
if ( $maintenance_logo_id && function_exists( 'emptytheme_get_attachment_id_translated' ) ) {
	$maintenance_logo_id = absint( emptytheme_get_attachment_id_translated( $maintenance_logo_id ) );
}

$max_width  = 0;
$max_height = 60;
if ( function_exists( 'emptytheme_sanitize_preloader_image_max_size' ) ) {
	$max_width  = emptytheme_sanitize_preloader_image_max_size(
		emptytheme_get_option( 'maintenance_logo_max_width', 0 ),
		0
	);
	$max_height = emptytheme_sanitize_preloader_image_max_size(
		emptytheme_get_option( 'maintenance_logo_max_height', 60 ),
		60
	);
}

$logo_style_vars = sprintf(
	'--maintenance-logo-max-width:%s;--maintenance-logo-max-height:%s;',
	$max_width > 0 ? ( (int) $max_width ) . 'px' : 'none',
	$max_height > 0 ? ( (int) $max_height ) . 'px' : 'none'
);

$maintenance_contact = (string) emptytheme_get_option( 'maintenance_contact', '' );
$has_custom_contact  = '' !== trim( wp_strip_all_tags( $maintenance_contact ) );

$phone       = emptytheme_get_option( 'phone' );
$email       = emptytheme_get_option( 'email' );
$has_contact = $has_custom_contact || ! empty( $phone ) || ! empty( $email );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php esc_html_e( 'Site Under Construction', 'emptytheme' ); ?> - <?php bloginfo( 'name' ); ?></title>
	<?php wp_head(); ?>
</head>
<body class="maintenance">
	<main class="maintenance-inner" role="main">
		<?php
		$logo_classes = 'maintenance-logo';
		if ( ! $maintenance_logo_id ) {
			$logo_classes .= ' maintenance-logo--forced-light';
		}
		?>
		<div class="<?php echo esc_attr( $logo_classes ); ?>" style="<?php echo esc_attr( $logo_style_vars ); ?>">
			<?php if ( $maintenance_logo_id ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-logo" aria-label="<?php esc_attr_e( 'Go to homepage', 'emptytheme' ); ?>">
					<?php
					$thumb_h = $max_height > 0 ? (int) $max_height : 60;
					echo function_exists( 'liteimage' ) ? liteimage(
						$maintenance_logo_id,
						array(
							'thumb' => array( 0, $thumb_h ),
							'args'  => array(
								'alt'           => get_bloginfo( 'name' ),
								'fetchpriority' => 'high',
								'loading'       => 'eager',
								'class'         => 'header-logo-image',
							),
						)
					) : get_image(
						$maintenance_logo_id,
						array( 0, $thumb_h ),
						array(
							'alt'           => get_bloginfo( 'name' ),
							'fetchpriority' => 'high',
							'loading'       => 'eager',
							'class'         => 'header-logo-image',
						)
					);
					?>
				</a>
			<?php else : ?>
				<?php show_logo(); ?>
			<?php endif; ?>
		</div>

		<span class="maintenance-accent" aria-hidden="true"></span>

		<h1 class="maintenance-title">
			<?php esc_html_e( 'Site Under Construction', 'emptytheme' ); ?>
		</h1>

		<p class="maintenance-message">
			<?php esc_html_e( 'We\'re working hard to bring you something amazing! Our site is currently undergoing maintenance and improvements.', 'emptytheme' ); ?>
		</p>

		<?php if ( $has_contact ) : ?>
			<div class="maintenance-contact">
				<?php if ( $has_custom_contact ) : ?>
					<?php echo wp_kses_post( wpautop( $maintenance_contact ) ); ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Need to get in touch?', 'emptytheme' ); ?></p>
					<p>
						<?php if ( ! empty( $phone ) ) : ?>
							<a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', (string) $phone ) ); ?>">
								<?php echo esc_html( $phone ); ?>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $phone ) && ! empty( $email ) ) : ?>
							<span class="maintenance-contact-sep" aria-hidden="true">|</span>
						<?php endif; ?>

						<?php if ( ! empty( $email ) ) : ?>
							<a href="<?php echo esc_url( 'mailto:' . sanitize_email( (string) $email ) ); ?>">
								<?php echo esc_html( $email ); ?>
							</a>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</main>
	<?php wp_footer(); ?>
</body>
</html>
