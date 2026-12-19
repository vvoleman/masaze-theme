<?php
/**
 * Kontaktní údaje.
 *
 * @package AnnaLou
 *
 * @var array<string, mixed> $attributes
 */

declare(strict_types=1);

use AnnaLou\Theme\SiteInfo;

defined( 'ABSPATH' ) || exit;

$annalou_detailed = ( $attributes['layout'] ?? 'compact' ) === 'detailed';
$annalou_tel      = SiteInfo::get( 'phone_href' );
$annalou_mail     = SiteInfo::get( 'email' );
$annalou_note     = SiteInfo::get( 'address_note' );
$annalou_wrapper  = get_block_wrapper_attributes( array( 'class' => 'annalou-contact is-layout-' . ( $annalou_detailed ? 'detailed' : 'compact' ) ) );
?>
<?php if ( ! $annalou_detailed ) : ?>
<div <?php echo $annalou_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<p class="annalou-contact__address">
		<?php echo esc_html( SiteInfo::get( 'address' ) ); ?>
		<?php if ( '' !== $annalou_note ) : ?>
			<br><?php echo esc_html( $annalou_note ); ?>
		<?php endif; ?>
	</p>
	<?php if ( '' !== $annalou_tel ) : ?>
		<p class="annalou-contact__phone"><a href="<?php echo esc_url( $annalou_tel ); ?>"><?php echo esc_html( SiteInfo::get( 'phone' ) ); ?></a></p>
	<?php endif; ?>
	<?php if ( '' !== $annalou_mail ) : ?>
		<p class="annalou-contact__email"><a href="<?php echo esc_url( 'mailto:' . $annalou_mail ); ?>"><?php echo esc_html( $annalou_mail ); ?></a></p>
	<?php endif; ?>
</div>
<?php else : ?>
<div <?php echo $annalou_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapováno jádrem. ?>>
	<div class="annalou-contact__item">
		<span class="annalou-tag"><?php esc_html_e( 'Adresa', 'annalou' ); ?></span>
		<p class="annalou-contact__lead"><?php echo nl2br( esc_html( SiteInfo::get( 'address_full' ) ) ); ?></p>
		<?php if ( '' !== $annalou_note ) : ?>
			<p class="annalou-contact__muted"><?php echo esc_html( $annalou_note ); ?></p>
		<?php endif; ?>
	</div>
	<div class="annalou-contact__item">
		<span class="annalou-tag"><?php esc_html_e( 'Telefon a e-mail', 'annalou' ); ?></span>
		<p>
			<?php if ( '' !== $annalou_tel ) : ?>
				<a class="annalou-contact__phone-big" href="<?php echo esc_url( $annalou_tel ); ?>"><?php echo esc_html( SiteInfo::get( 'phone' ) ); ?></a><br>
			<?php endif; ?>
			<?php if ( '' !== $annalou_mail ) : ?>
				<a href="<?php echo esc_url( 'mailto:' . $annalou_mail ); ?>"><?php echo esc_html( $annalou_mail ); ?></a>
			<?php endif; ?>
		</p>
		<?php if ( '' !== SiteInfo::get( 'phone_note' ) ) : ?>
			<p class="annalou-contact__muted has-small-font-size"><?php echo esc_html( SiteInfo::get( 'phone_note' ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( array() !== SiteInfo::hours() ) : ?>
		<div class="annalou-contact__item">
			<span class="annalou-tag"><?php esc_html_e( 'Otevírací doba', 'annalou' ); ?></span>
			<table class="annalou-contact__hours">
				<?php foreach ( SiteInfo::hours() as $annalou_row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $annalou_row['days'] ); ?></th><td><?php echo esc_html( $annalou_row['time'] ); ?></td></tr>
				<?php endforeach; ?>
			</table>
		</div>
	<?php endif; ?>
	<div class="annalou-contact__actions">
		<?php if ( '' !== SiteInfo::get( 'booking_url' ) ) : ?>
			<a class="annalou-btn" href="<?php echo esc_url( SiteInfo::get( 'booking_url' ) ); ?>"><?php esc_html_e( 'Rezervovat online', 'annalou' ); ?></a>
		<?php endif; ?>
		<a class="annalou-btn is-outline" href="<?php echo esc_url( SiteInfo::get( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Navigovat', 'annalou' ); ?></a>
	</div>
	<?php
	$annalou_operator = implode( ', ', array_filter( array( SiteInfo::get( 'operator' ), '' !== SiteInfo::get( 'ico' ) ? 'IČO ' . SiteInfo::get( 'ico' ) : '' ) ) );
	if ( '' !== $annalou_operator ) :
		?>
		<p class="annalou-contact__operator"><?php echo esc_html( sprintf( /* translators: %s: jméno a IČO */ __( 'Provozovatel: %s', 'annalou' ), $annalou_operator ) ); ?></p>
	<?php endif; ?>
</div>
<?php endif; ?>
