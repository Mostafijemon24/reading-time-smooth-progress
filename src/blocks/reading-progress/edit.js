/**
 * Editor UI for the Reading Progress Bar block.
 */
import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	ColorPalette,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';

import defaults from '../../shared/defaults';

export default function Edit( { attributes, setAttributes } ) {
	const {
		progressMode,
		placement = defaults.placement,
		height = defaults.height,
		progressColor = defaults.progressColor,
		trackColor = defaults.trackColor,
		borderRadius,
		gradient,
		gradientColor2,
		animate,
		showPercentage,
		showReadingTime,
	} = attributes;

	const blockProps = useBlockProps( {
		className: `rtsp-progress-preview rtsp-progress-preview--${ placement }`,
	} );

	// A representative fill level for the editor preview only.
	const previewValue = 45;

	const fillBackground =
		gradient && gradientColor2
			? `linear-gradient(90deg, ${ progressColor }, ${ gradientColor2 })`
			: progressColor;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __(
						'Behavior',
						'nexcode-reading-time-smooth-progress-bar'
					) }
				>
					<SelectControl
						label={ __(
							'Progress mode',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ progressMode || '' }
						options={ [
							{
								label: __(
									'Site default',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: '',
							},
							{
								label: __(
									'Whole page scroll',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'page',
							},
							{
								label: __(
									'Article content only',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'article',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( {
								progressMode: value || undefined,
							} )
						}
						help={ __(
							'Article mode tracks the nearest content container.',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __(
							'Placement',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ attributes.placement || '' }
						options={ [
							{
								label: __(
									'Site default',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: '',
							},
							{
								label: __(
									'Inline (in content)',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'inline',
							},
							{
								label: __(
									'Fixed top of viewport',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'top',
							},
							{
								label: __(
									'Fixed bottom of viewport',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'bottom',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { placement: value || undefined } )
						}
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __(
							'Animate fill',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						checked={ !! animate }
						onChange={ ( value ) =>
							setAttributes( { animate: value } )
						}
						help={ __(
							'Disabled automatically when the visitor prefers reduced motion.',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						__nextHasNoMarginBottom
					/>
				</PanelBody>

				<PanelBody
					title={ __(
						'Dimensions',
						'nexcode-reading-time-smooth-progress-bar'
					) }
				>
					<RangeControl
						label={ __(
							'Bar height (px)',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ height }
						onChange={ ( value ) =>
							setAttributes( { height: value } )
						}
						allowReset
						min={ 1 }
						max={ 40 }
					/>
					<RangeControl
						label={ __(
							'Corner radius (px)',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ borderRadius }
						onChange={ ( value ) =>
							setAttributes( { borderRadius: value } )
						}
						min={ 0 }
						max={ 40 }
					/>
				</PanelBody>

				<PanelBody
					title={ __(
						'Colors',
						'nexcode-reading-time-smooth-progress-bar'
					) }
				>
					<p className="rtsp-control-label">
						{ __(
							'Progress color',
							'nexcode-reading-time-smooth-progress-bar'
						) }
					</p>
					<ColorPalette
						value={ progressColor }
						onChange={ ( value ) =>
							setAttributes( {
								progressColor: value,
							} )
						}
					/>
					<p className="rtsp-control-label">
						{ __(
							'Track color',
							'nexcode-reading-time-smooth-progress-bar'
						) }
					</p>
					<ColorPalette
						value={ trackColor }
						onChange={ ( value ) =>
							setAttributes( { trackColor: value } )
						}
					/>
					<ToggleControl
						label={ __(
							'Use gradient fill',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						checked={ !! gradient }
						onChange={ ( value ) =>
							setAttributes( { gradient: value } )
						}
						__nextHasNoMarginBottom
					/>
					{ gradient && (
						<>
							<p className="rtsp-control-label">
								{ __(
									'Gradient end color',
									'nexcode-reading-time-smooth-progress-bar'
								) }
							</p>
							<ColorPalette
								value={ gradientColor2 }
								onChange={ ( value ) =>
									setAttributes( {
										gradientColor2: value || '#00b894',
									} )
								}
							/>
						</>
					) }
				</PanelBody>

				<PanelBody
					title={ __(
						'Labels',
						'nexcode-reading-time-smooth-progress-bar'
					) }
					initialOpen={ false }
				>
					<ToggleControl
						label={ __(
							'Show percentage',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						checked={ !! showPercentage }
						onChange={ ( value ) =>
							setAttributes( { showPercentage: value } )
						}
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __(
							'Show reading time',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						checked={ !! showReadingTime }
						onChange={ ( value ) =>
							setAttributes( { showReadingTime: value } )
						}
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div
					className="rtsp-progress__track"
					style={ {
						height: `${ height }px`,
						background: trackColor,
						borderRadius: `${ borderRadius }px`,
					} }
				>
					<div
						className="rtsp-progress__fill"
						style={ {
							width: `${ previewValue }%`,
							background: fillBackground,
							borderRadius: `${ borderRadius }px`,
						} }
					/>
				</div>
				<div className="rtsp-progress-preview__meta">
					{ placement !== 'inline' && (
						<span className="rtsp-progress-preview__badge">
							{ placement === 'top'
								? __(
										'Fixed · top of screen',
										'nexcode-reading-time-smooth-progress-bar'
								  )
								: __(
										'Fixed · bottom of screen',
										'nexcode-reading-time-smooth-progress-bar'
								  ) }
						</span>
					) }
					{ ( showPercentage || showReadingTime ) && (
						<span className="rtsp-progress-preview__labels">
							{ showReadingTime && (
								<span>
									{ __(
										'5 min',
										'nexcode-reading-time-smooth-progress-bar'
									) }
								</span>
							) }
							{ showPercentage && <span>{ previewValue }%</span> }
						</span>
					) }
				</div>
			</div>
		</>
	);
}
