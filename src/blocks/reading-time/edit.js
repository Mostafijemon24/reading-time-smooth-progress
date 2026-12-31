/**
 * Editor UI for the Reading Time block.
 */
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	Notice,
} from '@wordpress/components';

import { calculateMinutes, MIN_WPM, MAX_WPM } from '../../shared/reading-time';
import defaults from '../../shared/defaults';
import { ClockIcon } from '../../shared/clock-icon';
import { formatReadingTime } from '../../shared/format';

export default function Edit( { attributes, setAttributes } ) {
	const {
		wordsPerMinute = defaults.wordsPerMinute,
		contentScope,
		displayFormat,
		prefix,
		suffix,
		showIcon,
		customText,
	} = attributes;

	const blockProps = useBlockProps( { className: 'rtsp-reading-time' } );

	// Pull the live edited post content so the preview reflects edits.
	const { content, excerpt } = useSelect( ( select ) => {
		const editor = select( 'core/editor' );
		return {
			content: editor ? editor.getEditedPostContent() : '',
			excerpt: editor ? editor.getEditedPostAttribute( 'excerpt' ) : '',
		};
	}, [] );

	const source = contentScope === 'excerpt' && excerpt ? excerpt : content;
	const minutes = calculateMinutes( source, wordsPerMinute );
	const hasCustom = customText && customText.trim() !== '';

	const label =
		minutes > 0 || hasCustom
			? formatReadingTime( minutes, attributes )
			: null;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __(
						'Reading time',
						'nexcode-reading-time-smooth-progress-bar'
					) }
				>
					<RangeControl
						label={ __(
							'Words per minute',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ wordsPerMinute }
						onChange={ ( value ) =>
							setAttributes( { wordsPerMinute: value } )
						}
						allowReset
						min={ MIN_WPM }
						max={ MAX_WPM }
						step={ 10 }
						help={ __(
							'Average adult reading speed is about 200–250 wpm.',
							'nexcode-reading-time-smooth-progress-bar'
						) }
					/>
					<SelectControl
						label={ __(
							'Content scope',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ contentScope }
						options={ [
							{
								label: __(
									'Full post content',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'post',
							},
							{
								label: __(
									'Excerpt',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'excerpt',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { contentScope: value } )
						}
						help={ __(
							'Which content the estimate is based on.',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __(
							'Display format',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ displayFormat }
						options={ [
							{
								label: __(
									'5 min read',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'short',
							},
							{
								label: __(
									'Estimated reading time: 5 minutes',
									'nexcode-reading-time-smooth-progress-bar'
								),
								value: 'sentence',
							},
							{
								label: __(
									'Compact (5 min)',
									'nexcode-reading-time-smooth-progress-bar'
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
							'nexcode-reading-time-smooth-progress-bar'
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
						'Labels',
						'nexcode-reading-time-smooth-progress-bar'
					) }
					initialOpen={ false }
				>
					<TextControl
						label={ __(
							'Prefix',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ prefix }
						onChange={ ( value ) =>
							setAttributes( { prefix: value } )
						}
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __(
							'Suffix',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ suffix }
						onChange={ ( value ) =>
							setAttributes( { suffix: value } )
						}
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __(
							'Custom text (overrides format)',
							'nexcode-reading-time-smooth-progress-bar'
						) }
						value={ customText }
						onChange={ ( value ) =>
							setAttributes( { customText: value } )
						}
						help={
							/* translators: %d: literal placeholder the author types; keep it as is. */
							__(
								'Use %d where the minute count should appear.',
								'nexcode-reading-time-smooth-progress-bar'
							)
						}
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				{ label ? (
					<>
						{ showIcon && <ClockIcon /> }
						<span className="rtsp-reading-time__text">
							{ label }
						</span>
					</>
				) : (
					<Notice status="info" isDismissible={ false }>
						{ __(
							'Reading time will appear once this post has readable content.',
							'nexcode-reading-time-smooth-progress-bar'
						) }
					</Notice>
				) }
			</div>
		</>
	);
}
