<?php
/**
 * Main template: the blog posts page and the fallback for anything without
 * its own template.
 *
 * @package Business_Starter
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	bizst_page_header( get_the_title( (int) get_option( 'page_for_posts' ) ) );
} else {
	bizst_page_header( esc_html__( 'Latest posts', 'business-starter' ) );
}

get_template_part( 'template-parts/loop' );

get_footer();
