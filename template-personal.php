<?php
/**
 * Template Name: Personal (visar alla medarbetare)
 * Template Post Type: page
 *
 * Page text followed by all staff, sorted by the "Order" field.
 *
 * @package Svartan
 */

get_header();

$personal = new WP_Query(
	array(
		'post_type'      => 'medarbetare',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);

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
?>
<section class="block ljus">
	<div class="wrap">
		<div class="grid">
			<?php
			while ( $personal->have_posts() ) :
				$personal->the_post();
				?>
				<article class="person">
					<?php the_post_thumbnail( 'thumbnail' ); ?>
					<h2><?php the_title(); ?></h2>
					<p><strong><?php echo esc_html( get_post_meta( get_the_ID(), '_svartan_titel', true ) ); ?></strong></p>
					<?php the_content(); ?>
				</article>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php
get_footer();
