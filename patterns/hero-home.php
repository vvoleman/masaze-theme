<?php
/**
 * Title: Úvod – hero s fotkou
 * Slug: vvoleman-theme/hero-home
 * Categories: vvoleman-theme, banner
 * Keywords: hero, úvod, fotka
 * Description: Fotka přes celou šířku, nadpis s růžovým zvýrazněním, text a tlačítko na rezervace.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:vvoleman-theme/hero {"align":"full"} -->
<!-- wp:group {"className":"vt-hero__row","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group vt-hero__row"><!-- wp:group {"className":"vt-hero__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-hero__text"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo wp_kses( __( 'Postará se o vás masážní studio filipínské masérky <strong>Anny Lou</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Thajské a relaxační masáže na Mírovém náměstí v Ústí nad Labem.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat termín', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<!-- /wp:vvoleman-theme/hero -->
