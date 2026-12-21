<?php
/**
 * Site footer: three widget columns (with sensible defaults), footer menu,
 * copyright and social links.
 *
 * @package Business_Starter
 */

?>
</main>

<footer class="site-footer">
	<div class="container py-5">
		<div class="row g-4">
			<div class="col-md-4">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h2 class="widget-title h6 text-uppercase"><?php bloginfo( 'name' ); ?></h2>
					<p class="mb-0"><?php bloginfo( 'description' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="col-md-4">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<h2 class="widget-title h6 text-uppercase"><?php esc_html_e( 'Contact', 'business-starter' ); ?></h2>
					<ul class="list-unstyled mb-0">
						<?php if ( bizst_mod( 'phone' ) ) : ?>
							<li><?php echo esc_html( bizst_mod( 'phone' ) ); ?></li>
						<?php endif; ?>
						<?php if ( bizst_mod( 'email' ) ) : ?>
							<li><?php echo esc_html( antispambot( bizst_mod( 'email' ) ) ); ?></li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="col-md-4">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php elseif ( has_nav_menu( 'footer' ) ) : ?>
					<h2 class="widget-title h6 text-uppercase"><?php esc_html_e( 'Links', 'business-starter' ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'list-unstyled mb-0 footer-menu',
							'depth'          => 1,
						)
					);
					?>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 small">
			<p class="mb-0">
				<?php
				$bizst_footer_text = bizst_mod( 'footer_text' );
				if ( $bizst_footer_text ) {
					echo wp_kses_post( $bizst_footer_text );
				} else {
					/* translators: 1: year, 2: site name. */
					printf( esc_html__( '© %1$s %2$s', 'business-starter' ), esc_html( gmdate( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				}
				?>
			</p>
			<?php bizst_social_links(); ?>
		</div>
	</div>
</footer>

<button type="button" class="back-to-top btn btn-primary" aria-label="<?php esc_attr_e( 'Back to top', 'business-starter' ); ?>" hidden>&uarr;</button>

<?php wp_footer(); ?>
</body>
</html>
