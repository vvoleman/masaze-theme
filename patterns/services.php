<?php
/**
 * Title: Úvod – Naše masáže (výběr služeb)
 * Slug: annalou/services
 * Categories: annalou, featured
 * Keywords: masáže, služby, ceník
 * Description: Doporučené masáže z obchodu (hvězdička u produktu) v mřížce s malou kulatou fotkou, popisem a cenami, odkaz na ceník.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_query = (string) wp_json_encode(
	array(
		'queryId'       => 22,
		'query'         => AnnaLou\Theme\massage_query( 9, true ),
		'tagName'       => 'div',
		'displayLayout' => array(
			'type'          => 'flex',
			'columns'       => 3,
			'shrinkColumns' => true,
		),
		'dimensions'    => array( 'widthType' => 'fill' ),
		'hideControls'  => array( 'inherit' ),
		'className'     => 'annalou-services__grid',
	)
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"annalou-services","style":{"spacing":{"padding":{"top":"88px","bottom":"88px"},"blockGap":"48px"}},"backgroundColor":"pink-light","layout":{"type":"constrained","contentSize":"1160px"}} -->
<section class="wp-block-group alignfull annalou-services has-pink-light-background-color has-background" style="padding-top:88px;padding-bottom:88px"><!-- wp:group {"className":"annalou-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group annalou-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'Naše <strong>masáže</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-more"} -->
<p class="annalou-more"><a href="<?php echo esc_url( home_url( '/cenik/' ) ); ?>"><?php echo wp_kses( __( 'kompletní ceník <strong>zde…</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection <?php echo $annalou_query; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku. ?> -->
<div class="wp-block-woocommerce-product-collection annalou-services__grid"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true,"className":"annalou-circle annalou-circle--64"} /-->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:post-title {"level":3,"isLink":true,"className":"annalou-service__title","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":12,"className":"annalou-service__desc","__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->

<!-- wp:annalou/service-prices {"className":"annalou-service__meta"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->

<!-- wp:paragraph {"className":"annalou-services__extra"} -->
<p class="annalou-services__extra">
<?php
echo wp_kses(
	sprintf( /* translators: %s: odkaz na stránku Masáž až k vám. */ __( '<strong>Masáž až k vám:</strong> přijedeme domů, do hotelu nebo do firmy. <a href="%s">Více o výjezdech</a>', 'annalou' ), esc_url( home_url( '/masaz-az-k-vam/' ) ) ),
	array(
		'strong' => array(),
		'a'      => array( 'href' => array() ),
	)
);
?>
</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
