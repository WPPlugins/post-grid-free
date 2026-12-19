(function( $ ) {
	'use strict';

	// Color pickers.
	$( function() {
		$( '#pic_postgrid_color_title, #pic_postgrid_color_title_hover, #pic_postgrid_background_items, #pic_postgrid_bordercolor_items, #pic_postgrid_color_content, #pic_postgrid_color_author, #pic_postgrid_color_postdate, #pic_postgrid_color_readmore_hover, #pic_postgrid_color_readmore' ).wpColorPicker();
	} );

	// Settings tabs (scoped to the Post Grid metabox so other .active elements are untouched).
	$( document ).on( 'click', '.pic_postgrid_settings .tab-nav li', function() {
		var $tab = $( this ),
			nav  = $tab.attr( 'nav' ),
			$box = $tab.closest( '.pic_postgrid_settings' );

		$box.find( '.tab-nav li' ).removeClass( 'active' );
		$tab.addClass( 'active' );
		$box.find( '.box > li.tab-box' ).removeClass( 'active' ).css( 'display', 'none' );
		$box.find( '.box > li.box' + nav ).addClass( 'active' ).css( 'display', 'block' );
		$( '#pic_postgrid_navtab' ).val( nav );
	} );

})( jQuery );
