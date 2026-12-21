<?php
/**
 * WooCommerce pages (shop, product, product categories).
 * Cart, checkout and account use page.php, because they are normal pages.
 *
 * @package Business_Starter
 */

get_header();
?>
<div class="container py-5 bizst-shop">
	<?php
	woocommerce_breadcrumb();
	woocommerce_content();
	?>
</div>
<?php
get_footer();
