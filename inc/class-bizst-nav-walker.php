<?php
/**
 * Bootstrap 5 navigation walker.
 *
 * Outputs nav-item / nav-link markup, turns top-level items with children
 * into Bootstrap dropdowns, and marks the current page with aria-current.
 * Supports two levels (set depth => 2 in wp_nav_menu()).
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Walker for the primary menu.
 */
class Bizst_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Start a sub-menu.
	 *
	 * @param string   $output Markup so far.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="dropdown-menu">';
	}

	/**
	 * End a sub-menu.
	 *
	 * @param string   $output Markup so far.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	/**
	 * Start one item.
	 *
	 * @param string   $output Markup so far.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 * @param int      $id     Item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_current   = (bool) array_intersect( $classes, array( 'current-menu-item', 'current_page_item' ) );
		$is_parent    = (bool) array_intersect( $classes, array( 'current-menu-ancestor', 'current-menu-parent' ) );

		$li_classes = array( 'menu-item-' . $item->ID );
		if ( 0 === $depth ) {
			$li_classes[] = 'nav-item';
			if ( $has_children ) {
				$li_classes[] = 'dropdown';
			}
		}
		$li_classes = array_merge( $li_classes, array_filter( $classes, 'is_string' ) );

		$output .= '<li class="' . esc_attr( implode( ' ', array_unique( $li_classes ) ) ) . '">';

		$atts = array(
			'href'   => ! empty( $item->url ) ? $item->url : '#',
			'title'  => $item->attr_title,
			'target' => $item->target,
			'rel'    => $item->xfn,
		);

		if ( 0 === $depth ) {
			$atts['class'] = 'nav-link' . ( $is_current || $is_parent ? ' active' : '' );
			if ( $has_children ) {
				$atts['class']          .= ' dropdown-toggle';
				$atts['role']            = 'button';
				$atts['data-bs-toggle']  = 'dropdown';
				$atts['aria-expanded']   = 'false';
			}
		} else {
			$atts['class'] = 'dropdown-item' . ( $is_current ? ' active' : '' );
		}

		if ( $is_current ) {
			$atts['aria-current'] = 'page';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $name => $value ) {
			if ( '' === $value || null === $value ) {
				continue;
			}
			$value       = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . $name . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$output .= '<a' . $attributes . '>' . $title . '</a>';
	}

	/**
	 * End one item.
	 *
	 * @param string   $output Markup so far.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Fallback when no menu is assigned yet: Home plus top-level pages.
 *
 * @param array $args wp_nav_menu() arguments.
 */
function bizst_menu_fallback( $args ) {
	$pages = get_pages(
		array(
			'parent'      => 0,
			'sort_column' => 'menu_order,post_title',
			'number'      => 6,
		)
	);

	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	echo '<li class="nav-item"><a class="nav-link' . ( is_front_page() ? ' active" aria-current="page' : '' ) . '" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'business-starter' ) . '</a></li>';
	foreach ( $pages as $page ) {
		if ( (int) get_option( 'page_on_front' ) === $page->ID ) {
			continue;
		}
		$current = is_page( $page->ID );
		echo '<li class="nav-item"><a class="nav-link' . ( $current ? ' active" aria-current="page' : '' ) . '" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a></li>';
	}
	echo '</ul>';
}
