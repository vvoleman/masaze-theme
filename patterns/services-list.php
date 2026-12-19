<?php
/**
 * Title: Seznam masáží (stránka Masáže)
 * Slug: annalou/services-list
 * Categories: annalou, featured
 * Keywords: masáže, služby, seznam
 * Description: Masáže z obchodu (kategorie Masáže) pod sebou: kulatá fotka, krátký popis, ceny podle délky a tlačítka Rezervovat a Darovat jako poukaz.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_query = (string) wp_json_encode(
	array(
		'queryId'       => 21,
		'query'         => AnnaLou\Theme\massage_query( 100 ),
		'tagName'       => 'div',
		'displayLayout' => array(
			'type'          => 'list',
			'columns'       => 1,
			'shrinkColumns' => true,
		),
		'dimensions'    => array( 'widthType' => 'fill' ),
		'hideControls'  => array( 'inherit' ),
		'className'     => 'annalou-services-list__items',
	)
);
?>
<!-- wp:group {"align":"wide","className":"annalou-services-list","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide annalou-services-list"><!-- wp:woocommerce/product-collection <?php echo $annalou_query; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku. ?> -->
<div class="wp-block-woocommerce-product-collection annalou-services-list__items"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"className":"annalou-circle annalou-circle--200"} /-->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:post-title {"level":2,"className":"annalou-service-row__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:post-excerpt {"className":"annalou-service-row__desc","__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->

<!-- wp:annalou/service-prices {"className":"annalou-service__meta"} /--></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"core/post-data","args":{"field":"link"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->

<!-- wp:paragraph {"className":"annalou-note"} -->
<p class="annalou-note">
<?php
echo wp_kses(
	sprintf( /* translators: %s: odkaz na ceník. */ __( '<strong>Párová a víkendová masáž</strong> a ceny pro zákazníky nad 60 let najdete v <a href="%s">ceníku</a>.', 'annalou' ), esc_url( home_url( '/cenik/' ) ) ),
	array(
		'strong' => array(),
		'a'      => array( 'href' => array() ),
	)
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
