<?php
/**
 * Product archive: all products as cards.
 *
 * @package Svartan
 */

get_header();
get_template_part( 'template-parts/page-header', null, array( 'title' => post_type_archive_title( '', false ) ) );
?>
<section class="block">
	<div class="wrap">
		<div class="grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card', 'produkt' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	</div>
</section>
<?php
get_footer();
