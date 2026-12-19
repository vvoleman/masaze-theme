<?php
/**
 * Hero blok – vykreslení na serveru.
 *
 * @package AnnaLou
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

$annalou_media_id  = isset( $attributes['mediaId'] ) ? (int) $attributes['mediaId'] : 0;
$annalou_heading   = isset( $attributes['heading'] ) ? (string) $attributes['heading'] : '';
$annalou_text      = isset( $attributes['text'] ) ? (string) $attributes['text'] : '';
$annalou_text_kses = array(
	'strong' => array(),
	'br'     => array(),
);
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
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
	}
	?>
	<div class="annalou-hero__inner">
		<h1><?php echo wp_kses( $annalou_heading, array( 'strong' => array() ) ); ?></h1>
		<?php if ( '' !== $annalou_text ) : ?>
			<p><?php echo wp_kses( $annalou_text, $annalou_text_kses ); ?></p>
		<?php endif; ?>
	</div>
	<svg class="annalou-hero__arc" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
		<path d="M0,96 C180,40 330,14 470,26 C700,46 980,104 1440,70" fill="none" stroke="#DE2588" stroke-width="2"/>
		<path d="M0,120 L0,112 C200,62 350,40 490,52 C720,72 1000,122 1440,88 L1440,120 Z" fill="#fff"/>
	</svg>
</section>
