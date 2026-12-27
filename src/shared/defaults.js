/**
 * Site-wide defaults from Settings → Reading Time & Progress.
 *
 * Printed by Asset_Manager::add_editor_defaults(). The fallbacks mirror
 * Settings::defaults() in PHP.
 */
const settings = window.rtspDefaults || {};

const defaults = {
	wordsPerMinute: Number( settings.words_per_minute ) || 200,
	readingTimeLabel: settings.reading_time_label || '',
	progressColor: settings.progress_color || '#3858e9',
	trackColor: settings.track_color || '#e8e8ec',
	height: Number( settings.bar_height ) || 4,
	progressMode: settings.progress_mode || 'page',
	placement: settings.placement || 'top',
};

export default defaults;
