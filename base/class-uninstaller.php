<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin uninstall
 *
 * @link       http://xplodedthemes.com
 * @since      1.0.0
 *
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/includes
 */

/**
 * Fired during plugin uninstall.
 *
 * This class defines all code necessary to run during the plugin's uninstall.
 *
 * @since      1.0.0
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/includes
 * @author     XplodedThemes 
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Class names use the plugin's unique XTWCTM_Core prefix.
class XTWCTM_Core_Uninstaller {

    /**
     * Short Description. (use period)
     *
     * Long Description.
     *
     * @since    1.0.0
     */
    public static function uninstall() {

        do_action('xtwctm_uninstall');
    }

}

XTWCTM_Core_Uninstaller::uninstall();
