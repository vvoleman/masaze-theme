<?php
/**
 * Title: Ceník masáží (tabulka a boční panel)
 * Slug: vvoleman-theme/pricelist
 * Categories: vvoleman-theme, text
 * Keywords: ceník, ceny, tabulka
 * Description: Ceník z produktů v kategorii Masáže (blok Ceník z produktů), poznámka k párové a víkendové masáži a boční panel se stornem, poukazem a permanentkami.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/darkove-poukazy/' );
?>
<!-- wp:columns {"align":"wide","className":"vt-pricelist","style":{"spacing":{"blockGap":{"left":"56px","top":"40px"}}}} -->
<div class="wp-block-columns alignwide vt-pricelist"><!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:vvoleman-core/price-table {"category":"masaze"} /-->

<!-- wp:paragraph {"className":"vt-note"} -->
<p class="vt-note"><?php echo wp_kses( __( '<strong>Párová a víkendová masáž</strong>: párová pro 2 osoby současně 60 min 3 000 Kč, 90 min 4 000 Kč. Víkendová (so–ne) 60 min 1 500 Kč, 90 min 2 000 Kč. Zákazníci nad 60 let mají thajské masáže od 500 Kč.', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"340px","className":"vt-aside","style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-column vt-aside" style="flex-basis:340px"><!-- wp:group {"className":"vt-card","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Storno <strong>podmínky</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses( __( 'Objednávky jsou závazné. Zrušit nebo přesunout termín můžete nejpozději <strong>24 hodin předem</strong>. V den masáže už to nejde a záloha nebo vstup propadá.', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vt-card is-accent","style":{"spacing":{"blockGap":"14px"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-card is-accent has-white-color has-primary-background-color has-text-color has-background"><!-- wp:heading {"level":3,"textColor":"white"} -->
<h3 class="wp-block-heading has-white-color has-text-color"><?php echo wp_kses( __( 'Darujte <strong>masáž</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Každou masáž z ceníku koupíte i jako dárkový poukaz.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-inverse"} -->
<div class="wp-block-button is-style-inverse"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $vvoleman_theme_shop_url ); ?>"><?php esc_html_e( 'Koupit poukaz', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vt-card","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><strong><?php esc_html_e( 'Permanentky', 'vvoleman-masaze' ); ?></strong></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( '5 nebo 10 vstupů, přenosné, platnost 6 měsíců.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vt-link-strong"} -->
<p class="vt-link-strong"><a href="<?php echo esc_url( home_url( '/permanentky/' ) ); ?>"><?php esc_html_e( 'Ceník permanentek', 'vvoleman-masaze' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
