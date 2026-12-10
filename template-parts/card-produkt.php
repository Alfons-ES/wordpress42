<?php
/**
 * Product card: featured image, title, excerpt and price.
 *
 * @package Svartan
 */

$pris = get_post_meta( get_the_ID(), '_svartan_pris', true );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kort' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'svartan-kort' ); ?>
		</a>
	<?php endif; ?>
	<div class="innehall">
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php the_excerpt(); ?>
		<?php if ( $pris ) : ?>
			<p class="pris"><?php echo esc_html( $pris ); ?></p>
		<?php endif; ?>
	</div>
</article>
