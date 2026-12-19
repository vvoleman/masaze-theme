<?php
/**
 * Title: Patička (logo, odkazy, copyright)
 * Slug: annalou/footer
 * Categories: annalou, footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_links = array(
	'/cenik/'                  => __( 'Ceník', 'annalou' ),
	'/permanentky/'            => __( 'Permanentky', 'annalou' ),
	'/kurzy/'                  => __( 'Kurzy masáže', 'annalou' ),
	'/obchodni-podminky/'      => __( 'Obchodní podmínky', 'annalou' ),
	'/platba-a-doruceni/'      => __( 'Platba a doručení poukazu', 'annalou' ),
	'/ochrana-osobnich-udaju/' => __( 'Ochrana osobních údajů', 'annalou' ),
);
$annalou_json  = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
$annalou_nav   = array(
	'overlayMenu' => 'never',
	'ariaLabel'   => __( 'Patička', 'annalou' ),
	'className'   => 'annalou-footer__nav',
	'layout'      => array(
		'type'     => 'flex',
		'flexWrap' => 'wrap',
	),
	'style'       => array( 'spacing' => array( 'blockGap' => '6px 14px' ) ),
);
?>
<!-- wp:group {"tagName":"footer","className":"annalou-footer","style":{"spacing":{"padding":{"top":"32px","bottom":"32px"}}},"backgroundColor":"darker","layout":{"type":"constrained","contentSize":"1160px"}} -->
<footer class="wp-block-group annalou-footer has-darker-background-color has-background" style="padding-top:32px;padding-bottom:32px"><!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"auto","height":"44px","sizeSlug":"full","linkDestination":"custom","className":"annalou-footer__logo"} -->
<figure class="wp-block-image size-full is-resized annalou-footer__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-light.png' ) ); ?>" alt="<?php esc_attr_e( 'Anna Lou – úvod', 'annalou' ); ?>" style="width:auto;height:44px"/></a></figure>
<!-- /wp:image -->

<!-- wp:navigation <?php echo wp_json_encode( $annalou_nav, $annalou_json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku, HEX_TAG. ?> -->
<?php foreach ( $annalou_links as $annalou_url => $annalou_label ) : ?>
	<?php
	$annalou_link = array(
		'label' => $annalou_label,
		'url'   => esc_url_raw( home_url( $annalou_url ) ),
		'kind'  => 'custom',
	);
	?>
<!-- wp:navigation-link <?php echo wp_json_encode( $annalou_link, $annalou_json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku, HEX_TAG. ?> /-->
<?php endforeach; ?>
<!-- /wp:navigation -->

<!-- wp:paragraph -->
<p>© <?php esc_html_e( 'Anna Lou – thajské relaxační masáže', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
