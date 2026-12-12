<?php
/**
 * Template part for displaying posts in archives
 *
 * @package emptytheme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
		the_title(
			sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ),
			'</a></h2>'
		);
		?>
		<div class="entry-meta">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>">
			<?php
			if ( function_exists( 'liteimage' ) ) {
				echo liteimage(
					get_post_thumbnail_id(),
					array(
						'thumb' => 'medium',
						'args'  => array( 'class' => 'post-thumbnail' ),
					)
				);
			} else {
				the_post_thumbnail( 'medium', array( 'class' => 'post-thumbnail' ) );
			}
			?>
		</a>
	<?php endif; ?>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>
</article>
