<?php
/**
 * Category, tag, author and date archives.
 *
 * @package Business_Starter
 */

get_header();

bizst_page_header( get_the_archive_title() );

if ( get_the_archive_description() ) {
	echo '<div class="container pt-4"><div class="archive-description text-body-secondary">' . wp_kses_post( get_the_archive_description() ) . '</div></div>';
}

get_template_part( 'template-parts/loop' );

get_footer();
