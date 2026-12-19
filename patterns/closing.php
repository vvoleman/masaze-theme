<?php
/**
 * Title: Závěrečná věta
 * Slug: vvoleman-theme/closing
 * Categories: vvoleman-theme, text
 * Keywords: závěr, citát
 * Description: Velká věta na střed a pozvání.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"vt-closing","style":{"spacing":{"padding":{"top":"96px","bottom":"0px"},"blockGap":"14px"}},"layout":{"type":"constrained","contentSize":"980px"}} -->
<section class="wp-block-group alignfull vt-closing" style="padding-top:96px;padding-bottom:0px"><!-- wp:paragraph {"align":"center","className":"vt-closing__lead"} -->
<p class="has-text-align-center vt-closing__lead"><?php esc_html_e( 'O každého klienta je u nás postaráno s péčí při každé návštěvě.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"vt-closing__invite"} -->
<p class="has-text-align-center vt-closing__invite"><?php esc_html_e( 'Těšíme se na vaši návštěvu.', 'vvoleman-masaze' ); ?></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->
