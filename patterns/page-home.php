<?php
/**
 * Title: Úvodní stránka (celá)
 * Slug: annalou/page-home
 * Categories: annalou
 * Post Types: page
 * Keywords: úvod, homepage
 * Description: Všechny sekce úvodní stránky podle návrhu; jednotlivé části jdou upravit nebo smazat.
 *
 * @package AnnaLou
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

foreach ( array( 'hero-home', 'offer', 'services', 'team', 'gift-cta', 'latest-posts', 'closing' ) as $annalou_part ) {
	include __DIR__ . '/' . $annalou_part . '.php';
	echo "\n\n";
}
