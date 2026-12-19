<?php
/**
 * Drobečková navigace.
 *
 * @package Vvoleman\Theme
 *
 * @var WP_Block $block
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_items = array( array( __( 'Úvod', 'vvoleman-masaze' ), home_url( '/' ) ) );
$vvoleman_theme_blog  = (int) get_option( 'page_for_posts' );

if ( is_home() ) {
	$vvoleman_theme_current = $vvoleman_theme_blog ? get_the_title( $vvoleman_theme_blog ) : __( 'Novinky', 'vvoleman-masaze' );
} elseif ( is_singular() ) {
	$vvoleman_theme_post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_queried_object_id();
	$vvoleman_theme_type    = get_post_type( $vvoleman_theme_post_id );
	if ( 'post' === $vvoleman_theme_type && $vvoleman_theme_blog ) {
		$vvoleman_theme_items[] = array( get_the_title( $vvoleman_theme_blog ), (string) get_permalink( $vvoleman_theme_blog ) );
	} elseif ( 'product' === $vvoleman_theme_type && function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
		$vvoleman_theme_items[] = array( get_the_title( wc_get_page_id( 'shop' ) ), (string) get_permalink( wc_get_page_id( 'shop' ) ) );
	}
	foreach ( array_reverse( get_post_ancestors( $vvoleman_theme_post_id ) ) as $vvoleman_theme_ancestor ) {
		$vvoleman_theme_items[] = array( get_the_title( $vvoleman_theme_ancestor ), (string) get_permalink( $vvoleman_theme_ancestor ) );
	}
	$vvoleman_theme_current = get_the_title( $vvoleman_theme_post_id );
} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
	$vvoleman_theme_current = get_the_title( wc_get_page_id( 'shop' ) );
} elseif ( is_archive() ) {
	if ( is_tax( array( 'product_cat', 'product_tag' ) ) && wc_get_page_id( 'shop' ) > 0 ) {
		$vvoleman_theme_items[] = array( get_the_title( wc_get_page_id( 'shop' ) ), (string) get_permalink( wc_get_page_id( 'shop' ) ) );
	}
	$vvoleman_theme_current = is_category() || is_tag() || is_tax() ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_search() ) {
	$vvoleman_theme_current = __( 'Vyhledávání', 'vvoleman-masaze' );
} else {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'vt-breadcrumbs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?> aria-label="<?php esc_attr_e( 'Drobečková navigace', 'vvoleman-masaze' ); ?>">
	<?php foreach ( $vvoleman_theme_items as $vvoleman_theme_item ) : ?>
		<a href="<?php echo esc_url( $vvoleman_theme_item[1] ); ?>"><?php echo esc_html( $vvoleman_theme_item[0] ); ?></a> <span class="vt-breadcrumbs__sep" aria-hidden="true">/</span>
	<?php endforeach; ?>
	<span aria-current="page"><?php echo esc_html( $vvoleman_theme_current ); ?></span>
</nav>
