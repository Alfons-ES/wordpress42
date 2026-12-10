<?php
/**
 * Site footer: contact details from the Customizer and a widget area.
 *
 * @package Svartan
 */

?>
</main>
<footer class="site-footer">
	<div class="wrap">
		<section>
			<h2><?php bloginfo( 'name' ); ?></h2>
			<p><?php bloginfo( 'description' ); ?></p>
		</section>
		<section>
			<h2><?php esc_html_e( 'Besök oss', 'svartan' ); ?></h2>
			<address>
				<p><?php echo nl2br( esc_html( svartan_get( 'adress' ) ) ); ?></p>
				<p>
					<?php esc_html_e( 'Tel:', 'svartan' ); ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', svartan_get( 'telefon' ) ) ); ?>"><?php echo esc_html( svartan_get( 'telefon' ) ); ?></a><br>
					<a href="mailto:<?php echo esc_attr( antispambot( svartan_get( 'epost' ) ) ); ?>"><?php echo esc_html( svartan_get( 'epost' ) ); ?></a>
				</p>
			</address>
		</section>
		<section>
			<h2><?php esc_html_e( 'Öppettider', 'svartan' ); ?></h2>
			<p><?php echo nl2br( esc_html( svartan_get( 'oppettider' ) ) ); ?></p>
		</section>
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div class="footer-widgets">
				<?php dynamic_sidebar( 'footer-1' ); ?>
			</div>
		<?php endif; ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
