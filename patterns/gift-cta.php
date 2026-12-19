<?php
/**
 * Title: Darujte masáž (magenta pruh)
 * Slug: vvoleman-theme/gift-cta
 * Categories: vvoleman-theme, call-to-action
 * Keywords: poukaz, dárek, obchod
 * Description: Výrazný magenta pruh s odkazem na dárkové poukazy.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/darkove-poukazy/' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vt-gift","style":{"spacing":{"padding":{"top":"72px","bottom":"72px"}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained","contentSize":"1160px"}} -->
<section class="wp-block-group alignfull vt-gift has-white-color has-primary-background-color has-text-color has-background" style="padding-top:72px;padding-bottom:72px"><!-- wp:group {"style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"vt-gift__text","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-gift__text"><!-- wp:heading {"textColor":"white"} -->
<h2 class="wp-block-heading has-white-color has-text-color"><?php echo wp_kses( __( 'Darujte <strong>masáž</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dárkový poukaz na masáž, permanentku nebo libovolnou částku. Zaplatíte převodem a poukaz vám přijde e-mailem jako PDF.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-inverse"} -->
<div class="wp-block-button is-style-inverse"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $vvoleman_theme_shop_url ); ?>"><?php esc_html_e( 'Koupit dárkový poukaz', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
