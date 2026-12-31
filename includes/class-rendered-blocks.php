<?php
/**
 * Server-side rendering for the dynamic blocks.
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Rendered_Blocks
 *
 * Produces the frontend HTML for the reading-time, reading-progress and
 * reading-summary blocks. All output is escaped at the point of printing.
 */
class Rendered_Blocks {

	/**
	 * Settings instance.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Reading-time calculator.
	 *
	 * @var Reading_Time_Calculator
	 */
	private $calculator;

	/**
	 * Asset manager (for enqueuing the frontend engine on demand).
	 *
	 * @var Asset_Manager
	 */
	private $assets;

	/**
	 * Memoized reading-time results per post+scope+wpm to avoid recalculation
	 * when several blocks appear on the same request.
	 *
	 * @var array<string,int>
	 */
	private $cache = array();

	/**
	 * Constructor.
	 *
	 * @param Settings                $settings   Settings instance.
	 * @param Reading_Time_Calculator $calculator Calculator instance.
	 * @param Asset_Manager           $assets     Asset manager instance.
	 */
	public function __construct( Settings $settings, Reading_Time_Calculator $calculator, Asset_Manager $assets ) {
		$this->settings   = $settings;
		$this->calculator = $calculator;
		$this->assets     = $assets;
	}

	/**
	 * Resolve the post ID for the current render context.
	 *
	 * @param \WP_Block|null $block Block instance (may carry postId context).
	 * @return int Post ID or 0.
	 */
	private function current_post_id( $block = null ) {
		if ( $block instanceof \WP_Block && isset( $block->context['postId'] ) ) {
			return (int) $block->context['postId'];
		}

		$id = get_the_ID();

		return $id ? (int) $id : 0;
	}

	/**
	 * Remove block delimiter comments so they are never counted as words.
	 *
	 * @param string $content Raw post content.
	 * @return string
	 */
	private function strip_block_comments( $content ) {
		return (string) preg_replace( '/<!--\s*\/?wp:.*?-->/s', ' ', (string) $content );
	}

	/**
	 * Compute (and memoize) reading time in minutes for a post.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $scope   Content scope.
	 * @param int    $wpm     Words per minute.
	 * @return int Minutes (>= 0).
	 */
	private function minutes_for_post( $post_id, $scope, $wpm ) {
		$key = $post_id . '|' . $scope . '|' . $wpm;

		if ( isset( $this->cache[ $key ] ) ) {
			return $this->cache[ $key ];
		}

		$raw     = $this->calculator->get_post_content( $post_id, $scope );
		$raw     = $this->strip_block_comments( $raw );
		$minutes = $this->calculator->calculate_minutes( $raw, $wpm );

		$this->cache[ $key ] = $minutes;

		return $minutes;
	}

	/**
	 * Build the translated reading-time text for a minute count.
	 *
	 * @param int                 $minutes    Estimated minutes.
	 * @param array<string,mixed> $attributes Block attributes.
	 * @return string Unescaped text (escaped by caller).
	 */
	private function format_reading_time( $minutes, $attributes ) {
		$custom = isset( $attributes['customText'] ) ? (string) $attributes['customText'] : '';

		if ( '' !== trim( $custom ) ) {
			// Allow a %d placeholder for the minute count in custom text.
			return str_replace( '%d', number_format_i18n( $minutes ), $custom );
		}

		$format = isset( $attributes['displayFormat'] ) ? (string) $attributes['displayFormat'] : 'short';

		switch ( $format ) {
			case 'sentence':
				/* translators: %d: estimated reading time in minutes. */
				$text = sprintf( _n( 'Estimated reading time: %d minute', 'Estimated reading time: %d minutes', $minutes, 'nexcode-reading-time-smooth-progress-bar' ), $minutes );
				break;

			case 'compact':
				/* translators: %d: estimated reading time in minutes. */
				$text = sprintf( _n( '%d min', '%d min', $minutes, 'nexcode-reading-time-smooth-progress-bar' ), $minutes );
				break;

			case 'short':
			default:
				$label = trim( (string) $this->settings->get( 'reading_time_label' ) );

				if ( '' !== $label ) {
					$text = number_format_i18n( $minutes ) . ' ' . $label;
				} else {
					/* translators: %d: estimated reading time in minutes. */
					$text = sprintf( _n( '%d min read', '%d min read', $minutes, 'nexcode-reading-time-smooth-progress-bar' ), $minutes );
				}
				break;
		}

		$prefix = isset( $attributes['prefix'] ) ? trim( (string) $attributes['prefix'] ) : '';
		$suffix = isset( $attributes['suffix'] ) ? trim( (string) $attributes['suffix'] ) : '';

		$parts = array_filter( array( $prefix, $text, $suffix ), 'strlen' );

		return implode( ' ', $parts );
	}

	/**
	 * Inline clock icon markup (decorative).
	 *
	 * @return string
	 */
	private function clock_icon() {
		return '<svg class="rtsp-reading-time__icon" width="1em" height="1em" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	}

	/**
	 * Render the Reading Time block (frontend).
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @param string              $content    Inner content (unused).
	 * @param \WP_Block|null      $block      Block instance.
	 * @return string
	 */
	public function render_reading_time( $attributes, $content = '', $block = null ) {
		$attributes = is_array( $attributes ) ? $attributes : array();

		$wpm   = isset( $attributes['wordsPerMinute'] ) ? (int) $attributes['wordsPerMinute'] : (int) $this->settings->get( 'words_per_minute' );
		$scope = isset( $attributes['contentScope'] ) ? (string) $attributes['contentScope'] : 'post';
		$scope = in_array( $scope, array( 'post', 'excerpt' ), true ) ? $scope : 'post';

		$post_id = $this->current_post_id( $block );
		$minutes = $post_id ? $this->minutes_for_post( $post_id, $scope, $wpm ) : 0;

		$has_custom = isset( $attributes['customText'] ) && '' !== trim( (string) $attributes['customText'] );

		// Nothing to show and no custom text: render nothing on the frontend.
		if ( 0 === $minutes && ! $has_custom ) {
			return '';
		}

		$show_icon = ! empty( $attributes['showIcon'] );
		$text      = $this->format_reading_time( $minutes, $attributes );

		$wrapper = get_block_wrapper_attributes( array( 'class' => 'rtsp-reading-time' ) );

		$inner = '';
		if ( $show_icon ) {
			$inner .= $this->clock_icon();
		}
		$inner .= '<span class="rtsp-reading-time__text">' . esc_html( $text ) . '</span>';

		return sprintf( '<div %1$s>%2$s</div>', $wrapper, $inner );
	}

	/**
	 * Build the inner markup for a progress bar.
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @param int                 $minutes    Optional reading minutes for a label.
	 * @return array{0:string,1:string} [ opening_tag_attrs, inner_html ]
	 */
	private function progress_markup( $attributes, $minutes = 0 ) {
		$mode      = isset( $attributes['progressMode'] ) ? (string) $attributes['progressMode'] : (string) $this->settings->get( 'progress_mode' );
		$mode      = in_array( $mode, array( 'page', 'article' ), true ) ? $mode : 'page';
		$placement = isset( $attributes['placement'] ) ? (string) $attributes['placement'] : (string) $this->settings->get( 'placement' );
		$placement = in_array( $placement, array( 'inline', 'top', 'bottom' ), true ) ? $placement : 'top';

		$height = isset( $attributes['height'] ) ? absint( $attributes['height'] ) : (int) $this->settings->get( 'bar_height' );
		$height = max( 1, min( 40, $height ) );

		$radius = isset( $attributes['borderRadius'] ) ? absint( $attributes['borderRadius'] ) : 0;
		$radius = min( 40, $radius );

		$progress_color = isset( $attributes['progressColor'] ) ? sanitize_hex_color( (string) $attributes['progressColor'] ) : '';
		$track_color    = isset( $attributes['trackColor'] ) ? sanitize_hex_color( (string) $attributes['trackColor'] ) : '';
		$progress_color = $progress_color ? $progress_color : (string) $this->settings->get( 'progress_color' );
		$track_color    = $track_color ? $track_color : (string) $this->settings->get( 'track_color' );

		$use_gradient    = ! empty( $attributes['gradient'] );
		$gradient_color2 = isset( $attributes['gradientColor2'] ) ? sanitize_hex_color( (string) $attributes['gradientColor2'] ) : '';
		$animate         = ! isset( $attributes['animate'] ) || ! empty( $attributes['animate'] );

		$show_percentage   = ! empty( $attributes['showPercentage'] );
		$show_reading_time = ! empty( $attributes['showReadingTime'] );

		$fill_style = $progress_color;
		if ( $use_gradient && $gradient_color2 ) {
			$fill_style = sprintf( 'linear-gradient(90deg, %1$s, %2$s)', $progress_color, $gradient_color2 );
		}

		$styles = array(
			'--rtsp-height' => $height . 'px',
			'--rtsp-radius' => $radius . 'px',
			'--rtsp-track'  => $track_color,
			'--rtsp-fill'   => $fill_style,
		);

		$style_string = '';
		foreach ( $styles as $prop => $val ) {
			$style_string .= $prop . ':' . $val . ';';
		}

		$classes = array(
			'rtsp-progress',
			'rtsp-progress--' . $placement,
			$animate ? 'rtsp-progress--animated' : 'rtsp-progress--static',
		);

		$attrs = sprintf(
			' class="%1$s" style="%2$s" data-rtsp-progress data-mode="%3$s" data-placement="%4$s" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="%5$s"',
			esc_attr( implode( ' ', $classes ) ),
			esc_attr( $style_string ),
			esc_attr( $mode ),
			esc_attr( $placement ),
			esc_attr__( 'Reading progress', 'nexcode-reading-time-smooth-progress-bar' )
		);

		$inner = '<span class="rtsp-progress__track"><span class="rtsp-progress__fill"></span></span>';

		if ( $show_percentage || $show_reading_time ) {
			$inner .= '<span class="rtsp-progress__labels" aria-hidden="true">';
			if ( $show_reading_time && $minutes > 0 ) {
				/* translators: %d: estimated reading time in minutes. */
				$rt     = sprintf( _n( '%d min', '%d min', $minutes, 'nexcode-reading-time-smooth-progress-bar' ), $minutes );
				$inner .= '<span class="rtsp-progress__reading-time">' . esc_html( $rt ) . '</span>';
			}
			if ( $show_percentage ) {
				$inner .= '<span class="rtsp-progress__percentage" data-rtsp-percentage>0%</span>';
			}
			$inner .= '</span>';
		}

		return array( $attrs, $inner );
	}

	/**
	 * Render the Reading Progress block (frontend).
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @param string              $content    Inner content (unused).
	 * @param \WP_Block|null      $block      Block instance.
	 * @return string
	 */
	public function render_reading_progress( $attributes, $content = '', $block = null ) {
		$attributes = is_array( $attributes ) ? $attributes : array();

		$minutes = 0;
		if ( ! empty( $attributes['showReadingTime'] ) ) {
			$wpm     = isset( $attributes['wordsPerMinute'] ) ? (int) $attributes['wordsPerMinute'] : (int) $this->settings->get( 'words_per_minute' );
			$post_id = $this->current_post_id( $block );
			$minutes = $post_id ? $this->minutes_for_post( $post_id, 'post', $wpm ) : 0;
		}

		$this->assets->enqueue_view();

		list( $attrs, $inner ) = $this->progress_markup( $attributes, $minutes );

		// For inline placement, honour the block wrapper (align/spacing). For
		// fixed placement, keep markup minimal and let CSS position it.
		$placement = isset( $attributes['placement'] ) ? (string) $attributes['placement'] : (string) $this->settings->get( 'placement' );

		if ( 'inline' === $placement ) {
			$wrapper = get_block_wrapper_attributes();
			return sprintf( '<div %1$s><div%2$s>%3$s</div></div>', $wrapper, $attrs, $inner );
		}

		return sprintf( '<div%1$s>%2$s</div>', $attrs, $inner );
	}

	/**
	 * Render the combined Reading Summary block (frontend).
	 *
	 * @param array<string,mixed> $attributes Block attributes.
	 * @param string              $content    Inner content (unused).
	 * @param \WP_Block|null      $block      Block instance.
	 * @return string
	 */
	public function render_reading_summary( $attributes, $content = '', $block = null ) {
		$attributes = is_array( $attributes ) ? $attributes : array();

		$show_time     = ! isset( $attributes['showReadingTime'] ) || ! empty( $attributes['showReadingTime'] );
		$show_progress = ! isset( $attributes['showProgress'] ) || ! empty( $attributes['showProgress'] );

		$wpm   = isset( $attributes['wordsPerMinute'] ) ? (int) $attributes['wordsPerMinute'] : (int) $this->settings->get( 'words_per_minute' );
		$scope = isset( $attributes['contentScope'] ) ? (string) $attributes['contentScope'] : 'post';
		$scope = in_array( $scope, array( 'post', 'excerpt' ), true ) ? $scope : 'post';

		$post_id = $this->current_post_id( $block );
		$minutes = $post_id ? $this->minutes_for_post( $post_id, $scope, $wpm ) : 0;

		$parts = '';

		if ( $show_time && ( $minutes > 0 || ( isset( $attributes['customText'] ) && '' !== trim( (string) $attributes['customText'] ) ) ) ) {
			$inner_time = '';
			if ( ! empty( $attributes['showIcon'] ) ) {
				$inner_time .= $this->clock_icon();
			}
			$inner_time .= '<span class="rtsp-reading-time__text">' . esc_html( $this->format_reading_time( $minutes, $attributes ) ) . '</span>';
			$parts      .= '<div class="rtsp-summary__time rtsp-reading-time">' . $inner_time . '</div>';
		}

		if ( $show_progress ) {
			$this->assets->enqueue_view();
			// Summary progress is always inline within the summary container, and
			// the reading time is already printed above, so do not repeat it.
			$progress_attrs                    = $attributes;
			$progress_attrs['placement']       = 'inline';
			$progress_attrs['showReadingTime'] = false;
			list( $p_attrs, $p_inner )         = $this->progress_markup( $progress_attrs );
			$parts                            .= '<div' . $p_attrs . '>' . $p_inner . '</div>';
		}

		if ( '' === $parts ) {
			return '';
		}

		$wrapper = get_block_wrapper_attributes( array( 'class' => 'rtsp-summary' ) );

		return sprintf( '<div %1$s>%2$s</div>', $wrapper, $parts );
	}
}
