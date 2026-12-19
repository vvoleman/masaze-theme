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

add_action(
	'init',
	static function (): void {
		register_block_pattern_category( 'annalou', array( 'label' => __( 'Anna Lou', 'annalou' ) ) );
	}
);
