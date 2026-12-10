<?php
/**
 * Admin Settings Page using the WordPress Settings API.
 *
 * @package Gem_Carat_Ring_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Manages plugin settings under Settings -> Carat & Ring Calc.
 *
 * @since 1.0.0
 */
class GCRC_Settings {

	/**
	 * Settings page slug.
	 *
	 * @var string
	 */
	const PAGE_SLUG = 'gem-carat-ring-calculator';

	/**
	 * Settings group name.
	 *
	 * @var string
	 */
	const OPTION_GROUP = 'gcrc_settings_group';

	/**
	 * Register admin hooks.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_settings_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
	}

	/**
	 * Return default plugin settings.
	 *
	 * @since 1.0.0
	 * @return array{accent_color: string, default_tab: string, default_ring_system: string}
	 */
	public static function get_defaults() {
		return array(
			'accent_color'        => '#1e40af',
			'default_tab'         => 'carat',
			'default_ring_system' => 'us',
		);
	}

	/**
	 * Retrieve saved plugin settings merged with defaults.
	 *
	 * @since 1.0.0
	 * @return array{accent_color: string, default_tab: string, default_ring_system: string}
	 */
	public static function get_settings() {
		$saved = get_option( GCRC_OPTION_NAME, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		return wp_parse_args( $saved, self::get_defaults() );
	}

	/**
	 * Add the submenu page under Settings.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function add_settings_page() {
		add_options_page(
			__( 'Gemstone Carat & Ring Size Calculator Settings', 'gem-carat-ring-calculator' ),
			__( 'Carat & Ring Calc', 'gem-carat-ring-calculator' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Register the plugin option, section, and fields.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function register_settings() {
		register_setting(
			self::OPTION_GROUP,
			GCRC_OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				'default'           => self::get_defaults(),
			)
		);

		add_settings_section(
			'gcrc_general_section',
			__( 'Calculator Appearance & Defaults', 'gem-carat-ring-calculator' ),
			array( __CLASS__, 'render_general_section' ),
			self::PAGE_SLUG
		);

		add_settings_field(
			'gcrc_accent_color',
			__( 'Accent / Primary Button Color', 'gem-carat-ring-calculator' ),
			array( __CLASS__, 'render_accent_color_field' ),
			self::PAGE_SLUG,
			'gcrc_general_section',
			array( 'label_for' => 'gcrc_accent_color' )
		);

		add_settings_field(
			'gcrc_default_tab',
			__( 'Default Active Tab', 'gem-carat-ring-calculator' ),
			array( __CLASS__, 'render_default_tab_field' ),
			self::PAGE_SLUG,
			'gcrc_general_section',
			array( 'label_for' => 'gcrc_default_tab' )
		);

		add_settings_field(
			'gcrc_default_ring_system',
			__( 'Default Ring Size Standard', 'gem-carat-ring-calculator' ),
			array( __CLASS__, 'render_default_ring_system_field' ),
			self::PAGE_SLUG,
			'gcrc_general_section',
			array( 'label_for' => 'gcrc_default_ring_system' )
		);
	}

	/**
	 * Sanitize settings input before saving.
	 *
	 * @since 1.0.0
	 * @param mixed $input Raw submitted settings array.
	 * @return array{accent_color: string, default_tab: string, default_ring_system: string}
	 */
	public static function sanitize_settings( $input ) {
		$defaults = self::get_defaults();

		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$sanitized = array();

		$raw_color = isset( $input['accent_color'] ) ? sanitize_text_field( wp_unslash( $input['accent_color'] ) ) : '';
		$hex_color = sanitize_hex_color( $raw_color );
		$sanitized['accent_color'] = $hex_color ? $hex_color : $defaults['accent_color'];

		$allowed_tabs = array( 'carat', 'ring' );
		$raw_tab      = isset( $input['default_tab'] ) ? sanitize_key( wp_unslash( $input['default_tab'] ) ) : '';
		$sanitized['default_tab'] = in_array( $raw_tab, $allowed_tabs, true ) ? $raw_tab : $defaults['default_tab'];

		$allowed_systems = array_keys( GCRC_Data::get_ring_systems() );
		$raw_system      = isset( $input['default_ring_system'] ) ? sanitize_key( wp_unslash( $input['default_ring_system'] ) ) : '';
		$sanitized['default_ring_system'] = in_array( $raw_system, $allowed_systems, true ) ? $raw_system : $defaults['default_ring_system'];

		return $sanitized;
	}

	/**
	 * Enqueue WordPress color picker and small admin helper script on our settings screen only.
	 *
	 * @since 1.0.0
	 * @param string $hook_suffix Current admin page hook suffix.
	 * @return void
	 */
	public static function enqueue_admin_assets( $hook_suffix ) {
		if ( 'settings_page_' . self::PAGE_SLUG !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );

		$copied_label = wp_json_encode( __( 'Copied!', 'gem-carat-ring-calculator' ) );
		$copy_label   = wp_json_encode( __( 'Copy Shortcode', 'gem-carat-ring-calculator' ) );

		$inline_js = sprintf(
			'jQuery(function($){
				$(".gcrc-color-picker").wpColorPicker();
				var copyBtn = document.getElementById("gcrc-copy-shortcode");
				var codeInput = document.getElementById("gcrc-shortcode-input");
				if (copyBtn && codeInput) {
					copyBtn.addEventListener("click", function(){
						codeInput.select();
						codeInput.setSelectionRange(0, codeInput.value.length);
						var fallbackCopy = function(){
							try {
								document.execCommand("copy");
							} catch (e) {}
						};
						if (navigator.clipboard && navigator.clipboard.writeText) {
							navigator.clipboard.writeText(codeInput.value).catch(fallbackCopy);
						} else {
							fallbackCopy();
						}
						copyBtn.textContent = %1$s;
						window.setTimeout(function(){
							copyBtn.textContent = %2$s;
						}, 1800);
					});
				}
			});',
			$copied_label,
			$copy_label
		);

		wp_add_inline_script( 'wp-color-picker', $inline_js );

		$inline_css = '
			.gcrc-shortcode-card { max-width: 640px; margin-top: 20px; padding: 16px 20px; background: #fff; border: 1px solid #c3c4c7; border-left: 4px solid #1e40af; }
			.gcrc-shortcode-row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 10px; }
			.gcrc-shortcode-row input.regular-text { font-family: Consolas, Monaco, monospace; max-width: 280px; background: #f6f7f7; }
		';
		wp_add_inline_style( 'wp-color-picker', $inline_css );
	}

	/**
	 * Render the section description.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_general_section() {
		echo '<p>' . esc_html__( 'Configure the default appearance and initial state for your Gemstone Carat & Ring Size Calculator widget.', 'gem-carat-ring-calculator' ) . '</p>';
	}

	/**
	 * Render the Accent Color field.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_accent_color_field() {
		$settings = self::get_settings();
		?>
		<input
			type="text"
			id="gcrc_accent_color"
			name="<?php echo esc_attr( GCRC_OPTION_NAME ); ?>[accent_color]"
			value="<?php echo esc_attr( $settings['accent_color'] ); ?>"
			class="gcrc-color-picker"
			data-default-color="#1e40af"
		/>
		<p class="description">
			<?php esc_html_e( 'Used for active tabs, focus rings, sliders, and highlighted result cards.', 'gem-carat-ring-calculator' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the Default Active Tab field.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_default_tab_field() {
		$settings = self::get_settings();
		$tabs     = array(
			'carat' => __( 'Gemstone Carat Estimator', 'gem-carat-ring-calculator' ),
			'ring'  => __( 'International Ring Size Converter', 'gem-carat-ring-calculator' ),
		);
		?>
		<select id="gcrc_default_tab" name="<?php echo esc_attr( GCRC_OPTION_NAME ); ?>[default_tab]">
			<?php foreach ( $tabs as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['default_tab'], $key ); ?>>
					<?php echo esc_html( $label ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * Render the Default Ring Size Standard field.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_default_ring_system_field() {
		$settings = self::get_settings();
		$systems  = GCRC_Data::get_ring_systems();
		?>
		<select id="gcrc_default_ring_system" name="<?php echo esc_attr( GCRC_OPTION_NAME ); ?>[default_ring_system]">
			<?php foreach ( $systems as $key => $system ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['default_ring_system'], $key ); ?>>
					<?php echo esc_html( $system['label'] ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * Render the complete admin settings page.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<div class="gcrc-shortcode-card">
				<strong><?php esc_html_e( 'Embed Calculator Anywhere', 'gem-carat-ring-calculator' ); ?></strong>
				<p class="description">
					<?php esc_html_e( 'Copy this shortcode into any post, page, or widget, or search for "Gemstone Carat & Ring Size Calculator" in the Gutenberg block inserter.', 'gem-carat-ring-calculator' ); ?>
				</p>
				<div class="gcrc-shortcode-row">
					<input
						type="text"
						id="gcrc-shortcode-input"
						class="regular-text"
						value="[gem_carat_ring_calc]"
						readonly="readonly"
						aria-label="<?php esc_attr_e( 'Calculator shortcode', 'gem-carat-ring-calculator' ); ?>"
					/>
					<button type="button" id="gcrc-copy-shortcode" class="button button-secondary">
						<?php esc_html_e( 'Copy Shortcode', 'gem-carat-ring-calculator' ); ?>
					</button>
				</div>
			</div>

			<form action="options.php" method="post">
				<?php
				settings_fields( self::OPTION_GROUP );
				do_settings_sections( self::PAGE_SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
