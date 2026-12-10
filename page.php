<?php
/**
 * Default page template (used when no template is chosen).
 *
 * @package Svartan
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) );
	?>
	<section class="block">
		<div class="wrap entry-content smal">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
