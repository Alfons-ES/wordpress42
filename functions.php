<?php
/**
 * Theme functions and definitions.
 *
 * @package Svartan
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SVARTAN_VERSION', '1.0.0' );

/**
 * Sets up theme defaults and registers support for WordPress features.
 */
function svartan_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus( array( 'primary' => __( 'Huvudmeny', 'svartan' ) ) );
	add_image_size( 'svartan-kort', 600, 400, true );
}
add_action( 'after_setup_theme', 'svartan_setup' );

/**
 * Enqueues styles and scripts.
 */
function svartan_scripts() {
	wp_enqueue_style( 'svartan-style', get_stylesheet_uri(), array(), SVARTAN_VERSION );
	wp_enqueue_script( 'svartan-meny', get_theme_file_uri( 'assets/js/meny.js' ), array(), SVARTAN_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'svartan_scripts' );

/**
 * Registers widget areas.
 */
function svartan_widgets_init() {
	$args = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$args,
			array(
				'name'        => __( 'Sidebar', 'svartan' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Visas på sidor med mallen "Sida med sidebar" och i nyhetsinlägg.', 'svartan' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$args,
			array(
				'name'        => __( 'Sidfot', 'svartan' ),
				'id'          => 'footer-1',
				'description' => __( 'Visas längst ner på alla sidor.', 'svartan' ),
			)
		)
	);
}
add_action( 'widgets_init', 'svartan_widgets_init' );

/**
 * Adds a fallback favicon when no site icon is set in the Customizer.
 */
function svartan_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
	}
}
add_action( 'wp_head', 'svartan_favicon' );

/**
 * Sets the excerpt length in words.
 *
 * @return int Number of words.
 */
function svartan_excerpt_length() {
	return 25;
}
add_filter( 'excerpt_length', 'svartan_excerpt_length' );

/**
 * Sets the text shown at the end of an excerpt.
 *
 * @return string Excerpt ending.
 */
function svartan_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'svartan_excerpt_more' );

/**
 * Registers the custom post types "Produkter" and "Medarbetare".
 */
function svartan_register_post_types() {
	register_post_type(
		'produkt',
		array(
			'labels'       => array(
				'name'          => __( 'Produkter', 'svartan' ),
				'singular_name' => __( 'Produkt', 'svartan' ),
				'add_new_item'  => __( 'Lägg till ny produkt', 'svartan' ),
				'edit_item'     => __( 'Redigera produkt', 'svartan' ),
			),
			'public'       => true,
			'has_archive'  => 'produkter',
			'rewrite'      => array( 'slug' => 'produkter' ),
			'menu_icon'    => 'dashicons-cart',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		)
	);

	register_post_type(
		'medarbetare',
		array(
			'labels'       => array(
				'name'          => __( 'Medarbetare', 'svartan' ),
				'singular_name' => __( 'Medarbetare', 'svartan' ),
				'add_new_item'  => __( 'Lägg till ny medarbetare', 'svartan' ),
				'edit_item'     => __( 'Redigera medarbetare', 'svartan' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-groups',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'svartan_register_post_types' );

/**
 * Flushes permalinks when the theme is activated so product URLs work.
 */
function svartan_flush_rewrites() {
	svartan_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'svartan_flush_rewrites' );

/**
 * Returns the extra meta field used by each custom post type.
 *
 * @return array Post type => field settings.
 */
function svartan_meta_fields() {
	return array(
		'produkt'     => array(
			'key'   => '_svartan_pris',
			'label' => __( 'Pris (till exempel 8 995 kr)', 'svartan' ),
		),
		'medarbetare' => array(
			'key'   => '_svartan_titel',
			'label' => __( 'Titel eller roll', 'svartan' ),
		),
	);
}

/**
 * Adds the extra information meta box to products and staff.
 */
function svartan_add_meta_boxes() {
	foreach ( array_keys( svartan_meta_fields() ) as $post_type ) {
		add_meta_box( 'svartan_extra', __( 'Extra information', 'svartan' ), 'svartan_render_meta_box', $post_type, 'side' );
	}
}
add_action( 'add_meta_boxes', 'svartan_add_meta_boxes' );

/**
 * Prints the meta box field.
 *
 * @param WP_Post $post The post being edited.
 */
function svartan_render_meta_box( $post ) {
	$fields = svartan_meta_fields();
	$field  = $fields[ $post->post_type ];
	$value  = get_post_meta( $post->ID, $field['key'], true );

	wp_nonce_field( 'svartan_save_meta', 'svartan_meta_nonce' );
	echo '<p><label for="svartan_meta_value">' . esc_html( $field['label'] ) . '</label></p>';
	echo '<input type="text" class="widefat" id="svartan_meta_value" name="svartan_meta_value" value="' . esc_attr( $value ) . '">';
}

/**
 * Saves the meta box field.
 *
 * @param int $post_id The post ID.
 */
function svartan_save_meta( $post_id ) {
	if ( ! isset( $_POST['svartan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['svartan_meta_nonce'] ) ), 'svartan_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields    = svartan_meta_fields();
	$post_type = get_post_type( $post_id );

	if ( isset( $fields[ $post_type ], $_POST['svartan_meta_value'] ) ) {
		update_post_meta( $post_id, $fields[ $post_type ]['key'], sanitize_text_field( wp_unslash( $_POST['svartan_meta_value'] ) ) );
	}
}
add_action( 'save_post', 'svartan_save_meta' );

/**
 * Returns default texts for the Customizer fields.
 *
 * @return array Setting key => default value.
 */
function svartan_defaults() {
	return array(
		'hero_titel' => 'Hitta din kajak. Prova den på riktigt vatten.',
		'hero_text'  => 'Vi säljer kajaker och paddelutrustning för både nybörjare och vana paddlare. Hos oss får du alltid provpaddla innan du bestämmer dig.',
		'hero_knapp' => 'Se våra kajaker',
		'adress'     => "Strandvägen 12\n702 10 Örebro",
		'telefon'    => '019-12 34 56',
		'epost'      => 'info@svartanpaddling.example',
		'oppettider' => "Mån–fre 10–18\nLör 10–15\nSön stängt",
	);
}

/**
 * Gets a Customizer value, falling back to the default text.
 *
 * @param string $key Setting key from svartan_defaults().
 * @return string The saved or default value.
 */
function svartan_get( $key ) {
	$defaults = svartan_defaults();
	return get_theme_mod( 'svartan_' . $key, $defaults[ $key ] );
}

/**
 * Registers Customizer settings for start page and contact details.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function svartan_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'svartan_innehall',
		array(
			'title'    => __( 'Startsida och kontaktuppgifter', 'svartan' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'hero_titel' => array( __( 'Startsida: rubrik', 'svartan' ), 'text' ),
		'hero_text'  => array( __( 'Startsida: inledande text', 'svartan' ), 'textarea' ),
		'hero_knapp' => array( __( 'Startsida: knapptext', 'svartan' ), 'text' ),
		'adress'     => array( __( 'Adress', 'svartan' ), 'textarea' ),
		'telefon'    => array( __( 'Telefonnummer', 'svartan' ), 'text' ),
		'epost'      => array( __( 'E-postadress', 'svartan' ), 'text' ),
		'oppettider' => array( __( 'Öppettider', 'svartan' ), 'textarea' ),
	);
	$defaults = svartan_defaults();

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'svartan_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'svartan_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'svartan_innehall',
				'type'    => $field[1],
			)
		);
	}
}
add_action( 'customize_register', 'svartan_customize_register' );
