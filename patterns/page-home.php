<?php
/**
 * Title: Úvodní stránka (celá)
 * Slug: vvoleman-theme/page-home
 * Categories: vvoleman-theme
 * Post Types: page
 * Keywords: úvod, homepage
 * Description: Všechny sekce úvodní stránky podle návrhu; jednotlivé části jdou upravit nebo smazat.
 *
 * @package Vvoleman\Theme
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

foreach ( array( 'hero-home', 'offer', 'services', 'team', 'gift-cta', 'latest-posts', 'closing' ) as $vvoleman_theme_part ) {
	include __DIR__ . '/' . $vvoleman_theme_part . '.php';
	echo "\n\n";
}
