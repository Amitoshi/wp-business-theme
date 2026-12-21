<?php
/**
 * Post grid with sidebar, used by the blog, archives and search.
 *
 * @package Business_Starter
 */

$bizst_has_sidebar = is_active_sidebar( 'sidebar-1' );
?>
<div class="container py-5">
	<div class="row g-5">
		<div class="<?php echo esc_attr( $bizst_has_sidebar ? 'col-lg-8' : 'col-12' ); ?>">
			<?php if ( have_posts() ) : ?>
				<div class="row g-4">
					<?php
					while ( have_posts() ) :
						the_post();
						echo '<div class="' . esc_attr( $bizst_has_sidebar ? 'col-md-6' : 'col-md-6 col-lg-4' ) . '">';
						get_template_part( 'template-parts/content', 'card' );
						echo '</div>';
					endwhile;
					?>
				</div>
				<?php bizst_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>

		<?php if ( $bizst_has_sidebar ) : ?>
			<div class="col-lg-4">
				<?php get_sidebar(); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
