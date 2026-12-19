<?php
/**
 * Title: Seznam masáží (stránka Masáže)
 * Slug: annalou/services-list
 * Categories: annalou, featured
 * Keywords: masáže, služby, seznam
 * Description: Masáže pod sebou: kulatá fotka, popis s cenou a tlačítka Rezervovat a Darovat jako poukaz.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/darkove-poukazy/' );
?>
<!-- wp:group {"align":"wide","className":"annalou-services-list","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide annalou-services-list"><!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Tradiční thajská masáž', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Suchá masáž bez oleje, v pohodlném oblečení, které vám půjčíme. Tlak, protažení a uvolnění celého těla podle 2500 let staré tradice.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min 1 000 Kč · 90 min 1 500 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Thajská olejová masáž', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Thajská technika spojená s masáží celého těla teplým olejem. Uvolní napětí i ztuhlé svaly. U nás nejoblíbenější.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min 1 000 Kč · 90 min 1 500 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Masáž zad a šíje', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Intenzivní, ale šetrná masáž krku, šíje, ramen a paží. Pomáhá při bolestech hlavy a ztuhlých zádech.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '30 min 600 Kč · 60 min 1 000 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Reflexní masáž nohou', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tlak na reflexní body chodidel a lýtek. Uleví po dni na nohou a uvolní celé tělo.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '30 min 600 Kč · 60 min 1 000 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Indická masáž hlavy', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Antistresová masáž hlavy, šíje a ramen. Často ji vyhledávají lidé s migrénou.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '30 min 600 Kč · 60 min 1 000 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Masáž lávovými kameny', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nahřáté lávové kameny a olej prohřejí a uvolní svaly do hloubky.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min 1 500 Kč · 90 min 1 800 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Masáž těhotných', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Šetrná masáž vleže na boku na polštářích, aby bylo těhotenství o něco příjemnější.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min 1 000 Kč · 90 min 1 500 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-service-row"><!-- wp:group {"className":"annalou-circle annalou-circle--200","layout":{"type":"default"}} -->
<div class="wp-block-group annalou-circle annalou-circle--200"><!-- wp:image {"sizeSlug":"medium","linkDestination":"none"} -->
<figure class="wp-block-image size-medium"><img alt=""/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"annalou-service-row__text","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-service-row__text"><!-- wp:heading {"className":"annalou-service-row__title"} -->
<h2 class="wp-block-heading annalou-service-row__title"><?php esc_html_e( 'Manuální lymfodrenáž', 'annalou' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Jemné rytmické tahy podporují odtok lymfy a pomáhají při otocích.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"annalou-service__meta"} -->
<p class="annalou-service__meta"><?php esc_html_e( '60 min 1 000 Kč · 90 min 1 500 Kč', 'annalou' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"annalou-service-row__actions","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-buttons annalou-service-row__actions"><!-- wp:button {"width":100,"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"booking_url"}}}}} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Rezervovat', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"width":100,"className":"is-style-outline"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $annalou_shop_url ); ?>"><?php esc_html_e( 'Darovat jako poukaz', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"annalou-note"} -->
<p class="annalou-note"><?php echo wp_kses( __( '<strong>Párová a víkendová masáž</strong>: párová pro 2 osoby současně 60 min 3 000 Kč, 90 min 4 000 Kč. Víkendová (so–ne) 60 min 1 500 Kč, 90 min 2 000 Kč. Zákazníci nad 60 let mají thajské masáže od 500 Kč.', 'annalou' ), array( 'strong' => array() ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
