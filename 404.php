<?php
/**
 * The 404 (page not found) template.
 *
 * @package Svartan
 */

get_header();
get_template_part( 'template-parts/page-header', null, array( 'title' => __( 'Sidan hittades inte', 'svartan' ) ) );
?>
<section class="block">
	<div class="wrap smal">
		<p><?php esc_html_e( 'Sidan finns inte kvar eller har flyttats. Prova att söka istället.', 'svartan' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>
<?php
get_footer();
