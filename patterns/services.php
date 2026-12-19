<?php
/**
 * Title: Úvod – Naše masáže (výběr služeb)
 * Slug: annalou/services
 * Categories: annalou, featured
 * Keywords: masáže, služby, ceník
 * Description: Mřížka služeb s malou kulatou fotkou, popisem a délkou, odkaz na ceník.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"annalou-services","style":{"spacing":{"padding":{"top":"88px","bottom":"88px"},"blockGap":"48px"}},"backgroundColor":"pink-light","layout":{"type":"constrained","contentSize":"1160px"}} -->
<section class="wp-block-group alignfull annalou-services has-pink-light-background-color has-background" style="padding-top:88px;padding-bottom:88px"><!-- wp:group {"className":"annalou-section-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group annalou-section-head"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'Naše <strong>masáže</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-more"} -->
<p class="annalou-more"><a href="<?php echo esc_url( home_url( '/cenik/' ) ); ?>"><?php echo wp_kses( __( 'kompletní ceník <strong>zde…</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-services__grid","style":{"spacing":{"blockGap":{"top":"36px","left":"40px"}}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"280px"}} -->
<div class="wp-block-group annalou-services__grid">
<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Tradiční thajská masáž', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Bez oleje, v oblečení, na rohoži. Tlak a protažení.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 / 90 / 120 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Masáž těhotných', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Na boku na polštářích, šetrný tlak.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Manuální lymfodrenáž', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Pomalé jemné tahy, hlavně na nohou.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Thajská olejová masáž', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Na lehátku s teplým olejem, jemnější než tradiční.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 / 90 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Relaxační a sportovní masáž', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Záda, šíje a nohy po práci nebo tréninku.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Medová masáž', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Med se vtírá a odtrhává od kůže, prokrví záda.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '30 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Masáž nohou', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Tlak na body na chodidlech a lýtka.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '30 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaze/' ) ); ?>"><?php esc_html_e( 'Masáž lávovými kameny', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Nahřáté kameny položené na zádech.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group annalou-service"><!-- wp:group {"className":"annalou-circle annalou-circle--64","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--64"><!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service__text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service__text"><!-- wp:heading {"level":3,"className":"annalou-service__title"} -->
<h3 class="wp-block-heading annalou-service__title"><a href="<?php echo esc_url( home_url( '/masaz-az-k-vam/' ) ); ?>"><?php esc_html_e( 'Masáž až k vám', 'annalou' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"annalou-service__desc"} -->
<p class="annalou-service__desc"><?php esc_html_e( 'Přijedeme domů nebo do firmy.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( 'po domluvě', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
