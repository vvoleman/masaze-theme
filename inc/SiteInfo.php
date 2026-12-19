<?php
/**
 * Údaje salonu (kontakty, adresa, otevírací doba) – jediný zdroj pro šablonu, bloky a WooCommerce.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

namespace AnnaLou\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Přístup k option `annalou_site` s výchozími hodnotami z dnešního webu.
 */
final class SiteInfo {

	public const OPTION = 'annalou_site';

	/**
	 * Textová pole: klíč => [popisek, typ, nápověda].
	 *
	 * @return array<string, array{0: string, 1: string, 2: string}>
	 */
	public static function fields(): array {
		return array(
			'name'          => array( __( 'Název salonu', 'annalou' ), 'text', '' ),
			'operator'      => array( __( 'Provozovatel', 'annalou' ), 'text', __( 'Jméno nebo firma, zobrazí se na stránce Kontakt.', 'annalou' ) ),
			'ico'           => array( __( 'IČO', 'annalou' ), 'text', '' ),
			'phone'         => array( __( 'Telefon', 'annalou' ), 'tel', __( 'Tak, jak se má zobrazit, např. 725 281 398.', 'annalou' ) ),
			'phone_note'    => array( __( 'Poznámka k telefonu', 'annalou' ), 'text', __( 'Např. Objednávky telefonem ideálně ráno 8–9 h.', 'annalou' ) ),
			'email'         => array( __( 'E-mail', 'annalou' ), 'email', '' ),
			'street'        => array( __( 'Ulice a číslo', 'annalou' ), 'text', '' ),
			'postcode'      => array( __( 'PSČ', 'annalou' ), 'text', '' ),
			'city'          => array( __( 'Město', 'annalou' ), 'text', '' ),
			'address_note'  => array( __( 'Jak nás najdete', 'annalou' ), 'text', __( 'Patro, zvonek, orientační bod.', 'annalou' ) ),
			'hours'         => array( __( 'Otevírací doba', 'annalou' ), 'hours', __( 'Jeden řádek = jeden řádek tabulky ve tvaru „Dny | čas“, např. „Pondělí–pátek | 9:00–19:00“.', 'annalou' ) ),
			'hours_short'   => array( __( 'Otevírací doba zkráceně', 'annalou' ), 'text', __( 'Pro horní lištu, např. po–pá 9–19.', 'annalou' ) ),
			'booking_note'  => array( __( 'Poznámka k objednání', 'annalou' ), 'text', __( 'Např. Objednávejte se ideálně týden předem.', 'annalou' ) ),
			'booking_url'   => array( __( 'Odkaz na rezervace', 'annalou' ), 'url', '' ),
			'map_url'       => array( __( 'Odkaz na mapu', 'annalou' ), 'url', __( 'Prázdné = vyhledání adresy v Google Mapách.', 'annalou' ) ),
			'facebook_url'  => array( __( 'Facebook', 'annalou' ), 'url', '' ),
			'instagram_url' => array( __( 'Instagram', 'annalou' ), 'url', '' ),
		);
	}

	/**
	 * Výchozí hodnoty (dnešní web masazeusti.cz).
	 *
	 * @return array<string, string|list<array{days: string, time: string}>>
	 */
	public static function defaults(): array {
		return array(
			'name'          => 'Anna Lou – thajské relaxační masáže',
			'operator'      => '',
			'ico'           => '',
			'phone'         => '725 281 398',
			'phone_note'    => 'Objednávky telefonem ideálně ráno 8–9 h.',
			'email'         => 'info@masazeusti.cz',
			'street'        => 'Mírové náměstí 33',
			'postcode'      => '400 01',
			'city'          => 'Ústí nad Labem',
			'address_note'  => '1. patro nad McDonald\'s, zvonek „Anna Lou“',
			'hours'         => array(
				array(
					'days' => 'Pondělí–pátek',
					'time' => '9:00–19:00',
				),
				array(
					'days' => 'Sobota–neděle',
					'time' => 'víkendová masáž po domluvě',
				),
			),
			'hours_short'   => 'po–pá 9–19',
			'booking_note'  => 'Objednávejte se ideálně týden předem',
			'booking_url'   => 'https://rezervace.masazeusti.cz/',
			'map_url'       => '',
			'facebook_url'  => '',
			'instagram_url' => '',
		);
	}

	/**
	 * Všechny údaje (uložené přes výchozí).
	 *
	 * @return array<string, string|list<array{days: string, time: string}>>
	 */
	public static function all(): array {
		$saved = get_option( self::OPTION, array() );
		return array_merge( self::defaults(), is_array( $saved ) ? $saved : array() );
	}

	/**
	 * Jedna hodnota jako text. Kromě uložených polí zná i odvozené klíče
	 * (address, phone_href, email_href, map_url s výchozí mapou, hours_text).
	 *
	 * @param string $key Klíč.
	 */
	public static function get( string $key ): string {
		switch ( $key ) {
			case 'address':
				return implode( ', ', array_filter( array( self::raw( 'street' ), self::raw( 'city' ) ) ) );
			case 'address_full':
				return trim( self::raw( 'street' ) . "\n" . trim( self::raw( 'postcode' ) . ' ' . self::raw( 'city' ) ) );
			case 'phone_href':
				return self::phone_href( self::raw( 'phone' ) );
			case 'email_href':
				return '' === self::raw( 'email' ) ? '' : 'mailto:' . self::raw( 'email' );
			case 'map_url':
				if ( '' !== self::raw( 'map_url' ) ) {
					return self::raw( 'map_url' );
				}
				return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( self::get( 'address' ) );
			case 'hours_text':
				return implode(
					"\n",
					array_map(
						static fn( array $row ): string => trim( $row['days'] . ' ' . $row['time'] ),
						self::hours()
					)
				);
		}

		return self::raw( $key );
	}

	/**
	 * Uložená hodnota textového pole bez odvozování (pro formulář).
	 *
	 * @param string $key Klíč.
	 */
	public static function raw( string $key ): string {
		$value = self::all()[ $key ] ?? '';
		return is_string( $value ) ? $value : '';
	}

	/**
	 * Řádky otevírací doby.
	 *
	 * @return list<array{days: string, time: string}>
	 */
	public static function hours(): array {
		$hours = self::all()['hours'];
		return is_array( $hours ) ? $hours : array();
	}

	/**
	 * Klíče, které lze použít v Block Bindings a v bloku Údaj salonu.
	 *
	 * @return array<string, string>
	 */
	public static function bindable(): array {
		$labels = array();
		foreach ( self::fields() as $key => $field ) {
			if ( 'hours' !== $field[1] ) {
				$labels[ $key ] = $field[0];
			}
		}
		$labels['address']      = __( 'Adresa (ulice, město)', 'annalou' );
		$labels['address_full'] = __( 'Adresa (s PSČ)', 'annalou' );
		$labels['phone_href']   = __( 'Odkaz „Zavolat“ (tel:)', 'annalou' );
		$labels['email_href']   = __( 'Odkaz „Napsat“ (mailto:)', 'annalou' );
		$labels['hours_text']   = __( 'Otevírací doba (text)', 'annalou' );
		return $labels;
	}

	/**
	 * Je klíč odkaz (escapovat jako URL)?
	 *
	 * @param string $key Klíč.
	 */
	public static function is_url( string $key ): bool {
		return str_ends_with( $key, '_url' ) || str_ends_with( $key, '_href' );
	}

	/**
	 * `tel:` odkaz s mezinárodní předvolbou (+420, pokud chybí).
	 *
	 * @param string $phone Telefon v libovolném tvaru.
	 */
	public static function phone_href( string $phone ): string {
		$digits = (string) preg_replace( '/[^\d+]/', '', $phone );
		if ( '' === $digits ) {
			return '';
		}
		if ( ! str_starts_with( $digits, '+' ) ) {
			$digits = str_starts_with( $digits, '00' ) ? '+' . substr( $digits, 2 ) : '+420' . $digits;
		}
		return 'tel:' . $digits;
	}

	/**
	 * Sanitizace celé option (callback pro register_setting).
	 *
	 * @param mixed $input Data z formuláře nebo REST.
	 * @return array<string, string|list<array{days: string, time: string}>>
	 */
	public static function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : array();
		$clean = array();

		foreach ( self::fields() as $key => $field ) {
			$raw = $input[ $key ] ?? '';

			if ( 'hours' === $field[1] ) {
				$clean[ $key ] = self::sanitize_hours( $raw );
				continue;
			}

			$raw = is_scalar( $raw ) ? (string) $raw : '';
			switch ( $field[1] ) {
				case 'email':
					$clean[ $key ] = sanitize_email( $raw );
					break;
				case 'url':
					$clean[ $key ] = esc_url_raw( $raw, array( 'http', 'https' ) );
					break;
				default:
					$clean[ $key ] = sanitize_text_field( $raw );
			}
		}

		return $clean;
	}

	/**
	 * Otevírací doba: pole řádků z REST, nebo text „Dny | čas“ po řádcích z formuláře.
	 *
	 * @param mixed $raw Vstup.
	 * @return list<array{days: string, time: string}>
	 */
	public static function sanitize_hours( $raw ): array {
		$rows = array();

		if ( is_string( $raw ) ) {
			$lines = preg_split( '/\R/', $raw );
			foreach ( false === $lines ? array() : $lines as $line ) {
				$parts  = array_map( 'trim', explode( '|', $line, 2 ) );
				$rows[] = array(
					'days' => $parts[0],
					'time' => $parts[1] ?? '',
				);
			}
		} elseif ( is_array( $raw ) ) {
			foreach ( $raw as $row ) {
				if ( is_array( $row ) ) {
					$rows[] = array(
						'days' => is_scalar( $row['days'] ?? null ) ? (string) $row['days'] : '',
						'time' => is_scalar( $row['time'] ?? null ) ? (string) $row['time'] : '',
					);
				}
			}
		}

		$clean = array();
		foreach ( $rows as $row ) {
			$days = sanitize_text_field( $row['days'] );
			$time = sanitize_text_field( $row['time'] );
			if ( '' !== $days || '' !== $time ) {
				$clean[] = array(
					'days' => $days,
					'time' => $time,
				);
			}
		}
		return array_slice( $clean, 0, 14 );
	}

	/**
	 * Schéma pro REST (show_in_rest).
	 *
	 * @return array<string, mixed>
	 */
	public static function rest_schema(): array {
		$properties = array();
		foreach ( self::fields() as $key => $field ) {
			$properties[ $key ] = 'hours' === $field[1]
				? array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'days' => array( 'type' => 'string' ),
							'time' => array( 'type' => 'string' ),
						),
					),
				)
				: array( 'type' => 'string' );
		}
		return array(
			'type'                 => 'object',
			'properties'           => $properties,
			'additionalProperties' => false,
		);
	}
}
