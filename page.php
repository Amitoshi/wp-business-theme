<?php
/**
 * Single page.
 *
 * @package Business_Starter
 */

get_header();

while ( have_posts() ) :
	the_post();
	bizst_page_header( get_the_title() );
	?>
	<div class="container py-5">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content mx-auto' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-4 mb-4' ) ); ?>
			<?php endif; ?>
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<nav class="page-links mt-4">' . esc_html__( 'Pages:', 'business-starter' ),
					'after'  => '</nav>',
				)
			);
			?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="entry-content mx-auto">';
			comments_template();
			echo '</div>';
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
