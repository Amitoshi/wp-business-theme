<?php
/**
 * Styles and scripts.
 *
 * Bootstrap is bundled (no CDN), scripts are deferred, and the comment-reply
 * script only loads where it is needed.
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue front-end assets.
 */
function bizst_enqueue_assets() {
	wp_enqueue_style( 'bizst-bootstrap', BIZST_URI . '/assets/vendor/bootstrap/bootstrap.min.css', array(), '5.3.9' );
	wp_enqueue_style( 'bizst-theme', BIZST_URI . '/assets/css/theme.css', array( 'bizst-bootstrap' ), BIZST_VERSION );
	wp_add_inline_style( 'bizst-theme', bizst_customizer_css() );

	wp_enqueue_script(
		'bizst-bootstrap',
		BIZST_URI . '/assets/vendor/bootstrap/bootstrap.bundle.min.js',
		array(),
		'5.3.9',
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_enqueue_script(
		'bizst-theme',
		BIZST_URI . '/assets/js/theme.js',
		array(),
		BIZST_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bizst_enqueue_assets' );

/**
 * Turn a hex colour into "r, g, b" for Bootstrap's *-rgb variables.
 *
 * @param string $hex Colour like #0b5ed7.
 * @return string
 */
function bizst_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '11, 94, 215';
	}
	return implode( ', ', array_map( 'hexdec', str_split( $hex, 2 ) ) );
}

/**
 * CSS variables from the Customizer colours.
 *
 * @return string
 */
function bizst_customizer_css() {
	$primary = sanitize_hex_color( bizst_mod( 'primary_color' ) );
	$accent  = sanitize_hex_color( bizst_mod( 'accent_color' ) );
	$dark    = sanitize_hex_color( bizst_mod( 'dark_color' ) );

	return sprintf(
		':root{--bizst-primary:%1$s;--bs-primary:%1$s;--bs-primary-rgb:%2$s;--bs-link-color:%1$s;--bs-link-color-rgb:%2$s;--bizst-accent:%3$s;--bizst-dark:%4$s;}',
		$primary,
		bizst_hex_to_rgb( $primary ),
		$accent,
		$dark
	);
}
