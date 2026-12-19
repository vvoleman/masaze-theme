<?php
/**
 * Title: Časté dotazy k poukazům (detail produktu)
 * Slug: annalou/product-faq
 * Categories: annalou, text
 * Keywords: faq, dotazy, poukaz
 * Inserter: yes
 * Description: Nadpis s telefonem vlevo, rozbalovací odpovědi vpravo. Používá šablona detailu produktu.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

// Platnost poukazu se nastavuje v pluginu vvoleman-vouchers (WooCommerce → Nastavení → Produkty → Dárkové poukazy).
$annalou_validity = function_exists( 'Vvoleman\\Vouchers\\validity_label' ) ? \Vvoleman\Vouchers\validity_label() : __( '12 měsíců', 'annalou' );

$annalou_faq   = array(
	__( 'Jak a kdy poukaz dostanu?', 'annalou' )          => __( 'Po objednávce vám pošleme platební údaje a QR kód. Jakmile platba dorazí na účet, pošleme poukaz jako PDF e-mailem, obvykle do 1 pracovního dne.', 'annalou' ),
	__( 'Jak dlouho poukaz platí?', 'annalou' )           => sprintf(
		/* translators: %s: platnost poukazu, např. „12 měsíců“. */
		__( '%s od zaplacení. Po vypršení lze platnost prodloužit za 100 Kč.', 'annalou' ),
		$annalou_validity
	),
	__( 'Jak si obdarovaný objedná termín?', 'annalou' )  => __( 'Online přes rezervační systém, nebo telefonicky. Při rezervaci uvede kód poukazu. Objednejte se ideálně 7 dní předem a nejpozději 14 dní před koncem platnosti.', 'annalou' ),
	__( 'Můžu termín zrušit nebo přesunout?', 'annalou' ) => __( 'Ano, nejpozději 1 den před masáží. V den masáže už to nejde a poukaz propadá.', 'annalou' ),
	__( 'Musí se poukaz tisknout?', 'annalou' )           => __( 'Ano, vytištěný poukaz se odevzdává při masáži. Nelze ho vyměnit za hotovost.', 'annalou' ),
);
$annalou_first = true;
?>
<!-- wp:group {"tagName":"section","className":"annalou-faq","style":{"spacing":{"padding":{"top":"80px"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group annalou-faq" style="padding-top:80px"><!-- wp:group {"className":"annalou-faq__intro","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group annalou-faq__intro"><!-- wp:heading {"className":"annalou-section-title"} -->
<h2 class="wp-block-heading annalou-section-title"><?php echo wp_kses( __( 'Časté <strong>dotazy</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-faq__lead"} -->
<p class="annalou-faq__lead"><?php esc_html_e( 'Nenašli jste odpověď? Zavolejte nám.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"phone_href"}},"text":{"source":"annalou/site-info","args":{"key":"phone"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Zavolat', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-faq__list","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-faq__list">
<?php foreach ( $annalou_faq as $annalou_question => $annalou_answer ) : ?>
<!-- wp:details <?php echo $annalou_first ? '{"showContent":true}' : ''; ?> -->
<details class="wp-block-details"<?php echo $annalou_first ? ' open' : ''; ?>><summary><?php echo esc_html( $annalou_question ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $annalou_answer ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
	<?php $annalou_first = false; ?>
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
