<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin activation
 *
 * @link       http://xplodedthemes.com
 * @since      1.0.0
 *
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/includes
 * @author     XplodedThemes 
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Class names use the plugin's unique XTWCTM_Core prefix.
class XTWCTM_Core_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {

        do_action('xtwctm_activate');
	}

}

XTWCTM_Core_Activator::activate();
