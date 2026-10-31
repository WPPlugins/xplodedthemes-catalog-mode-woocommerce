<?php
/**
 * Plugin base functions
 *
 * @package XTWCTM_Core
 * @author  XplodedThemes
 * @copyright 2015-2025 Your Inspiration Solutions S.L.U.
 * @copyright 2026 XplodedThemes
 * @license GPL-3.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'xtwctm_get_theme_name' ) ) {

	/**
	 * Get the current theme name
	 *
	 * @return string
	 * @since  2.0.0
	 */
	function xtwctm_get_theme_name() {
		$wp_theme = wp_get_theme();

		return is_child_theme() ? $wp_theme->get_template() : strtolower( $wp_theme->get( 'Name' ) );
	}
}

/**
 * MULTILANGUAGE RELATED FUNCTIONS
 */
if ( ! function_exists( 'xtwctm_is_wpml_active' ) ) {

	/**
	 * Check if WPML is active
	 *
	 * @return bool
	 * @since  2.0.0
	 */
	function xtwctm_is_wpml_active(): bool {
		global $sitepress;

		return ! empty( $sitepress );
	}
}

if ( ! function_exists( 'xtwctm_is_polylang_active' ) ) {

	/**
	 * Check if Polylang is active
	 *
	 * @return bool
	 * @since  2.37.0
	 */
	function xtwctm_is_polylang_active(): bool {
		return function_exists( 'pll_the_languages' );
	}
}

if ( ! function_exists( 'xtwctm_is_multilingual' ) ) {

	/**
	 * Get active multilingual plugin
	 *
	 * @return string|bool
	 * @since  2.37.0
	 */
	function xtwctm_is_multilingual() {
		switch ( true ) {
			case xtwctm_is_polylang_active():
				$active = 'polylang';
				break;
			case xtwctm_is_wpml_active():
				$active = 'wpml';
				break;
			default:
				$active = false;
		}

		return $active;
	}
}

if ( ! function_exists( 'xtwctm_get_current_language' ) ) {

	/**
	 * Get the current language
	 *
	 * @return string
	 * @since  2.37.0
	 */
	function xtwctm_get_current_language(): string {
		switch ( xtwctm_is_multilingual() ) {
			case 'polylang':
				$lang = pll_current_language();
				break;
			case 'wpml':
				$lang = wpml_get_current_language();
				break;
			default:
				$lang = '';
		}

		return $lang;
	}
}

if ( ! function_exists( 'xtwctm_get_default_language' ) ) {

	/**
	 * Get the default language
	 *
	 * @return string
	 * @since  2.37.0
	 */
	function xtwctm_get_default_language() {
		switch ( xtwctm_is_multilingual() ) {
			case 'polylang':
				$lang = pll_default_language();
				break;
			case 'wpml':
				$lang = wpml_get_default_language();
				break;
			default:
				$lang = '';
		}

		return $lang;
	}
}
