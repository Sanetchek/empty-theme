<?php
/**
 * The front page template
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package emptytheme
 */

get_header();
?>

<div class="container">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();

			if ( is_home() ) {
				get_template_part( 'template-parts/posts/more', get_post_type() );
			} else {
				get_template_part( 'template-parts/content', 'page' );
			}
		}

		if ( is_home() ) {
			the_posts_navigation();
		}
	} else {
		get_template_part( 'template-parts/content', 'none' );
	}
	?>
</div>

<?php
get_sidebar();
get_footer();
