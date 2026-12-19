<?php
/**
 * Title: Kroky nákupu
 * Slug: annalou/checkout-steps
 * Categories: annalou
 * Inserter: no
 * Description: Košík → Údaje a platba → Hotovo; aktuální krok podle stránky. Používají šablony košíku, pokladny a potvrzení.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_step = 1;
if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
	$annalou_step = 3;
} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
	$annalou_step = 2;
}
$annalou_steps = array( __( 'Košík', 'annalou' ), __( 'Údaje a platba', 'annalou' ), __( 'Hotovo', 'annalou' ) );
?>
<!-- wp:html -->
<ol class="annalou-steps" aria-label="<?php esc_attr_e( 'Kroky objednávky', 'annalou' ); ?>">
<?php foreach ( $annalou_steps as $annalou_index => $annalou_label ) : ?>
	<?php $annalou_number = $annalou_index + 1; ?>
	<li class="annalou-steps__item<?php echo $annalou_number < $annalou_step ? ' is-done' : ''; ?>"<?php echo $annalou_number === $annalou_step ? ' aria-current="step"' : ''; ?>><span class="annalou-steps__number" aria-hidden="true"><?php echo esc_html( (string) $annalou_number ); ?></span><?php echo esc_html( $annalou_label ); ?></li>
<?php endforeach; ?>
</ol>
<!-- /wp:html -->
