<?php
/**
 * Title: Úvod – Masírujeme s… (masérky)
 * Slug: vvoleman-theme/team
 * Categories: vvoleman-theme, team
 * Keywords: masérky, tým, citát
 * Description: Citát majitelky a dvě kulaté fotky masérek se jménem a specializací.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$vvoleman_theme_person = static function ( string $name, string $role ): void {
	?>
<!-- wp:group {"className":"vt-person","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group vt-person"><!-- wp:group {"className":"vt-circle vt-circle--220","layout":{"type":"default"}} -->
<div class="wp-block-group vt-circle vt-circle--220"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"vt-person__name"} -->
<p class="has-text-align-center vt-person__name"><?php echo esc_html( $name ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"vt-person__role"} -->
<p class="has-text-align-center vt-person__role"><?php echo esc_html( $role ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
};
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vt-team","style":{"spacing":{"padding":{"top":"96px","bottom":"96px"}}},"layout":{"type":"constrained","contentSize":"1160px"}} -->
<section class="wp-block-group alignfull vt-team" style="padding-top:96px;padding-bottom:96px"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"64px","top":"48px"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"41.66%","style":{"spacing":{"blockGap":"16px"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:41.66%"><!-- wp:paragraph {"className":"vt-label vt-team__label"} -->
<p class="vt-label vt-team__label"><?php esc_html_e( 'Masírujeme s…', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large","style":{"typography":{"lineHeight":"30px"}}} -->
<p class="has-large-font-size" style="line-height:30px"><?php esc_html_e( '„Thajskou masáž jsem se učila v Thajsku a v Ústí masíruji už řadu let. Tlak si řeknete sami a během masáže ho klidně změníme.“', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Anna Lou', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"58.34%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58.34%"><!-- wp:group {"style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"220px"}} -->
<div class="wp-block-group"><?php $vvoleman_theme_person( 'Anna', __( 'thajská a olejová masáž', 'vvoleman-masaze' ) ); ?>

<?php $vvoleman_theme_person( 'Lou', __( 'lymfodrenáž a masáž těhotných', 'vvoleman-masaze' ) ); ?></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
