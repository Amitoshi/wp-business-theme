<?php
/**
 * 404 page: a clear message, search and a way back.
 *
 * @package Business_Starter
 */

get_header();
?>
<section class="section text-center">
	<div class="container">
		<p class="display-1 fw-bold text-primary mb-2">404</p>
		<h1 class="h2 mb-3"><?php esc_html_e( 'This page could not be found', 'business-starter' ); ?></h1>
		<p class="text-body-secondary mb-4"><?php esc_html_e( 'It may have moved. Try a search, or go back to the home page.', 'business-starter' ); ?></p>
		<div class="mx-auto mb-4" style="max-width: 480px;"><?php get_search_form(); ?></div>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'business-starter' ); ?></a>
	</div>
</section>
<?php
get_footer();
