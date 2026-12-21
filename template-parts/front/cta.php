<?php
/**
 * Front page call to action band.
 *
 * @package Business_Starter
 */

$bizst_label = bizst_mod( 'cta_button_label' );
?>
<section class="cta-band" id="contact">
	<div class="container py-5 text-center">
		<h2 class="h1 mb-3"><?php echo esc_html( bizst_mod( 'cta_title' ) ); ?></h2>
		<p class="lead mb-4 mx-auto"><?php echo esc_html( bizst_mod( 'cta_text' ) ); ?></p>
		<?php if ( $bizst_label ) : ?>
			<a class="btn btn-light btn-lg" href="<?php echo esc_url( bizst_mod( 'cta_button_url' ) ); ?>"><?php echo esc_html( $bizst_label ); ?></a>
		<?php endif; ?>
	</div>
</section>
