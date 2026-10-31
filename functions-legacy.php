<?php
/**
 * Accessor names used before 1.0.8, kept for custom code and add-ons that still call them.
 *
 * @xtfw-wporg-exclude WordPress.org packages don't include this file.
 *
 * @package XTWCTM_Core
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'xt_woo_catalog_mode' ) ) {
	/**
	 * Old name of xtwctm().
	 *
	 * @return XTWCTM_Core
	 */
	function xt_woo_catalog_mode() {
		return xtwctm();
	}
}
