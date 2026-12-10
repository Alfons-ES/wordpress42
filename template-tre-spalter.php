<?php
/**
 * Template Name: Sida med tre spalter
 * Template Post Type: page
 *
 * The page text flows automatically into three columns.
 *
 * @package Svartan
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) );
	?>
	<section class="block">
		<div class="wrap entry-content spalter-3">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
