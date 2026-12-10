<?php
/**
 * Site header: logo and main menu.
 *
 * @package Svartan
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#innehall"><?php esc_html_e( 'Hoppa till innehållet', 'svartan' ); ?></a>
<header class="site-header">
	<div class="wrap">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo.svg' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="240" height="60">
			</a>
		<?php endif; ?>
		<button class="menyknapp" type="button" aria-expanded="false" aria-controls="huvudmeny"><?php esc_html_e( 'Meny', 'svartan' ); ?></button>
		<?php
		wp_nav_menu(
			array(
				'theme_location'       => 'primary',
				'container'            => 'nav',
				'container_id'         => 'huvudmeny',
				'container_aria_label' => __( 'Huvudmeny', 'svartan' ),
				'fallback_cb'          => false,
			)
		);
		?>
	</div>
</header>
<main id="innehall">
