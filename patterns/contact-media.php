<?php
/**
 * Title: Kontakt – mapa a fotky salonu
 * Slug: annalou/contact-media
 * Categories: annalou
 * Keywords: kontakt, mapa, fotky
 * Description: Pravý sloupec stránky Kontakt: plocha s odkazem do map (místo ní jde vložit obrázek mapy) a dvě fotky salonu.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_photo = static function (): void {
	?>
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"annalou-photo"} -->
<figure class="wp-block-image size-large annalou-photo"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
	<?php
};
?>
<!-- wp:group {"className":"annalou-contact-media","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group annalou-contact-media"><!-- wp:group {"className":"annalou-contact-map","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group annalou-contact-map"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"map_url"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ukázat na mapě', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"16px"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><?php $annalou_photo(); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $annalou_photo(); ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
