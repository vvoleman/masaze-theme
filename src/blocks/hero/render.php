<?php
/**
 * Hero blok – vykreslení na serveru (fotka a oblouk), obsah jsou vnořené bloky.
 *
 * @package AnnaLou
 *
 * @var array<string, mixed> $attributes
 * @var string               $content
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_media_id = isset( $attributes['mediaId'] ) ? (int) $attributes['mediaId'] : 0;
$annalou_focal    = isset( $attributes['focalPoint'] ) && is_array( $attributes['focalPoint'] ) ? $attributes['focalPoint'] : array();
$annalou_focal_x  = isset( $annalou_focal['x'] ) ? max( 0, min( 1, (float) $annalou_focal['x'] ) ) : 0.5;
$annalou_focal_y  = isset( $annalou_focal['y'] ) ? max( 0, min( 1, (float) $annalou_focal['y'] ) ) : 0.3;
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-hero alignfull' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<?php
	if ( $annalou_media_id ) {
		echo wp_get_attachment_image(
			$annalou_media_id,
			'full',
			false,
			array(
				'class'         => 'annalou-hero__img',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'style'         => sprintf( 'object-position:%s%% %s%%', round( $annalou_focal_x * 100, 1 ), round( $annalou_focal_y * 100, 1 ) ),
			)
		);
	}
	?>
	<div class="annalou-hero__inner">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- vykreslené vnořené bloky. ?>
	</div>
	<svg class="annalou-hero__arc" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true" focusable="false">
		<path d="M0,96 C180,40 330,14 470,26 C700,46 980,104 1440,70" fill="none" stroke="#F38BC0" stroke-width="2" vector-effect="non-scaling-stroke" opacity=".9"/>
		<path d="M0,120 L0,112 C200,62 350,40 490,52 C720,72 1000,122 1440,88 L1440,120 Z" fill="#fff"/>
	</svg>
</section>
