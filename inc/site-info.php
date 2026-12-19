<?php
/**
 * Údaje salonu: stránka Vzhled → Údaje salonu, Block Bindings zdroj a propojení s WooCommerce.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

namespace AnnaLou\Theme;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/SiteInfo.php';

// Option s registrací (sanitizace i pro REST /wp/v2/settings).
add_action(
	'init',
	static function (): void {
		register_setting(
			'annalou_site',
			SiteInfo::OPTION,
			array(
				'type'              => 'object',
				'label'             => __( 'Údaje salonu', 'annalou' ),
				'sanitize_callback' => array( SiteInfo::class, 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => array( 'schema' => SiteInfo::rest_schema() ),
			)
		);
	}
);

// Block Bindings zdroj annalou/site-info, v atributech bloku args.key = klíč údaje (např. phone).
add_action(
	'init',
	static function (): void {
		if ( ! function_exists( 'register_block_bindings_source' ) ) {
			return;
		}
		register_block_bindings_source(
			'annalou/site-info',
			array(
				'label'              => __( 'Údaje salonu', 'annalou' ),
				'get_value_callback' => static function ( array $source_args ): ?string {
					$key = isset( $source_args['key'] ) && is_string( $source_args['key'] ) ? $source_args['key'] : '';
					if ( ! array_key_exists( $key, SiteInfo::bindable() ) ) {
						return null;
					}
					$value = SiteInfo::get( $key );
					return SiteInfo::is_url( $key ) ? esc_url( $value ) : esc_html( $value );
				},
			)
		);
	}
);

// Data pro editor (náhled navázaných hodnot a výběr pole).
add_action(
	'enqueue_block_editor_assets',
	static function (): void {
		$values = array();
		foreach ( array_keys( SiteInfo::bindable() ) as $key ) {
			$values[ $key ] = SiteInfo::get( $key );
		}
		wp_register_script( 'annalou-site-info-data', false, array(), '1', false );
		wp_enqueue_script( 'annalou-site-info-data' );
		wp_add_inline_script(
			'annalou-site-info-data',
			'window.annalouSiteInfo = ' . wp_json_encode(
				array(
					'labels'   => SiteInfo::bindable(),
					'values'   => $values,
					'settings' => admin_url( 'themes.php?page=annalou-site' ),
				),
				JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE
			) . ';'
		);
	}
);

// Stránka Vzhled → Údaje salonu.
add_action(
	'admin_menu',
	static function (): void {
		add_theme_page(
			__( 'Údaje salonu', 'annalou' ),
			__( 'Údaje salonu', 'annalou' ),
			'manage_options',
			'annalou-site',
			__NAMESPACE__ . '\\render_site_info_page'
		);
	}
);

add_action(
	'admin_init',
	static function (): void {
		add_settings_section( 'annalou_site_main', '', '__return_false', 'annalou-site' );
		foreach ( SiteInfo::fields() as $key => $field ) {
			add_settings_field(
				'annalou_site_' . $key,
				$field[0],
				__NAMESPACE__ . '\\render_site_info_field',
				'annalou-site',
				'annalou_site_main',
				array(
					'key'       => $key,
					'type'      => $field[1],
					'help'      => $field[2],
					'label_for' => 'annalou_site_' . $key,
				)
			);
		}
	}
);

/**
 * Formulář stránky Údaje salonu (nonce a capability řeší options.php přes settings_fields).
 */
function render_site_info_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Údaje salonu', 'annalou' ); ?></h1>
		<p><?php esc_html_e( 'Kontakty a otevírací doba se odsud propíšou do hlavičky, patičky, stránky Kontakt a do WooCommerce (adresa obchodu, patička e-mailů).', 'annalou' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
			<?php
			settings_fields( 'annalou_site' );
			do_settings_sections( 'annalou-site' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}

/**
 * Jedno pole formuláře.
 *
 * @param array{key: string, type: string, help: string, label_for: string} $args Nastavení pole.
 */
function render_site_info_field( array $args ): void {
	$name = SiteInfo::OPTION . '[' . $args['key'] . ']';

	if ( 'hours' === $args['type'] ) {
		$lines = array_map(
			static fn( array $row ): string => $row['days'] . ' | ' . $row['time'],
			SiteInfo::hours()
		);
		printf(
			'<textarea id="%1$s" name="%2$s" rows="4" class="large-text code">%3$s</textarea>',
			esc_attr( $args['label_for'] ),
			esc_attr( $name ),
			esc_textarea( implode( "\n", $lines ) )
		);
	} else {
		printf(
			'<input id="%1$s" name="%2$s" type="%3$s" value="%4$s" class="regular-text">',
			esc_attr( $args['label_for'] ),
			esc_attr( $name ),
			esc_attr( 'tel' === $args['type'] || 'email' === $args['type'] || 'url' === $args['type'] ? $args['type'] : 'text' ),
			esc_attr( SiteInfo::raw( $args['key'] ) )
		);
	}

	if ( '' !== $args['help'] ) {
		printf( '<p class="description">%s</p>', esc_html( $args['help'] ) );
	}
}

/**
 * Propsání adresy do nastavení WooCommerce (Woo pak adresu používá v e-mailech a v administraci).
 */
function sync_woocommerce(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	update_option( 'woocommerce_store_address', SiteInfo::get( 'street' ) );
	update_option( 'woocommerce_store_city', SiteInfo::get( 'city' ) );
	update_option( 'woocommerce_store_postcode', SiteInfo::get( 'postcode' ) );
	update_option( 'woocommerce_default_country', 'CZ' );
}
add_action( 'add_option_' . SiteInfo::OPTION, __NAMESPACE__ . '\\sync_woocommerce' );
add_action( 'update_option_' . SiteInfo::OPTION, __NAMESPACE__ . '\\sync_woocommerce' );

// Zástupné symboly v patičce e-mailů WooCommerce: {annalou_phone}, {annalou_email}, {annalou_address}, {annalou_hours}.
add_filter(
	'woocommerce_email_footer_text',
	static function ( $text ): string {
		return strtr(
			is_string( $text ) ? $text : '',
			array(
				'{annalou_phone}'   => SiteInfo::get( 'phone' ),
				'{annalou_email}'   => SiteInfo::get( 'email' ),
				'{annalou_address}' => SiteInfo::get( 'address' ),
				'{annalou_hours}'   => str_replace( "\n", ', ', SiteInfo::get( 'hours_text' ) ),
			)
		);
	},
	20
);

// Plugin poukazů (PDF, e-maily) si údaje bere přes filtr, funguje i bez šablony.
add_filter(
	'annalou_vouchers/site_info',
	static function ( $info ): array {
		$ours = array();
		foreach ( array_keys( SiteInfo::bindable() ) as $key ) {
			$ours[ $key ] = SiteInfo::get( $key );
		}
		return array_merge( is_array( $info ) ? $info : array(), $ours );
	}
);
