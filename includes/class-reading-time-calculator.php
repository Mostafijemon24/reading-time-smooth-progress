<?php
/**
 * Reading-time calculation engine.
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Reading_Time_Calculator
 *
 * Pure, side-effect-free reading-time calculations. This class never echoes;
 * it only computes values so it can be unit-tested in isolation.
 */
class Reading_Time_Calculator {

	/**
	 * Default words-per-minute reading speed.
	 */
	const DEFAULT_WPM = 200;

	/**
	 * Minimum / maximum allowed words-per-minute to guard against bad input.
	 */
	const MIN_WPM = 50;
	const MAX_WPM = 1500;

	/**
	 * Count readable words in a piece of content.
	 *
	 * The content is treated as HTML. Scripts, styles, and markup are stripped
	 * before counting so that the estimate reflects human-readable text only.
	 * Works for Latin (space-separated) scripts and makes a reasonable
	 * best-effort for CJK text by counting CJK characters individually.
	 *
	 * @param string $content Raw (possibly HTML) content.
	 * @return int Non-negative word count.
	 */
	public function count_words( $content ) {
		if ( ! is_string( $content ) || '' === trim( $content ) ) {
			return 0;
		}

		// Remove script/style blocks entirely (including their contents).
		$content = preg_replace( '#<(script|style)\b[^>]*>.*?</\1>#is', ' ', $content );

		// Separate adjacent elements so "<li>one</li><li>two</li>" is two words.
		$content = str_replace( '<', ' <', (string) $content );

		// Strip remaining HTML tags, then decode entities to real characters.
		$text = wp_strip_all_tags( (string) $content );
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		// Normalize whitespace.
		$text = preg_replace( '/\s+/u', ' ', $text );
		$text = trim( (string) $text );

		if ( '' === $text ) {
			return 0;
		}

		// Count CJK characters (each counts as one "word" for timing purposes).
		$cjk_pattern = '/[\x{4E00}-\x{9FFF}\x{3400}-\x{4DBF}\x{3040}-\x{30FF}\x{AC00}-\x{D7AF}]/u';
		$cjk_count   = preg_match_all( $cjk_pattern, $text, $cjk_matches );
		$cjk_count   = $cjk_count ? $cjk_count : 0;

		// Remove CJK characters, then count remaining space-separated words.
		$non_cjk = preg_replace( $cjk_pattern, ' ', $text );
		$non_cjk = trim( (string) preg_replace( '/\s+/u', ' ', $non_cjk ) );

		$word_count = 0;
		if ( '' !== $non_cjk ) {
			$words = preg_split( '/\s+/u', $non_cjk );
			if ( is_array( $words ) ) {
				foreach ( $words as $word ) {
					// Only count tokens that contain a letter or number, so
					// stray punctuation (e.g. a lone "&") is not counted.
					if ( preg_match( '/[\p{L}\p{N}]/u', $word ) ) {
						++$word_count;
					}
				}
			}
		}

		return (int) ( $word_count + $cjk_count );
	}

	/**
	 * Clamp a words-per-minute value to a sane range.
	 *
	 * @param mixed $wpm Requested reading speed.
	 * @return int Clamped WPM.
	 */
	public function normalize_wpm( $wpm ) {
		$wpm = absint( $wpm );

		if ( $wpm < self::MIN_WPM ) {
			return self::DEFAULT_WPM;
		}

		return min( $wpm, self::MAX_WPM );
	}

	/**
	 * Calculate estimated reading time in whole minutes.
	 *
	 * Uses ceil( words / wpm ). When there is readable text but the estimate
	 * would round to zero, a minimum of one minute is returned. Empty content
	 * returns zero.
	 *
	 * @param string $content Raw (possibly HTML) content.
	 * @param int    $wpm     Reading speed in words per minute.
	 * @return int Estimated minutes (>= 0).
	 */
	public function calculate_minutes( $content, $wpm = self::DEFAULT_WPM ) {
		$words = $this->count_words( $content );

		if ( 0 === $words ) {
			return 0;
		}

		$wpm     = $this->normalize_wpm( $wpm );
		$minutes = (int) ceil( $words / $wpm );

		return max( 1, $minutes );
	}

	/**
	 * Resolve the raw content for a given post, respecting a content scope.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $scope   Either 'post' (full post_content) or 'excerpt'.
	 * @return string Raw content string (may be empty).
	 */
	public function get_post_content( $post_id, $scope = 'post' ) {
		$post = get_post( $post_id );

		if ( ! $post ) {
			return '';
		}

		if ( 'excerpt' === $scope && '' !== trim( (string) $post->post_excerpt ) ) {
			return (string) $post->post_excerpt;
		}

		return (string) $post->post_content;
	}
}
