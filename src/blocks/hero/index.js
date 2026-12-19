import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, RichText, MediaPlaceholder } from '@wordpress/block-editor';
import metadata from './block.json';
import './style.scss';

function Arc() {
	return (
		<svg className="annalou-hero__arc" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
			<path d="M0,96 C180,40 330,14 470,26 C700,46 980,104 1440,70" fill="none" stroke="#DE2588" strokeWidth="2" />
			<path d="M0,120 L0,112 C200,62 350,40 490,52 C720,72 1000,122 1440,88 L1440,120 Z" fill="#fff" />
		</svg>
	);
}

registerBlockType( metadata.name, {
	edit( { attributes, setAttributes } ) {
		const { heading, text, mediaUrl } = attributes;
		return (
			<section { ...useBlockProps( { className: 'annalou-hero alignfull' } ) }>
				{ mediaUrl ? (
					<img className="annalou-hero__img" src={ mediaUrl } alt="" />
				) : (
					<MediaPlaceholder
						allowedTypes={ [ 'image' ] }
						onSelect={ ( m ) => setAttributes( { mediaId: m.id, mediaUrl: m.url } ) }
					/>
				) }
				<div className="annalou-hero__inner">
					<RichText tagName="h1" allowedFormats={ [ "core/bold" ] } value={ heading } onChange={ ( v ) => setAttributes( { heading: v } ) } />
					<RichText tagName="p" allowedFormats={ [ "core/bold" ] } placeholder="Krátký text pod nadpisem…" value={ text } onChange={ ( v ) => setAttributes( { text: v } ) } />
				</div>
				<Arc />
			</section>
		);
	},
	save: () => null,
} );
