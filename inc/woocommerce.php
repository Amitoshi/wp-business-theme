<?php
/**
 * WooCommerce support: grid settings, Bootstrap buttons and a
 * header cart count that updates by AJAX.
 *
 * Only loaded when WooCommerce is active (see functions.php).
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare support and gallery features.
 */
function bizst_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 400,
			'single_image_width'    => 640,
			'product_grid'          => array(
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'bizst_woocommerce_setup' );

/**
 * Small stylesheet for shop pages only.
 */
function bizst_woocommerce_assets() {
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		wp_enqueue_style( 'bizst-woocommerce', BIZST_URI . '/assets/css/woocommerce.css', array( 'bizst-theme' ), BIZST_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'bizst_woocommerce_assets' );

// The theme's woocommerce.php adds its own container, so WooCommerce's sidebar is not needed.
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Bootstrap breadcrumb markup for WooCommerce's breadcrumb.
 *
 * @return array
 */
function bizst_woocommerce_breadcrumb_defaults() {
	return array(
		'delimiter'   => '',
		'wrap_before' => '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'business-starter' ) . '"><ol class="breadcrumb small">',
		'wrap_after'  => '</ol></nav>',
		'before'      => '<li class="breadcrumb-item">',
		'after'       => '</li>',
		'home'        => _x( 'Home', 'breadcrumb', 'business-starter' ),
	);
}
add_filter( 'woocommerce_breadcrumb_defaults', 'bizst_woocommerce_breadcrumb_defaults' );

/**
 * Products per row on archives.
 *
 * @return int
 */
function bizst_loop_columns() {
	return 3;
}
add_filter( 'loop_shop_columns', 'bizst_loop_columns' );

/**
 * Products per page.
 *
 * @return int
 */
function bizst_products_per_page() {
	return 9;
}
add_filter( 'loop_shop_per_page', 'bizst_products_per_page' );

/**
 * Three related products in one row.
 *
 * @param array $args Related products args.
 * @return array
 */
function bizst_related_products_args( $args ) {
	$args['posts_per_page'] = 3;
	$args['columns']        = 3;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'bizst_related_products_args' );

/**
 * Bootstrap classes on "Add to cart" buttons in the loop.
 *
 * @param array $args Button args.
 * @return array
 */
function bizst_loop_add_to_cart_args( $args ) {
	$args['class'] = trim( ( isset( $args['class'] ) ? $args['class'] : '' ) . ' btn btn-primary btn-sm' );
	return $args;
}
add_filter( 'woocommerce_loop_add_to_cart_args', 'bizst_loop_add_to_cart_args' );

/**
 * Header cart link with item count.
 */
function bizst_header_cart() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	?>
	<a class="header-cart btn btn-outline-dark btn-sm position-relative" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
		<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM5.2 4H2V2h4.6l.9 2H21l-3.4 8.4a2 2 0 0 1-1.9 1.3H8.1l-.9 1.6V16H19v2H7a2 2 0 0 1-1.7-3l1.4-2.5L3.6 4H5.2z"/></svg>
		<span class="visually-hidden"><?php esc_html_e( 'Cart', 'business-starter' ); ?></span>
		<span class="bizst-cart-count badge rounded-pill bg-primary"><?php echo esc_html( $count ); ?></span>
	</a>
	<?php
}

/**
 * Update the header count after an AJAX add to cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function bizst_cart_fragment( $fragments ) {
	$count                                = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['span.bizst-cart-count'] = '<span class="bizst-cart-count badge rounded-pill bg-primary">' . esc_html( $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'bizst_cart_fragment' );
