/**
 * Reading-time string formatting for the editor preview.
 *
 * Mirrors Rendered_Blocks::format_reading_time() in PHP so the preview matches
 * the published output.
 */
import { _n, sprintf } from '@wordpress/i18n';

import defaults from './defaults';

/**
 * Format reading minutes into a localized label.
 *
 * @param {number} minutes    Estimated minutes.
 * @param {Object} attributes Block attributes.
 * @return {string} Localized label.
 */
export function formatReadingTime( minutes, attributes = {} ) {
	const {
		customText,
		displayFormat = 'short',
		prefix = '',
		suffix = '',
	} = attributes;

	if ( customText && customText.trim() !== '' ) {
		return customText.replace( '%d', String( minutes ) );
	}

	let text;
	switch ( displayFormat ) {
		case 'sentence':
			text = sprintf(
				/* translators: %d: estimated reading time in minutes. */
				_n(
					'Estimated reading time: %d minute',
					'Estimated reading time: %d minutes',
					minutes,
					'nexcode-reading-time-smooth-progress-bar'
				),
				minutes
			);
			break;
		case 'compact':
			text = sprintf(
				/* translators: %d: estimated reading time in minutes. */
				_n(
					'%d min',
					'%d min',
					minutes,
					'nexcode-reading-time-smooth-progress-bar'
				),
				minutes
			);
			break;
		case 'short':
		default:
			if ( defaults.readingTimeLabel.trim() !== '' ) {
				text = `${ minutes } ${ defaults.readingTimeLabel.trim() }`;
				break;
			}
			text = sprintf(
				/* translators: %d: estimated reading time in minutes. */
				_n(
					'%d min read',
					'%d min read',
					minutes,
					'nexcode-reading-time-smooth-progress-bar'
				),
				minutes
			);
			break;
	}

	return [ prefix.trim(), text, suffix.trim() ]
		.filter( ( part ) => part !== '' )
		.join( ' ' );
}
