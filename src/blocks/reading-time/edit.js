/**
 * Editor UI for the Reading Time block.
 */
import { __ } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import {
	useBlockProps,
	InspectorControls,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	Notice,
} from '@wordpress/components';

import { calculateMinutes, MIN_WPM, MAX_WPM } from '../../shared/reading-time';
import { ClockIcon } from '../../shared/clock-icon';
import { formatReadingTime } from '../../shared/format';

export default function Edit( { attributes, setAttributes } ) {
	const {
		wordsPerMinute,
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
						'reading-time-smooth-progress'
					) }
				>
					<RangeControl
						label={ __(
							'Words per minute',
							'reading-time-smooth-progress'
						) }
						value={ wordsPerMinute }
						onChange={ ( value ) =>
							setAttributes( { wordsPerMinute: value } )
						}
						min={ MIN_WPM }
						max={ MAX_WPM }
						step={ 10 }
						help={ __(
							'Average adult reading speed is about 200–250 wpm.',
							'reading-time-smooth-progress'
						) }
					/>
					<SelectControl
						label={ __(
							'Content scope',
							'reading-time-smooth-progress'
						) }
						value={ contentScope }
						options={ [
							{
								label: __(
									'Full post content',
									'reading-time-smooth-progress'
								),
								value: 'post',
							},
							{
								label: __(
									'Excerpt',
									'reading-time-smooth-progress'
								),
								value: 'excerpt',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { contentScope: value } )
						}
						help={ __(
							'Which content the estimate is based on.',
							'reading-time-smooth-progress'
						) }
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __(
							'Display format',
							'reading-time-smooth-progress'
						) }
						value={ displayFormat }
						options={ [
							{
								label: __(
									'5 min read',
									'reading-time-smooth-progress'
								),
								value: 'short',
							},
							{
								label: __(
									'Estimated reading time: 5 minutes',
									'reading-time-smooth-progress'
								),
								value: 'sentence',
							},
							{
								label: __(
									'Compact (5 min)',
									'reading-time-smooth-progress'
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
							'reading-time-smooth-progress'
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
						'reading-time-smooth-progress'
					) }
					initialOpen={ false }
				>
					<TextControl
						label={ __(
							'Prefix',
							'reading-time-smooth-progress'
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
							'reading-time-smooth-progress'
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
							'reading-time-smooth-progress'
						) }
						value={ customText }
						onChange={ ( value ) =>
							setAttributes( { customText: value } )
						}
						help={ __(
							'Use %d where the minute count should appear.',
							'reading-time-smooth-progress'
						) }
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
							'reading-time-smooth-progress'
						) }
					</Notice>
				) }
			</div>
		</>
	);
}
