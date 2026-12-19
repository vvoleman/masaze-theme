<?php
/**
 * Title: Obsah stránky Kurzy masáže
 * Slug: annalou/page-courses
 * Categories: annalou, text
 * Post Types: page
 * Keywords: kurzy, rekvalifikace
 * Description: Úvodní odstavec, mezititulky, fotka, podmínky přijetí, zvýrazněná poznámka a tlačítka.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_strong = array( 'strong' => array() );
?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Pokud chcete získat profesionální dovednosti v oblasti masáží, přihlaste se k nám. Po kurzu a zkoušce si můžete otevřít vlastní masážní podnikání.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'Jak kurz <strong>probíhá</strong>', 'annalou' ), $annalou_strong ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Intenzivní kurz trvá 3 týdny, minimálně 150 hodin: 70 hodin teorie a 80 hodin praxe. Učíme se od pondělí do pátku, vždy 9:00–19:00, víkendy jsou volné.', 'annalou' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"annalou-photo"} -->
<figure class="wp-block-image size-large annalou-photo"><img alt="" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'Podmínky <strong>přijetí</strong>', 'annalou' ), $annalou_strong ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Věk minimálně 18 let', 'annalou' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Dokončené základní vzdělání', 'annalou' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Potvrzení o zdravotní způsobilosti od lékaře', 'annalou' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"annalou-note"} -->
<p class="annalou-note"><?php echo wp_kses( __( 'Přihlaste se s někým a oba získáte <strong>10% slevu</strong> na cenu kurzu.', 'annalou' ), $annalou_strong ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"}}}} -->
<div class="wp-block-buttons" style="margin-top:32px"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"email_href"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Zeptat se na termín', 'annalou' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","metadata":{"bindings":{"url":{"source":"annalou/site-info","args":{"key":"phone_href"}},"text":{"source":"annalou/site-info","args":{"key":"phone"}}}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Zavolat', 'annalou' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
