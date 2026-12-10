<?php
/**
 * Uninstall handler for Gemstone Carat & Ring Size Calculator.
 *
 * @package Gem_Carat_Ring_Calculator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'gcrc_settings' );
delete_site_option( 'gcrc_settings' );
