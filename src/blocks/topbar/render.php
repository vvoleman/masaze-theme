<?php
/**
 * Horní lišta s kontakty.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

use AnnaLou\Theme\SiteInfo;

defined( 'ABSPATH' ) || exit;

$annalou_left = implode( ' · ', array_filter( array( SiteInfo::get( 'address' ), SiteInfo::get( 'hours_short' ) ) ) );
$annalou_tel  = SiteInfo::get( 'phone_href' );
$annalou_note = SiteInfo::get( 'booking_note' );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'annalou-topbar alignfull' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="annalou-topbar__inner">
		<span><?php echo esc_html( $annalou_left ); ?></span>
		<span>
			<?php if ( '' !== $annalou_tel ) : ?>
				<a href="<?php echo esc_url( $annalou_tel ); ?>"><?php echo esc_html( SiteInfo::get( 'phone' ) ); ?></a>
			<?php endif; ?>
			<?php if ( '' !== $annalou_note ) : ?>
				<span aria-hidden="true">·</span> <span class="annalou-topbar__note"><?php echo esc_html( $annalou_note ); ?></span>
			<?php endif; ?>
		</span>
	</div>
</div>
