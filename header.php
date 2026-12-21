<?php
/**
 * Site header: optional top bar, Bootstrap navbar with logo, menu, button and cart.
 *
 * @package Business_Starter
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link visually-hidden-focusable" href="#primary"><?php esc_html_e( 'Skip to content', 'business-starter' ); ?></a>

<?php
$bizst_phone = bizst_mod( 'phone' );
$bizst_email = bizst_mod( 'email' );
if ( bizst_mod( 'show_topbar' ) && ( $bizst_phone || $bizst_email ) ) :
	?>
	<div class="topbar small">
		<div class="container d-flex flex-wrap justify-content-between gap-2 py-1">
			<div class="d-flex flex-wrap gap-3">
				<?php if ( $bizst_phone ) : ?>
					<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $bizst_phone ) ); ?>"><?php echo esc_html( $bizst_phone ); ?></a>
				<?php endif; ?>
				<?php if ( $bizst_email ) : ?>
					<a href="mailto:<?php echo antispambot( sanitize_email( $bizst_email ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- antispambot() returns entity-encoded text. ?>"><?php echo antispambot( esc_html( $bizst_email ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped first. ?></a>
				<?php endif; ?>
			</div>
			<?php bizst_social_links(); ?>
		</div>
	</div>
<?php endif; ?>

<header class="site-header sticky-top">
	<nav class="navbar navbar-expand-lg bg-white" aria-label="<?php esc_attr_e( 'Main', 'business-starter' ); ?>">
		<div class="container">
			<?php if ( has_custom_logo() ) : ?>
				<div class="navbar-brand"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><span class="site-title"><?php bloginfo( 'name' ); ?></span></a>
			<?php endif; ?>

			<div class="d-flex align-items-center gap-2 order-lg-last ms-lg-2">
				<?php
				if ( function_exists( 'bizst_header_cart' ) ) {
					bizst_header_cart();
				}
				?>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#bizst-nav" aria-controls="bizst-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'business-starter' ); ?>">
					<span class="navbar-toggler-icon"></span>
				</button>
			</div>

			<div class="collapse navbar-collapse" id="bizst-nav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0',
						'depth'          => 2,
						'walker'         => new Bizst_Nav_Walker(),
						'fallback_cb'    => 'bizst_menu_fallback',
					)
				);

				$bizst_cta = bizst_mod( 'header_cta_label' );
				if ( $bizst_cta ) :
					?>
					<a class="btn btn-primary ms-lg-3 mb-2 mb-lg-0" href="<?php echo esc_url( bizst_mod( 'header_cta_url' ) ); ?>"><?php echo esc_html( $bizst_cta ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</nav>
</header>

<main id="primary" class="site-main">
