/**
 * Business Starter: small front-end behaviour.
 * - Adds a shadow to the sticky header after scrolling.
 * - Shows a "back to top" button on long pages.
 * - Closes the mobile menu after a same-page link is clicked.
 */
( function () {
	'use strict';

	var header = document.querySelector( '.site-header' );
	var toTop = document.querySelector( '.back-to-top' );
	var ticking = false;

	function onScroll() {
		var y = window.scrollY || window.pageYOffset;
		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 10 );
		}
		if ( toTop ) {
			toTop.hidden = y < 600;
		}
		ticking = false;
	}

	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			window.requestAnimationFrame( onScroll );
			ticking = true;
		}
	}, { passive: true } );
	onScroll();

	if ( toTop ) {
		toTop.addEventListener( 'click', function () {
			var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
			var skip = document.getElementById( 'primary' );
			if ( skip ) {
				skip.setAttribute( 'tabindex', '-1' );
				skip.focus( { preventScroll: true } );
			}
		} );
	}

	// On phones, links like "#services" should also close the open menu.
	var nav = document.getElementById( 'bizst-nav' );
	if ( nav && window.bootstrap ) {
		nav.addEventListener( 'click', function ( e ) {
			var link = e.target.closest( 'a[href^="#"]' );
			if ( link && nav.classList.contains( 'show' ) ) {
				window.bootstrap.Collapse.getOrCreateInstance( nav ).hide();
			}
		} );
	}
} )();
