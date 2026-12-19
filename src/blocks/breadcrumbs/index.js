import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: () => (
		<nav { ...useBlockProps( { className: 'annalou-breadcrumbs' } ) }>
			{ __( 'Úvod', 'annalou' ) } <span aria-hidden="true">/</span> { __( 'Aktuální stránka', 'annalou' ) }
		</nav>
	),
	save: () => null,
} );
