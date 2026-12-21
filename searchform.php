<?php
/**
 * Search form (Bootstrap input group).
 *
 * @package Business_Starter
 */

$bizst_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $bizst_id ); ?>"><?php esc_html_e( 'Search for:', 'business-starter' ); ?></label>
	<div class="input-group">
		<input type="search" id="<?php echo esc_attr( $bizst_id ); ?>" class="form-control" placeholder="<?php esc_attr_e( 'Search&hellip;', 'business-starter' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s">
		<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search', 'business-starter' ); ?></button>
	</div>
</form>
