( function () {
	'use strict';
	if ( typeof HTMLDialogElement === 'undefined' ) {
		return;
	}
	var dialog = null;
	var opener = null;

	function build( closeText ) {
		var d = document.createElement( 'dialog' );
		d.className = 'pcel-dialog';
		var b = document.createElement( 'button' );
		b.type = 'button';
		b.className = 'pcel-dialog__close';
		b.textContent = closeText;
		var img = document.createElement( 'img' );
		d.appendChild( b );
		d.appendChild( img );
		b.addEventListener( 'click', function () {
			d.close();
		} );
		d.addEventListener( 'click', function ( e ) {
			if ( e.target === d ) {
				d.close();
			}
		} );
		d.addEventListener( 'close', function () {
			if ( opener ) {
				opener.focus();
			}
		} );
		document.body.appendChild( d );
		return d;
	}

	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest ? e.target.closest( '[data-pcel-img]' ) : null;
		if ( ! a ) {
			return;
		}
		e.preventDefault();
		opener = a;
		if ( ! dialog ) {
			dialog = build( a.getAttribute( 'data-pcel-close' ) || 'Close' );
		}
		var img = dialog.querySelector( 'img' );
		img.src = a.getAttribute( 'data-pcel-img' );
		img.alt = a.getAttribute( 'data-pcel-alt' ) || '';
		dialog.setAttribute( 'aria-label', a.getAttribute( 'data-pcel-alt' ) || '' );
		dialog.showModal();
		dialog.querySelector( 'button' ).focus();
	} );
}() );
