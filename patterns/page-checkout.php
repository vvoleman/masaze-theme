<?php
/**
 * Title: Obsah stránky Pokladna
 * Slug: vvoleman-theme/page-checkout
 * Categories: vvoleman-theme
 * Inserter: no
 * Description: Blok pokladny podle návrhu: e-mail a jméno, platba převodem, poznámka, souhlas s podmínkami a souhrn.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_terms_url   = home_url( '/obchodni-podminky/' );
$vvoleman_theme_privacy_url = (string) get_privacy_policy_url();
$vvoleman_theme_privacy_url = '' !== $vvoleman_theme_privacy_url ? $vvoleman_theme_privacy_url : home_url( '/ochrana-osobnich-udaju/' );
$vvoleman_theme_terms_text  = sprintf(
	/* translators: 1: odkaz na obchodní podmínky, 2: odkaz na zásady ochrany osobních údajů. */
	__( 'Souhlasím s <a href="%1$s">obchodními podmínkami</a> a beru na vědomí <a href="%2$s">zpracování osobních údajů</a>.', 'vvoleman-masaze' ),
	esc_url( $vvoleman_theme_terms_url ),
	esc_url( $vvoleman_theme_privacy_url )
);

/**
 * Atributy bloku jako JSON pro komentář bloku (HTML v textu se escapuje jako unicode).
 *
 * @param array<string, mixed> $attributes Atributy.
 */
$vvoleman_theme_attrs = static fn ( array $attributes ): string => (string) wp_json_encode( $attributes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
$vvoleman_theme_json  = array_map(
	$vvoleman_theme_attrs,
	array(
		'contact' => array(
			'title'       => __( 'Kam pošleme poukaz', 'vvoleman-masaze' ),
			'description' => __( 'Sem přijdou platební údaje a pak PDF poukaz.', 'vvoleman-masaze' ),
		),
		'billing' => array(
			'title'       => __( 'Vaše údaje', 'vvoleman-masaze' ),
			'description' => '',
		),
		'payment' => array( 'title' => __( 'Platba', 'vvoleman-masaze' ) ),
		'terms'   => array(
			'checkbox'      => true,
			'showSeparator' => false,
			'text'          => $vvoleman_theme_terms_text,
		),
		'actions' => array(
			'placeOrderButtonLabel' => __( 'Objednat a zaplatit převodem', 'vvoleman-masaze' ),
			'priceSeparator'        => '–',
		),
	)
);
?>
<!-- wp:woocommerce/checkout {"showFormStepNumbers":true,"className":"vt-checkout"} -->
<div class="wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading vt-checkout"><!-- wp:woocommerce/checkout-fields-block -->
<div class="wp-block-woocommerce-checkout-fields-block"><!-- wp:woocommerce/checkout-express-payment-block -->
<div class="wp-block-woocommerce-checkout-express-payment-block"></div>
<!-- /wp:woocommerce/checkout-express-payment-block -->

<!-- wp:woocommerce/checkout-contact-information-block <?php echo $vvoleman_theme_json['contact']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku (wp_json_encode s JSON_HEX_*). ?> -->
<div class="wp-block-woocommerce-checkout-contact-information-block"></div>
<!-- /wp:woocommerce/checkout-contact-information-block -->

<!-- wp:woocommerce/checkout-shipping-method-block -->
<div class="wp-block-woocommerce-checkout-shipping-method-block"></div>
<!-- /wp:woocommerce/checkout-shipping-method-block -->

<!-- wp:woocommerce/checkout-pickup-options-block -->
<div class="wp-block-woocommerce-checkout-pickup-options-block"></div>
<!-- /wp:woocommerce/checkout-pickup-options-block -->

<!-- wp:woocommerce/checkout-shipping-address-block -->
<div class="wp-block-woocommerce-checkout-shipping-address-block"></div>
<!-- /wp:woocommerce/checkout-shipping-address-block -->

<!-- wp:woocommerce/checkout-billing-address-block <?php echo $vvoleman_theme_json['billing']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku (wp_json_encode s JSON_HEX_*). ?> -->
<div class="wp-block-woocommerce-checkout-billing-address-block"></div>
<!-- /wp:woocommerce/checkout-billing-address-block -->

<!-- wp:woocommerce/checkout-shipping-methods-block -->
<div class="wp-block-woocommerce-checkout-shipping-methods-block"></div>
<!-- /wp:woocommerce/checkout-shipping-methods-block -->

<!-- wp:woocommerce/checkout-payment-block <?php echo $vvoleman_theme_json['payment']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku (wp_json_encode s JSON_HEX_*). ?> -->
<div class="wp-block-woocommerce-checkout-payment-block"></div>
<!-- /wp:woocommerce/checkout-payment-block -->

<!-- wp:woocommerce/checkout-additional-information-block -->
<div class="wp-block-woocommerce-checkout-additional-information-block"></div>
<!-- /wp:woocommerce/checkout-additional-information-block -->

<!-- wp:woocommerce/checkout-order-note-block -->
<div class="wp-block-woocommerce-checkout-order-note-block"></div>
<!-- /wp:woocommerce/checkout-order-note-block -->

<!-- wp:woocommerce/checkout-terms-block <?php echo $vvoleman_theme_json['terms']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku (wp_json_encode s JSON_HEX_*). ?> -->
<div class="wp-block-woocommerce-checkout-terms-block"></div>
<!-- /wp:woocommerce/checkout-terms-block -->

<!-- wp:woocommerce/checkout-actions-block <?php echo $vvoleman_theme_json['actions']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku (wp_json_encode s JSON_HEX_*). ?> -->
<div class="wp-block-woocommerce-checkout-actions-block"></div>
<!-- /wp:woocommerce/checkout-actions-block --></div>
<!-- /wp:woocommerce/checkout-fields-block -->

<!-- wp:woocommerce/checkout-totals-block -->
<div class="wp-block-woocommerce-checkout-totals-block"><!-- wp:woocommerce/checkout-order-summary-block -->
<div class="wp-block-woocommerce-checkout-order-summary-block"><!-- wp:woocommerce/checkout-order-summary-cart-items-block -->
<div class="wp-block-woocommerce-checkout-order-summary-cart-items-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-cart-items-block -->

<!-- wp:woocommerce/checkout-order-summary-coupon-form-block -->
<div class="wp-block-woocommerce-checkout-order-summary-coupon-form-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-coupon-form-block -->

<!-- wp:woocommerce/checkout-order-summary-totals-block -->
<div class="wp-block-woocommerce-checkout-order-summary-totals-block"><!-- wp:woocommerce/checkout-order-summary-subtotal-block -->
<div class="wp-block-woocommerce-checkout-order-summary-subtotal-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-subtotal-block -->

<!-- wp:woocommerce/checkout-order-summary-discount-block -->
<div class="wp-block-woocommerce-checkout-order-summary-discount-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-discount-block -->

<!-- wp:woocommerce/checkout-order-summary-fee-block -->
<div class="wp-block-woocommerce-checkout-order-summary-fee-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-fee-block -->

<!-- wp:woocommerce/checkout-order-summary-shipping-block -->
<div class="wp-block-woocommerce-checkout-order-summary-shipping-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-shipping-block -->

<!-- wp:woocommerce/checkout-order-summary-taxes-block -->
<div class="wp-block-woocommerce-checkout-order-summary-taxes-block"></div>
<!-- /wp:woocommerce/checkout-order-summary-taxes-block --></div>
<!-- /wp:woocommerce/checkout-order-summary-totals-block --></div>
<!-- /wp:woocommerce/checkout-order-summary-block --></div>
<!-- /wp:woocommerce/checkout-totals-block --></div>
<!-- /wp:woocommerce/checkout -->
