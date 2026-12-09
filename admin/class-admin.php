<?php
/**
 * The admin class the XT framework instantiates for the plugin.
 *
 * Every admin screen of Catalog Mode is the XT Framework 3 settings app (admin/settings-schema.php, the
 * Exclusion List and Buttons & Labels routes in includes/pro), so this class holds nothing of its own.
 *
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/Admin
 * @author     XplodedThemes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Class names use the plugin's unique XTWCTM_Core prefix.

/**
 * Admin side of the plugin (the framework's `backend()`). The framework loads it from admin/class-admin.php.
 */
class XTWCTM_Core_Admin {

	/**
	 * Core class reference.
	 *
	 * @var XTWCTM_Core $core Core Class
	 */
	protected $core;

	/**
	 * Initialize the class.
	 *
	 * @param XTWCTM_Core $core Plugin core class.
	 */
	public function __construct( $core ) {
		$this->core = $core;
	}
}
