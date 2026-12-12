<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package emptytheme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		<div class="entry-meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail">
			<?php
			if ( function_exists( 'liteimage' ) ) {
				echo liteimage(
					get_post_thumbnail_id(),
					array(
						'thumb' => 'large',
						'args'  => array( 'class' => 'attachment-post-thumbnail' ),
					)
				);
			} else {
				the_post_thumbnail( 'large' );
			}
			?>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php get_template_part( 'template-parts/posts/content' ); ?>
	</div>
</article><!-- #post-<?php the_ID(); ?> -->
