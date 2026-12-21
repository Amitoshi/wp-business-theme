<?php
/**
 * Front page testimonials from the Customizer (up to three).
 *
 * @package Business_Starter
 */

$bizst_items = array();
for ( $bizst_i = 1; $bizst_i <= 3; $bizst_i++ ) {
	$bizst_quote = bizst_mod( 'testimonial_' . $bizst_i . '_quote' );
	if ( $bizst_quote ) {
		$bizst_items[] = array(
			'quote' => $bizst_quote,
			'name'  => bizst_mod( 'testimonial_' . $bizst_i . '_name' ),
		);
	}
}

if ( ! $bizst_items ) {
	return;
}
?>
<section class="section" id="testimonials">
	<div class="container">
		<h2 class="section-title text-center mb-5"><?php echo esc_html( bizst_mod( 'testimonials_title' ) ); ?></h2>
		<div class="row g-4 justify-content-center">
			<?php foreach ( $bizst_items as $bizst_item ) : ?>
				<div class="col-md-6 col-lg-4">
					<figure class="testimonial card h-100 mb-0">
						<blockquote class="card-body mb-0">
							<p class="mb-0"><?php echo esc_html( $bizst_item['quote'] ); ?></p>
						</blockquote>
						<?php if ( $bizst_item['name'] ) : ?>
							<figcaption class="card-footer bg-transparent border-0 pt-0 fw-semibold"><?php echo esc_html( $bizst_item['name'] ); ?></figcaption>
						<?php endif; ?>
					</figure>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
