<?php
/**
 * Shown when a query has no posts.
 *
 * @package Business_Starter
 */

?>
<section class="no-results py-4">
	<h2 class="h4"><?php esc_html_e( 'Nothing found', 'business-starter' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'No results for that search. Try different words.', 'business-starter' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing here yet. Try a search.', 'business-starter' ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</section>
