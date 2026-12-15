/**
 * Script module of the "Modified" field of the post summary (WordPress 7.2+).
 *
 * WordPress loads it for the `modified` field the plugin registers with
 * wp_register_entity_fields() (see BlockEditor::register_entity_field()). The
 * field's parts are built with the block editor control and put on
 * `window.wplmiEntityFields` by its script; they are read when used, so the
 * order in which the two load does not matter.
 */
const parts = () => ( window.wplmiEntityFields && window.wplmiEntityFields.modified ) || {};
const element = ( component, props ) =>
	component && window.wp && window.wp.element ? window.wp.element.createElement( component, props ) : null;

export default {
	modified: {
		render: ( props ) => element( parts().render, props ),
		Edit: ( props ) => element( parts().Edit, props ),
		isVisible: ( item ) => ( parts().isVisible ? parts().isVisible( item ) : true ),
	},
};
