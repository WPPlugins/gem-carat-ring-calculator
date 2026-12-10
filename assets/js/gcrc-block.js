(function (blocks, element, serverSideRender, blockEditor, components, i18n) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var ServerSideRender = serverSideRender;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var __ = i18n.__;

	blocks.registerBlockType('gem-carat-ring-calculator/calculator', {
		title: __('Gemstone Carat & Ring Size Calculator', 'gem-carat-ring-calculator'),
		description: __('Interactive gemstone carat weight estimator and international ring size converter.', 'gem-carat-ring-calculator'),
		icon: 'calculator',
		category: 'widgets',
		attributes: {
			defaultTab: {
				type: 'string',
				default: ''
			},
			defaultRingSystem: {
				type: 'string',
				default: ''
			}
		},
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{
							title: __('Calculator Settings', 'gem-carat-ring-calculator'),
							initialOpen: true
						},
						el(SelectControl, {
							label: __('Default Active Tab', 'gem-carat-ring-calculator'),
							value: attributes.defaultTab,
							options: [
								{ label: __('Use Plugin Default', 'gem-carat-ring-calculator'), value: '' },
								{ label: __('Carat Weight Estimator', 'gem-carat-ring-calculator'), value: 'carat' },
								{ label: __('Ring Size Converter', 'gem-carat-ring-calculator'), value: 'ring' }
							],
							onChange: function (value) {
								setAttributes({ defaultTab: value });
							}
						}),
						el(SelectControl, {
							label: __('Default Ring Size Standard', 'gem-carat-ring-calculator'),
							value: attributes.defaultRingSystem,
							options: [
								{ label: __('Use Plugin Default', 'gem-carat-ring-calculator'), value: '' },
								{ label: __('US / Canada', 'gem-carat-ring-calculator'), value: 'us' },
								{ label: __('UK / Australia', 'gem-carat-ring-calculator'), value: 'uk' },
								{ label: __('EU / ISO', 'gem-carat-ring-calculator'), value: 'eu' },
								{ label: __('Japan', 'gem-carat-ring-calculator'), value: 'jp' },
								{ label: __('India', 'gem-carat-ring-calculator'), value: 'in' },
								{ label: __('Inner Diameter (mm)', 'gem-carat-ring-calculator'), value: 'mm' }
							],
							onChange: function (value) {
								setAttributes({ defaultRingSystem: value });
							}
						})
					)
				),
				el(ServerSideRender, {
					block: 'gem-carat-ring-calculator/calculator',
					attributes: attributes
				})
			);
		},
		save: function () {
			return null;
		}
	});
})(
	window.wp.blocks,
	window.wp.element,
	window.wp.serverSideRender,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n
);
