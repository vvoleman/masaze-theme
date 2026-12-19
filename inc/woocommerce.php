<?php
/**
 * Úpravy WooCommerce, které patří šabloně (vzhled formuláře produktu).
 *
 * @package AnnaLou
 */

declare(strict_types=1);

namespace AnnaLou\Theme;

defined( 'ABSPATH' ) || exit;

// Detail produktu: dlaždice délek, − / + u množství a cena v tlačítku (progressive enhancement).
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		$version = (string) wp_get_theme()->get( 'Version' );
		wp_enqueue_script( 'annalou-product-form', get_theme_file_uri( 'assets/js/product-form.js' ), array( 'jquery', 'wc-add-to-cart-variation' ), $version, array( 'in_footer' => true ) );
		wp_add_inline_script(
			'annalou-product-form',
			'window.annalouProductForm = ' . wp_json_encode(
				array(
					'format'   => html_entity_decode( get_woocommerce_price_format(), ENT_QUOTES ),
					'symbol'   => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES ),
					'decimals' => wc_get_price_decimals(),
					'decimal'  => wc_get_price_decimal_separator(),
					'thousand' => wc_get_price_thousand_separator(),
					'i18n'     => array(
						'less' => __( 'Méně kusů', 'annalou' ),
						'more' => __( 'Více kusů', 'annalou' ),
					),
				)
			) . ';',
			'before'
		);
	}
);
