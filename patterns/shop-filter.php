<?php
/**
 * Title: Filtr kategorií obchodu
 * Slug: annalou/shop-filter
 * Categories: annalou
 * Inserter: no
 * Description: Odkazy „Vše“ a kategorie produktů jako tlačítka. Používá šablona obchodu.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}

$annalou_terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
	)
);
if ( ! is_array( $annalou_terms ) || count( $annalou_terms ) < 2 ) {
	return; // S jedinou kategorií filtr nemá smysl.
}

$annalou_current = get_queried_object();
$annalou_total   = (int) wp_count_posts( 'product' )->publish;
$annalou_links   = array(
	array( sprintf( /* translators: %d: počet produktů. */ __( 'Vše (%d)', 'annalou' ), $annalou_total ), wc_get_page_permalink( 'shop' ), is_shop() ),
);
foreach ( $annalou_terms as $annalou_term ) {
	$annalou_link = get_term_link( $annalou_term );
	if ( is_string( $annalou_link ) ) {
		$annalou_links[] = array( $annalou_term->name, $annalou_link, $annalou_current instanceof WP_Term && $annalou_current->term_id === $annalou_term->term_id );
	}
}
?>
<!-- wp:html -->
<nav class="annalou-chips" aria-label="<?php esc_attr_e( 'Kategorie poukazů', 'annalou' ); ?>">
<?php foreach ( $annalou_links as $annalou_link ) : ?>
	<a class="annalou-chip" href="<?php echo esc_url( $annalou_link[1] ); ?>"<?php echo $annalou_link[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $annalou_link[0] ); ?></a>
<?php endforeach; ?>
</nav>
<!-- /wp:html -->
