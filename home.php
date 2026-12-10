<?php
/**
 * The news page (posts page): list of news cards with excerpts.
 *
 * @package Svartan
 */

get_header();
get_template_part( 'template-parts/page-header', null, array( 'title' => single_post_title( '', false ) ) );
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
			<p><?php esc_html_e( 'Det finns inga nyheter ännu.', 'svartan' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
