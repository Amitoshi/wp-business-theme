<?php
/**
 * Search results.
 *
 * @package Business_Starter
 */

get_header();

/* translators: %s: search term. */
bizst_page_header( sprintf( esc_html__( 'Search results for "%s"', 'business-starter' ), esc_html( get_search_query() ) ) );

echo '<div class="container pt-4">';
get_search_form();
echo '</div>';

get_template_part( 'template-parts/loop' );

get_footer();
