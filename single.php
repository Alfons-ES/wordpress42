<?php
/**
 * A single news post or product, shown in full.
 *
 * @package Svartan
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pris = get_post_meta( get_the_ID(), '_svartan_pris', true );
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) );
	?>
	<section class="block">
		<div class="wrap layout-sidebar">
			<article <?php post_class( 'entry-content' ); ?>>
				<?php if ( 'post' === get_post_type() ) : ?>
					<p class="datum"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
				<?php endif; ?>
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large' ); ?>
				<?php endif; ?>
				<?php if ( $pris ) : ?>
					<p class="pris"><?php echo esc_html( $pris ); ?></p>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php the_post_navigation(); ?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</section>
	<?php
endwhile;

get_footer();
