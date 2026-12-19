<?php
/**
 * Title: Patička (logo, odkazy, copyright)
 * Slug: vvoleman-theme/footer
 * Categories: vvoleman-theme, footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_links = array(
	'/cenik/'                  => __( 'Ceník', 'vvoleman-masaze' ),
	'/permanentky/'            => __( 'Permanentky', 'vvoleman-masaze' ),
	'/kurzy/'                  => __( 'Kurzy masáže', 'vvoleman-masaze' ),
	'/obchodni-podminky/'      => __( 'Obchodní podmínky', 'vvoleman-masaze' ),
	'/platba-a-doruceni/'      => __( 'Platba a doručení poukazu', 'vvoleman-masaze' ),
	'/ochrana-osobnich-udaju/' => __( 'Ochrana osobních údajů', 'vvoleman-masaze' ),
);
$vvoleman_theme_json  = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;
$vvoleman_theme_nav   = array(
	'overlayMenu' => 'never',
	'ariaLabel'   => __( 'Patička', 'vvoleman-masaze' ),
	'className'   => 'vt-footer__nav',
	'layout'      => array(
		'type'     => 'flex',
		'flexWrap' => 'wrap',
	),
	'style'       => array( 'spacing' => array( 'blockGap' => '6px 14px' ) ),
);
?>
<!-- wp:group {"tagName":"footer","className":"vt-footer","style":{"spacing":{"padding":{"top":"32px","bottom":"32px"}}},"backgroundColor":"darker","layout":{"type":"constrained","contentSize":"1160px"}} -->
<footer class="wp-block-group vt-footer has-darker-background-color has-background" style="padding-top:32px;padding-bottom:32px"><!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"auto","height":"44px","sizeSlug":"full","linkDestination":"custom","className":"vt-footer__logo"} -->
<figure class="wp-block-image size-full is-resized vt-footer__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-light.png' ) ); ?>" alt="<?php esc_attr_e( 'Anna Lou – úvod', 'vvoleman-masaze' ); ?>" style="width:auto;height:44px"/></a></figure>
<!-- /wp:image -->

<!-- wp:navigation <?php echo wp_json_encode( $vvoleman_theme_nav, $vvoleman_theme_json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku, HEX_TAG. ?> -->
<?php foreach ( $vvoleman_theme_links as $vvoleman_theme_url => $vvoleman_theme_label ) : ?>
	<?php
	$vvoleman_theme_link = array(
		'label' => $vvoleman_theme_label,
		'url'   => esc_url_raw( home_url( $vvoleman_theme_url ) ),
		'kind'  => 'custom',
	);
	?>
<!-- wp:navigation-link <?php echo wp_json_encode( $vvoleman_theme_link, $vvoleman_theme_json ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku, HEX_TAG. ?> /-->
<?php endforeach; ?>
<!-- /wp:navigation -->

<!-- wp:paragraph -->
<p>© <?php esc_html_e( 'Anna Lou – thajské relaxační masáže', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
