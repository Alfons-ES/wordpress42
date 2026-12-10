<?php
/**
 * News card: featured image, date, title, excerpt and "Läs mer" link.
 *
 * @package Svartan
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kort' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'svartan-kort' ); ?>
		</a>
	<?php endif; ?>
	<div class="innehall">
		<p class="datum"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php the_excerpt(); ?>
		<a class="lasmer" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Läs mer', 'svartan' ); ?>
			<span class="screen-reader-text"><?php echo esc_html( get_the_title() ); ?></span>
		</a>
	</div>
</article>
