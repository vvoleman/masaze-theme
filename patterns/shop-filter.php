<?php
/**
 * Title: Filtr kategorií obchodu
 * Slug: vvoleman-theme/shop-filter
 * Categories: vvoleman-theme
 * Inserter: no
 * Description: Odkazy „Vše“ a kategorie produktů jako tlačítka. Používá šablona obchodu.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	return;
}

$vvoleman_theme_terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
	)
);
if ( ! is_array( $vvoleman_theme_terms ) || count( $vvoleman_theme_terms ) < 2 ) {
	return; // S jedinou kategorií filtr nemá smysl.
}

$vvoleman_theme_current = get_queried_object();
$vvoleman_theme_total   = (int) wp_count_posts( 'product' )->publish;
$vvoleman_theme_links   = array(
	array( sprintf( /* translators: %d: počet produktů. */ __( 'Vše (%d)', 'vvoleman-masaze' ), $vvoleman_theme_total ), wc_get_page_permalink( 'shop' ), is_shop() ),
);
foreach ( $vvoleman_theme_terms as $vvoleman_theme_term ) {
	$vvoleman_theme_link = get_term_link( $vvoleman_theme_term );
	if ( is_string( $vvoleman_theme_link ) ) {
		$vvoleman_theme_links[] = array( $vvoleman_theme_term->name, $vvoleman_theme_link, $vvoleman_theme_current instanceof WP_Term && $vvoleman_theme_current->term_id === $vvoleman_theme_term->term_id );
	}
}
?>
<!-- wp:html -->
<nav class="vt-chips" aria-label="<?php esc_attr_e( 'Kategorie poukazů', 'vvoleman-masaze' ); ?>">
<?php foreach ( $vvoleman_theme_links as $vvoleman_theme_link ) : ?>
	<a class="vt-chip" href="<?php echo esc_url( $vvoleman_theme_link[1] ); ?>"<?php echo $vvoleman_theme_link[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $vvoleman_theme_link[0] ); ?></a>
<?php endforeach; ?>
</nav>
<!-- /wp:html -->
