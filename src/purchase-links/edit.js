import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Disabled,
	PanelBody,
	TextControl,
	Placeholder,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect, useRef, useState } from '@wordpress/element';
import ServerSideRender from '@wordpress/server-side-render';

const NoLinks = () => (
	<Placeholder
		icon="cart"
		label={ __( 'Book Purchase Links', 'book-cpt' ) }
		instructions={ __(
			'Add purchase links in the Book details meta box below the editor and save, then they will appear here.',
			'book-cpt'
		) }
	/>
);

/**
 * Counts finished saves. Purchase links live in a meta box, so the preview can
 * only pick up changes once that has been saved too.
 */
function useSaveCount() {
	const isSaving = useSelect(
		( select ) =>
			!! select( 'core/editor' )?.isSavingPost?.() ||
			!! select( 'core/edit-post' )?.isSavingMetaBoxes?.(),
		[]
	);
	const wasSaving = useRef( false );
	const [ count, setCount ] = useState( 0 );

	useEffect( () => {
		if ( wasSaving.current && ! isSaving ) {
			setCount( ( current ) => current + 1 );
		}
		wasSaving.current = isSaving;
	}, [ isSaving ] );

	return count;
}

/**
 * The editor's own block wrapper already applies the alignment and margin, so
 * they are left out of the preview to avoid applying them twice.
 */
function getPreviewAttributes( { align, style, ...attributes } ) {
	const { margin, ...spacing } = style?.spacing || {};
	return style
		? { ...attributes, style: { ...style, spacing } }
		: attributes;
}

export default function Edit( { attributes, setAttributes, context } ) {
	const { buttonLabel } = attributes;
	const { postId, postType } = context;
	const blockProps = useBlockProps();
	const saveCount = useSaveCount();

	let preview;
	if ( 'book' !== postType ) {
		preview = (
			<Placeholder
				icon="cart"
				label={ __( 'Book Purchase Links', 'book-cpt' ) }
				instructions={ __(
					'This block reads purchase links from the current book. Place it on a book template or single book page.',
					'book-cpt'
				) }
			/>
		);
	} else if ( ! postId ) {
		preview = <NoLinks />;
	} else {
		preview = (
			<Disabled>
				<ServerSideRender
					block="book-cpt/purchase-links"
					attributes={ getPreviewAttributes( attributes ) }
					urlQueryArgs={ { post_id: postId, saves: saveCount } }
					EmptyResponsePlaceholder={ NoLinks }
				/>
			</Disabled>
		);
	}

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Button settings', 'book-cpt' ) }>
					<TextControl
						label={ __( 'Button label', 'book-cpt' ) }
						value={ buttonLabel }
						onChange={ ( value ) =>
							setAttributes( { buttonLabel: value } )
						}
						help={ __(
							'Text for the main button. Leave empty to choose it from the product type and price.',
							'book-cpt'
						) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>{ preview }</div>
		</>
	);
}
