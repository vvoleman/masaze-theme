<?php
/**
 * Title: Patička (kontakt, otevírací doba, odkazy, logo)
 * Slug: vvoleman-theme/footer
 * Categories: vvoleman-theme, footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_json = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP;

/**
 * Blok Navigace s pevným seznamem odkazů.
 *
 * @param array<string, mixed>  $attributes Atributy bloku Navigace.
 * @param array<string, string> $links      Cesta => popisek.
 */
$vvoleman_theme_nav = static function ( array $attributes, array $links ) use ( $vvoleman_theme_json ): string {
	$items = '';
	foreach ( $links as $path => $label ) {
		$link   = array(
			'label' => $label,
			'url'   => esc_url_raw( home_url( $path ) ),
			'kind'  => 'custom',
		);
		$items .= '<!-- wp:navigation-link ' . wp_json_encode( $link, $vvoleman_theme_json ) . ' /-->';
	}
	return '<!-- wp:navigation ' . wp_json_encode( array( 'overlayMenu' => 'never' ) + $attributes, $vvoleman_theme_json ) . ' -->' . $items . '<!-- /wp:navigation -->';
};

$vvoleman_theme_pages = $vvoleman_theme_nav(
	array(
		'ariaLabel' => __( 'Odkazy v patičce', 'vvoleman-masaze' ),
		'className' => 'vt-footer__nav',
		'layout'    => array(
			'type'        => 'flex',
			'orientation' => 'vertical',
		),
	),
	array(
		'/masaze/'          => __( 'Masáže', 'vvoleman-masaze' ),
		'/cenik/'           => __( 'Ceník', 'vvoleman-masaze' ),
		'/darkove-poukazy/' => __( 'Dárkové poukazy', 'vvoleman-masaze' ),
		'/permanentky/'     => __( 'Permanentky', 'vvoleman-masaze' ),
		'/kurzy/'           => __( 'Kurzy masáže', 'vvoleman-masaze' ),
		'/novinky/'         => __( 'Novinky', 'vvoleman-masaze' ),
		'/kontakt/'         => __( 'Kontakt', 'vvoleman-masaze' ),
	)
);
$vvoleman_theme_legal = $vvoleman_theme_nav(
	array(
		'ariaLabel' => __( 'Právní informace', 'vvoleman-masaze' ),
		'className' => 'vt-footer__legal',
		'layout'    => array(
			'type'     => 'flex',
			'flexWrap' => 'wrap',
		),
		'style'     => array( 'spacing' => array( 'blockGap' => '8px 28px' ) ),
	),
	array(
		'/obchodni-podminky/'      => __( 'Obchodní podmínky', 'vvoleman-masaze' ),
		'/platba-a-doruceni/'      => __( 'Platba a doručení poukazu', 'vvoleman-masaze' ),
		'/ochrana-osobnich-udaju/' => __( 'Ochrana osobních údajů', 'vvoleman-masaze' ),
		'/odstoupeni-od-smlouvy/'  => __( 'Odstoupení od smlouvy', 'vvoleman-masaze' ),
	)
);
$vvoleman_theme_bold  = array( 'strong' => array() );
?>
<!-- wp:group {"tagName":"footer","className":"vt-footer","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<footer class="wp-block-group vt-footer"><!-- wp:group {"className":"vt-footer__main","style":{"spacing":{"padding":{"top":"88px","bottom":"80px"}}},"backgroundColor":"dark","layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group vt-footer__main has-dark-background-color has-background" style="padding-top:88px;padding-bottom:80px"><!-- wp:heading {"className":"vt-footer__tab"} -->
<h2 class="wp-block-heading vt-footer__tab"><?php esc_html_e( 'Zůstaňte v kontaktu', 'vvoleman-masaze' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"vt-footer__columns","style":{"spacing":{"blockGap":{"left":"64px","top":"48px"}}}} -->
<div class="wp-block-columns vt-footer__columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Kontaktujte <strong>nás</strong>', 'vvoleman-masaze' ), $vvoleman_theme_bold ); ?></h3>
<!-- /wp:heading -->

<!-- wp:vvoleman-core/contact-card /-->

<!-- wp:buttons {"className":"vt-footer__map"} -->
<div class="wp-block-buttons vt-footer__map"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"map_url"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ukázat na mapě', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Otevírací <strong>doba</strong>', 'vvoleman-masaze' ), $vvoleman_theme_bold ); ?></h3>
<!-- /wp:heading -->

<!-- wp:vvoleman-core/opening-hours {"layout":"table","showNote":true} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"vvoleman-core/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat termín', 'vvoleman-masaze' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo wp_kses( __( 'Rychlé <strong>odkazy</strong>', 'vvoleman-masaze' ), $vvoleman_theme_bold ); ?></h3>
<!-- /wp:heading -->

<?php echo $vvoleman_theme_pages; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku, HEX_TAG. ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vt-footer__bottom","style":{"spacing":{"padding":{"top":"40px","bottom":"40px"}}},"backgroundColor":"darker","layout":{"type":"constrained","contentSize":"1160px"}} -->
<div class="wp-block-group vt-footer__bottom has-darker-background-color has-background" style="padding-top:40px;padding-bottom:40px"><!-- wp:group {"style":{"spacing":{"blockGap":"28px 56px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"auto","height":"76px","sizeSlug":"full","linkDestination":"custom","className":"vt-footer__logo"} -->
<figure class="wp-block-image size-full is-resized vt-footer__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-light.png' ) ); ?>" alt="<?php esc_attr_e( 'Anna Lou – úvod', 'vvoleman-masaze' ); ?>" style="width:auto;height:76px"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>© <?php esc_html_e( 'Anna Lou – thajské relaxační masáže', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<?php echo $vvoleman_theme_legal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON atributů bloku, HEX_TAG. ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
