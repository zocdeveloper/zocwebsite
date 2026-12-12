/**
 * Course page box: repeater rows (add, remove, move) and image pickers. No build step, no dependencies.
 */
( function () {
	'use strict';

	const box = document.querySelector( '.zoc-cf' );
	if ( ! box ) {
		return;
	}

	const i18n = window.zocCourseAdmin || {};
	let counter = Date.now();

	box.addEventListener( 'click', function ( event ) {
		const button = event.target.closest( 'button' );
		if ( ! button || ! box.contains( button ) ) {
			return;
		}

		if ( button.hasAttribute( 'data-zoc-add' ) ) {
			event.preventDefault();
			addRow( button.closest( '[data-zoc-repeater]' ) );
		} else if ( button.hasAttribute( 'data-zoc-remove' ) ) {
			event.preventDefault();
			button.closest( '.zoc-cf__row' ).remove();
		} else if ( button.hasAttribute( 'data-zoc-move' ) ) {
			event.preventDefault();
			moveRow( button.closest( '.zoc-cf__row' ), Number( button.getAttribute( 'data-zoc-move' ) ) );
		} else if ( button.hasAttribute( 'data-zoc-media' ) ) {
			event.preventDefault();
			pickImage( button.closest( '.zoc-cf__image' ) );
		} else if ( button.hasAttribute( 'data-zoc-toggle-all' ) ) {
			event.preventDefault();
			const open = 'open' === button.getAttribute( 'data-zoc-toggle-all' );
			box.querySelectorAll( '.zoc-cf__section' ).forEach( function ( section ) {
				section.open = open;
			} );
		}
	} );

	// Keep the image preview in step with a typed or pasted address.
	box.addEventListener( 'input', function ( event ) {
		const wrap = event.target.closest( '.zoc-cf__image' );
		if ( wrap ) {
			preview( wrap, event.target.value.trim() );
		}
	} );

	/**
	 * Append a row from the repeater's template. Names get a unique index (PHP keeps rows in the order they are sent),
	 * ids a unique suffix so their labels still point at them.
	 *
	 * @param {HTMLElement} repeater Repeater wrapper.
	 */
	function addRow( repeater ) {
		const template = repeater.querySelector( ':scope > template' );
		const list = repeater.querySelector( ':scope > .zoc-cf__rows' );
		const index = String( counter++ );
		const fragment = template.content.cloneNode( true );

		fragment.querySelectorAll( '[name]' ).forEach( function ( el ) {
			el.name = el.name.replace( '__i__', index );
		} );
		fragment.querySelectorAll( '[id]' ).forEach( function ( el ) {
			const label = fragment.querySelector( 'label[for="' + el.id + '"]' );
			el.id = el.id + '-' + index;
			if ( label ) {
				label.htmlFor = el.id;
			}
		} );

		list.appendChild( fragment );

		const first = list.lastElementChild.querySelector( 'input, textarea, select' );
		if ( first ) {
			first.focus();
		}
	}

	/**
	 * Move a row up (-1) or down (1).
	 *
	 * @param {HTMLElement} row       The row.
	 * @param {number}      direction -1 or 1.
	 */
	function moveRow( row, direction ) {
		const sibling = direction < 0 ? row.previousElementSibling : row.nextElementSibling;
		if ( ! sibling ) {
			return;
		}
		row.parentNode.insertBefore( row, direction < 0 ? sibling : sibling.nextElementSibling );
		row.querySelector( '[data-zoc-move="' + direction + '"]' ).focus();
	}

	/**
	 * Open the Media Library and put the chosen image's address in the field.
	 *
	 * @param {HTMLElement} wrap Image field wrapper.
	 */
	function pickImage( wrap ) {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		const frame = window.wp.media( {
			title: i18n.mediaTitle || 'Choose image',
			button: { text: i18n.mediaButton || 'Use this image' },
			library: { type: 'image' },
			multiple: false,
		} );

		frame.on( 'select', function () {
			const image = frame.state().get( 'selection' ).first().toJSON();
			const input = wrap.querySelector( 'input' );
			input.value = image.url;
			preview( wrap, image.url );
		} );

		frame.open();
	}

	/**
	 * Show or hide the preview thumbnail.
	 *
	 * @param {HTMLElement} wrap Image field wrapper.
	 * @param {string}      url  Image address.
	 */
	function preview( wrap, url ) {
		const img = wrap.querySelector( 'img' );
		img.hidden = ! url;
		if ( url ) {
			img.src = url;
		}
	}
} )();
