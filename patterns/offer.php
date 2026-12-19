<?php
/**
 * Title: Úvod – Nabízíme vám thajské masáže
 * Slug: vvoleman-theme/offer
 * Categories: vvoleman-theme, featured
 * Keywords: úvod, nabídka, kulaté fotky
 * Description: Nadpis se zvýrazněným slovem a tři kulaté fotky s popiskem.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vt-offer","style":{"spacing":{"padding":{"top":"48px","bottom":"88px"},"blockGap":"64px"}},"layout":{"type":"constrained","contentSize":"880px"}} -->
<section class="wp-block-group alignfull vt-offer" style="padding-top:48px;padding-bottom:88px"><!-- wp:heading {"textAlign":"center","style":{"typography":{"lineHeight":"1.3"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="line-height:1.3"><?php echo wp_kses( __( 'Nabízíme vám <mark>thajské</mark> masáže v Ústí nad Labem', 'vvoleman-masaze' ), array( 'mark' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"vt-offer__grid","style":{"spacing":{"blockGap":"48px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"220px"}} -->
<div class="wp-block-group vt-offer__grid">
<!-- wp:group {"className":"vt-feature","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group vt-feature"><!-- wp:group {"className":"vt-circle vt-circle--180","layout":{"type":"default"}} -->
<div class="wp-block-group vt-circle vt-circle--180"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"vt-label vt-feature__title"} -->
<p class="has-text-align-center vt-label vt-feature__title"><?php esc_html_e( 'voňavé prostředí', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Teplé světlo, čisté prostěradlo a vůně oleje.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vt-feature","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group vt-feature"><!-- wp:group {"className":"vt-circle vt-circle--180","layout":{"type":"default"}} -->
<div class="wp-block-group vt-circle vt-circle--180"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"vt-label vt-feature__title"} -->
<p class="has-text-align-center vt-label vt-feature__title"><?php esc_html_e( 'profesionální masáž', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Tradiční thajská technika, jak se učí v Thajsku.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vt-feature","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group vt-feature"><!-- wp:group {"className":"vt-circle vt-circle--180","layout":{"type":"default"}} -->
<div class="wp-block-group vt-circle vt-circle--180"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"vt-label vt-feature__title"} -->
<p class="has-text-align-center vt-label vt-feature__title"><?php esc_html_e( 'milý personál', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Domluvíme se na tlaku i na tom, co vás bolí.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
