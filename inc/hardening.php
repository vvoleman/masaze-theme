<?php
/**
 * Základní zabezpečení na úrovni šablony (to podstatné řeší server a plugin).
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

namespace Vvoleman\Theme;

defined( 'ABSPATH' ) || exit;

// Neprozrazovat verzi WordPressu.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Bezpečnostní hlavičky pro frontend.
add_action(
	'send_headers',
	static function (): void {
		if ( is_admin() ) {
			return;
		}
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
	}
);

// Výčet uživatelů přes ?author=N a REST /wp/v2/users pro nepřihlášené.
add_action(
	'template_redirect',
	static function (): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- jen čteme, nic neměníme.
		if ( is_author() || isset( $_GET['author'] ) ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
);
add_filter(
	'rest_endpoints',
	static function ( array $endpoints ): array {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);
