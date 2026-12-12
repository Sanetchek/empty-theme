<?php
/**
 * The template for displaying the footer
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package emptytheme
 */
?>
</main><!-- #main_content -->

<footer id="colophon" class="site-footer">
	<div class="site-info">
		<a href="<?php echo esc_url( __( 'https://wordpress.org/', 'emptytheme' ) ); ?>">
			<?php
			/* translators: %s: CMS name */
			printf( esc_html__( 'Proudly powered by %s', 'emptytheme' ), 'WordPress' );
			?>
		</a>
		<span class="sep"> | </span>
		<?php
		/* translators: 1: Theme name, 2: Theme author */
		printf(
			esc_html__( 'Theme: %1$s by %2$s.', 'emptytheme' ),
			'emptytheme',
			esc_html( get_bloginfo( 'name' ) )
		);
		?>
	</div>
</footer><!-- #colophon -->

<?php wp_footer(); ?>

</body>
</html>
