<?php
/**
 * Business Starter functions and definitions.
 *
 * Everything is split into small files under /inc so each part is easy to find.
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

define( 'BIZST_VERSION', '1.0.0' );
define( 'BIZST_DIR', get_template_directory() );
define( 'BIZST_URI', get_template_directory_uri() );

require BIZST_DIR . '/inc/setup.php';
require BIZST_DIR . '/inc/enqueue.php';
require BIZST_DIR . '/inc/customizer.php';
require BIZST_DIR . '/inc/template-tags.php';
require BIZST_DIR . '/inc/class-bizst-nav-walker.php';

if ( class_exists( 'WooCommerce' ) ) {
	require BIZST_DIR . '/inc/woocommerce.php';
}
