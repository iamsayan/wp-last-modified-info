/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';
import { useSelect } from '@wordpress/data';
import { FontSizePicker, PanelBody, TextControl, SelectControl } from '@wordpress/components';
import { ColorPaletteControl, InspectorControls, LineHeightControl, useBlockProps } from '@wordpress/block-editor';

/**
 * Font sizes offered by both date blocks.
 */
const getFontSizes = () => [
    { name: __( 'Tiny', 'wp-last-modified-info' ), slug: 'tiny', size: 10 },
    { name: __( 'Small', 'wp-last-modified-info' ), slug: 'small', size: 14 },
    { name: __( 'Normal', 'wp-last-modified-info' ), slug: 'normal', size: 16 },
    { name: __( 'Big', 'wp-last-modified-info' ), slug: 'big', size: 20 },
];

/**
 * Build the edit component of a date block (the post and site modified date
 * blocks share the same settings and differ only by name).
 *
 * @param {string} blockName Block name, e.g. "wplmi/post-modified-date".
 * @return {Function} Edit component.
 */
const createDateBlockEdit = ( blockName ) => ( { attributes, setAttributes, context } ) => {
    const fontSizes = getFontSizes();

    // The post modified date belongs to a post: the Query Loop item's (block
    // context) or the post being edited. The preview used to show the edited
    // post's date in every loop item, and nothing in Site Editor templates.
    const isPostBlock = 'wplmi/post-modified-date' === blockName;
    const contextPostId = Number.isInteger( context?.postId ) ? context.postId : null;
    const editorPostId = useSelect( ( select ) => select( 'core/editor' )?.getCurrentPostId?.(), [] );
    const previewPostId = contextPostId || ( Number.isInteger( editorPostId ) ? editorPostId : null );

    return (
        <div { ...useBlockProps() }>
            { isPostBlock && ! previewPostId ? (
                <span className="wplmi-block-preview-placeholder">
                    { __( 'The modified date of each post appears here.', 'wp-last-modified-info' ) }
                </span>
            ) : (
                <ServerSideRender
                    block={ blockName }
                    attributes={ attributes }
                    urlQueryArgs={ isPostBlock ? { post_id: previewPostId } : undefined }
                />
            ) }
            <InspectorControls key='settings'>
                <PanelBody title={ __( 'Options', 'wp-last-modified-info' ) } initialOpen={ false }>
                    <TextControl
                        __next40pxDefaultSize
                        __nextHasNoMarginBottom
                        label={ __( 'Format', 'wp-last-modified-info' ) }
                        help={ __( 'Date Time format. Leave blank for default.', 'wp-last-modified-info' ) }
                        value={ attributes.format }
                        onChange={ ( value ) => setAttributes( { format: value } ) }
                    />
                    <SelectControl
                        __next40pxDefaultSize
                        __nextHasNoMarginBottom
                        label={ __( 'Display', 'wp-last-modified-info' ) }
                        value={ attributes.display }
                        options={ [
                            { label: __( 'Block', 'wp-last-modified-info' ), value: 'block' },
                            { label: __( 'Inline', 'wp-last-modified-info' ), value: 'inline' },
                        ] }
                        onChange={ ( value ) => setAttributes( { display: value } ) }
                    />
                    <SelectControl
                        __next40pxDefaultSize
                        __nextHasNoMarginBottom
                        label={ __( 'Text Align', 'wp-last-modified-info' ) }
                        value={ attributes.textAlign }
                        options={ [
                            { label: __( 'Left', 'wp-last-modified-info' ), value: 'left' },
                            { label: __( 'Center', 'wp-last-modified-info' ), value: 'center' },
                            { label: __( 'Right', 'wp-last-modified-info' ), value: 'right' },
                        ] }
                        onChange={ ( value ) => setAttributes( { textAlign: value } ) }
                    />
                </PanelBody>
                <PanelBody title={ __( 'Content', 'wp-last-modified-info' ) } initialOpen={ false }>
                    <TextControl
                        __next40pxDefaultSize
                        __nextHasNoMarginBottom
                        label={ __( 'Text Before', 'wp-last-modified-info' ) }
                        help={ __( 'Text to show before the timestamp', 'wp-last-modified-info' ) }
                        value={ attributes.textBefore }
                        onChange={ ( value ) => setAttributes( { textBefore: value } ) }
                    />
                    <TextControl
                        __next40pxDefaultSize
                        __nextHasNoMarginBottom
                        label={ __( 'Text After', 'wp-last-modified-info' ) }
                        help={ __( 'Text to show after the timestamp', 'wp-last-modified-info' ) }
                        value={ attributes.textAfter }
                        onChange={ ( value ) => setAttributes( { textAfter: value } ) }
                    />
                </PanelBody>
                <PanelBody title={ __( 'Typography', 'wp-last-modified-info' ) }>
                    <FontSizePicker
                        __next40pxDefaultSize
                        label={ __( 'Font Size', 'wp-last-modified-info' ) }
                        value={ attributes.varFontSize }
                        onChange={ ( value ) => setAttributes( { varFontSize: value } ) }
                        fallBackFontSize={ 16 }
                        fontSizes={ fontSizes }
                        withSlider={ true }
                    />
                    <LineHeightControl
                        __next40pxDefaultSize
                        __unstableInputWidth="auto"
                        label={ __( 'Line Height', 'wp-last-modified-info' ) }
                        value={ attributes.varLineHeight }
                        onChange={ ( value ) => setAttributes( { varLineHeight: value } ) }
                    />
                </PanelBody>
                <PanelBody title={ __( 'Colors', 'wp-last-modified-info' ) }>
                    <ColorPaletteControl
                        label={ __( 'Background', 'wp-last-modified-info' ) }
                        value={ attributes.varColorBackground }
                        onChange={ ( value ) => setAttributes( { varColorBackground: value } ) }
                    />
                    <ColorPaletteControl
                        label={ __( 'Text', 'wp-last-modified-info' ) }
                        value={ attributes.varColorText }
                        onChange={ ( value ) => setAttributes( { varColorText: value } ) }
                    />
                </PanelBody>
            </InspectorControls>
        </div>
    )
};
 
export default createDateBlockEdit;
