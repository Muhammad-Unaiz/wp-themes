/**
 * Mobile navigation: hamburger toggle, slide-in panel, and
 * accordion behaviour for items with children.
 */
( function () {
	document.addEventListener( 'DOMContentLoaded', function () {
		var toggle  = document.getElementById( 'mobileMenuToggle' );
		var panel   = document.getElementById( 'mobileNavPanel' );
		var close   = document.getElementById( 'mobileNavClose' );
		var overlay = document.getElementById( 'mobileOverlay' );

		function openPanel() {
			panel.classList.add( 'open' );
			overlay.classList.add( 'open' );
			document.body.style.overflow = 'hidden';
		}

		function closePanel() {
			panel.classList.remove( 'open' );
			overlay.classList.remove( 'open' );
			document.body.style.overflow = '';
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', openPanel );
		}
		if ( close ) {
			close.addEventListener( 'click', closePanel );
		}
		if ( overlay ) {
			overlay.addEventListener( 'click', closePanel );
		}

		if ( panel ) {
			var parentItems = panel.querySelectorAll( 'li.menu-item-has-children > a' );
			parentItems.forEach( function ( link ) {
				link.addEventListener( 'click', function ( e ) {
					e.preventDefault();
					var li = link.parentElement;
					li.classList.toggle( 'open' );
				} );
			} );
		}
	} );
} )();
