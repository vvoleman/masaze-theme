<?php
/**
 * Title: Zůstaňte v kontaktu (tmavý kontaktní blok)
 * Slug: vvoleman-theme/contact-section
 * Categories: vvoleman-theme, footer
 * Inserter: no
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","className":"vt-contact-section","style":{"spacing":{"padding":{"top":"88px","bottom":"72px"},"margin":{"top":"108px"}}},"backgroundColor":"dark","layout":{"type":"constrained","contentSize":"1160px"}} -->
<section class="wp-block-group vt-contact-section has-dark-background-color has-background" style="margin-top:108px;padding-top:88px;padding-bottom:72px"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"vt-contact-section__tab"} -->
<p class="vt-contact-section__tab"><?php esc_html_e( 'Zůstaňte v kontaktu', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"48px","top":"48px"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Kontaktujte <strong>nás</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:vvoleman-core/contact-card /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Otevírací <strong>doba</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:vvoleman-core/opening-hours {"showNote":true} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat termín', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"vt-placeholder","layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group vt-placeholder"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"map_url"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ukázat na mapě', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
