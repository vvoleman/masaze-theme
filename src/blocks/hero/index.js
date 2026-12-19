import { registerBlockType } from '@wordpress/blocks';
import {
	useBlockProps,
	useInnerBlocksProps,
	InnerBlocks,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	BlockControls,
} from '@wordpress/block-editor';
import { PanelBody, FocalPointPicker, Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

const TEMPLATE = [
	[
		'core/group',
		{
			className: 'annalou-hero__row',
			layout: { type: 'flex', flexWrap: 'wrap', justifyContent: 'space-between', verticalAlignment: 'bottom' },
		},
		[
			[
				'core/group',
				{ className: 'annalou-hero__text', layout: { type: 'flex', orientation: 'vertical' } },
				[
					[ 'core/heading', { level: 1, placeholder: __( 'Nadpis…', 'annalou' ) } ],
					[ 'core/paragraph', { placeholder: __( 'Krátký text pod nadpisem…', 'annalou' ) } ],
				],
			],
			[ 'core/buttons', {}, [ [ 'core/button', { text: __( 'Rezervovat termín', 'annalou' ) } ] ] ],
		],
	],
];

function Arc() {
	return (
		<svg className="annalou-hero__arc" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
			<path
				d="M0,96 C180,40 330,14 470,26 C700,46 980,104 1440,70"
				fill="none"
				stroke="#F38BC0"
				strokeWidth="2"
				vectorEffect="non-scaling-stroke"
				opacity=".9"
			/>
			<path d="M0,120 L0,112 C200,62 350,40 490,52 C720,72 1000,122 1440,88 L1440,120 Z" fill="#fff" />
		</svg>
	);
}

registerBlockType( metadata.name, {
	edit( { attributes, setAttributes } ) {
		const { mediaId, mediaUrl, focalPoint } = attributes;
		const onSelect = ( m ) => setAttributes( { mediaId: m.id, mediaUrl: m.url } );
		const blockProps = useBlockProps( { className: 'annalou-hero alignfull' } );
		const innerBlocksProps = useInnerBlocksProps( { className: 'annalou-hero__inner' }, { template: TEMPLATE } );

		return (
			<section { ...blockProps }>
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ mediaId }
						mediaURL={ mediaUrl }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ onSelect }
						name={ mediaUrl ? __( 'Vyměnit fotku', 'annalou' ) : __( 'Přidat fotku', 'annalou' ) }
					/>
				</BlockControls>
				{ mediaUrl && (
					<InspectorControls>
						<PanelBody title={ __( 'Fotka', 'annalou' ) }>
							<FocalPointPicker
								label={ __( 'Výřez fotky', 'annalou' ) }
								url={ mediaUrl }
								value={ focalPoint }
								onChange={ ( v ) => setAttributes( { focalPoint: v } ) }
							/>
							<Button
								variant="secondary"
								isDestructive
								onClick={ () => setAttributes( { mediaId: undefined, mediaUrl: '' } ) }
							>
								{ __( 'Odebrat fotku', 'annalou' ) }
							</Button>
						</PanelBody>
					</InspectorControls>
				) }
				{ mediaUrl ? (
					<img
						className="annalou-hero__img"
						src={ mediaUrl }
						alt=""
						style={ { objectPosition: `${ focalPoint.x * 100 }% ${ focalPoint.y * 100 }%` } }
					/>
				) : (
					<div className="annalou-hero__placeholder">
						<MediaPlaceholder
							icon="format-image"
							labels={ { title: __( 'Fotka do pozadí', 'annalou' ) } }
							allowedTypes={ [ 'image' ] }
							accept="image/*"
							onSelect={ onSelect }
						/>
					</div>
				) }
				<div { ...innerBlocksProps } />
				<Arc />
			</section>
		);
	},
	save: () => <InnerBlocks.Content />,
} );
