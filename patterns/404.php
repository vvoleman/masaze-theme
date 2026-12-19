<?php
/**
 * Title: Stránka nenalezena (404)
 * Slug: vvoleman-theme/404
 * Categories: vvoleman-theme
 * Inserter: no
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/darkove-poukazy/' );

$vvoleman_theme_cards = array(
	array( __( 'Masáže', 'vvoleman-masaze' ), home_url( '/masaze/' ), __( 'Co u nás nabízíme a pro koho je která masáž.', 'vvoleman-masaze' ) ),
	array( __( 'Ceník', 'vvoleman-masaze' ), home_url( '/cenik/' ), __( 'Ceny za 30, 60 a 90 minut a storno podmínky.', 'vvoleman-masaze' ) ),
	array( __( 'Dárkové poukazy', 'vvoleman-masaze' ), $vvoleman_theme_shop_url, __( 'Masáž jako dárek, poukaz přijde e-mailem.', 'vvoleman-masaze' ) ),
	array( __( 'Kontakt', 'vvoleman-masaze' ), home_url( '/kontakt/' ), __( 'Adresa, telefon a otevírací doba.', 'vvoleman-masaze' ) ),
);
?>
<!-- wp:group {"className":"vt-page-header vt-404-hero","style":{"spacing":{"padding":{"top":"96px","bottom":"150px"}}},"gradient":"page-header","textColor":"white","layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group vt-page-header vt-404-hero has-white-color has-page-header-gradient-background has-text-color has-background" style="padding-top:96px;padding-bottom:150px"><!-- wp:group {"style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"vt-tag"} -->
<p class="vt-tag"><?php esc_html_e( 'Chyba 404', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<h1 class="wp-block-heading" style="margin-top:0;margin-bottom:0"><?php echo wp_kses( __( 'Tahle stránka si dala <strong>pauzu</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"vt-page-header__lead"} -->
<p class="vt-page-header__lead"><?php esc_html_e( 'Stránku, kterou hledáte, jsme nenašli. Možná se přesunula při úpravě webu. Zkuste některý z odkazů níže, nebo nám zavolejte.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"},"blockGap":"14px"}}} -->
<div class="wp-block-buttons" style="margin-top:32px"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Zpět na úvod', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"phone_href"}},"text":{"source":"vvoleman-core/site-info","args":{"key":"phone"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Zavolat', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"24px"},"blockGap":"24px"}},"layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group" style="padding-top:24px"><!-- wp:heading {"style":{"typography":{"fontSize":"28px","lineHeight":"36px"}}} -->
<h2 class="wp-block-heading" style="font-size:28px;line-height:36px"><?php echo wp_kses( __( 'Kam <strong>dál</strong>', 'vvoleman-masaze' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"220px"},"style":{"spacing":{"blockGap":"20px"}}} -->
<div class="wp-block-group">
<?php
foreach ( $vvoleman_theme_cards as $vvoleman_theme_card ) :
	?>
	<!-- wp:group {"className":"vt-card vt-link-card","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group vt-card vt-link-card"><!-- wp:paragraph {"className":"vt-link-card__title"} -->
<p class="vt-link-card__title"><a href="<?php echo esc_url( $vvoleman_theme_card[1] ); ?>"><?php echo esc_html( $vvoleman_theme_card[0] ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","className":"vt-link-card__text"} -->
<p class="vt-link-card__text has-muted-color has-text-color"><?php echo esc_html( $vvoleman_theme_card[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
