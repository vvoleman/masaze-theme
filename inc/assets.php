<?php
/**
 * Styly šablony, styly bloků a drobná nastavení editoru.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

namespace Vvoleman\Theme;

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	static function (): void {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$version = (string) wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'vvoleman-masaze', get_theme_file_uri( 'assets/css/theme.css' ), array(), $version );
	}
);

add_action(
	'init',
	static function (): void {
		register_block_style(
			'core/table',
			array(
				'name'  => 'pricelist',
				'label' => __( 'Ceník', 'vvoleman-masaze' ),
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'inverse',
				'label' => __( 'Bílé (na barevném pozadí)', 'vvoleman-masaze' ),
			)
		);
		register_block_pattern_category( 'vvoleman-theme', array( 'label' => __( 'Anna Lou', 'vvoleman-masaze' ) ) );
	}
);

// Výtah stránky v záhlaví jen ručně vyplněný (ne automaticky z obsahu).
add_filter(
	'render_block_core/post-excerpt',
	static function ( string $content, array $block ): string {
		$class = $block['attrs']['className'] ?? '';
		if ( is_string( $class ) && str_contains( $class, 'vt-page-header__lead' ) && ! has_excerpt() ) {
			return '';
		}
		return $content;
	},
	10,
	2
);

// Sekce „Nejnovější příspěvky“ bez příspěvků se nevykreslí vůbec (ani nadpis).
add_filter(
	'render_block_core/group',
	static function ( string $content, array $block ): string {
		$class = $block['attrs']['className'] ?? '';
		if ( is_string( $class ) && str_contains( $class, 'vt-latest' ) && ! str_contains( $content, 'wp-block-post-template' ) ) {
			return '';
		}
		return $content;
	},
	10,
	2
);

// Karta příspěvku bez náhledového obrázku: růžová plocha místo prázdného místa (jako v návrhu).
add_filter(
	'render_block_core/post-featured-image',
	static function ( string $content, array $block ): string {
		$class = $block['attrs']['className'] ?? '';
		if ( '' !== $content || ! is_string( $class ) || ! str_contains( $class, 'vt-thumb' ) ) {
			return $content;
		}
		return '<div class="vt-thumb-placeholder" aria-hidden="true"></div>';
	},
	10,
	2
);

// Nadpis záhlaví podstránky: poslední slovo tučně („Kurzy **masáže**“), jako v návrhu.
$vvoleman_theme_title_accent = static function ( string $content, array $block ): string {
	$class = $block['attrs']['className'] ?? '';
	if ( ! is_string( $class ) || ! str_contains( $class, 'vt-title-accent' ) || str_contains( $content, '<strong' ) ) {
		return $content;
	}
	return (string) preg_replace( '/(\s|>)([^\s<>]+)(<\/(?:a|h[1-6])>)/u', '$1<strong>$2</strong>$3', $content, 1 );
};
add_filter( 'render_block_core/post-title', $vvoleman_theme_title_accent, 10, 2 );
add_filter( 'render_block_core/query-title', $vvoleman_theme_title_accent, 10, 2 );

// Woo do hlavičky sám vkládá ikonu účtu; e-shop je bez zákaznických účtů.
add_filter(
	'hooked_block_types',
	static function ( array $hooked ): array {
		return array_values( array_diff( $hooked, array( 'woocommerce/customer-account' ) ) );
	}
);
