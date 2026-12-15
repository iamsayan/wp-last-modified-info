/**
 * Stand-in for the "react-jsx-runtime" script that WordPress registers from 6.6.
 *
 * The block and block editor scripts are built with the new JSX transform,
 * which calls window.ReactJSXRuntime.jsx(). On WordPress 5.8 to 6.5 that script
 * does not exist, so the plugin registers this one, which maps the calls to
 * React.createElement(). Loaded only when WordPress has no script of that name.
 *
 * @since 1.9.8
 */
( function ( React ) {
	'use strict';

	if ( ! React || window.ReactJSXRuntime ) {
		return;
	}

	var hasOwn = Object.prototype.hasOwnProperty;

	function create( type, props, key, isStatic ) {
		var config = {};
		var children;

		for ( var name in props ) {
			if ( hasOwn.call( props, name ) && 'children' !== name ) {
				config[ name ] = props[ name ];
			}
		}

		if ( undefined !== key ) {
			config.key = key;
		}

		if ( ! props || ! hasOwn.call( props, 'children' ) ) {
			return React.createElement( type, config );
		}

		children = props.children;

		// jsxs() gets a fixed list of children: pass them one by one, as JSX did
		// before, so React does not ask for a "key" on each of them.
		if ( isStatic && Array.isArray( children ) ) {
			return React.createElement.apply( null, [ type, config ].concat( children ) );
		}

		return React.createElement( type, config, children );
	}

	window.ReactJSXRuntime = {
		Fragment: React.Fragment,
		jsx: function ( type, props, key ) {
			return create( type, props, key, false );
		},
		jsxs: function ( type, props, key ) {
			return create( type, props, key, true );
		},
	};
}( window.React ) );
