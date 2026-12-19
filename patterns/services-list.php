<?php
/**
 * Title: Seznam masáží (stránka Masáže)
 * Slug: vvoleman-theme/services-list
 * Categories: vvoleman-theme, featured
 * Keywords: masáže, služby, seznam
 * Description: Masáže z obchodu (kategorie Masáže) pod sebou: kulatá fotka, krátký popis, ceny podle délky a tlačítka Rezervovat a Darovat jako poukaz.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_query = (string) wp_json_encode(
	array(
		'queryId'       => 21,
		'query'         => Vvoleman\Theme\massage_query( 100 ),
		'tagName'       => 'div',
		'displayLayout' => array(
			'type'          => 'list',
			'columns'       => 1,
			'shrinkColumns' => true,
		),
		'dimensions'    => array( 'widthType' => 'fill' ),
		'hideControls'  => array( 'inherit' ),
		'className'     => 'vt-services-list__items',
	)
);
?>
<!-- wp:group {"align":"wide","className":"vt-services-list","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide vt-services-list"><!-- wp:woocommerce/product-collection <?php echo $vvoleman_theme_query; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku. ?> -->
<div class="wp-block-woocommerce-product-collection vt-services-list__items"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"vt-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group vt-service-row"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"className":"vt-circle vt-circle--200"} /-->

<!-- wp:group {"className":"vt-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-service-row__text"><!-- wp:post-title {"level":2,"className":"vt-service-row__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:post-excerpt {"className":"vt-service-row__desc","__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->

<!-- wp:vvoleman-core/service-prices {"className":"vt-service__meta"} /--></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"vt-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons vt-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"core/post-data","args":{"field":"link"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Darovat jako poukaz', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->

<!-- wp:paragraph {"className":"vt-note"} -->
<p class="vt-note">
<?php
echo wp_kses(
	sprintf( /* translators: %s: odkaz na ceník. */ __( '<strong>Párová a víkendová masáž</strong> a ceny pro zákazníky nad 60 let najdete v <a href="%s">ceníku</a>.', 'vvoleman-masaze' ), esc_url( home_url( '/cenik/' ) ) ),
	array(
		'strong' => array(),
		'a'      => array( 'href' => array() ),
	)
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
