<?php
/**
 * Start page: hero text from the Customizer, latest products and news.
 *
 * @package Svartan
 */

get_header();

$produkter = new WP_Query(
	array(
		'post_type'      => 'produkt',
		'posts_per_page' => 3,
	)
);
$nyheter   = new WP_Query(
	array(
		'post_type'      => 'post',
		'posts_per_page' => 2,
	)
);
?>
<section class="hero">
	<div class="wrap">
		<div>
			<h1><?php echo esc_html( svartan_get( 'hero_titel' ) ); ?></h1>
			<p><?php echo esc_html( svartan_get( 'hero_text' ) ); ?></p>
			<a class="knapp" href="<?php echo esc_url( get_post_type_archive_link( 'produkt' ) ); ?>"><?php echo esc_html( svartan_get( 'hero_knapp' ) ); ?></a>
		</div>
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.svg' ) ); ?>" alt="" width="600" height="400">
	</div>
</section>

<?php while ( have_posts() ) : ?>
	<?php the_post(); ?>
	<?php if ( '' !== trim( get_the_content() ) ) : ?>
		<section class="block">
			<div class="wrap entry-content"><?php the_content(); ?></div>
		</section>
	<?php endif; ?>
<?php endwhile; ?>

<?php if ( $produkter->have_posts() ) : ?>
	<section class="block ljus">
		<div class="wrap">
			<h2><?php esc_html_e( 'Våra kajaker', 'svartan' ); ?></h2>
			<div class="grid">
				<?php
				while ( $produkter->have_posts() ) :
					$produkter->the_post();
					get_template_part( 'template-parts/card', 'produkt' );
				endwhile;
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $nyheter->have_posts() ) : ?>
	<section class="block">
		<div class="wrap">
			<h2><?php esc_html_e( 'Senaste nytt', 'svartan' ); ?></h2>
			<div class="grid">
				<?php
				while ( $nyheter->have_posts() ) :
					$nyheter->the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php
wp_reset_postdata();
get_footer();
