<?php
/**
 * Single post: header band, featured image, content, tags, author box,
 * previous/next links, related posts and comments.
 *
 * @package Business_Starter
 */

get_header();

while ( have_posts() ) :
	the_post();
	bizst_page_header( get_the_title() );
	$bizst_has_sidebar = is_active_sidebar( 'sidebar-1' );
	?>
	<div class="container py-5">
		<div class="row g-5">
			<div class="<?php echo esc_attr( $bizst_has_sidebar ? 'col-lg-8' : 'col-lg-10 mx-auto' ); ?>">
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<div class="entry-meta small text-body-secondary mb-3">
						<?php bizst_posted_on(); ?>
						<?php if ( has_category() ) : ?>
							&middot; <?php bizst_post_categories(); ?>
						<?php endif; ?>
					</div>

					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-4 mb-4' ) ); ?>
					<?php endif; ?>

					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages(
							array(
								'before' => '<nav class="page-links mt-4">' . esc_html__( 'Pages:', 'business-starter' ),
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php
					$bizst_tags = get_the_tag_list( '', '' );
					if ( $bizst_tags ) :
						?>
						<div class="tag-links mt-4"><?php echo wp_kses_post( $bizst_tags ); ?></div>
					<?php endif; ?>

					<?php if ( get_the_author_meta( 'ID' ) ) : ?>
					<div class="author-box d-flex gap-3 align-items-center p-4 mt-5 rounded-4">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', array( 'class' => 'rounded-circle' ) ); ?>
						<div>
							<p class="fw-semibold mb-1"><?php the_author(); ?></p>
							<?php if ( get_the_author_meta( 'description' ) ) : ?>
								<p class="small text-body-secondary mb-0"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>
				</article>

				<?php
				the_post_navigation(
					array(
						'class'     => 'post-navigation',
						'prev_text' => '<span class="small text-body-secondary d-block">' . esc_html__( 'Previous', 'business-starter' ) . '</span>%title',
						'next_text' => '<span class="small text-body-secondary d-block">' . esc_html__( 'Next', 'business-starter' ) . '</span>%title',
					)
				);

				bizst_related_posts();

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>

			<?php if ( $bizst_has_sidebar ) : ?>
				<div class="col-lg-4"><?php get_sidebar(); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
