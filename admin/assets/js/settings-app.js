/* XT Framework 3 settings app: the 2.x Settings API shapes of an XT plugin (no build step).
   Field types `<prefix>-checklist` (multiselect), `<prefix>-group` (one option holding sub-values),
   `<prefix>-pair` (two values in one `a:b` text), `<prefix>-rows` (a list of rows, such as time ranges),
   and two buttons: `<prefix>-batch` (a batch job run in steps) and `<prefix>-action` (a 2.x admin action),
   plus Tools cards linking to the plugin's other admin screens.
   Each value is kept in the shape the 2.x settings page stores (checkboxes 'yes' / 'no', numbers as text).
   The plugin passes its prefix in window.xtfwLegacyFields (see includes/class-*-v3.php). The same file ships
   in several XT plugins; each prefix registers once. */
( function ( wp, admin ) {
	'use strict';

	if ( ! wp || ! wp.element || ! admin || ! admin.registerFieldType ) {
		return;
	}

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var done = ( window.xtfwLegacyFieldsDone = window.xtfwLegacyFieldsDone || {} );
	var configs = window.xtfwLegacyFields || [];

	function isOn( v ) {
		return v === true || v === 1 || v === '1' || v === 'yes' || v === 'on' || v === 'true';
	}

	function blank( v ) {
		return v === undefined || v === null || v === '';
	}

	/* Stored 2.x shape -> what the built-in control edits. */
	function decode( part, v ) {
		if ( v === undefined || v === null ) {
			v = part.default;
		}
		switch ( part.type ) {
			case 'toggle':
				return isOn( v );
			case 'range':
			case 'number':
				return blank( v ) || isNaN( Number( v ) ) ? '' : Number( v );
			case 'checklist':
				return Array.isArray( v ) ? v.map( String ) : [];
			default:
				return blank( v ) ? '' : String( v );
		}
	}

	/* Control value -> stored 2.x shape. */
	function encode( part, v ) {
		switch ( part.type ) {
			case 'toggle':
				return part.codec === 'one-zero' ? ( v ? '1' : '0' ) : v ? 'yes' : 'no';
			case 'range':
			case 'number':
				return blank( v ) || isNaN( Number( v ) ) ? '' : String( v );
			case 'checklist':
				return Array.isArray( v ) ? v : [];
			default:
				return blank( v ) ? '' : String( v );
		}
	}

	function Checklist( props ) {
		var options = props.options || [];
		var value = Array.isArray( props.value ) ? props.value.map( String ) : [];
		return el(
			'div',
			{
				className: 'xt-lf-checklist' + ( options.length > 10 ? ' is-long' : '' ),
				role: 'group',
				'aria-label': props.label,
				id: props.inputId,
			},
			options.map( function ( o ) {
				var id = props.inputId + '-' + o.value;
				var checked = value.indexOf( String( o.value ) ) > -1;
				return el(
					'label',
					{ key: o.value, htmlFor: id, className: 'xt-lf-check' },
					el( 'input', {
						id: id,
						type: 'checkbox',
						checked: checked,
						disabled: props.disabled,
						onChange: function ( e ) {
							var on = e.target.checked;
							// Option order, as the 2.x multiselect saves it; values that are no option are kept.
							var next = options
								.map( function ( x ) {
									return String( x.value );
								} )
								.filter( function ( x ) {
									return x === String( o.value ) ? on : value.indexOf( x ) > -1;
								} );
							value.forEach( function ( x ) {
								if ( next.indexOf( x ) < 0 && ! options.some( function ( y ) { return String( y.value ) === x; } ) ) {
									next.push( x );
								}
							} );
							props.onChange( next );
						},
					} ),
					el( 'span', null, o.label )
				);
			} )
		);
	}

	function Part( p ) {
		var part = p.part;
		var v = decode( part, p.value );
		var set = function ( x ) {
			p.onChange( encode( part, x ) );
		};
		if ( part.type === 'date' ) {
			return el( 'input', {
				id: p.inputId,
				type: 'date',
				className: 'xt-lf-date components-text-control__input',
				value: v,
				disabled: p.disabled,
				onChange: function ( e ) {
					set( e.target.value );
				},
			} );
		}
		if ( part.type === 'checklist' ) {
			return el( Checklist, {
				options: part.options,
				value: v,
				onChange: set,
				disabled: p.disabled,
				inputId: p.inputId,
				label: part.label,
			} );
		}
		var FieldControl = admin.components && admin.components.FieldControl;
		if ( ! FieldControl ) {
			return el( 'code', null, String( p.value == null ? '' : p.value ) );
		}
		var field = Object.assign( {}, part, {
			id: p.inputId,
			default: decode( part, part.default ),
			tier: 'free',
			locked: false,
			readOnly: false,
			options: part.options || [],
		} );
		return el( FieldControl, {
			field: field,
			value: v,
			onChange: set,
			disabled: p.disabled,
			device: p.device,
			inputId: p.inputId,
			variant: 'row',
		} );
	}

	/* A part's own show_if: [ [ key, '=' | '!=', value ], ... ] against the group's other parts. */
	function partShown( part, raw, parts ) {
		return ( part.show_if || [] ).every( function ( c ) {
			var other = parts.filter( function ( x ) {
				return x.id === c[ 0 ];
			} )[ 0 ];
			var cur = String( raw[ c[ 0 ] ] !== undefined ? raw[ c[ 0 ] ] : other ? other.default : '' );
			return c[ 1 ] === '!=' ? cur !== String( c[ 2 ] ) : cur === String( c[ 2 ] );
		} );
	}

	function objectOf( v ) {
		return v && typeof v === 'object' && ! Array.isArray( v ) ? v : {};
	}

	function GroupControl( props ) {
		var field = props.field;
		var parts = field.parts || [];
		var raw = objectOf( props.value );
		return el(
			'div',
			{ className: 'xt-lf-group', role: 'group', 'aria-label': field.label, id: props.inputId },
			parts.map( function ( part ) {
				if ( ! partShown( part, raw, parts ) ) {
					return null;
				}
				var id = props.inputId + '-' + part.id;
				return el(
					'div',
					{ key: part.id, className: 'xt-lf-row xt-lf-type-' + part.type },
					el(
						'label',
						{ className: 'xt-lf-label', htmlFor: id },
						part.label,
						part.badge ? el( 'span', { className: 'xt-lf-badge' }, part.badge ) : null
					),
					el(
						'div',
						{ className: 'xt-lf-control' },
						el( Part, {
							part: part,
							value: Object.prototype.hasOwnProperty.call( raw, part.id ) ? raw[ part.id ] : undefined,
							onChange: function ( x ) {
								var next = Object.assign( {}, raw );
								// The 2.x page saves every part of a group: fill the ones never saved with their defaults.
								parts.forEach( function ( q ) {
									if ( ! Object.prototype.hasOwnProperty.call( next, q.id ) ) {
										next[ q.id ] = q.default;
									}
								} );
								next[ part.id ] = x;
								props.onChange( next );
							},
							disabled: props.disabled || !! part.disabled,
							device: props.device,
							inputId: id,
						} )
					)
				);
			} )
		);
	}

	function PairControl( props ) {
		var field = props.field;
		var sep = field.separator || ':';
		var parts = field.parts || [];
		var bits = blank( props.value ) ? [] : String( props.value ).split( sep );
		return el(
			'div',
			{ className: 'xt-lf-pair', role: 'group', 'aria-label': field.label, id: props.inputId },
			parts.map( function ( part, i ) {
				var id = props.inputId + '-' + part.id;
				return el(
					Fragment,
					{ key: part.id },
					i > 0 && field.joiner ? el( 'span', { className: 'xt-lf-joiner', 'aria-hidden': 'true' }, field.joiner ) : null,
					el(
						'div',
						{ className: 'xt-lf-part' },
						el( 'label', { className: 'xt-lf-label', htmlFor: id }, part.label ),
						el( Part, {
							part: Object.assign( {}, part, { default: '' } ),
							value: bits[ i ] === undefined ? '' : bits[ i ],
							onChange: function ( x ) {
								var next = parts.map( function ( q, j ) {
									return j === i ? x : bits[ j ] === undefined ? '' : bits[ j ];
								} );
								props.onChange(
									next.every( function ( b ) {
										return b === '';
									} )
										? ''
										: next.join( sep )
								);
							},
							disabled: props.disabled,
							device: props.device,
							inputId: id,
						} )
					)
				);
			} )
		);
	}

	function RowsControl( props ) {
		var field = props.field;
		var parts = field.parts || [];
		var rows = Array.isArray( props.value ) ? props.value : [];
		var fresh = function () {
			var row = {};
			parts.forEach( function ( q ) {
				row[ q.id ] = q.default;
			} );
			return row;
		};
		var setRows = function ( next ) {
			props.onChange( next );
		};
		return el(
			'div',
			{ className: 'xt-lf-rows', role: 'group', 'aria-label': field.label, id: props.inputId },
			rows.map( function ( row, r ) {
				var raw = objectOf( row );
				return el(
					'div',
					{ key: r, className: 'xt-lf-rowline' },
					parts.map( function ( part ) {
						var id = props.inputId + '-' + r + '-' + part.id;
						return el(
							'div',
							{ key: part.id, className: 'xt-lf-part xt-lf-type-' + part.type },
							el( 'label', { className: 'xt-lf-label', htmlFor: id }, part.label ),
							el( Part, {
								part: part,
								value: Object.prototype.hasOwnProperty.call( raw, part.id ) ? raw[ part.id ] : undefined,
								onChange: function ( x ) {
									var next = rows.slice();
									next[ r ] = Object.assign( fresh(), raw );
									next[ r ][ part.id ] = x;
									setRows( next );
								},
								disabled: props.disabled,
								device: props.device,
								inputId: id,
							} )
						);
					} ),
					el(
						'button',
						{
							type: 'button',
							className: 'components-button is-tertiary is-destructive xt-lf-remove',
							disabled: props.disabled,
							onClick: function () {
								setRows( rows.filter( function ( x, j ) {
									return j !== r;
								} ) );
							},
						},
						field.remove_label || 'Remove'
					)
				);
			} ),
			el(
				'button',
				{
					type: 'button',
					className: 'components-button is-secondary',
					disabled: props.disabled,
					onClick: function () {
						setRows( rows.concat( [ fresh() ] ) );
					},
				},
				field.add_label || '+ Add'
			)
		);
	}

	function post( data ) {
		var body = new window.FormData();
		Object.keys( data ).forEach( function ( k ) {
			body.append( k, data[ k ] );
		} );
		return window
			.fetch( window.ajaxurl || '/wp-admin/admin-ajax.php', { method: 'POST', credentials: 'same-origin', body: body } )
			.then( function ( r ) {
				return r.json();
			} );
	}

	function text( html ) {
		var d = document.createElement( 'div' );
		d.innerHTML = html || '';
		return ( d.textContent || '' ).replace( /\s+/g, ' ' ).trim();
	}

	/* A batch job: count, then one step per `limit` items (2.x "Process" buttons). */
	function BatchControl( props ) {
		var field = props.field;
		var state = wp.element.useState( { busy: false, done: 0, total: 0, msg: '' } );
		var s = state[ 0 ];
		var set = state[ 1 ];
		var run = function () {
			var limit = field.limit || 10;
			set( { busy: true, done: 0, total: 0, msg: '' } );
			post( { action: field.count_action } )
				.then( function ( r ) {
					var total = r && r.count ? r.count : 0;
					var step = function ( offset ) {
						if ( offset >= total ) {
							set( { busy: false, done: total, total: total, msg: field.done_label || 'Done' } );
							return;
						}
						set( { busy: true, done: offset, total: total, msg: '' } );
						post( { action: field.step_action, limit: limit, offset: offset } )
							.then( function () {
								step( offset + limit );
							} )
							.catch( function () {
								set( { busy: false, done: offset, total: total, msg: field.error_label || 'Error' } );
							} );
					};
					step( 0 );
				} )
				.catch( function () {
					set( { busy: false, done: 0, total: 0, msg: field.error_label || 'Error' } );
				} );
		};
		return el(
			'div',
			{ className: 'xt-lf-batch', id: props.inputId },
			el(
				'button',
				{ type: 'button', className: 'components-button is-secondary', disabled: props.disabled || s.busy, onClick: run },
				field.button || 'Run'
			),
			s.busy || s.total
				? el( 'progress', { className: 'xt-lf-progress', max: s.total || 1, value: s.done, 'aria-label': field.label } )
				: null,
			el( 'span', { className: 'xt-lf-status', role: 'status' }, s.busy ? s.done + ' / ' + s.total : s.msg ? s.msg + ( s.total ? ' (' + s.total + ')' : '' ) : '' )
		);
	}

	/* A 2.x admin action (a button on the old settings page), with its inputs and a confirmation. */
	function ActionControl( props ) {
		var field = props.field;
		var state = wp.element.useState( { busy: false, msg: '', inputs: {} } );
		var s = state[ 0 ];
		var set = state[ 1 ];
		var run = function () {
			if ( field.confirm && ! window.confirm( field.confirm ) ) {
				return;
			}
			var data = Object.assign( { action: field.ajax_action, action_id: field.action_id, _wpnonce: field.nonce || ( props.config && props.config.nonce ) || '' }, s.inputs );
			set( Object.assign( {}, s, { busy: true, msg: '' } ) );
			post( data )
				.then( function ( r ) {
					set( Object.assign( {}, s, { busy: false, msg: text( r && r.notices ) || ( r && r.success ? field.done_label || 'Done' : field.error_label || 'Error' ) } ) );
				} )
				.catch( function () {
					set( Object.assign( {}, s, { busy: false, msg: field.error_label || 'Error' } ) );
				} );
		};
		return el(
			'div',
			{ className: 'xt-lf-action', id: props.inputId },
			( field.inputs || [] ).map( function ( input ) {
				var id = props.inputId + '-' + input.id;
				return el(
					'div',
					{ key: input.id, className: 'xt-lf-part' },
					el( 'label', { className: 'xt-lf-label', htmlFor: id }, input.label ),
					el( Part, {
						part: input,
						value: s.inputs[ input.id ],
						onChange: function ( x ) {
							var inputs = Object.assign( {}, s.inputs );
							inputs[ input.id ] = x;
							set( Object.assign( {}, s, { inputs: inputs } ) );
						},
						disabled: props.disabled || s.busy,
						device: props.device,
						inputId: id,
					} )
				);
			} ),
			el(
				'button',
				{
					type: 'button',
					className: 'components-button ' + ( field.destructive ? 'is-secondary is-destructive' : 'is-secondary' ),
					disabled: props.disabled || s.busy,
					onClick: run,
				},
				field.button || field.label
			),
			el( 'span', { className: 'xt-lf-status', role: 'status' }, s.busy ? '…' : s.msg )
		);
	}

	function ChecklistControl( props ) {
		return el( Checklist, {
			options: props.field.options || [],
			value: props.value,
			onChange: props.onChange,
			disabled: props.disabled,
			locked: props.locked,
			inputId: props.inputId,
			label: props.field.label,
		} );
	}

	/* A Tools card linking to one of the plugin's other admin screens. */
	function LinkCard( link ) {
		return function () {
			return el(
				'section',
				{ className: 'xt-lf-card' },
				el( 'h2', null, link.title ),
				link.text ? el( 'p', null, link.text ) : null,
				el( 'p', null, el( 'a', { className: 'components-button is-secondary', href: link.url }, link.label ) )
			);
		};
	}

	if ( ! document.getElementById( 'xt-lf-style' ) ) {
		var style = document.createElement( 'style' );
		style.id = 'xt-lf-style';
		style.textContent =
			'.xt-lf-group{display:grid;gap:10px;width:100%}' +
			'.xt-lf-row{display:grid;grid-template-columns:minmax(110px,200px) minmax(0,1fr);align-items:center;gap:12px}' +
			'.xt-lf-row.xt-lf-type-checklist{align-items:start}' +
			'.xt-lf-label{font-weight:500}' +
			'.xt-lf-badge{margin-left:6px;padding:1px 6px;border-radius:999px;font-size:11px;font-weight:600;background:rgba(0,0,0,.08)}' +
			'.xt-lf-checklist{display:flex;flex-wrap:wrap;gap:6px 16px}' +
			'.xt-lf-checklist.is-long{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));max-height:260px;overflow:auto;padding:4px 0}' +
			'.xt-lf-check{display:inline-flex;gap:8px;align-items:center;min-height:32px;cursor:pointer}' +
			'.xt-lf-pair{display:flex;flex-wrap:nowrap;gap:8px;align-items:flex-end}' +
			'.xt-lf-part{display:grid;gap:4px;min-width:0;flex:1 1 90px}' +
			'.xt-lf-part .xt-lf-label{font-size:12px;font-weight:400;opacity:.8}' +
			'.xt-lf-joiner{padding-bottom:10px;opacity:.7}' +
			'.xt-lf-rows{display:grid;gap:12px;width:100%}' +
			'.xt-lf-rowline{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;padding:10px;border:1px solid rgba(0,0,0,.1);border-radius:6px}' +
			'.xt-lf-rowline .xt-lf-part{min-width:90px;flex:0 1 auto}' +
			'.xt-lf-rowline .xt-lf-type-checklist{flex:1 1 100%}' +
			'.xt-lf-date{min-height:40px;padding:0 8px}' +
			'.xt-lf-batch,.xt-lf-action{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end}' +
			'.xt-lf-progress{width:160px;height:8px}' +
			'.xt-lf-status{min-height:20px;opacity:.85}' +
			'.xt-lf-card{padding:16px 20px;margin:0 0 16px;border:1px solid rgba(0,0,0,.1);border-radius:8px;background:inherit}' +
			'.xt-lf-card h2{margin:0 0 8px;font-size:15px}' +
			'@media (max-width:600px){.xt-lf-row{grid-template-columns:1fr;gap:4px}}';
		document.head.appendChild( style );
	}

	configs.forEach( function ( config ) {
		if ( ! config || ! config.prefix || done[ config.prefix ] ) {
			return;
		}
		done[ config.prefix ] = true;
		admin.registerFieldType( config.prefix + '-checklist', ChecklistControl );
		admin.registerFieldType( config.prefix + '-group', GroupControl, { layout: 'wide' } );
		admin.registerFieldType( config.prefix + '-pair', PairControl );
		admin.registerFieldType( config.prefix + '-rows', RowsControl, { layout: 'wide' } );
		admin.registerFieldType( config.prefix + '-batch', BatchControl );
		admin.registerFieldType(
			config.prefix + '-action',
			function ( props ) {
				return el( ActionControl, Object.assign( {}, props, { config: config } ) );
			},
			{ layout: 'wide' }
		);
		if ( admin.registerPanel ) {
			( config.links || [] ).forEach( function ( link ) {
				admin.registerPanel( 'tools.cards', LinkCard( link ) );
			} );
		}
	} );
} )( window.wp, window.xtfw && window.xtfw.admin );
