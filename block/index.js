/**
 * "Brimly" block, editor side. Plain JavaScript (no build step): the
 * editor shows a placeholder, the widget itself appears on the published
 * page (block/render.php).
 */
( function ( blocks, blockEditor, components, element, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var sprintf = i18n.sprintf;
	var settings = window.brimlyBlock || {};

	var TYPES = [
		{ value: 'planning', label: __( 'Class schedule', 'brimly' ), path: '' },
		{ value: 'rdv', label: __( 'Appointments', 'brimly' ), path: '/rdv' },
		{ value: 'espace', label: __( 'Member area', 'brimly' ), path: '/espace' },
		{ value: 'contact', label: __( 'Contact form', 'brimly' ), path: '/contact' },
	];

	function typeOf( value ) {
		for ( var i = 0; i < TYPES.length; i++ ) {
			if ( TYPES[ i ].value === value ) {
				return TYPES[ i ];
			}
		}
		return TYPES[ 0 ];
	}

	function studioOf( value ) {
		var v = String( value || '' ).trim().toLowerCase();
		var m = v.match( /\/(?:s|widget)\/([a-z0-9-]+)/ );
		if ( m ) {
			v = m[ 1 ];
		}
		return /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test( v ) ? v : '';
	}

	blocks.registerBlockType( 'brimly/widget', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var type = typeOf( attributes.type );
			var studio = studioOf( attributes.studio ) || settings.studio || '';
			var blockProps = blockEditor.useBlockProps();

			var instructions = studio
				? sprintf(
						/* translators: %s: studio identifier on Brimly. */
						__( 'Studio: %s. The widget shows on the published page.', 'brimly' ),
						studio
				  )
				: __( 'Add your studio address in Settings → Brimly, or in this block’s settings.', 'brimly' );

			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Widget', 'brimly' ) },
						el( components.SelectControl, {
							label: __( 'Show', 'brimly' ),
							value: type.value,
							options: TYPES.map( function ( t ) {
								return { value: t.value, label: t.label };
							} ),
							onChange: function ( value ) {
								props.setAttributes( { type: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						el( components.TextControl, {
							label: __( 'Studio address (optional)', 'brimly' ),
							help: __( 'Leave empty to use the studio set in Settings → Brimly.', 'brimly' ),
							value: attributes.studio,
							placeholder: settings.studio || 'studio-lumen',
							onChange: function ( value ) {
								props.setAttributes( { studio: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						components.Placeholder,
						{ icon: 'calendar-alt', label: 'Brimly · ' + type.label, instructions: instructions },
						studio
							? el(
									components.ExternalLink,
									{ href: settings.origin + '/widget/' + studio + type.path },
									__( 'Preview the widget', 'brimly' )
							  )
							: el(
									components.Button,
									{ variant: 'secondary', href: settings.settingsUrl },
									__( 'Open Settings → Brimly', 'brimly' )
							  )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n );
