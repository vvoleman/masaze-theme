<?php
/**
 * Title: Úvod – Nabízíme vám thajské masáže
 * Slug: annalou/offer
 * Categories: annalou, featured
 * Keywords: úvod, nabídka, kulaté fotky
 * Description: Nadpis se zvýrazněným slovem a tři kulaté fotky s popiskem.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"annalou-offer","style":{"spacing":{"padding":{"top":"48px","bottom":"88px"},"blockGap":"64px"}},"layout":{"type":"constrained","contentSize":"880px"}} -->
<section class="wp-block-group alignfull annalou-offer" style="padding-top:48px;padding-bottom:88px"><!-- wp:heading {"textAlign":"center","style":{"typography":{"lineHeight":"1.3"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="line-height:1.3"><?php echo wp_kses( __( 'Nabízíme vám <mark>thajské</mark> masáže v Ústí nad Labem', 'annalou' ), array( 'mark' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"annalou-offer__grid","style":{"spacing":{"blockGap":"48px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"220px"}} -->
<div class="wp-block-group annalou-offer__grid">
<!-- wp:group {"className":"annalou-feature","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group annalou-feature"><!-- wp:group {"className":"annalou-circle annalou-circle--180","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--180"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"annalou-label annalou-feature__title"} -->
<p class="has-text-align-center annalou-label annalou-feature__title"><?php esc_html_e( 'voňavé prostředí', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Teplé světlo, čisté prostěradlo a vůně oleje.', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-feature","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group annalou-feature"><!-- wp:group {"className":"annalou-circle annalou-circle--180","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--180"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"annalou-label annalou-feature__title"} -->
<p class="has-text-align-center annalou-label annalou-feature__title"><?php esc_html_e( 'profesionální masáž', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Tradiční thajská technika, jak se učí v Thajsku.', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-feature","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group annalou-feature"><!-- wp:group {"className":"annalou-circle annalou-circle--180","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--180"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"center","className":"annalou-label annalou-feature__title"} -->
<p class="has-text-align-center annalou-label annalou-feature__title"><?php esc_html_e( 'milý personál', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php esc_html_e( 'Domluvíme se na tlaku i na tom, co vás bolí.', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
