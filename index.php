<?php
/**
 * Fallback template, also used for search results.
 *
 * @package Svartan
 */

get_header();
get_template_part( 'template-parts/page-header', null, array( 'title' => is_search() ? __( 'Sökresultat', 'svartan' ) : get_bloginfo( 'name' ) ) );
?>
<section class="block">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Inget hittades. Prova en annan sökning.', 'svartan' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
