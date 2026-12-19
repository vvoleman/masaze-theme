import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: () => (
		<nav { ...useBlockProps( { className: 'vt-breadcrumbs' } ) }>
			{ __( 'Úvod', 'vvoleman-masaze' ) } <span aria-hidden="true">/</span> { __( 'Aktuální stránka', 'vvoleman-masaze' ) }
		</nav>
	),
	save: () => null,
} );
