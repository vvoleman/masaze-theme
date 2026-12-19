<?php
/**
 * Title: Stránka nenalezena (404)
 * Slug: annalou/404
 * Categories: annalou
 * Inserter: no
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/darkove-poukazy/' );

$annalou_cards = array(
	array( __( 'Masáže', 'annalou' ), home_url( '/masaze/' ), __( 'Co u nás nabízíme a pro koho je která masáž.', 'annalou' ) ),
	array( __( 'Ceník', 'annalou' ), home_url( '/cenik/' ), __( 'Ceny za 30, 60 a 90 minut a storno podmínky.', 'annalou' ) ),
	array( __( 'Dárkové poukazy', 'annalou' ), $annalou_shop_url, __( 'Masáž jako dárek, poukaz přijde e-mailem.', 'annalou' ) ),
	array( __( 'Kontakt', 'annalou' ), home_url( '/kontakt/' ), __( 'Adresa, telefon a otevírací doba.', 'annalou' ) ),
);
?>
<!-- wp:group {"className":"annalou-page-header","style":{"spacing":{"padding":{"top":"56px","bottom":"110px"},"blockGap":"16px"}},"gradient":"page-header","textColor":"white","layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group annalou-page-header has-white-color has-page-header-gradient-background has-text-color has-background" style="padding-top:56px;padding-bottom:110px"><!-- wp:paragraph {"className":"annalou-tag"} -->
<p class="annalou-tag"><?php esc_html_e( 'Chyba 404', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php echo wp_kses( __( 'Tahle stránka si dala <strong>pauzu</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-page-header__lead"} -->
<p class="annalou-page-header__lead"><?php esc_html_e( 'Stránku, kterou hledáte, jsme nenašli. Možná se přesunula při úpravě webu. Zkuste některý z odkazů níže, nebo nám zavolejte.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"16px"},"blockGap":"14px"}}} -->
<div class="wp-block-buttons" style="margin-top:16px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Zpět na úvod', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"phone_href"}},"text":{"source":"annalou/site-info","args":{"key":"phone"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Zavolat', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px"},"blockGap":"32px"}},"layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group" style="padding-top:24px"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'Kam <strong>dál</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"220px"},"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-group">
<?php
foreach ( $annalou_cards as $annalou_card ) :
	?>
	<!-- wp:group {"className":"annalou-card","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-card"><!-- wp:paragraph {"className":"annalou-label","fontSize":"large"} -->
<p class="annalou-label has-large-font-size"><a href="<?php echo esc_url( $annalou_card[1] ); ?>"><?php echo esc_html( $annalou_card[0] ); ?> →</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $annalou_card[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
