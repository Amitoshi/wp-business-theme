<?php
/**
 * Theme supports, menus, image sizes and widget areas.
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function bizst_setup() {
	load_theme_textdomain( 'business-starter', BIZST_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'business-starter' ),
			'footer'  => __( 'Footer menu', 'business-starter' ),
		)
	);

	// Cards in the blog grid and related posts.
	add_image_size( 'bizst-card', 640, 400, true );
}
add_action( 'after_setup_theme', 'bizst_setup' );

/**
 * Content width for embeds and images.
 */
function bizst_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'bizst_content_width', 760 );
}
add_action( 'after_setup_theme', 'bizst_content_width', 0 );

/**
 * Blog sidebar and three footer columns.
 */
function bizst_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s mb-4">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title h6 text-uppercase">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$shared,
			array(
				'name'        => __( 'Blog sidebar', 'business-starter' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Shown next to posts and archives.', 'business-starter' ),
			)
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array_merge(
				$shared,
				array(
					/* translators: %d: footer column number. */
					'name' => sprintf( __( 'Footer column %d', 'business-starter' ), $i ),
					'id'   => 'footer-' . $i,
				)
			)
		);
	}
}
add_action( 'widgets_init', 'bizst_widgets_init' );

/**
 * Add a class when there is no sidebar, so the content can use the full width.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function bizst_body_classes( $classes ) {
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'bizst_body_classes' );

/**
 * Shorter excerpts for the card layout.
 *
 * @return int
 */
function bizst_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'bizst_excerpt_length' );

/**
 * Replace the default "[...]" with a plain ellipsis.
 *
 * @return string
 */
function bizst_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'bizst_excerpt_more' );
