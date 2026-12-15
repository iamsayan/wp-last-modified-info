/**
 * WordPress dependencies
 */
import { registerPlugin } from '@wordpress/plugins';

/**
 * Internal dependencies
 */
import PostModifiedDateChange, { entityFieldParts } from './components/post-modified-field';

// Read by the script module of the `modified` post summary field (WordPress 7.2+).
window.wplmiEntityFields = { modified: entityFieldParts };

const WPLastModifiedInfo = () => {
    return (
        <PostModifiedDateChange />
    );
};

// The slot for the control: in @wordpress/editor from WordPress 6.6, in
// @wordpress/edit-post before. Without either, there is nowhere to show it.
if ( window.wp?.editor?.PluginPostStatusInfo || window.wp?.editPost?.PluginPostStatusInfo ) {
	registerPlugin( 'wp-last-modified-info', {
		render: WPLastModifiedInfo,
		icon: null,
	} );
}
