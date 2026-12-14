/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';
import { PanelBody, RangeControl, SelectControl, TextControl, ToggleControl, Placeholder } from '@wordpress/components';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';

/**
 * Shown in the editor while the list is empty: only posts edited after they
 * were published are listed, so a new site has none.
 */
const EmptyList = () => (
	<Placeholder
		icon="update"
		label={ __( 'Recently Updated Posts', 'wp-last-modified-info' ) }
		instructions={ __( 'No updated posts yet. Posts appear here after they are edited following publication.', 'wp-last-modified-info' ) }
	/>
);

const Edit = ( { attributes, setAttributes } ) => {
	const { number, postType, showDate, dateType, dateFormat } = attributes;

	// Viewable post types without media. The server accepts public post types only
	// (no media or Elementor templates) and shows nothing for any other type.
	const postTypes = useSelect( ( select ) => {
		const types = select( coreStore ).getPostTypes( { per_page: -1 } ) || [];
		return types.filter( ( type ) => type.viewable && 'attachment' !== type.slug );
	}, [] );

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'wp-last-modified-info' ) }>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Number of posts', 'wp-last-modified-info' ) }
						value={ number }
						min={ 1 }
						max={ 50 }
						onChange={ ( value ) => setAttributes( { number: value || 5 } ) }
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Post type', 'wp-last-modified-info' ) }
						value={ postType }
						options={ postTypes.length
							? postTypes.map( ( type ) => ( { label: type.labels?.name || type.name, value: type.slug } ) )
							: [ { label: __( 'Posts', 'wp-last-modified-info' ), value: 'post' } ] }
						onChange={ ( value ) => setAttributes( { postType: value } ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show modified date', 'wp-last-modified-info' ) }
						checked={ showDate }
						onChange={ ( value ) => setAttributes( { showDate: value } ) }
					/>
					{ showDate && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Date type', 'wp-last-modified-info' ) }
							value={ dateType }
							options={ [
								{ label: __( 'Date', 'wp-last-modified-info' ), value: 'default' },
								{ label: __( 'Time since update (e.g. "3 days ago")', 'wp-last-modified-info' ), value: 'human_readable' },
							] }
							onChange={ ( value ) => setAttributes( { dateType: value } ) }
						/>
					) }
					{ showDate && 'default' === dateType && (
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Date format', 'wp-last-modified-info' ) }
							help={ __( 'PHP date format, for example F j, Y. Leave blank for the site date format.', 'wp-last-modified-info' ) }
							value={ dateFormat }
							onChange={ ( value ) => setAttributes( { dateFormat: value } ) }
						/>
					) }
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block="wplmi/recently-updated-posts"
				attributes={ attributes }
				EmptyResponsePlaceholder={ EmptyList }
			/>
		</div>
	);
};

export default Edit;
