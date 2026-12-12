<?php
/**
 * Maintenance Mode Template
 *
 * @package emptytheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone = emptytheme_get_option( 'phone' );
$email = emptytheme_get_option( 'email' );
$has_contact = ! empty( $phone ) || ! empty( $email );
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
		<div class="maintenance-logo">
			<?php show_logo(); ?>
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
			</div>
		<?php endif; ?>
	</main>
	<?php wp_footer(); ?>
</body>
</html>
