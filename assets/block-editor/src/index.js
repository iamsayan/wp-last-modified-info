/**
 * WordPress dependencies
 */
import { registerPlugin } from '@wordpress/plugins';

/**
 * Internal dependencies
 */
import PostModifiedDateChange from './components/post-modified-field';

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
