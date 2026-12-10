<?php
/**
 * Archives for categories, tags, authors and dates.
 *
 * @package Svartan
 */

get_header();
get_template_part( 'template-parts/page-header', null, array( 'title' => wp_strip_all_tags( get_the_archive_title() ) ) );
?>
<section class="block">
	<div class="wrap">
		<div class="grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'post' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	</div>
</section>
<?php
get_footer();
