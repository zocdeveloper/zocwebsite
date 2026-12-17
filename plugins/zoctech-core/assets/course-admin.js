/**
 * Course page box: repeater rows (add, remove, move), image pickers and the rich text editors. No build step, no
 * dependencies.
 */
( function () {
	'use strict';

	const box = document.querySelector( '.zoc-cf' );
	if ( ! box ) {
		return;
	}

	const i18n = window.zocCourseAdmin || {};
	let counter = Date.now();

	box.querySelectorAll( 'textarea[data-zoc-rich]' ).forEach( rich );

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
		list.lastElementChild.querySelectorAll( 'textarea[data-zoc-rich]' ).forEach( rich );

		const first = list.lastElementChild.querySelector( 'input, [contenteditable], select' );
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
	 * Put a small visual editor over a rich field's textarea: Bold, Italic, Link, Remove link, Line break and an HTML
	 * view. Enter adds a line break, pasted text loses its formatting. The textarea keeps the HTML and is what gets
	 * saved (the server keeps only bold, italic, links and line breaks).
	 *
	 * @param {HTMLTextAreaElement} textarea The field.
	 */
	function rich( textarea ) {
		if ( textarea.dataset.zocRichReady ) {
			return;
		}
		textarea.dataset.zocRichReady = '1';

		const wrap = document.createElement( 'div' );
		wrap.className = 'zoc-rich';

		const bar = document.createElement( 'div' );
		bar.className = 'zoc-rich__bar';

		const editor = document.createElement( 'div' );
		editor.className = 'zoc-rich__editor';
		editor.contentEditable = 'true';
		editor.setAttribute( 'role', 'textbox' );
		editor.setAttribute( 'aria-multiline', 'true' );

		const label = textarea.id && box.querySelector( 'label[for="' + textarea.id + '"]' );
		if ( label ) {
			label.id = label.id || textarea.id + '-label';
			editor.setAttribute( 'aria-labelledby', label.id );
			// The label now focuses the editor.
			label.addEventListener( 'click', function ( event ) {
				if ( ! textarea.hidden ) {
					return;
				}
				event.preventDefault();
				editor.focus();
			} );
		}

		const buttons = [
			[ 'bold', '<b>B</b>', i18n.bold || 'Bold' ],
			[ 'italic', '<i>I</i>', i18n.italic || 'Italic' ],
			[ 'link', '🔗', i18n.link || 'Link' ],
			[ 'unlink', '<s>🔗</s>', i18n.unlink || 'Remove link' ],
			[ 'br', '↵', i18n.lineBreak || 'Line break' ],
			[ 'html', '&lt;/&gt;', i18n.html || 'HTML' ],
		];

		buttons.forEach( function ( def ) {
			const button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'button button-small';
			button.innerHTML = def[ 1 ];
			button.title = def[ 2 ];
			button.setAttribute( 'aria-label', def[ 2 ] );
			button.dataset.zocRichCmd = def[ 0 ];
			// Keep the selection in the editor when a button is pressed.
			button.addEventListener( 'mousedown', function ( event ) {
				event.preventDefault();
			} );
			button.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				command( def[ 0 ], button );
			} );
			bar.appendChild( button );
		} );

		textarea.parentNode.insertBefore( wrap, textarea );
		wrap.appendChild( bar );
		wrap.appendChild( editor );
		wrap.appendChild( textarea );

		load();
		textarea.hidden = true;

		editor.addEventListener( 'input', save );
		editor.addEventListener( 'blur', save );

		editor.addEventListener( 'keydown', function ( event ) {
			if ( 'Enter' === event.key ) {
				event.preventDefault();
				document.execCommand( 'insertLineBreak' );
			} else if ( ( event.metaKey || event.ctrlKey ) && ! event.altKey ) {
				const key = event.key.toLowerCase();
				if ( 'b' === key || 'i' === key || 'k' === key ) {
					event.preventDefault();
					command( { b: 'bold', i: 'italic', k: 'link' }[ key ] );
				}
			}
		} );

		editor.addEventListener( 'paste', function ( event ) {
			event.preventDefault();
			const text = ( event.clipboardData || window.clipboardData ).getData( 'text/plain' );
			text.replace( /\r\n?/g, '\n' )
				.split( '\n' )
				.forEach( function ( line, i ) {
					if ( i ) {
						document.execCommand( 'insertLineBreak' );
					}
					if ( line ) {
						document.execCommand( 'insertText', false, line );
					}
				} );
		} );

		/**
		 * Run a toolbar command.
		 *
		 * @param {string}             name   Command.
		 * @param {HTMLButtonElement=} button The button pressed.
		 */
		function command( name, button ) {
			if ( 'html' === name ) {
				const toHtml = ! textarea.hidden;
				if ( toHtml ) {
					// Back from the HTML view: show what was typed there.
					load();
				} else {
					save();
				}
				textarea.hidden = toHtml;
				editor.hidden = ! toHtml;
				bar.querySelectorAll( 'button' ).forEach( function ( b ) {
					if ( 'html' !== b.dataset.zocRichCmd ) {
						b.disabled = ! toHtml;
					}
				} );
				if ( button ) {
					button.setAttribute( 'aria-pressed', String( ! toHtml ) );
				}
				( toHtml ? editor : textarea ).focus();
				return;
			}

			editor.focus();

			if ( 'link' === name ) {
				const current = linkAtCaret();
				const url = window.prompt( i18n.linkPrompt || 'Link address', current ? current.getAttribute( 'href' ) : 'https://' );
				if ( null === url ) {
					return;
				}
				if ( '' === url.trim() ) {
					document.execCommand( 'unlink' );
				} else if ( current && document.getSelection().isCollapsed ) {
					current.setAttribute( 'href', url.trim() );
				} else if ( document.getSelection().isCollapsed ) {
					// Nothing selected: insert the address as the link text.
					document.execCommand( 'insertHTML', false, '<a href="' + escapeAttr( url.trim() ) + '">' + escapeText( url.trim() ) + '</a>' );
				} else {
					document.execCommand( 'createLink', false, url.trim() );
				}
			} else if ( 'unlink' === name ) {
				const current = linkAtCaret();
				if ( current && document.getSelection().isCollapsed ) {
					document.getSelection().selectAllChildren( current );
				}
				document.execCommand( 'unlink' );
			} else if ( 'br' === name ) {
				document.execCommand( 'insertLineBreak' );
			} else {
				document.execCommand( 'styleWithCSS', false, false );
				document.execCommand( name );
			}

			save();
		}

		/**
		 * The link the caret or selection is in, if any.
		 *
		 * @return {HTMLAnchorElement|null} The link.
		 */
		function linkAtCaret() {
			const node = document.getSelection().anchorNode;
			const el = node && ( 1 === node.nodeType ? node : node.parentElement );
			const link = el && el.closest( 'a' );
			return link && editor.contains( link ) ? link : null;
		}

		/** Fill the editor from the textarea (plain text with line breaks becomes <br>). */
		function load() {
			const value = textarea.value;
			editor.innerHTML = /<[a-z]/i.test( value ) ? value : escapeText( value ).replace( /\r\n|\r|\n/g, '<br>' );
		}

		/** Copy the editor's HTML to the textarea, tidied: <b>/<i> become <strong>/<em>, blocks become line breaks. */
		function save() {
			if ( editor.hidden ) {
				return;
			}
			textarea.value = editor.innerHTML
				.replace( /<(\/?)b(\s[^>]*)?>/gi, '<$1strong>' )
				.replace( /<(\/?)i(\s[^>]*)?>/gi, '<$1em>' )
				.replace( /<\/(div|p)>\s*<(div|p)[^>]*>/gi, '<br>' )
				.replace( /<\/?(div|p|span)[^>]*>/gi, '' )
				.replace( /&nbsp;/g, ' ' )
				.replace( /(<br>)+$/i, '' )
				.trim();
		}
	}

	/**
	 * Escape text for HTML.
	 *
	 * @param {string} text Text.
	 * @return {string} Escaped text.
	 */
	function escapeText( text ) {
		return text.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
	}

	/**
	 * Escape text for an HTML attribute.
	 *
	 * @param {string} text Text.
	 * @return {string} Escaped text.
	 */
	function escapeAttr( text ) {
		return escapeText( text ).replace( /"/g, '&quot;' );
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
