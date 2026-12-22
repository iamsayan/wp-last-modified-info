/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import ServerSideRender from '@wordpress/server-side-render';

/**
 * Edit component: server-side preview of the template tag output.
 *
 * The preview request has no current post, so the block showed nothing in the
 * editor. It now names the Query Loop item's post (block context) or the post
 * being edited, as the Modified Date block does.
 */
const EditPostModifiedTemplate = ( { attributes, context } ) => {
    const contextPostId = Number.isInteger( context?.postId ) ? context.postId : null;
    const editorPostId = useSelect( ( select ) => select( 'core/editor' )?.getCurrentPostId?.(), [] );
    const previewPostId = contextPostId || ( Number.isInteger( editorPostId ) ? editorPostId : null );

    return (
        <div { ...useBlockProps() }>
            { ! previewPostId ? (
                <span className="wplmi-block-preview-placeholder">
                    { __( 'The last modified info of each post appears here.', 'wp-last-modified-info' ) }
                </span>
            ) : (
                <ServerSideRender
                    block='wplmi/post-template-tag'
                    attributes={ attributes }
                    urlQueryArgs={ { post_id: previewPostId } }
                />
            ) }
        </div>
    )
};
 
export default EditPostModifiedTemplate;
