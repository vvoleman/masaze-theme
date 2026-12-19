<?php
/**
 * Pomocník pro patterny s masážemi: masáže jsou produkty WooCommerce v kategorii „Masáže“.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

namespace Vvoleman\Theme;

defined( 'ABSPATH' ) || exit;

const MASSAGE_CATEGORY = 'masaze';

/**
 * Dotaz bloku Product Collection na masáže (kategorie Masáže, pořadí jako v obchodě).
 *
 * @param int  $per_page Počet produktů.
 * @param bool $featured Jen doporučené produkty (hvězdička v administraci).
 * @return array<string, mixed>
 */
function massage_query( int $per_page, bool $featured = false ): array {
	$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', MASSAGE_CATEGORY, 'product_cat' ) : false;

	return array(
		'perPage'                       => $per_page,
		'pages'                         => 1,
		'offset'                        => 0,
		'postType'                      => 'product',
		'order'                         => 'asc',
		'orderBy'                       => 'menu_order',
		'search'                        => '',
		'exclude'                       => array(),
		'inherit'                       => false,
		'taxQuery'                      => $term instanceof \WP_Term ? array( 'product_cat' => array( $term->term_id ) ) : array(),
		'isProductCollectionBlock'      => true,
		'featured'                      => $featured,
		'woocommerceOnSale'             => false,
		'woocommerceStockStatus'        => array( 'instock', 'outofstock', 'onbackorder' ),
		'woocommerceAttributes'         => array(),
		'woocommerceHandPickedProducts' => array(),
		'filterable'                    => false,
	);
}
