<?php
/**
 * Otevírací doba.
 *
 * @package AnnaLou
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use AnnaLou\Theme\SiteInfo;

defined( 'ABSPATH' ) || exit;

$annalou_rows = SiteInfo::hours();
if ( array() === $annalou_rows ) {
	return;
}
$annalou_layout = ( $attributes['layout'] ?? 'lines' ) === 'table' ? 'table' : 'lines';
$annalou_note   = ! empty( $attributes['showNote'] ) ? SiteInfo::get( 'booking_note' ) : '';
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-hours is-layout-' . $annalou_layout ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<?php if ( 'table' === $annalou_layout ) : ?>
		<table>
			<?php foreach ( $annalou_rows as $annalou_row ) : ?>
				<tr><th scope="row"><?php echo esc_html( $annalou_row['days'] ); ?></th><td><?php echo esc_html( $annalou_row['time'] ); ?></td></tr>
			<?php endforeach; ?>
		</table>
	<?php else : ?>
		<?php foreach ( $annalou_rows as $annalou_row ) : ?>
			<p><?php echo esc_html( trim( $annalou_row['days'] . ' ' . $annalou_row['time'] ) ); ?></p>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( '' !== $annalou_note ) : ?>
		<p class="annalou-hours__note"><?php echo esc_html( $annalou_note ); ?></p>
	<?php endif; ?>
</div>
