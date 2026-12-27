/**
 * Editor UI for the combined Reading Summary block.
 */
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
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

import { calculateMinutes, MIN_WPM, MAX_WPM } from '../../shared/reading-time';
import defaults from '../../shared/defaults';
import { ClockIcon } from '../../shared/clock-icon';
import { formatReadingTime } from '../../shared/format';

export default function Edit( { attributes, setAttributes } ) {
	const {
		showReadingTime,
		showProgress,
		showPercentage,
		showIcon,
		wordsPerMinute = defaults.wordsPerMinute,
		contentScope,
		displayFormat,
		progressMode,
		height,
		progressColor = defaults.progressColor,
		trackColor = defaults.trackColor,
		borderRadius,
	} = attributes;

	const blockProps = useBlockProps( { className: 'rtsp-summary' } );

	const { content, excerpt } = useSelect( ( select ) => {
		const editor = select( 'core/editor' );
		return {
			content: editor ? editor.getEditedPostContent() : '',
			excerpt: editor ? editor.getEditedPostAttribute( 'excerpt' ) : '',
		};
	}, [] );

	const source = contentScope === 'excerpt' && excerpt ? excerpt : content;
	const minutes = calculateMinutes( source, wordsPerMinute );
	const label = formatReadingTime( minutes, attributes );
	const previewValue = 45;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __(
						'Elements',
						'reading-time-smooth-progress-bar'
					) }
				>
					<ToggleControl
						label={ __(
							'Show reading time',
							'reading-time-smooth-progress-bar'
						) }
						checked={ !! showReadingTime }
						onChange={ ( value ) =>
							setAttributes( { showReadingTime: value } )
						}
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __(
							'Show progress bar',
							'reading-time-smooth-progress-bar'
						) }
						checked={ !! showProgress }
						onChange={ ( value ) =>
							setAttributes( { showProgress: value } )
						}
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __(
							'Show percentage',
							'reading-time-smooth-progress-bar'
						) }
						checked={ !! showPercentage }
						onChange={ ( value ) =>
							setAttributes( { showPercentage: value } )
						}
						__nextHasNoMarginBottom
					/>
				</PanelBody>

				<PanelBody
					title={ __(
						'Reading time',
						'reading-time-smooth-progress-bar'
					) }
					initialOpen={ false }
				>
					<RangeControl
						label={ __(
							'Words per minute',
							'reading-time-smooth-progress-bar'
						) }
						value={ wordsPerMinute }
						onChange={ ( value ) =>
							setAttributes( { wordsPerMinute: value } )
						}
						allowReset
						min={ MIN_WPM }
						max={ MAX_WPM }
						step={ 10 }
					/>
					<SelectControl
						label={ __(
							'Display format',
							'reading-time-smooth-progress-bar'
						) }
						value={ displayFormat }
						options={ [
							{ label: '5 min read', value: 'short' },
							{
								label: __(
									'Estimated reading time: 5 minutes',
									'reading-time-smooth-progress-bar'
								),
								value: 'sentence',
							},
							{
								label: __(
									'Compact',
									'reading-time-smooth-progress-bar'
								),
								value: 'compact',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { displayFormat: value } )
						}
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __(
							'Show clock icon',
							'reading-time-smooth-progress-bar'
						) }
						checked={ !! showIcon }
						onChange={ ( value ) =>
							setAttributes( { showIcon: value } )
						}
						__nextHasNoMarginBottom
					/>
				</PanelBody>

				<PanelBody
					title={ __(
						'Progress bar',
						'reading-time-smooth-progress-bar'
					) }
					initialOpen={ false }
				>
					<SelectControl
						label={ __(
							'Progress mode',
							'reading-time-smooth-progress-bar'
						) }
						value={ progressMode }
						options={ [
							{
								label: __(
									'Whole page scroll',
									'reading-time-smooth-progress-bar'
								),
								value: 'page',
							},
							{
								label: __(
									'Article content only',
									'reading-time-smooth-progress-bar'
								),
								value: 'article',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { progressMode: value } )
						}
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __(
							'Bar height (px)',
							'reading-time-smooth-progress-bar'
						) }
						value={ height }
						onChange={ ( value ) =>
							setAttributes( { height: value } )
						}
						min={ 1 }
						max={ 40 }
					/>
					<RangeControl
						label={ __(
							'Corner radius (px)',
							'reading-time-smooth-progress-bar'
						) }
						value={ borderRadius }
						onChange={ ( value ) =>
							setAttributes( { borderRadius: value } )
						}
						min={ 0 }
						max={ 40 }
					/>
					<p className="rtsp-control-label">
						{ __(
							'Progress color',
							'reading-time-smooth-progress-bar'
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
							'reading-time-smooth-progress-bar'
						) }
					</p>
					<ColorPalette
						value={ trackColor }
						onChange={ ( value ) =>
							setAttributes( { trackColor: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				{ showReadingTime && (
					<div className="rtsp-summary__time rtsp-reading-time">
						{ showIcon && <ClockIcon /> }
						<span className="rtsp-reading-time__text">
							{ minutes > 0
								? label
								: __(
										'Reading time pending content',
										'reading-time-smooth-progress-bar'
								  ) }
						</span>
					</div>
				) }
				{ showProgress && (
					<div className="rtsp-summary__progress">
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
									background: progressColor,
									borderRadius: `${ borderRadius }px`,
								} }
							/>
						</div>
						{ showPercentage && (
							<span className="rtsp-summary__percentage">
								{ previewValue }%
							</span>
						) }
					</div>
				) }
			</div>
		</>
	);
}
