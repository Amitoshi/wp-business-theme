<?php
/**
 * Small template helpers used by several templates.
 *
 * @package Business_Starter
 */

defined( 'ABSPATH' ) || exit;

/**
 * "Posted on <date> by <author>".
 */
function bizst_posted_on() {
	printf(
		'<span class="posted-on"><time class="entry-date" datetime="%1$s">%2$s</time></span>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	$author_id = (int) get_the_author_meta( 'ID' );
	if ( $author_id ) {
		printf(
			'<span class="byline"> &middot; <a href="%1$s">%2$s</a></span>',
			esc_url( get_author_posts_url( $author_id ) ),
			esc_html( get_the_author() )
		);
	}
}

/**
 * Category links for the current post.
 */
function bizst_post_categories() {
	$cats = get_the_category_list( ', ' );
	if ( $cats ) {
		echo '<span class="cat-links small text-uppercase">' . wp_kses_post( $cats ) . '</span>';
	}
}

/**
 * Bootstrap pagination for archives.
 */
function bizst_pagination() {
	$links = paginate_links(
		array(
			'type'      => 'array',
			'prev_text' => '&laquo; ' . esc_html__( 'Previous', 'business-starter' ),
			'next_text' => esc_html__( 'Next', 'business-starter' ) . ' &raquo;',
		)
	);
	if ( empty( $links ) ) {
		return;
	}

	echo '<nav class="mt-4" aria-label="' . esc_attr__( 'Posts navigation', 'business-starter' ) . '"><ul class="pagination flex-wrap">';
	foreach ( $links as $link ) {
		$active = false !== strpos( $link, 'current' );
		$link   = str_replace( array( 'page-numbers', 'current' ), array( 'page-link', 'active' ), $link );
		echo '<li class="page-item' . ( $active ? ' active' : '' ) . '">' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Simple breadcrumbs: Home › Category › Post, or Home › Parent › Page.
 * WooCommerce pages use WooCommerce's own breadcrumb instead.
 */
function bizst_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'business-starter' ) . '</a>' );

	if ( is_singular( 'post' ) ) {
		$cat = get_the_category();
		if ( $cat ) {
			$items[] = '<a href="' . esc_url( get_category_link( $cat[0] ) ) . '">' . esc_html( $cat[0]->name ) . '</a>';
		}
		$items[] = esc_html( get_the_title() );
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$items[] = '<a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
		}
		$items[] = esc_html( get_the_title() );
	} elseif ( is_home() ) {
		$items[] = esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'Blog', 'business-starter' ) );
	} elseif ( is_search() ) {
		/* translators: %s: search term. */
		$items[] = esc_html( sprintf( __( 'Search: %s', 'business-starter' ), get_search_query() ) );
	} elseif ( is_404() ) {
		$items[] = esc_html__( 'Page not found', 'business-starter' );
	} elseif ( is_archive() ) {
		$items[] = wp_strip_all_tags( get_the_archive_title() );
	}

	echo '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'business-starter' ) . '"><ol class="breadcrumb small mb-0">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		if ( $i === $last ) {
			echo '<li class="breadcrumb-item active" aria-current="page">' . $item . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		} else {
			echo '<li class="breadcrumb-item">' . $item . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}
	}
	echo '</ol></nav>';
}

/**
 * Page header band with title and breadcrumbs.
 *
 * @param string $title Title (plain text or already escaped markup).
 */
function bizst_page_header( $title ) {
	?>
	<header class="page-header-band">
		<div class="container">
			<?php bizst_breadcrumbs(); ?>
			<h1 class="page-title mt-2 mb-0"><?php echo wp_kses_post( $title ); ?></h1>
		</div>
	</header>
	<?php
}

/**
 * Social icon links from the Customizer (inline SVG, no icon font).
 */
function bizst_social_links() {
	$networks = array(
		'facebook'  => array( __( 'Facebook', 'business-starter' ), 'M13 22v-8h3l.5-4H13V7.5c0-1.1.3-1.9 1.9-1.9H17V2.1C16.6 2 15.4 2 14 2c-2.9 0-4.9 1.8-4.9 5V10H6v4h3.1v8H13z' ),
		'linkedin'  => array( __( 'LinkedIn', 'business-starter' ), 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.3c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8V21H9z' ),
		'instagram' => array( __( 'Instagram', 'business-starter' ), 'M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4zM12 2c-2.7 0-3 0-4.1.1C4.3 2.3 2.3 4.3 2.1 7.9 2 9 2 9.3 2 12s0 3 .1 4.1c.2 3.6 2.2 5.6 5.8 5.8C9 22 9.3 22 12 22s3 0 4.1-.1c3.6-.2 5.6-2.2 5.8-5.8.1-1.1.1-1.4.1-4.1s0-3-.1-4.1c-.2-3.6-2.2-5.6-5.8-5.8C15 2 14.7 2 12 2z' ),
		'x'         => array( __( 'X', 'business-starter' ), 'M17.8 3h3.1l-6.8 7.8L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.3-8.3L2 3h6.4l4.4 5.8L17.8 3zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5z' ),
	);

	$out = '';
	foreach ( $networks as $key => $network ) {
		$url = bizst_mod( 'social_' . $key );
		if ( ! $url ) {
			continue;
		}
		$out .= sprintf(
			'<a class="social-link" href="%1$s" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="%2$s"/></svg><span class="visually-hidden">%3$s</span></a>',
			esc_url( $url ),
			esc_attr( $network[1] ),
			esc_html( $network[0] )
		);
	}

	if ( $out ) {
		echo '<div class="social-links d-flex gap-2">' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each part escaped above.
	}
}

/**
 * Three related posts from the same category.
 */
function bizst_related_posts() {
	$cats = wp_get_post_categories( get_the_ID() );
	if ( ! $cats ) {
		return;
	}

	$related = new WP_Query(
		array(
			'category__in'        => $cats,
			'post__not_in'        => array( get_the_ID() ),
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( ! $related->have_posts() ) {
		return;
	}
	?>
	<section class="related-posts mt-5">
		<h2 class="h4 mb-3"><?php esc_html_e( 'Related posts', 'business-starter' ); ?></h2>
		<div class="row g-4">
			<?php
			while ( $related->have_posts() ) :
				$related->the_post();
				echo '<div class="col-md-4">';
				get_template_part( 'template-parts/content', 'card' );
				echo '</div>';
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</section>
	<?php
}
