<?php
/**
 * Global plugin settings (site-wide defaults) and admin settings page.
 *
 * @package ReadingTimeSmoothProgress
 */

namespace RTSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Settings
 *
 * Stores site-wide defaults that block-level attributes may override.
 */
class Settings {

	/**
	 * Option name in the wp_options table.
	 */
	const OPTION_KEY = 'rtsp_settings';

	/**
	 * Settings page slug.
	 */
	const PAGE_SLUG = 'rtsp-settings';

	/**
	 * Return the hardcoded default settings.
	 *
	 * @return array<string,mixed>
	 */
	public static function defaults() {
		return array(
			'words_per_minute'   => Reading_Time_Calculator::DEFAULT_WPM,
			'reading_time_label' => '',
			'progress_color'     => '#3858e9',
			'track_color'        => '#e8e8ec',
			'bar_height'         => 4,
			'progress_mode'      => 'page',
			'placement'          => 'top',
			'asset_loading'      => 'auto',
		);
	}

	/**
	 * Allowed values for enum-style settings.
	 *
	 * @return array<string,array<int,string>>
	 */
	public static function allowed() {
		return array(
			'progress_mode' => array( 'page', 'article' ),
			'placement'     => array( 'inline', 'top', 'bottom' ),
			'asset_loading' => array( 'auto', 'always' ),
		);
	}

	/**
	 * Ensure defaults exist on activation (without overwriting user values).
	 *
	 * @return void
	 */
	public static function maybe_set_defaults() {
		$existing = get_option( self::OPTION_KEY, null );

		if ( null === $existing ) {
			add_option( self::OPTION_KEY, self::defaults() );
		}
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_menu', array( $this, 'register_page' ) );
	}

	/**
	 * Get all settings merged over defaults.
	 *
	 * @return array<string,mixed>
	 */
	public function all() {
		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}

		return wp_parse_args( $stored, self::defaults() );
	}

	/**
	 * Get a single setting value.
	 *
	 * @param string $key     Setting key.
	 * @param mixed  $default_value Fallback if not present.
	 * @return mixed
	 */
	public function get( $key, $default_value = null ) {
		$all = $this->all();

		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}

		return $default_value;
	}

	/**
	 * Register the setting and its sanitizer via the Settings API.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			self::PAGE_SLUG,
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => self::defaults(),
			)
		);

		add_settings_section(
			'rtsp_defaults',
			__( 'Default block settings', 'nexcode-reading-time-smooth-progress-bar' ),
			array( $this, 'render_section_intro' ),
			self::PAGE_SLUG
		);

		$fields = array(
			'words_per_minute'   => __( 'Default words per minute', 'nexcode-reading-time-smooth-progress-bar' ),
			'reading_time_label' => __( 'Default reading-time label', 'nexcode-reading-time-smooth-progress-bar' ),
			'progress_color'     => __( 'Default progress color', 'nexcode-reading-time-smooth-progress-bar' ),
			'track_color'        => __( 'Default track color', 'nexcode-reading-time-smooth-progress-bar' ),
			'bar_height'         => __( 'Default bar height (px)', 'nexcode-reading-time-smooth-progress-bar' ),
			'progress_mode'      => __( 'Default progress mode', 'nexcode-reading-time-smooth-progress-bar' ),
			'placement'          => __( 'Default placement', 'nexcode-reading-time-smooth-progress-bar' ),
			'asset_loading'      => __( 'Frontend asset loading', 'nexcode-reading-time-smooth-progress-bar' ),
		);

		foreach ( $fields as $key => $label ) {
			add_settings_field(
				'rtsp_' . $key,
				$label,
				array( $this, 'render_field' ),
				self::PAGE_SLUG,
				'rtsp_defaults',
				array(
					'key'       => $key,
					'label_for' => 'rtsp_' . $key,
				)
			);
		}
	}

	/**
	 * Sanitize the full settings array on save.
	 *
	 * @param mixed $input Raw submitted value.
	 * @return array<string,mixed> Clean settings.
	 */
	public function sanitize( $input ) {
		$defaults = self::defaults();
		$allowed  = self::allowed();
		$clean    = $defaults;

		if ( ! is_array( $input ) ) {
			return $clean;
		}

		$calculator = new Reading_Time_Calculator();

		// Numeric: words per minute.
		if ( isset( $input['words_per_minute'] ) ) {
			$clean['words_per_minute'] = $calculator->normalize_wpm( $input['words_per_minute'] );
		}

		// Numeric: bar height, clamped 1..40.
		if ( isset( $input['bar_height'] ) ) {
			$clean['bar_height'] = max( 1, min( 40, absint( $input['bar_height'] ) ) );
		}

		// Text label.
		if ( isset( $input['reading_time_label'] ) ) {
			$clean['reading_time_label'] = sanitize_text_field( (string) $input['reading_time_label'] );
		}

		// Colors.
		foreach ( array( 'progress_color', 'track_color' ) as $color_key ) {
			if ( isset( $input[ $color_key ] ) ) {
				$color = sanitize_hex_color( (string) $input[ $color_key ] );
				if ( $color ) {
					$clean[ $color_key ] = $color;
				}
			}
		}

		// Enums.
		foreach ( $allowed as $enum_key => $values ) {
			if ( isset( $input[ $enum_key ] ) && in_array( $input[ $enum_key ], $values, true ) ) {
				$clean[ $enum_key ] = $input[ $enum_key ];
			}
		}

		return $clean;
	}

	/**
	 * Register the admin settings page under Settings.
	 *
	 * @return void
	 */
	public function register_page() {
		add_options_page(
			__( 'Nexcode Reading Time & Smooth Progress Bar', 'nexcode-reading-time-smooth-progress-bar' ),
			__( 'Reading Time & Progress', 'nexcode-reading-time-smooth-progress-bar' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Settings section introduction.
	 *
	 * @return void
	 */
	public function render_section_intro() {
		echo '<p>' . esc_html__( 'These site-wide defaults apply to every block that does not set its own value in the editor. Bar height, progress mode and placement apply to the Reading Progress Bar block; the Reading Summary block has its own.', 'nexcode-reading-time-smooth-progress-bar' ) . '</p>';
	}

	/**
	 * Render an individual settings field.
	 *
	 * @param array<string,mixed> $args Field args including the setting key.
	 * @return void
	 */
	public function render_field( $args ) {
		$key   = isset( $args['key'] ) ? $args['key'] : '';
		$value = $this->get( $key );
		$name  = self::OPTION_KEY . '[' . $key . ']';
		$id    = 'rtsp_' . $key;

		switch ( $key ) {
			case 'words_per_minute':
				printf(
					'<input type="number" min="%1$d" max="%2$d" step="10" id="%3$s" name="%4$s" value="%5$s" class="small-text" />',
					(int) Reading_Time_Calculator::MIN_WPM,
					(int) Reading_Time_Calculator::MAX_WPM,
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value )
				);
				break;

			case 'bar_height':
				printf(
					'<input type="number" min="1" max="40" step="1" id="%1$s" name="%2$s" value="%3$s" class="small-text" /> <span class="description">%4$s</span>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_html__( 'pixels', 'nexcode-reading-time-smooth-progress-bar' )
				);
				break;

			case 'progress_color':
			case 'track_color':
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text" placeholder="%4$s" pattern="#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})" />',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( (string) self::defaults()[ $key ] )
				);
				break;

			case 'reading_time_label':
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text" placeholder="%4$s" /><p class="description">%5$s</p>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr__( 'e.g. min read', 'nexcode-reading-time-smooth-progress-bar' ),
					esc_html__( 'Text shown after the number of minutes in the short format. Leave empty to use the translated default.', 'nexcode-reading-time-smooth-progress-bar' )
				);
				break;

			case 'progress_mode':
				$this->render_select(
					$id,
					$name,
					(string) $value,
					array(
						'page'    => __( 'Whole page scroll', 'nexcode-reading-time-smooth-progress-bar' ),
						'article' => __( 'Article content only', 'nexcode-reading-time-smooth-progress-bar' ),
					)
				);
				break;

			case 'placement':
				$this->render_select(
					$id,
					$name,
					(string) $value,
					array(
						'inline' => __( 'Inline (in content)', 'nexcode-reading-time-smooth-progress-bar' ),
						'top'    => __( 'Fixed top of viewport', 'nexcode-reading-time-smooth-progress-bar' ),
						'bottom' => __( 'Fixed bottom of viewport', 'nexcode-reading-time-smooth-progress-bar' ),
					)
				);
				break;

			case 'asset_loading':
				$this->render_select(
					$id,
					$name,
					(string) $value,
					array(
						'auto'   => __( 'Only on pages that use a block (recommended)', 'nexcode-reading-time-smooth-progress-bar' ),
						'always' => __( 'Always load on singular posts/pages', 'nexcode-reading-time-smooth-progress-bar' ),
					)
				);
				break;
		}
	}

	/**
	 * Helper to render a select element.
	 *
	 * @param string               $id      Element id.
	 * @param string               $name    Element name.
	 * @param string               $value   Current value.
	 * @param array<string,string> $options Options map value => label.
	 * @return void
	 */
	private function render_select( $id, $name, $value, $options ) {
		echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( $options as $opt_value => $opt_label ) {
			printf(
				'<option value="%1$s" %2$s>%3$s</option>',
				esc_attr( $opt_value ),
				selected( $value, $opt_value, false ),
				esc_html( $opt_label )
			);
		}
		echo '</select>';
	}

	/**
	 * Render the settings page wrapper.
	 *
	 * @return void
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Nexcode Reading Time & Smooth Progress Bar', 'nexcode-reading-time-smooth-progress-bar' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::PAGE_SLUG );
				do_settings_sections( self::PAGE_SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
