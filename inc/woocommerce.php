<?php
/**
 * Úpravy WooCommerce, které patří šabloně (vzhled formuláře produktu).
 *
 * @package AnnaLou
 */

declare(strict_types=1);

namespace AnnaLou\Theme;

defined( 'ABSPATH' ) || exit;

const POPULAR_TAG = 'nejoblibenejsi';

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

// Variabilní produkt (poukaz s délkami) má v kartách tlačítko „Vybrat délku“.
add_filter(
	'woocommerce_product_add_to_cart_text',
	static function ( string $text, \WC_Product $product ): string {
		return $product->is_type( 'variable' ) ? __( 'Vybrat délku', 'annalou' ) : $text;
	},
	10,
	2
);

// Produkt se štítkem (tagem) „nejoblibenejsi“ má v kartě obchodu odznak „Nejoblíbenější“.
add_filter(
	'render_block_woocommerce/product-image',
	static function ( string $content, array $block, \WP_Block $instance ): string {
		$class = $block['attrs']['className'] ?? '';
		$id    = (int) ( $instance->context['postId'] ?? 0 );
		if ( ! is_string( $class ) || ! str_contains( $class, 'annalou-card-image' ) || ! $id ) {
			return $content;
		}
		if ( ! has_term( POPULAR_TAG, 'product_tag', $id ) ) {
			return $content;
		}
		$badge = '<span class="annalou-card-badge">' . esc_html__( 'Nejoblíbenější', 'annalou' ) . '</span>';
		return (string) preg_replace( '/^(\s*<[^>]+>)/', '$1' . $badge, $content, 1 );
	},
	10,
	3
);

// Obchod: 9 poukazů na stránku (3 × 3 jako v návrhu).
add_filter( 'loop_shop_per_page', static fn (): int => 9 );

// Řazení „Doporučené“ = pořadí produktů nastavené v administraci.
add_filter(
	'woocommerce_catalog_orderby',
	static function ( array $options ): array {
		if ( isset( $options['menu_order'] ) ) {
			$options['menu_order'] = __( 'Řadit: Doporučené', 'annalou' );
		}
		return $options;
	}
);

// Košík a pokladna: popisky v blocích WooCommerce (filtry registerCheckoutFilters).
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! function_exists( 'is_cart' ) || ! ( is_cart() || is_checkout() ) ) {
			return;
		}
		$version = (string) wp_get_theme()->get( 'Version' );
		wp_enqueue_script( 'annalou-checkout-filters', get_theme_file_uri( 'assets/js/checkout-filters.js' ), array( 'wc-blocks-checkout', 'wp-i18n' ), $version, array( 'in_footer' => true ) );
	}
);
