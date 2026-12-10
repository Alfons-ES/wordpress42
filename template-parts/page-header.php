<?php
/**
 * Page title banner. Pass 'title' (and optionally 'text') as args.
 *
 * @package Svartan
 */

?>
<section class="sida-rubrik">
	<div class="wrap">
		<h1><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( ! empty( $args['text'] ) ) : ?>
			<p><?php echo esc_html( $args['text'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
