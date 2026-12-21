<?php
/**
 * Customizer: one panel with sections for colours, header, front page and footer.
 *
 * Every setting has a default in bizst_defaults(), so templates can call
 * bizst_mod( 'key' ) without checking for empty values.
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default value for every theme setting.
 *
 * @return array<string, mixed>
 */
function bizst_defaults() {
	$defaults = array(
		// Colours.
		'primary_color'      => '#0b5ed7',
		'accent_color'       => '#ff7a45',
		'dark_color'         => '#111827',
		// Header.
		'show_topbar'        => true,
		'phone'              => '+1 555 0100',
		'email'              => 'hello@example.com',
		'header_cta_label'   => __( 'Get a quote', 'business-starter' ),
		'header_cta_url'     => '#contact',
		// Hero.
		'hero_title'         => __( 'We build websites that bring in customers', 'business-starter' ),
		'hero_text'          => __( 'Design, development and care for growing businesses. Fast, secure and easy to update.', 'business-starter' ),
		'hero_button_label'  => __( 'See our services', 'business-starter' ),
		'hero_button_url'    => '#services',
		'hero_image'         => '',
		// Services.
		'show_services'      => true,
		'services_title'     => __( 'What we do', 'business-starter' ),
		'service_page_1'     => 0,
		'service_page_2'     => 0,
		'service_page_3'     => 0,
		// Testimonials.
		'show_testimonials'  => true,
		'testimonials_title' => __( 'What clients say', 'business-starter' ),
		// Call to action.
		'show_cta'           => true,
		'cta_title'          => __( 'Ready to start your project?', 'business-starter' ),
		'cta_text'           => __( 'Tell us what you need and get a clear plan within one working day.', 'business-starter' ),
		'cta_button_label'   => __( 'Contact us', 'business-starter' ),
		'cta_button_url'     => '#contact',
		// Footer.
		'footer_text'        => '',
		'social_facebook'    => '',
		'social_linkedin'    => '',
		'social_instagram'   => '',
		'social_x'           => '',
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$defaults[ 'testimonial_' . $i . '_quote' ] = '';
		$defaults[ 'testimonial_' . $i . '_name' ]  = '';
	}

	return apply_filters( 'bizst_defaults', $defaults );
}

/**
 * Read a theme setting with its default.
 *
 * @param string $key Setting key without prefix.
 * @return mixed
 */
function bizst_mod( $key ) {
	$defaults = bizst_defaults();
	return get_theme_mod( 'bizst_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Checkbox sanitizer.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function bizst_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Register settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function bizst_customize_register( $wp_customize ) {
	$defaults = bizst_defaults();

	// Small helper so each setting + control is one line below.
	$add = function ( $key, $section, $label, $type = 'text', $sanitize = 'sanitize_text_field', $extra = array() ) use ( $wp_customize, $defaults ) {
		$wp_customize->add_setting(
			'bizst_' . $key,
			array(
				'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		if ( 'color' === $type ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'bizst_' . $key, array( 'label' => $label, 'section' => $section ) ) );
		} elseif ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'bizst_' . $key, array( 'label' => $label, 'section' => $section ) ) );
		} else {
			$wp_customize->add_control( 'bizst_' . $key, array_merge( array( 'label' => $label, 'section' => $section, 'type' => $type ), $extra ) );
		}
	};

	$wp_customize->add_panel(
		'bizst_panel',
		array(
			'title'    => __( 'Business Starter', 'business-starter' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'bizst_colors'       => __( 'Colours', 'business-starter' ),
		'bizst_header'       => __( 'Header and contact', 'business-starter' ),
		'bizst_hero'         => __( 'Front page: hero', 'business-starter' ),
		'bizst_services'     => __( 'Front page: services', 'business-starter' ),
		'bizst_testimonials' => __( 'Front page: testimonials', 'business-starter' ),
		'bizst_cta'          => __( 'Front page: call to action', 'business-starter' ),
		'bizst_footer'       => __( 'Footer and social links', 'business-starter' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'bizst_panel' ) );
	}

	// Colours.
	$add( 'primary_color', 'bizst_colors', __( 'Primary colour', 'business-starter' ), 'color', 'sanitize_hex_color' );
	$add( 'accent_color', 'bizst_colors', __( 'Accent colour', 'business-starter' ), 'color', 'sanitize_hex_color' );
	$add( 'dark_color', 'bizst_colors', __( 'Dark colour (footer, call to action)', 'business-starter' ), 'color', 'sanitize_hex_color' );

	// Header.
	$add( 'show_topbar', 'bizst_header', __( 'Show the top bar with phone and email', 'business-starter' ), 'checkbox', 'bizst_sanitize_checkbox' );
	$add( 'phone', 'bizst_header', __( 'Phone', 'business-starter' ) );
	$add( 'email', 'bizst_header', __( 'Email', 'business-starter' ), 'email', 'sanitize_email' );
	$add( 'header_cta_label', 'bizst_header', __( 'Header button label (empty = hidden)', 'business-starter' ) );
	$add( 'header_cta_url', 'bizst_header', __( 'Header button link', 'business-starter' ), 'url', 'esc_url_raw' );

	// Hero.
	$add( 'hero_title', 'bizst_hero', __( 'Title', 'business-starter' ) );
	$add( 'hero_text', 'bizst_hero', __( 'Text', 'business-starter' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'hero_button_label', 'bizst_hero', __( 'Button label', 'business-starter' ) );
	$add( 'hero_button_url', 'bizst_hero', __( 'Button link', 'business-starter' ), 'url', 'esc_url_raw' );
	$add( 'hero_image', 'bizst_hero', __( 'Image', 'business-starter' ), 'image', 'esc_url_raw' );

	// Services: pick existing pages, so the content stays in normal WordPress pages.
	$add( 'show_services', 'bizst_services', __( 'Show this section', 'business-starter' ), 'checkbox', 'bizst_sanitize_checkbox' );
	$add( 'services_title', 'bizst_services', __( 'Section title', 'business-starter' ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: service number. */
		$add( 'service_page_' . $i, 'bizst_services', sprintf( __( 'Service %d (page)', 'business-starter' ), $i ), 'dropdown-pages', 'absint' );
	}

	// Testimonials.
	$add( 'show_testimonials', 'bizst_testimonials', __( 'Show this section', 'business-starter' ), 'checkbox', 'bizst_sanitize_checkbox' );
	$add( 'testimonials_title', 'bizst_testimonials', __( 'Section title', 'business-starter' ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: testimonial number. */
		$add( 'testimonial_' . $i . '_quote', 'bizst_testimonials', sprintf( __( 'Testimonial %d: quote', 'business-starter' ), $i ), 'textarea', 'sanitize_textarea_field' );
		/* translators: %d: testimonial number. */
		$add( 'testimonial_' . $i . '_name', 'bizst_testimonials', sprintf( __( 'Testimonial %d: name and company', 'business-starter' ), $i ) );
	}

	// Call to action.
	$add( 'show_cta', 'bizst_cta', __( 'Show this section', 'business-starter' ), 'checkbox', 'bizst_sanitize_checkbox' );
	$add( 'cta_title', 'bizst_cta', __( 'Title', 'business-starter' ) );
	$add( 'cta_text', 'bizst_cta', __( 'Text', 'business-starter' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'cta_button_label', 'bizst_cta', __( 'Button label', 'business-starter' ) );
	$add( 'cta_button_url', 'bizst_cta', __( 'Button link', 'business-starter' ), 'url', 'esc_url_raw' );

	// Footer.
	$add( 'footer_text', 'bizst_footer', __( 'Copyright text (empty = "© year Site name")', 'business-starter' ), 'text', 'wp_kses_post' );
	$add( 'social_facebook', 'bizst_footer', __( 'Facebook URL', 'business-starter' ), 'url', 'esc_url_raw' );
	$add( 'social_linkedin', 'bizst_footer', __( 'LinkedIn URL', 'business-starter' ), 'url', 'esc_url_raw' );
	$add( 'social_instagram', 'bizst_footer', __( 'Instagram URL', 'business-starter' ), 'url', 'esc_url_raw' );
	$add( 'social_x', 'bizst_footer', __( 'X (Twitter) URL', 'business-starter' ), 'url', 'esc_url_raw' );

	// Live-update the site title and tagline without a full reload.
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.navbar-brand .site-title',
				'render_callback' => function () {
					bloginfo( 'name' );
				},
			)
		);
	}
}
add_action( 'customize_register', 'bizst_customize_register' );
