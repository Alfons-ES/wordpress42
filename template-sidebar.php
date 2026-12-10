<?php
/**
 * Template Name: Sida med sidebar
 * Template Post Type: page
 *
 * Content on the left and the widget area on the right.
 *
 * @package Svartan
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) );
	?>
	<section class="block">
		<div class="wrap layout-sidebar">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
