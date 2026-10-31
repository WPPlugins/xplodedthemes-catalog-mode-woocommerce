<?php
/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/Public
 * @author     XplodedThemes 
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Class names use the plugin's unique XTWCTM_Core prefix.
class XTWCTM_Core_Public {

	/**
	 * Core class reference.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      XTWCTM_Core    $core    Core Class
	 */
	private $core;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    XTWCTM_Core    $core    Plugin core class
	 */
	public function __construct( $core ) {

		$this->core = $core;
	}

	/**
	 * Register Assets for the frontend.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_assets() {
		// Frontend assets are loaded by the converted catalog mode manager.
	}

}
