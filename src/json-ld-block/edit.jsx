/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';
/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps } from '@wordpress/block-editor';
/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
import { useState } from 'react';
import { TextareaControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	return (
		<div { ...useBlockProps() }>
			<TextareaControl
				label={ __( 'JSON-LD', 'json-ld-block' ) }
				help={ __( 'Enter valid JSON.', 'json-ld-block' ) }
				rows={ 4 }
				value={ attributes.json || '' }
				onChange={ ( value ) => setAttributes( { json: value } ) }
			/>
		</div>
	);
}
