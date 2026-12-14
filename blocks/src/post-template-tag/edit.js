/**
 * WordPress dependencies
 */
import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';

/**
 * Edit component: server-side preview of the template tag output.
 */
const EditPostModifiedTemplate = ( { attributes } ) => {
    return (
        <div { ...useBlockProps() }>
            <ServerSideRender
                block='wplmi/post-template-tag'
                attributes={ attributes }
            />
        </div>
    )
};
 
export default EditPostModifiedTemplate;