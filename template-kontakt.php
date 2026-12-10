<?php
/**
 * Template Name: Kontaktsida (formulär och kontaktuppgifter)
 * Template Post Type: page
 *
 * Page text (put the contact form shortcode here) next to contact details.
 *
 * @package Svartan
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-header', null, array( 'title' => get_the_title() ) );
	?>
	<section class="block">
		<div class="wrap tva">
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<section>
				<h2><?php esc_html_e( 'Hitta hit', 'svartan' ); ?></h2>
				<address>
					<p><?php echo nl2br( esc_html( svartan_get( 'adress' ) ) ); ?></p>
					<p>
						<?php esc_html_e( 'Tel:', 'svartan' ); ?> <?php echo esc_html( svartan_get( 'telefon' ) ); ?><br>
						<?php echo esc_html( svartan_get( 'epost' ) ); ?>
					</p>
				</address>
			</section>
		</div>
	</section>
	<?php
endwhile;

get_footer();
