<?php
/**
 * Title: Kroky nákupu
 * Slug: vvoleman-theme/checkout-steps
 * Categories: vvoleman-theme
 * Inserter: no
 * Description: Košík → Údaje a platba → Hotovo; aktuální krok podle stránky. Používají šablony košíku, pokladny a potvrzení.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_step = 1;
if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
	$vvoleman_theme_step = 3;
} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
	$vvoleman_theme_step = 2;
}
$vvoleman_theme_steps = array( __( 'Košík', 'vvoleman-masaze' ), __( 'Údaje a platba', 'vvoleman-masaze' ), __( 'Hotovo', 'vvoleman-masaze' ) );
?>
<!-- wp:html -->
<ol class="vt-steps" aria-label="<?php esc_attr_e( 'Kroky objednávky', 'vvoleman-masaze' ); ?>">
<?php foreach ( $vvoleman_theme_steps as $vvoleman_theme_index => $vvoleman_theme_label ) : ?>
	<?php $vvoleman_theme_number = $vvoleman_theme_index + 1; ?>
	<li class="vt-steps__item<?php echo $vvoleman_theme_number < $vvoleman_theme_step ? ' is-done' : ''; ?>"<?php echo $vvoleman_theme_number === $vvoleman_theme_step ? ' aria-current="step"' : ''; ?>><span class="vt-steps__number" aria-hidden="true"><?php echo esc_html( (string) $vvoleman_theme_number ); ?></span><?php echo esc_html( $vvoleman_theme_label ); ?></li>
<?php endforeach; ?>
</ol>
<!-- /wp:html -->
