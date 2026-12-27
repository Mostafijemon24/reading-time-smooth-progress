/**
 * Shared reading-time helpers for the editor preview.
 *
 * This mirrors the PHP Reading_Time_Calculator so the editor preview matches
 * the frontend output. Kept dependency-free so it can be imported anywhere.
 */

export const DEFAULT_WPM = 200;
export const MIN_WPM = 50;
export const MAX_WPM = 1500;

/**
 * Normalize a words-per-minute value into the supported range.
 *
 * @param {number} wpm Requested reading speed.
 * @return {number} Clamped WPM.
 */
export function normalizeWpm( wpm ) {
	const value = parseInt( wpm, 10 );
	if ( isNaN( value ) || value < MIN_WPM ) {
		return DEFAULT_WPM;
	}
	return Math.min( value, MAX_WPM );
}

/**
 * Count readable words in a piece of (possibly HTML) content.
 *
 * @param {string} content Raw content.
 * @return {number} Word count.
 */
export function countWords( content ) {
	if ( typeof content !== 'string' || content.trim() === '' ) {
		return 0;
	}

	// Drop block delimiter comments and script/style blocks.
	let text = content
		.replace( /<!--\s*\/?wp:.*?-->/gs, ' ' )
		.replace( /<(script|style)\b[^>]*>[\s\S]*?<\/\1>/gi, ' ' )
		.replace( /<[^>]+>/g, ' ' );

	// Decode a few common entities and collapse whitespace.
	const textarea = document.createElement( 'textarea' );
	textarea.innerHTML = text;
	text = textarea.value.replace( /\s+/g, ' ' ).trim();

	if ( text === '' ) {
		return 0;
	}

	const cjkPattern =
		/[\u4E00-\u9FFF\u3400-\u4DBF\u3040-\u30FF\uAC00-\uD7AF]/g;
	const cjkMatches = text.match( cjkPattern );
	const cjkCount = cjkMatches ? cjkMatches.length : 0;

	const nonCjk = text
		.replace( cjkPattern, ' ' )
		.replace( /\s+/g, ' ' )
		.trim();
	let wordCount = 0;
	if ( nonCjk !== '' ) {
		const hasAlphaNum = /[\p{L}\p{N}]/u;
		nonCjk.split( /\s+/ ).forEach( ( token ) => {
			if ( hasAlphaNum.test( token ) ) {
				wordCount += 1;
			}
		} );
	}

	return wordCount + cjkCount;
}

/**
 * Calculate estimated reading minutes.
 *
 * @param {string} content Raw content.
 * @param {number} wpm     Reading speed.
 * @return {number} Minutes (0 when empty, otherwise >= 1).
 */
export function calculateMinutes( content, wpm = DEFAULT_WPM ) {
	const words = countWords( content );
	if ( words === 0 ) {
		return 0;
	}
	return Math.max( 1, Math.ceil( words / normalizeWpm( wpm ) ) );
}
