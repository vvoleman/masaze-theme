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
<!-- wp:group {"className":"annalou-page-header annalou-404-hero","style":{"spacing":{"padding":{"top":"96px","bottom":"150px"}}},"gradient":"page-header","textColor":"white","layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group annalou-page-header annalou-404-hero has-white-color has-page-header-gradient-background has-text-color has-background" style="padding-top:96px;padding-bottom:150px"><!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"annalou-tag"} -->
<p class="annalou-tag"><?php esc_html_e( 'Chyba 404', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php echo wp_kses( __( 'Tahle stránka si dala <strong>pauzu</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-page-header__lead"} -->
<p class="annalou-page-header__lead"><?php esc_html_e( 'Stránku, kterou hledáte, jsme nenašli. Možná se přesunula při úpravě webu. Zkuste některý z odkazů níže, nebo nám zavolejte.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"},"blockGap":"14px"}}} -->
<div class="wp-block-buttons" style="margin-top:32px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Zpět na úvod', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"phone_href"}},"text":{"source":"annalou/site-info","args":{"key":"phone"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Zavolat', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px"},"blockGap":"24px"}},"layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group" style="padding-top:24px"><!-- wp:heading {"style":{"typography":{"fontSize":"28px","lineHeight":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:28px;line-height:36px"><?php echo wp_kses( __( 'Kam <strong>dál</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"220px"},"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-group">
<?php
foreach ( $annalou_cards as $annalou_card ) :
	?>
	<!-- wp:group {"className":"annalou-card annalou-link-card","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-card annalou-link-card"><!-- wp:paragraph {"className":"annalou-link-card__title"} -->
<p class="annalou-link-card__title"><a href="<?php echo esc_url( $annalou_card[1] ); ?>"><?php echo esc_html( $annalou_card[0] ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","className":"annalou-link-card__text"} -->
<p class="annalou-link-card__text has-muted-color has-text-color"><?php echo esc_html( $annalou_card[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
