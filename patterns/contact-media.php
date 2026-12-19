<?php
/**
 * Title: Kontakt – mapa a fotky salonu
 * Slug: vvoleman-theme/contact-media
 * Categories: vvoleman-theme
 * Keywords: kontakt, mapa, fotky
 * Description: Pravý sloupec stránky Kontakt: plocha s odkazem do map (místo ní jde vložit obrázek mapy) a dvě fotky salonu.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_photo = static function (): void {
	?>
<!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"vt-photo"} -->
<figure class="wp-block-image size-large vt-photo"><img alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->
	<?php
};
?>
<!-- wp:group {"className":"vt-contact-media","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group vt-contact-media"><!-- wp:group {"className":"vt-contact-map","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group vt-contact-map"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"map_url"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ukázat na mapě', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"16px"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><?php $vvoleman_theme_photo(); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $vvoleman_theme_photo(); ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
