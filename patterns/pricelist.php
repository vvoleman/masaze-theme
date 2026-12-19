<?php
/**
 * Title: Ceník masáží (tabulka a boční panel)
 * Slug: annalou/pricelist
 * Categories: annalou, text
 * Keywords: ceník, ceny, tabulka
 * Description: Tabulka cen (30/60/90 min) se stylem „Ceník“ a boční panel se stornem, poukazem a permanentkami.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/darkove-poukazy/' );
?>
<!-- wp:columns {"align":"wide","className":"annalou-pricelist","style":{"spacing":{"blockGap":{"left":"56px","top":"40px"}}}} -->
<div class="wp-block-columns alignwide annalou-pricelist"><!-- wp:column {"width":""} -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-pricelist"} -->
<figure class="wp-block-table is-style-pricelist"><table><thead><tr><th><?php esc_html_e( 'Masáž', 'annalou' ); ?></th><th>30 min</th><th>60 min</th><th>90 min</th></tr></thead><tbody><tr><td><strong><?php esc_html_e( 'Tradiční thajská masáž', 'annalou' ); ?></strong><br><small><?php esc_html_e( 'suchá, bez oleje', 'annalou' ); ?></small></td><td>—</td><td>1 000</td><td>1 500</td></tr><tr><td><strong><?php esc_html_e( 'Thajská olejová masáž', 'annalou' ); ?></strong><br><small><?php esc_html_e( 'nejoblíbenější', 'annalou' ); ?></small></td><td>—</td><td>1 000</td><td>1 500</td></tr><tr><td><strong><?php esc_html_e( 'Reflexní masáž nohou', 'annalou' ); ?></strong></td><td>600</td><td>1 000</td><td>—</td></tr><tr><td><strong><?php esc_html_e( 'Indická masáž hlavy', 'annalou' ); ?></strong></td><td>600</td><td>1 000</td><td>—</td></tr><tr><td><strong><?php esc_html_e( 'Masáž zad a šíje', 'annalou' ); ?></strong></td><td>600</td><td>1 000</td><td>—</td></tr><tr><td><strong><?php esc_html_e( 'Sportovní masáž', 'annalou' ); ?></strong></td><td>—</td><td>1 000</td><td>1 500</td></tr><tr><td><strong><?php esc_html_e( 'Havajská masáž', 'annalou' ); ?></strong></td><td>—</td><td>1 000</td><td>1 500</td></tr><tr><td><strong><?php esc_html_e( 'Manuální lymfodrenáž', 'annalou' ); ?></strong></td><td>—</td><td>1 000</td><td>1 500</td></tr><tr><td><strong><?php esc_html_e( 'Masáž těhotných', 'annalou' ); ?></strong></td><td>—</td><td>1 000</td><td>1 500</td></tr><tr><td><strong><?php esc_html_e( 'Masáž lávovými kameny', 'annalou' ); ?></strong></td><td>—</td><td>1 500</td><td>1 800</td></tr><tr><td><strong><?php esc_html_e( 'Baňkování', 'annalou' ); ?></strong></td><td>1 000</td><td>—</td><td>—</td></tr><tr><td><strong><?php esc_html_e( 'Medová masáž zad', 'annalou' ); ?></strong></td><td>1 000</td><td>—</td><td>—</td></tr><tr><td><strong><?php esc_html_e( 'Kraniosakrální terapie', 'annalou' ); ?></strong></td><td>1 500</td><td>—</td><td>—</td></tr><tr><td><strong><?php esc_html_e( 'Párová masáž dle výběru', 'annalou' ); ?></strong><br><small><?php esc_html_e( '2 osoby současně', 'annalou' ); ?></small></td><td>—</td><td>3 000</td><td>4 000</td></tr><tr><td><strong><?php esc_html_e( 'Víkendová masáž', 'annalou' ); ?></strong><br><small><?php esc_html_e( 'so–ne', 'annalou' ); ?></small></td><td>—</td><td>1 500</td><td>2 000</td></tr><tr><td><strong><?php esc_html_e( 'Zákazníci nad 60 let', 'annalou' ); ?></strong><br><small><?php esc_html_e( 'thajské masáže dle výběru', 'annalou' ); ?></small></td><td>500</td><td>900</td><td>1 300</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"340px","className":"annalou-aside","style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-column annalou-aside" style="flex-basis:340px"><!-- wp:group {"className":"annalou-card","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Storno <strong>podmínky</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses( __( 'Objednávky jsou závazné. Zrušit nebo přesunout termín můžete nejpozději <strong>24 hodin předem</strong>. V den masáže už to nejde a záloha nebo vstup propadá.', 'annalou' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-card is-accent","style":{"spacing":{"blockGap":"14px"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-card is-accent has-white-color has-primary-background-color has-text-color has-background"><!-- wp:heading {"level":3,"textColor":"white"} -->
<h3 class="wp-block-heading has-white-color has-text-color"><?php echo wp_kses( __( 'Darujte <strong>masáž</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( 'Každou masáž z ceníku koupíte i jako dárkový poukaz.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-inverse"} -->
<div class="wp-block-button is-style-inverse"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Koupit poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-card","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-card"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><strong><?php esc_html_e( 'Permanentky', 'annalou' ); ?></strong></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php esc_html_e( '5 nebo 10 vstupů, přenosné, platnost 6 měsíců.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-link-strong"} -->
<p class="annalou-link-strong"><a href="<?php echo esc_url( home_url( '/permanentky/' ) ); ?>"><?php esc_html_e( 'Ceník permanentek', 'annalou' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
