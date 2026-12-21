<?php
/**
 * Front page.
 *
 * With a static front page (Settings > Reading), it shows the hero, the page's
 * own content, services, testimonials and the call to action. Each section can
 * be switched off in the Customizer. With "latest posts" it shows the blog.
 *
 * @package Business_Starter
 */

get_header();

if ( 'page' !== get_option( 'show_on_front' ) ) {
	get_template_part( 'template-parts/front/hero' );
	get_template_part( 'template-parts/loop' );
	get_footer();
	return;
}

get_template_part( 'template-parts/front/hero' );

while ( have_posts() ) :
	the_post();
	if ( '' !== trim( get_the_content() ) ) :
		?>
		<section class="section front-content">
			<div class="container">
				<div class="entry-content mx-auto">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;

if ( bizst_mod( 'show_services' ) ) {
	get_template_part( 'template-parts/front/services' );
}
if ( bizst_mod( 'show_testimonials' ) ) {
	get_template_part( 'template-parts/front/testimonials' );
}
if ( bizst_mod( 'show_cta' ) ) {
	get_template_part( 'template-parts/front/cta' );
}

get_footer();
