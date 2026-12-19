<?php
/**
 * Title: Nejnovější příspěvky
 * Slug: annalou/latest-posts
 * Categories: annalou, query
 * Keywords: novinky, blog, příspěvky
 * Description: Tři poslední příspěvky. Když žádné nejsou, sekce se nezobrazí.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"annalou-latest","style":{"spacing":{"padding":{"top":"88px","bottom":"88px"},"blockGap":"40px"}},"layout":{"type":"constrained","contentSize":"1160px"}} -->
<section class="wp-block-group alignfull annalou-latest" style="padding-top:88px;padding-bottom:88px"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses( __( 'Nejnovější <strong>příspěvky</strong>', 'annalou' ), array( 'strong' => array() ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"ignoreSticky":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"260px"}} -->
<!-- wp:group {"className":"annalou-post-teaser","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group annalou-post-teaser"><!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-date /-->

<!-- wp:post-excerpt {"excerptLength":20} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
