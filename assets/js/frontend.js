/**
 * Front end: the copy-link share button, and the table of contents: the
 * section being read and the reading progress.
 */
/* global eeatPtData */
( function () {
	document.addEventListener( 'click', function ( event ) {
		const button = event.target.closest( '.eeat-pt-share__copy' );
		if ( ! button || ! navigator.clipboard ) {
			return;
		}
		navigator.clipboard.writeText( button.dataset.url ).then( function () {
			const status = button
				.closest( '.eeat-pt-share' )
				.querySelector( '.eeat-pt-share__status' );
			if ( status ) {
				status.textContent = eeatPtData.copied;
				setTimeout( function () {
					status.textContent = '';
				}, 2500 );
			}
		} );
	} );

	// Table of contents: highlight the section being read, mark the ones already
	// read, and fill the progress bar.
	const links = Array.from( document.querySelectorAll( '.eeat-pt-toc a' ) );
	if ( ! links.length ) {
		return;
	}
	const targets = links.map( function ( link ) {
		return document.getElementById(
			decodeURIComponent( link.hash.slice( 1 ) )
		);
	} );
	const bars = document.querySelectorAll( '.eeat-pt-toc__progress span' );
	const body = document.querySelector( '.eeat-pt-content, .entry-content' );
	// Reading ends where the last part in the table of contents ends.
	const parts = document.querySelectorAll( '.eeat-pt-faq, .eeat-pt-sources' );
	const last = parts.length ? parts[ parts.length - 1 ] : body;

	// When the sticky sidebar scrolls on its own, keep the current entry visible
	// (scrollIntoView() would scroll the page too).
	const keepInView = function ( link ) {
		const box = link.closest( '.eeat-pt-sidebar__sticky' );
		if ( ! box || box.scrollHeight <= box.clientHeight ) {
			return;
		}
		const top =
			link.getBoundingClientRect().top -
			box.getBoundingClientRect().top +
			box.scrollTop;
		if ( top < box.scrollTop ) {
			box.scrollTop = top - 16;
		} else if (
			top + link.offsetHeight >
			box.scrollTop + box.clientHeight
		) {
			box.scrollTop = top + link.offsetHeight - box.clientHeight + 16;
		}
	};

	let current = null;
	let waiting = false;

	const update = function () {
		waiting = false;

		// The last heading that has reached the top part of the screen.
		const line = Math.min( 160, window.innerHeight / 3 );
		let active = null;
		targets.forEach( function ( target ) {
			if ( target && target.getBoundingClientRect().top <= line ) {
				active = target;
			}
		} );
		if ( active !== current ) {
			current = active;
			const position = active ? targets.indexOf( active ) : -1;
			links.forEach( function ( link, index ) {
				const isCurrent = !! active && targets[ index ] === active;
				// The same headings can be listed twice (sidebar and phone menu).
				const isRead =
					position > -1 &&
					!! targets[ index ] &&
					targets.indexOf( targets[ index ] ) < position;
				link.classList.toggle( 'is-read', isRead );
				if ( isCurrent ) {
					link.setAttribute( 'aria-current', 'true' );
					keepInView( link );
				} else {
					link.removeAttribute( 'aria-current' );
				}
			} );
		}

		if ( body && bars.length ) {
			const scrolled = window.scrollY;
			const start = body.getBoundingClientRect().top + scrolled;
			// On a short page the end can't scroll up to the line: stop where scrolling does.
			const end = Math.min(
				last.getBoundingClientRect().bottom + scrolled,
				document.documentElement.scrollHeight -
					window.innerHeight +
					line
			);
			const done =
				end > start ? ( scrolled + line - start ) / ( end - start ) : 1;
			bars.forEach( function ( bar ) {
				bar.style.transform =
					'scaleX(' + Math.min( 1, Math.max( 0, done ) ) + ')';
			} );
		}
	};

	const request = function () {
		if ( ! waiting ) {
			waiting = true;
			window.requestAnimationFrame( update );
		}
	};
	window.addEventListener( 'scroll', request, { passive: true } );
	window.addEventListener( 'resize', request );
	window.addEventListener( 'load', request ); // Images can move the headings.
	update();
} )();
