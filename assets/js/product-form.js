/**
 * Detail produktu: progressive enhancement formuláře WooCommerce.
 *
 * - Výběr varianty (délky) jako dlaždice s cenou. Původní <select> zůstává v DOM,
 *   WooCommerce s ním dál pracuje; bez JS se ukáže on.
 * - Tlačítka − / + u množství.
 * - Cena v tlačítku „Přidat do košíku“ podle varianty a množství.
 */
( function ( $, config ) {
	'use strict';

	const format = ( amount ) => {
		const fixed = Number( amount ).toFixed( config.decimals );
		const [ int, dec ] = fixed.split( '.' );
		const number = int.replace( /\B(?=(\d{3})+(?!\d))/g, config.thousand ) + ( dec ? config.decimal + dec : '' );
		return config.format.replace( '%1$s', config.symbol ).replace( '%2$s', number ).replace( /&nbsp;/g, ' ' );
	};

	function tiles( form, variations ) {
		form.querySelectorAll( '.variations select' ).forEach( ( select, index ) => {
			const attribute = select.dataset.attribute_name || select.name;
			const row = select.closest( 'tr' ) || select.parentElement;
			const label = row.querySelector( 'label' );
			const group = document.createElement( 'div' );

			if ( label ) {
				label.id = label.id || `annalou-attr-${ index }`;
				group.setAttribute( 'aria-labelledby', label.id );
			}
			group.className = 'annalou-tiles';
			group.setAttribute( 'role', 'radiogroup' );

			Array.from( select.options )
				.filter( ( option ) => option.value )
				.forEach( ( option ) => {
					const variation =
						variations.find( ( v ) => v.attributes[ attribute ] === option.value ) ||
						variations.find( ( v ) => v.attributes[ attribute ] === '' );
					const tile = document.createElement( 'label' );
					tile.className = 'annalou-tile';
					tile.innerHTML = '<input type="radio"><span class="annalou-tile__name"></span><span class="annalou-tile__price"></span>';

					const radio = tile.querySelector( 'input' );
					radio.name = `annalou-tile-${ attribute }`;
					radio.value = option.value;
					tile.querySelector( '.annalou-tile__name' ).textContent = option.text;
					tile.querySelector( '.annalou-tile__price' ).textContent = variation ? format( variation.display_price ) : '';
					radio.addEventListener( 'change', () => {
						select.value = option.value;
						$( select ).trigger( 'change' );
					} );
					group.appendChild( tile );
				} );

			const sync = () => group.querySelectorAll( 'input' ).forEach( ( radio ) => {
				radio.checked = radio.value === select.value;
			} );
			$( select ).on( 'change', sync );

			select.hidden = true;
			select.setAttribute( 'aria-hidden', 'true' );
			select.tabIndex = -1;
			row.classList.add( 'has-tiles' );
			select.after( group );

			if ( ! select.value && select.options.length > 1 ) {
				select.value = Array.from( select.options ).find( ( option ) => option.value ).value;
				$( select ).trigger( 'change' );
			}
			sync();
		} );
	}

	function stepper( form ) {
		form.querySelectorAll( '.quantity input.qty' ).forEach( ( input ) => {
			if ( input.type === 'hidden' ) {
				return;
			}
			const make = ( text, label, delta ) => {
				const button = document.createElement( 'button' );
				button.type = 'button';
				button.className = 'annalou-qty__btn';
				button.textContent = text;
				button.setAttribute( 'aria-label', label );
				button.addEventListener( 'click', () => {
					const step = Number( input.step ) || 1;
					const min = input.min === '' ? 1 : Number( input.min );
					const max = input.max === '' ? Infinity : Number( input.max );
					input.value = Math.min( max, Math.max( min, ( Number( input.value ) || min ) + delta * step ) );
					$( input ).trigger( 'change' );
				} );
				return button;
			};
			input.closest( '.quantity' ).classList.add( 'annalou-qty' );
			input.before( make( '−', config.i18n.less, -1 ) );
			input.after( make( '+', config.i18n.more, 1 ) );
		} );
	}

	function buttonPrice( form ) {
		const button = form.querySelector( '.single_add_to_cart_button' );
		const qty = form.querySelector( 'input.qty' );
		if ( ! button ) {
			return;
		}
		const price = document.createElement( 'span' );
		price.className = 'annalou-add__price';
		button.append( price );

		let unit = 0;
		const render = () => {
			price.textContent = unit ? format( unit * ( Number( qty?.value ) || 1 ) ) : '';
		};
		$( form )
			.on( 'found_variation', ( event, variation ) => {
				unit = variation.display_price;
				render();
			} )
			.on( 'reset_data', () => {
				unit = 0;
				render();
			} );
		$( qty ).on( 'change input', render );
	}

	$( () => {
		document.querySelectorAll( 'form.variations_form' ).forEach( ( form ) => {
			let variations = [];
			try {
				variations = JSON.parse( form.dataset.product_variations || '[]' ) || [];
			} catch ( e ) {}
			buttonPrice( form );
			stepper( form );
			if ( Array.isArray( variations ) && variations.length ) {
				tiles( form, variations );
			}
		} );
	} );
} )( window.jQuery, window.annalouProductForm );
