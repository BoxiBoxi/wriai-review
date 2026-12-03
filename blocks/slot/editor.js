/* Khối "Khối dữ liệu theme": xem trước thật bằng ServerSideRender, chọn loại khối ở cột phải. */
( function ( wp ) {
	var el = wp.element.createElement;
	var slots = window.wrvSlots || [];
	var options = slots.map( function ( s ) { return { value: s.name, label: s.label }; } );

	wp.blocks.registerBlockType( 'wriai-review/slot', {
		edit: function ( props ) {
			var attrs = props.attributes;
			var postId = wp.data.useSelect( function ( select ) {
				var ed = select( 'core/editor' );
				return ed && ed.getCurrentPostId ? ed.getCurrentPostId() : 0;
			}, [] );
			var current = slots.filter( function ( s ) { return s.name === attrs.name; } )[ 0 ];
			var blockProps = wp.blockEditor.useBlockProps( { className: 'wrv-slot-editor' } );
			return el(
				'div',
				blockProps,
				el(
					wp.blockEditor.InspectorControls,
					null,
					el(
						wp.components.PanelBody,
						{ title: 'Khối dữ liệu' },
						el( wp.components.SelectControl, {
							label: 'Loại khối',
							value: attrs.name,
							options: options,
							onChange: function ( v ) { props.setAttributes( { name: v } ); },
							help: current ? current.desc : ''
						} ),
					)
				),
				el( wp.serverSideRender, {
					block: 'wriai-review/slot',
					attributes: { name: attrs.name, className: attrs.className },
					urlQueryArgs: { wrv_post: postId || 0 }
				} )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
