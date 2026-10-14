/**
 * Reading progress engine (frontend).
 *
 * Framework-free. Tracks scroll progress for page or article mode, coalesces
 * updates with requestAnimationFrame, listens passively, observes layout
 * changes with ResizeObserver, de-duplicates fixed bars, and respects the
 * user's reduced-motion preference.
 *
 * @package ReadingTimeSmoothProgress
 */
( function () {
	'use strict';

	var SELECTOR = '[data-rtsp-progress]';
	var ARTICLE_SELECTOR = '.entry-content, article, main, .wp-block-post-content';

	var prefersReducedMotion =
		window.matchMedia &&
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function clamp( value, min, max ) {
		return Math.min( max, Math.max( min, value ) );
	}

	/**
	 * Find the article container that an article-mode bar should track.
	 *
	 * @param {HTMLElement} bar Progress element.
	 * @return {HTMLElement} Container element.
	 */
	function resolveArticleContainer( bar ) {
		var container = bar.closest( ARTICLE_SELECTOR );
		if ( container && container !== bar ) {
			return container;
		}
		// Fixed bars live outside content; fall back to the first match.
		container = document.querySelector( ARTICLE_SELECTOR );
		return container || document.documentElement;
	}

	/**
	 * Compute progress percentage (0..100) for a tracker.
	 *
	 * @param {Object} tracker Tracker state.
	 * @return {number} Percentage.
	 */
	function computeProgress( tracker ) {
		var viewport = window.innerHeight || document.documentElement.clientHeight;

		if ( tracker.mode === 'article' && tracker.container ) {
			var rect = tracker.container.getBoundingClientRect();
			var scrollY = window.pageYOffset || document.documentElement.scrollTop;
			var containerTop = rect.top + scrollY;
			var containerHeight = tracker.container.offsetHeight;
			var denom = containerHeight - viewport;

			if ( denom <= 0 ) {
				// Article fits within the viewport: 100% once fully in view.
				return scrollY + viewport >= containerTop + containerHeight
					? 100
					: 0;
			}
			return clamp( ( ( scrollY - containerTop ) / denom ) * 100, 0, 100 );
		}

		// Page mode.
		var doc = document.documentElement;
		var pageDenom = doc.scrollHeight - viewport;
		if ( pageDenom <= 0 ) {
			return 0;
		}
		var pageScroll = window.pageYOffset || doc.scrollTop;
		return clamp( ( pageScroll / pageDenom ) * 100, 0, 100 );
	}

	/**
	 * Apply a computed value to a tracker's DOM.
	 *
	 * @param {Object} tracker Tracker state.
	 * @param {number} value   Percentage.
	 * @return {void}
	 */
	function applyValue( tracker, value ) {
		var ratio = value / 100;
		if ( tracker.fill ) {
			tracker.fill.style.transform = 'scaleX(' + ratio.toFixed( 4 ) + ')';
		}

		var rounded = Math.round( value );
		if ( rounded !== tracker.lastRounded ) {
			tracker.lastRounded = rounded;
			tracker.el.setAttribute( 'aria-valuenow', String( rounded ) );
			if ( tracker.percentage ) {
				tracker.percentage.textContent = rounded + '%';
			}
		}
	}

	/**
	 * Create a tracker for a single progress element.
	 *
	 * @param {HTMLElement} el Progress element.
	 * @return {Object} Tracker.
	 */
	function createTracker( el ) {
		var mode = el.getAttribute( 'data-mode' ) === 'article' ? 'article' : 'page';
		var tracker = {
			el: el,
			mode: mode,
			fill: el.querySelector( '.rtsp-progress__fill' ),
			percentage: el.querySelector( '[data-rtsp-percentage]' ),
			container: mode === 'article' ? resolveArticleContainer( el ) : null,
			lastRounded: -1,
		};
		return tracker;
	}

	function init() {
		var elements = Array.prototype.slice.call(
			document.querySelectorAll( SELECTOR )
		);
		if ( ! elements.length ) {
			return;
		}

		// De-duplicate fixed bars: only one per fixed placement is allowed.
		var seen = {};
		var trackers = [];
		elements.forEach( function ( el ) {
			var placement = el.getAttribute( 'data-placement' );
			if ( placement === 'top' || placement === 'bottom' ) {
				if ( seen[ placement ] ) {
					el.setAttribute( 'hidden', 'hidden' );
					el.setAttribute( 'aria-hidden', 'true' );
					return;
				}
				seen[ placement ] = true;
			}
			trackers.push( createTracker( el ) );
		} );

		if ( ! trackers.length ) {
			return;
		}

		var ticking = false;

		function update() {
			ticking = false;
			for ( var i = 0; i < trackers.length; i++ ) {
				applyValue( trackers[ i ], computeProgress( trackers[ i ] ) );
			}
		}

		function requestUpdate() {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}

		// Passive listeners for scroll and resize.
		window.addEventListener( 'scroll', requestUpdate, { passive: true } );
		window.addEventListener( 'resize', requestUpdate, { passive: true } );
		window.addEventListener( 'orientationchange', requestUpdate, {
			passive: true,
		} );

		// Recompute after images and late layout changes settle.
		window.addEventListener( 'load', requestUpdate );

		if ( 'ResizeObserver' in window ) {
			var ro = new ResizeObserver( requestUpdate );
			ro.observe( document.body );
			trackers.forEach( function ( t ) {
				if ( t.container && t.container !== document.body ) {
					ro.observe( t.container );
				}
			} );
		}

		// Expose reduced-motion state for CSS-independent handling if needed.
		if ( prefersReducedMotion ) {
			trackers.forEach( function ( t ) {
				t.el.classList.add( 'rtsp-progress--reduced-motion' );
			} );
		}

		// Initial paint.
		requestUpdate();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
