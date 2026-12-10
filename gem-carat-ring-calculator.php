<?php
/**
 * Plugin Name:       Gemstone Carat & Ring Size Calculator
 * Plugin URI:        https://wordpress.org/plugins/gem-carat-ring-calculator/
 * Description:       A fast, mobile-responsive Gemstone Carat Weight Estimator and International Ring Size Converter via shortcode or Gutenberg block.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Gemstone Calculator Contributors
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gem-carat-ring-calculator
 *
 * @package Gem_Carat_Ring_Calculator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GCRC_VERSION', '1.0.0' );
define( 'GCRC_PLUGIN_FILE', __FILE__ );
define( 'GCRC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GCRC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'GCRC_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'GCRC_OPTION_NAME', 'gcrc_settings' );

/**
 * Future Pro / Freemius SDK integration hook.
 *
 * When packaging a Pro or Freemius-enabled release, initialize the SDK here
 * before loading plugin classes and return true via the `gcrc_is_pro` filter.
 */

/**
 * Check whether Pro features are enabled.
 *
 * @since 1.0.0
 * @return bool
 */
function gcrc_is_pro() {
	return (bool) apply_filters( 'gcrc_is_pro', false );
}

require_once GCRC_PLUGIN_DIR . 'includes/class-gcrc-data.php';
require_once GCRC_PLUGIN_DIR . 'includes/class-gcrc-settings.php';
require_once GCRC_PLUGIN_DIR . 'includes/class-gcrc-frontend.php';

/**
 * Bootstrap plugin components.
 *
 * @since 1.0.0
 * @return void
 */
function gcrc_init_plugin() {
	GCRC_Settings::init();
	GCRC_Frontend::init();
}
add_action( 'plugins_loaded', 'gcrc_init_plugin' );

/**
 * Add a Settings action link on the Plugins screen.
 *
 * @since 1.0.0
 * @param string[] $links Existing plugin action links.
 * @return string[]
 */
function gcrc_plugin_action_links( $links ) {
	$settings_url  = admin_url( 'options-general.php?page=gem-carat-ring-calculator' );
	$settings_link = sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( $settings_url ),
		esc_html__( 'Settings', 'gem-carat-ring-calculator' )
	);

	array_unshift( $links, $settings_link );

	return $links;
}
add_filter( 'plugin_action_links_' . GCRC_PLUGIN_BASENAME, 'gcrc_plugin_action_links' );
