( function ( $ ) {
	'use strict';
	$( document ).on( 'click', '.pcel-pick', function ( e ) {
		e.preventDefault();
		var btn = $( this );
		var target = $( '#' + btn.data( 'target' ) );
		var isImage = 'image' === btn.data( 'type' );
		var frame = wp.media( {
			title: isImage ? pcelAdmin.chooseImage : pcelAdmin.chooseSheet,
			button: { text: pcelAdmin.use },
			library: { type: isImage ? 'image' : 'application/pdf' },
			multiple: false
		} );
		frame.on( 'select', function () {
			var a = frame.state().get( 'selection' ).first().toJSON();
			target.val( a.id );
			$( '.pcel-file[data-for="' + btn.data( 'target' ) + '"]' ).text( a.filename || a.url );
		} );
		frame.open();
	} );
	$( document ).on( 'click', '.pcel-clear', function ( e ) {
		e.preventDefault();
		var t = $( this ).data( 'target' );
		$( '#' + t ).val( '' );
		$( '.pcel-file[data-for="' + t + '"]' ).text( '' );
	} );
	// Show only the classes that exist on the chosen scale.
	var scales = {
		'a-g': [ 'A', 'B', 'C', 'D', 'E', 'F', 'G' ],
		'a3plus-d': [ 'A+++', 'A++', 'A+', 'A', 'B', 'C', 'D' ],
		'a2plus-e': [ 'A++', 'A+', 'A', 'B', 'C', 'D', 'E' ],
		'a1plus-f': [ 'A+', 'A', 'B', 'C', 'D', 'E', 'F' ]
	};
	function filter() {
		var allowed = scales[ $( '#pcel_scale' ).val() ] || [];
		$( '#pcel_class option' ).each( function () {
			var v = $( this ).val();
			$( this ).prop( 'disabled', '' !== v && -1 === allowed.indexOf( v ) );
		} );
	}
	$( document ).on( 'change', '#pcel_scale', filter );
	$( filter );
}( jQuery ) );
