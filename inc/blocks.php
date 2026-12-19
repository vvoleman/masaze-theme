<?php
/**
 * Registrace vlastních bloků šablony (build/blocks/*).
 *
 * @package AnnaLou
 */

declare(strict_types=1);

namespace AnnaLou\Theme;

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	static function (): void {
		$build    = get_theme_file_path( 'build/blocks' );
		$manifest = $build . '/blocks-manifest.php';

		if ( ! is_dir( $build ) ) {
			return;
		}

		if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) && is_readable( $manifest ) ) {
			wp_register_block_types_from_metadata_collection( $build, $manifest );
			return;
		}

		$block_jsons = glob( $build . '/*/block.json' );
		foreach ( false === $block_jsons ? array() : $block_jsons as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
);

// Patička: odkazy na Facebook a Instagram z údajů salonu (plugin annalou-core), jen když jsou vyplněné.
add_filter(
	'render_block_core/navigation',
	static function ( string $content, array $block ): string {
		$class = $block['attrs']['className'] ?? '';
		if ( ! is_string( $class ) || ! str_contains( $class, 'annalou-footer__nav' ) || ! function_exists( 'AnnaLou\\Core\\site_info' ) ) {
			return $content;
		}
		$info  = \AnnaLou\Core\site_info();
		$items = '';
		foreach ( array(
			'facebook_url'  => 'Facebook',
			'instagram_url' => 'Instagram',
		) as $key => $label ) {
			$url = $info->get( $key );
			if ( '' !== $url ) {
				$items .= sprintf(
					'<li class="wp-block-navigation-item wp-block-navigation-link"><a class="wp-block-navigation-item__content" href="%s" target="_blank" rel="noopener"><span class="wp-block-navigation-item__label">%s</span></a></li>',
					esc_url( $url ),
					esc_html( $label )
				);
			}
		}
		if ( '' === $items ) {
			return $content;
		}
		$position = strrpos( $content, '</ul>' );
		return false === $position ? $content : substr_replace( $content, $items, $position, 0 );
	},
	10,
	2
);
