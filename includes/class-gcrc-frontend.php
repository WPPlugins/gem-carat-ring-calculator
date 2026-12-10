<?php
/**
 * Frontend Shortcode, Gutenberg Block, and Conditional Asset Loader.
 *
 * @package Gem_Carat_Ring_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles frontend rendering, block registration, and conditional asset loading.
 *
 * @since 1.0.0
 */
class GCRC_Frontend {

	/**
	 * Track rendered calculator instances on the current request.
	 *
	 * @var int
	 */
	private static $instance_count = 0;

	/**
	 * Guard flag so localized script data and inline accent CSS are added once.
	 *
	 * @var bool
	 */
	private static $assets_enqueued = false;

	/**
	 * Register frontend and block hooks.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_assets_and_block' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue_early' ) );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'enqueue_editor_assets' ) );
		add_shortcode( 'gem_carat_ring_calc', array( __CLASS__, 'render_shortcode' ) );
	}

	/**
	 * Register styles, scripts, and the Gutenberg block.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function register_assets_and_block() {
		wp_register_style(
			'gcrc-style',
			GCRC_PLUGIN_URL . 'assets/css/gcrc-style.css',
			array(),
			GCRC_VERSION
		);

		wp_register_script(
			'gcrc-app',
			GCRC_PLUGIN_URL . 'assets/js/gcrc-app.js',
			array(),
			GCRC_VERSION,
			true
		);

		wp_register_script(
			'gcrc-block',
			GCRC_PLUGIN_URL . 'assets/js/gcrc-block.js',
			array(
				'wp-blocks',
				'wp-element',
				'wp-server-side-render',
				'wp-block-editor',
				'wp-components',
				'wp-i18n',
			),
			GCRC_VERSION,
			true
		);

		if ( function_exists( 'register_block_type' ) ) {
			register_block_type(
				'gem-carat-ring-calculator/calculator',
				array(
					'api_version'     => 2,
					'title'           => __( 'Gemstone Carat & Ring Size Calculator', 'gem-carat-ring-calculator' ),
					'description'     => __( 'Interactive gemstone carat weight estimator and international ring size converter.', 'gem-carat-ring-calculator' ),
					'category'        => 'widgets',
					'icon'            => 'calculator',
					'keywords'        => array( 'gemstone', 'carat', 'ring', 'size', 'calculator' ),
					'editor_script'   => 'gcrc-block',
					'style'           => 'gcrc-style',
					'view_script'     => 'gcrc-app',
					'render_callback' => array( __CLASS__, 'render_block' ),
					'attributes'      => array(
						'defaultTab'        => array(
							'type'    => 'string',
							'default' => '',
						),
						'defaultRingSystem' => array(
							'type'    => 'string',
							'default' => '',
						),
					),
				)
			);
		}
	}

	/**
	 * Enqueue assets in <head> when the current singular post contains our shortcode or block.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function maybe_enqueue_early() {
		if ( ! is_singular() ) {
			return;
		}

		$post = get_post();
		if ( ! $post instanceof WP_Post ) {
			return;
		}

		$has_shortcode = has_shortcode( $post->post_content, 'gem_carat_ring_calc' );
		$has_block     = function_exists( 'has_block' ) && has_block( 'gem-carat-ring-calculator/calculator', $post );

		if ( $has_shortcode || $has_block ) {
			self::enqueue_assets();
		}
	}

	/**
	 * Ensure calculator styles and data are available inside the block editor preview.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function enqueue_editor_assets() {
		self::enqueue_assets();
	}

	/**
	 * Enqueue frontend calculator CSS/JS and attach localized configuration once.
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public static function enqueue_assets() {
		wp_enqueue_style( 'gcrc-style' );
		wp_enqueue_script( 'gcrc-app' );

		if ( self::$assets_enqueued ) {
			return;
		}
		self::$assets_enqueued = true;

		$settings     = GCRC_Settings::get_settings();
		$accent_color = sanitize_hex_color( $settings['accent_color'] );
		if ( ! $accent_color ) {
			$accent_color = '#1e40af';
		}

		$inline_css = sprintf(
			'.gcrc-app { --gcrc-accent: %s; }',
			$accent_color
		);
		wp_add_inline_style( 'gcrc-style', $inline_css );

		$ring_systems = GCRC_Data::get_ring_systems();
		$ring_sizes   = array_values( GCRC_Data::get_ring_sizes() );

		wp_localize_script(
			'gcrc-app',
			'gcrcData',
			array(
				'ringSizes'   => $ring_sizes,
				'ringSystems' => $ring_systems,
				'i18n'        => array(
					'diameterLabel'   => __( 'Diameter (mm)', 'gem-carat-ring-calculator' ),
					'lengthLabel'     => __( 'Length (mm)', 'gem-carat-ring-calculator' ),
					'widthSyncedHint' => __( 'Synced to diameter', 'gem-carat-ring-calculator' ),
					'widthNormalHint' => __( 'Measured width', 'gem-carat-ring-calculator' ),
					'mmUnit'          => __( 'mm', 'gem-carat-ring-calculator' ),
				),
			)
		);
	}

	/**
	 * Shortcode callback for [gem_carat_ring_calc].
	 *
	 * @since 1.0.0
	 * @param array<string, string>|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function render_shortcode( $atts = array() ) {
		$settings = GCRC_Settings::get_settings();

		$atts = shortcode_atts(
			array(
				'tab'    => $settings['default_tab'],
				'system' => $settings['default_ring_system'],
			),
			$atts,
			'gem_carat_ring_calc'
		);

		return self::render_calculator(
			array(
				'default_tab'         => $atts['tab'],
				'default_ring_system' => $atts['system'],
			)
		);
	}

	/**
	 * Dynamic Gutenberg block render callback.
	 *
	 * @since 1.0.0
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return string
	 */
	public static function render_block( $attributes ) {
		$settings = GCRC_Settings::get_settings();

		$default_tab = ! empty( $attributes['defaultTab'] ) ? $attributes['defaultTab'] : $settings['default_tab'];
		$ring_system = ! empty( $attributes['defaultRingSystem'] ) ? $attributes['defaultRingSystem'] : $settings['default_ring_system'];

		return self::render_calculator(
			array(
				'default_tab'         => $default_tab,
				'default_ring_system' => $ring_system,
			)
		);
	}

	/**
	 * Build the calculator HTML markup.
	 *
	 * @since 1.0.0
	 * @param array{default_tab?: string, default_ring_system?: string} $args Render arguments.
	 * @return string
	 */
	public static function render_calculator( $args = array() ) {
		self::enqueue_assets();

		++self::$instance_count;
		$instance_id = 'gcrc-calc-' . self::$instance_count;

		$settings       = GCRC_Settings::get_settings();
		$gemstones      = GCRC_Data::get_gemstones();
		$cut_shapes     = GCRC_Data::get_cut_shapes();
		$ring_sizes     = array_values( GCRC_Data::get_ring_sizes() );
		$ring_systems   = GCRC_Data::get_ring_systems();

		$default_tab = isset( $args['default_tab'] ) ? sanitize_key( $args['default_tab'] ) : $settings['default_tab'];
		if ( ! in_array( $default_tab, array( 'carat', 'ring' ), true ) ) {
			$default_tab = 'carat';
		}

		$default_system = isset( $args['default_ring_system'] ) ? sanitize_key( $args['default_ring_system'] ) : $settings['default_ring_system'];
		if ( ! array_key_exists( $default_system, $ring_systems ) ) {
			$default_system = 'us';
		}

		$default_ring_index = count( $ring_sizes ) > 8 ? 8 : 0;
		$initial_ring_row   = isset( $ring_sizes[ $default_ring_index ] ) ? $ring_sizes[ $default_ring_index ] : array();
		$active_field       = $ring_systems[ $default_system ]['field'];
		$active_suffix      = $ring_systems[ $default_system ]['suffix'];

		$hook_context = array(
			'instance_id'         => $instance_id,
			'default_tab'         => $default_tab,
			'default_ring_system' => $default_system,
		);

		$carat_tab_id   = $instance_id . '-tab-carat';
		$ring_tab_id    = $instance_id . '-tab-ring';
		$carat_panel_id = $instance_id . '-panel-carat';
		$ring_panel_id  = $instance_id . '-panel-ring';

		ob_start();
		?>
		<div
			class="gcrc-app"
			id="<?php echo esc_attr( $instance_id ); ?>"
			data-default-tab="<?php echo esc_attr( $default_tab ); ?>"
			data-default-system="<?php echo esc_attr( $default_system ); ?>"
		>
			<?php
			/**
			 * Fires before the calculator card markup is rendered.
			 *
			 * @since 1.0.0
			 * @param array<string, string> $hook_context Instance context.
			 */
			do_action( 'gcrc_before_calculator', $hook_context );
			?>

			<div class="gcrc-card">
				<div class="gcrc-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Calculator Modes', 'gem-carat-ring-calculator' ); ?>">
					<button
						type="button"
						id="<?php echo esc_attr( $carat_tab_id ); ?>"
						class="gcrc-tab<?php echo ( 'carat' === $default_tab ) ? ' is-active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo ( 'carat' === $default_tab ) ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $carat_panel_id ); ?>"
						data-gcrc-tab="carat"
					>
						<?php esc_html_e( 'Carat Weight Estimator', 'gem-carat-ring-calculator' ); ?>
					</button>
					<button
						type="button"
						id="<?php echo esc_attr( $ring_tab_id ); ?>"
						class="gcrc-tab<?php echo ( 'ring' === $default_tab ) ? ' is-active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo ( 'ring' === $default_tab ) ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $ring_panel_id ); ?>"
						data-gcrc-tab="ring"
					>
						<?php esc_html_e( 'Ring Size Converter', 'gem-carat-ring-calculator' ); ?>
					</button>
				</div>

				<?php
				/**
				 * Fires immediately after the tab navigation bar.
				 *
				 * @since 1.0.0
				 * @param array<string, string> $hook_context Instance context.
				 */
				do_action( 'gcrc_after_tabs', $hook_context );
				?>

				<div class="gcrc-panels">
					<!-- Tab 1: Gemstone Carat Weight Estimator -->
					<section
						id="<?php echo esc_attr( $carat_panel_id ); ?>"
						class="gcrc-panel<?php echo ( 'carat' === $default_tab ) ? ' is-active' : ''; ?>"
						role="tabpanel"
						aria-labelledby="<?php echo esc_attr( $carat_tab_id ); ?>"
						data-gcrc-panel="carat"
						<?php echo ( 'carat' !== $default_tab ) ? 'hidden="hidden"' : ''; ?>
					>
						<div class="gcrc-grid gcrc-grid-2">
							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-gemstone' ); ?>">
									<?php esc_html_e( 'Gemstone', 'gem-carat-ring-calculator' ); ?>
								</label>
								<select id="<?php echo esc_attr( $instance_id . '-gemstone' ); ?>" class="gcrc-control" data-gcrc-gemstone>
									<?php foreach ( $gemstones as $slug => $gem ) : ?>
										<option value="<?php echo esc_attr( $slug ); ?>" data-sg="<?php echo esc_attr( (string) $gem['sg'] ); ?>">
											<?php
											echo esc_html(
												sprintf(
													/* translators: 1: Gemstone name, 2: Specific gravity value. */
													__( '%1$s (SG %2$s)', 'gem-carat-ring-calculator' ),
													$gem['label'],
													number_format_i18n( (float) $gem['sg'], 2 )
												)
											);
											?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-shape' ); ?>">
									<?php esc_html_e( 'Cut Shape', 'gem-carat-ring-calculator' ); ?>
								</label>
								<select id="<?php echo esc_attr( $instance_id . '-shape' ); ?>" class="gcrc-control" data-gcrc-shape>
									<?php foreach ( $cut_shapes as $slug => $shape ) : ?>
										<option
											value="<?php echo esc_attr( $slug ); ?>"
											data-factor="<?php echo esc_attr( (string) $shape['factor'] ); ?>"
											data-round="<?php echo ! empty( $shape['is_round'] ) ? '1' : '0'; ?>"
										>
											<?php echo esc_html( $shape['label'] ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<div class="gcrc-grid gcrc-grid-3">
							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-length' ); ?>" data-gcrc-length-label>
									<?php esc_html_e( 'Diameter (mm)', 'gem-carat-ring-calculator' ); ?>
								</label>
								<input
									type="number"
									id="<?php echo esc_attr( $instance_id . '-length' ); ?>"
									class="gcrc-control"
									min="0.1"
									max="100"
									step="0.01"
									value="6.50"
									data-gcrc-length
								/>
							</div>

							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-width' ); ?>">
									<?php esc_html_e( 'Width (mm)', 'gem-carat-ring-calculator' ); ?>
								</label>
								<input
									type="number"
									id="<?php echo esc_attr( $instance_id . '-width' ); ?>"
									class="gcrc-control is-synced"
									min="0.1"
									max="100"
									step="0.01"
									value="6.50"
									readonly="readonly"
									data-gcrc-width
								/>
								<span class="gcrc-hint" data-gcrc-width-hint>
									<?php esc_html_e( 'Synced to diameter', 'gem-carat-ring-calculator' ); ?>
								</span>
							</div>

							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-depth' ); ?>">
									<?php esc_html_e( 'Depth (mm)', 'gem-carat-ring-calculator' ); ?>
								</label>
								<input
									type="number"
									id="<?php echo esc_attr( $instance_id . '-depth' ); ?>"
									class="gcrc-control"
									min="0.1"
									max="100"
									step="0.01"
									value="4.00"
									data-gcrc-depth
								/>
							</div>
						</div>

						<div class="gcrc-slider-field">
							<div class="gcrc-slider-header">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-bulge' ); ?>">
									<?php esc_html_e( 'Bulge / Pavilion Weight Adjustment', 'gem-carat-ring-calculator' ); ?>
								</label>
								<span class="gcrc-badge" data-gcrc-bulge-value>+0%</span>
							</div>
							<input
								type="range"
								id="<?php echo esc_attr( $instance_id . '-bulge' ); ?>"
								class="gcrc-range"
								min="0"
								max="15"
								step="0.5"
								value="0"
								data-gcrc-bulge
							/>
							<div class="gcrc-slider-scale" aria-hidden="true">
								<span>0%</span>
								<span>+7.5%</span>
								<span>+15%</span>
							</div>
						</div>

						<div class="gcrc-results" aria-live="polite">
							<div class="gcrc-result-card gcrc-result-primary">
								<span class="gcrc-result-label"><?php esc_html_e( 'Estimated Weight', 'gem-carat-ring-calculator' ); ?></span>
								<div class="gcrc-result-value">
									<strong data-gcrc-carat-output>1.03</strong>
									<span class="gcrc-unit"><?php esc_html_e( 'ct', 'gem-carat-ring-calculator' ); ?></span>
								</div>
							</div>
							<div class="gcrc-result-card">
								<span class="gcrc-result-label"><?php esc_html_e( 'Metric Weight', 'gem-carat-ring-calculator' ); ?></span>
								<div class="gcrc-result-value">
									<strong data-gcrc-gram-output>0.206</strong>
									<span class="gcrc-unit"><?php esc_html_e( 'g', 'gem-carat-ring-calculator' ); ?></span>
								</div>
							</div>
						</div>

						<p class="gcrc-note">
							<?php esc_html_e( 'Note: Values are estimates based on standard gemological cut proportions and average specific gravity. Actual carat weight may vary with girdle thickness, pavilion bulge, and stone symmetry.', 'gem-carat-ring-calculator' ); ?>
						</p>
					</section>

					<!-- Tab 2: International Ring Size Converter -->
					<section
						id="<?php echo esc_attr( $ring_panel_id ); ?>"
						class="gcrc-panel<?php echo ( 'ring' === $default_tab ) ? ' is-active' : ''; ?>"
						role="tabpanel"
						aria-labelledby="<?php echo esc_attr( $ring_tab_id ); ?>"
						data-gcrc-panel="ring"
						<?php echo ( 'ring' !== $default_tab ) ? 'hidden="hidden"' : ''; ?>
					>
						<div class="gcrc-grid gcrc-grid-2">
							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-ring-system' ); ?>">
									<?php esc_html_e( 'Your Known Ring Size Standard', 'gem-carat-ring-calculator' ); ?>
								</label>
								<select id="<?php echo esc_attr( $instance_id . '-ring-system' ); ?>" class="gcrc-control" data-gcrc-ring-system>
									<?php foreach ( $ring_systems as $sys_key => $sys_data ) : ?>
										<option value="<?php echo esc_attr( $sys_key ); ?>" <?php selected( $default_system, $sys_key ); ?>>
											<?php echo esc_html( $sys_data['label'] ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="gcrc-field">
								<label class="gcrc-label" for="<?php echo esc_attr( $instance_id . '-ring-size' ); ?>">
									<?php esc_html_e( 'Select Ring Size', 'gem-carat-ring-calculator' ); ?>
								</label>
								<select id="<?php echo esc_attr( $instance_id . '-ring-size' ); ?>" class="gcrc-control" data-gcrc-ring-size>
									<?php foreach ( $ring_sizes as $idx => $row ) : ?>
										<?php
										$display_val = isset( $row[ $active_field ] ) ? $row[ $active_field ] . $active_suffix : '';
										?>
										<option value="<?php echo esc_attr( (string) $idx ); ?>" <?php selected( $default_ring_index, $idx ); ?>>
											<?php echo esc_html( $display_val ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>

						<div class="gcrc-ring-grid" aria-live="polite">
							<div class="gcrc-ring-card<?php echo ( 'us' === $default_system ) ? ' is-highlighted' : ''; ?>" data-gcrc-ring-card="us">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'US / Canada', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="us"><?php echo esc_html( isset( $initial_ring_row['us'] ) ? $initial_ring_row['us'] : '' ); ?></strong>
							</div>
							<div class="gcrc-ring-card<?php echo ( 'uk' === $default_system ) ? ' is-highlighted' : ''; ?>" data-gcrc-ring-card="uk">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'UK / Australia', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="uk"><?php echo esc_html( isset( $initial_ring_row['uk'] ) ? $initial_ring_row['uk'] : '' ); ?></strong>
							</div>
							<div class="gcrc-ring-card<?php echo ( 'eu' === $default_system ) ? ' is-highlighted' : ''; ?>" data-gcrc-ring-card="eu">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'EU / ISO', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="eu"><?php echo esc_html( isset( $initial_ring_row['eu'] ) ? $initial_ring_row['eu'] : '' ); ?></strong>
							</div>
							<div class="gcrc-ring-card<?php echo ( 'jp' === $default_system ) ? ' is-highlighted' : ''; ?>" data-gcrc-ring-card="jp">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'Japan', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="jp"><?php echo esc_html( isset( $initial_ring_row['jp'] ) ? $initial_ring_row['jp'] : '' ); ?></strong>
							</div>
							<div class="gcrc-ring-card<?php echo ( 'in' === $default_system ) ? ' is-highlighted' : ''; ?>" data-gcrc-ring-card="in">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'India', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="in"><?php echo esc_html( isset( $initial_ring_row['in'] ) ? $initial_ring_row['in'] : '' ); ?></strong>
							</div>
							<div class="gcrc-ring-card<?php echo ( 'mm' === $default_system ) ? ' is-highlighted' : ''; ?>" data-gcrc-ring-card="mm">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'Inner Diameter', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="diameter">
									<?php echo esc_html( isset( $initial_ring_row['diameter'] ) ? $initial_ring_row['diameter'] . ' ' . __( 'mm', 'gem-carat-ring-calculator' ) : '' ); ?>
								</strong>
							</div>
							<div class="gcrc-ring-card" data-gcrc-ring-card="circumference">
								<span class="gcrc-ring-card-label"><?php esc_html_e( 'Inner Circumference', 'gem-carat-ring-calculator' ); ?></span>
								<strong class="gcrc-ring-card-value" data-gcrc-ring-out="circumference">
									<?php echo esc_html( isset( $initial_ring_row['circumference'] ) ? $initial_ring_row['circumference'] . ' ' . __( 'mm', 'gem-carat-ring-calculator' ) : '' ); ?>
								</strong>
							</div>
						</div>

						<p class="gcrc-note">
							<?php esc_html_e( 'Tip: For wider bands (6 mm or wider), consider sizing up by a half size for a comfortable fit.', 'gem-carat-ring-calculator' ); ?>
						</p>
					</section>
				</div>

				<?php
				/**
				 * Fires after the calculator results panels inside the card.
				 *
				 * @since 1.0.0
				 * @param array<string, string> $hook_context Instance context.
				 */
				do_action( 'gcrc_after_results', $hook_context );
				?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
