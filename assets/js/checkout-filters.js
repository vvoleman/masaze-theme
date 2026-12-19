/**
 * Košík a pokladna (bloky WooCommerce): popisky podle návrhu přes oficiální filtry.
 * Poukazy se nedoručují poštou, takže „Odhadovaný součet“ je rovnou konečná částka.
 */
( function () {
	const { registerCheckoutFilters } = window.wc.blocksCheckout;
	const { __ } = window.wp.i18n;

	registerCheckoutFilters( 'annalou', {
		totalLabel: () => __( 'Celkem', 'annalou' ),
	} );
} )();
