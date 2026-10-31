<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin deactivation
 *
 * @link       http://xplodedthemes.com
 * @since      1.0.0
 *
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/includes
 * @author     XplodedThemes 
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Class names use the plugin's unique XTWCTM_Core prefix.
class XTWCTM_Core_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {

        do_action('xtwctm_deactivate');
	}


}

XTWCTM_Core_Deactivator::deactivate();
