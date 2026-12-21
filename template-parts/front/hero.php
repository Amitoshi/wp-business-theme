<?php
/**
 * Front page hero.
 *
 * @package Business_Starter
 */

$bizst_image = bizst_mod( 'hero_image' );
$bizst_label = bizst_mod( 'hero_button_label' );
?>
<section class="hero">
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="<?php echo esc_attr( $bizst_image ? 'col-lg-6' : 'col-lg-8' ); ?>">
				<h1 class="display-5 fw-bold mb-3"><?php echo esc_html( bizst_mod( 'hero_title' ) ); ?></h1>
				<p class="lead mb-4"><?php echo esc_html( bizst_mod( 'hero_text' ) ); ?></p>
				<?php if ( $bizst_label ) : ?>
					<a class="btn btn-primary btn-lg" href="<?php echo esc_url( bizst_mod( 'hero_button_url' ) ); ?>"><?php echo esc_html( $bizst_label ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( $bizst_image ) : ?>
				<div class="col-lg-6">
					<?php
					$bizst_image_id = attachment_url_to_postid( $bizst_image );
					if ( $bizst_image_id ) {
						echo wp_get_attachment_image( $bizst_image_id, 'large', false, array( 'class' => 'img-fluid rounded-4 shadow', 'fetchpriority' => 'high' ) );
					} else {
						echo '<img class="img-fluid rounded-4 shadow" src="' . esc_url( $bizst_image ) . '" alt="" fetchpriority="high">';
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
