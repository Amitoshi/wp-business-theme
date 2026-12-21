<?php
/**
 * Front page services: three pages chosen in the Customizer.
 * Each card shows the page's featured image, title, excerpt and a link.
 *
 * @package Business_Starter
 */

$bizst_service_ids = array_filter(
	array(
		(int) bizst_mod( 'service_page_1' ),
		(int) bizst_mod( 'service_page_2' ),
		(int) bizst_mod( 'service_page_3' ),
	)
);

if ( ! $bizst_service_ids ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		echo '<section class="section" id="services"><div class="container"><p class="alert alert-info mb-0">';
		esc_html_e( 'Choose three service pages in Appearance > Customize > Business Starter > Front page: services.', 'business-starter' );
		echo '</p></div></section>';
	}
	return;
}
?>
<section class="section bg-light-subtle" id="services">
	<div class="container">
		<h2 class="section-title text-center mb-5"><?php echo esc_html( bizst_mod( 'services_title' ) ); ?></h2>
		<div class="row g-4">
			<?php foreach ( $bizst_service_ids as $bizst_service_id ) : ?>
				<?php
				$bizst_service = get_post( $bizst_service_id );
				if ( ! $bizst_service || 'publish' !== $bizst_service->post_status ) {
					continue;
				}
				?>
				<div class="col-md-4">
					<article class="card h-100 service-card">
						<?php if ( has_post_thumbnail( $bizst_service ) ) : ?>
							<div class="ratio ratio-16x9">
								<?php echo get_the_post_thumbnail( $bizst_service, 'bizst-card', array( 'class' => 'card-img-top object-fit-cover' ) ); ?>
							</div>
						<?php endif; ?>
						<div class="card-body">
							<h3 class="h5 card-title"><?php echo esc_html( get_the_title( $bizst_service ) ); ?></h3>
							<p class="card-text text-body-secondary"><?php echo esc_html( wp_trim_words( get_the_excerpt( $bizst_service ), 22 ) ); ?></p>
							<a class="stretched-link fw-semibold" href="<?php echo esc_url( get_permalink( $bizst_service ) ); ?>">
								<?php esc_html_e( 'Learn more', 'business-starter' ); ?><span class="visually-hidden">: <?php echo esc_html( get_the_title( $bizst_service ) ); ?></span> &rarr;
							</a>
						</div>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
