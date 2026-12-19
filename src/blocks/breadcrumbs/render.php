<?php
/**
 * Drobečková navigace.
 *
 * @package AnnaLou
 *
 * @var WP_Block $block
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_items = array( array( __( 'Úvod', 'annalou' ), home_url( '/' ) ) );
$annalou_blog  = (int) get_option( 'page_for_posts' );

if ( is_home() ) {
	$annalou_current = $annalou_blog ? get_the_title( $annalou_blog ) : __( 'Novinky', 'annalou' );
} elseif ( is_singular() ) {
	$annalou_post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_queried_object_id();
	$annalou_type    = get_post_type( $annalou_post_id );
	if ( 'post' === $annalou_type && $annalou_blog ) {
		$annalou_items[] = array( get_the_title( $annalou_blog ), (string) get_permalink( $annalou_blog ) );
	} elseif ( 'product' === $annalou_type && function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
		$annalou_items[] = array( get_the_title( wc_get_page_id( 'shop' ) ), (string) get_permalink( wc_get_page_id( 'shop' ) ) );
	}
	foreach ( array_reverse( get_post_ancestors( $annalou_post_id ) ) as $annalou_ancestor ) {
		$annalou_items[] = array( get_the_title( $annalou_ancestor ), (string) get_permalink( $annalou_ancestor ) );
	}
	$annalou_current = get_the_title( $annalou_post_id );
} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
	$annalou_current = get_the_title( wc_get_page_id( 'shop' ) );
} elseif ( is_archive() ) {
	if ( is_tax( array( 'product_cat', 'product_tag' ) ) && wc_get_page_id( 'shop' ) > 0 ) {
		$annalou_items[] = array( get_the_title( wc_get_page_id( 'shop' ) ), (string) get_permalink( wc_get_page_id( 'shop' ) ) );
	}
	$annalou_current = is_category() || is_tag() || is_tax() ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_search() ) {
	$annalou_current = __( 'Vyhledávání', 'annalou' );
} else {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-breadcrumbs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?> aria-label="<?php esc_attr_e( 'Drobečková navigace', 'annalou' ); ?>">
	<?php foreach ( $annalou_items as $annalou_item ) : ?>
		<a href="<?php echo esc_url( $annalou_item[1] ); ?>"><?php echo esc_html( $annalou_item[0] ); ?></a> <span class="annalou-breadcrumbs__sep" aria-hidden="true">/</span>
	<?php endforeach; ?>
	<span aria-current="page"><?php echo esc_html( $annalou_current ); ?></span>
</nav>
