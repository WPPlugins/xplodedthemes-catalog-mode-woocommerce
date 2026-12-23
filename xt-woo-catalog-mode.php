<?php
/**
 * XT Catalog Mode for WooCommerce
 *
 * @package     XTWCTM_Core
 * @author      XplodedThemes
 * @copyright   2018 XplodedThemes
 * @license     GPL-3.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name: XT Catalog Mode for WooCommerce
 * Plugin URI:  https://xplodedthemes.com/products/woo-catalog-mode/
 * Description: Turn your WooCommerce store into a catalog by hiding purchase actions and disabling cart and checkout flows.
 * Version:     1.1.5
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 10.2
 * WC tested up to: 11.2.1
 * Author:      XplodedThemes
 * Author URI:  https://xplodedthemes.com
 * Text Domain: xt-woo-catalog-mode
 * Domain Path: /languages/
 * License:     GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
  */
 
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

global $l10n;

if ( empty( $l10n['xt-woo-catalog-mode'] ) && class_exists( 'NOOP_Translations' ) ) {
	$l10n['xt-woo-catalog-mode'] = new NOOP_Translations();
}

define( 'XTWCTM_FILE', __FILE__ );
define( 'XTWCTM_DIR', plugin_dir_path( __FILE__ ) );
define( 'XTWCTM_URL', plugin_dir_url( __FILE__ ) );
define( 'XTWCTM_VERSION', '1.1.5' );
define( 'XTWCTM_SLUG', 'xt-woo-catalog-mode' );
define( 'XTWCTM_INIT', plugin_basename( __FILE__ ) );
define( 'XTWCTM_TEMPLATE_PATH', trailingslashit( XTWCTM_DIR . 'templates' ) );

global $xtwctm_plugin;

$xtwctm_market = '##XT_MARKET##';
$xtwctm_market = (strpos($xtwctm_market, 'XT_MARKET') !== false) ? 'freemius' : $xtwctm_market;
$xtwctm_market = (defined('XT_MARKET')) ? XT_MARKET : $xtwctm_market;

$xtwctm_plugin = array(
    'version'       => '1.1.0',
    'name'          => 'Catalog Mode for WooCommerce',
    'menu_name'     => 'Catalog Mode',
    'url'           => 'https://xplodedthemes.com/products/woo-catalog-mode/',
    'icon'          => 'dashicons-image-filter',
    'slug'          => 'xt-woo-catalog-mode',
	'prefix'       => 'xt_woo_catalog_mode',
	'short_prefix' => 'xtwctm',
    'market'        => $xtwctm_market,
    'markets'       => array(
		'freemius' => array(
		    'id'            => 26373,
		    'key'           => 'pk_945efc1b57afa5e5dbf4ebac5acc2',
		    'url'           => 'https://xplodedthemes.com/products/woo-catalog-mode/',
		    'premium_slug'  => 'xt-woo-catalog-mode-pro',
		    'freemium_slug' => 'xt-woo-catalog-mode',
		    'wporg_slug'    => 'xplodedthemes-catalog-mode-woocommerce',
	    )
    ),
	'dependencies' => array(
		array(
			'name'  => 'WooCommerce',
            'class' => 'WooCommerce',
            'slug'   => 'woocommerce'
		)
	),
    'conflicts' => array(),
    // XT Framework 3: the settings app, live preview, modules and Insights come from this schema. It keeps
    // every setting in its 1.0.x `xtwctm_*` option (storage-compatible), so nothing is migrated. An older
    // (2.x) framework copy ignores both keys and runs the plugin exactly as before.
    'schema'        => __DIR__ . '/admin/settings-schema.php',
    // WordPress.org build = the free build, which ships without includes/pro.
    'wporg'         => ! is_dir( __DIR__ . '/includes/pro' ),
    'file'          => __FILE__
);

/**
 * Hand over to the copy of this plugin (free or Pro) that is already running.
 *
 * @param callable $xtwctm_accessor Accessor function of the running copy.
 */
$xtwctm_set_basename = function ( $xtwctm_accessor ) {
	$xtwctm_accessor()->access_manager()->set_basename( false, __FILE__ );
};

if ( function_exists( 'xtwctm' ) ) {

	$xtwctm_set_basename( 'xtwctm' );

} elseif ( function_exists( 'xt_woo_catalog_mode' ) ) {

	// A copy older than 1.0.8 is running.
	$xtwctm_set_basename( 'xt_woo_catalog_mode' );

} else {

	/**
	 * Require XT Framework
	 *
	 * @since    1.0.0
	 */
	require_once plugin_dir_path( __FILE__ ) . 'xt-framework/start.php';

	add_action(
		'init',
		function () {
			// phpcs:disable PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Loads translations from /languages for copies installed outside WordPress.org.
			load_plugin_textdomain( 'xt-woo-catalog-mode', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
			// phpcs:enable PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound
		},
		1
	);

	/**
	 * Begins execution of the plugin, once the XT Framework is loaded.
	 *
	 * Most builds load the framework as soon as start.php is included, so the plugin starts right
	 * away. WordPress.org builds load the newest bundled framework copy on plugins_loaded, and the
	 * plugin starts right after it.
	 *
	 * @since    1.0.8
	 */
	$xtwctm_boot = function () use ( $xtwctm_set_basename ) {

		if ( function_exists( 'xtwctm' ) ) {
			// The other copy of this plugin started while this one waited for the framework.
			$xtwctm_set_basename( 'xtwctm' );
			return;
		}

		if ( ! class_exists( 'XT_Framework' ) ) {
			return;
		}

		/**
		 * Require main plugin file
		 *
		 * @since    1.0.0
		 */
		require_once plugin_dir_path( __FILE__ ) . 'class-core.php';

		/**
		 * Plugin accessor.
		 *
		 * @since    1.0.8
		 */
		function xtwctm() {

			global $xtwctm_plugin;

			return XTWCTM_Core::instance( $xtwctm_plugin );
		}

		// Accessor names used before 1.0.8 (not included in WordPress.org packages).
		if ( file_exists( plugin_dir_path( __FILE__ ) . 'functions-legacy.php' ) ) {
			require_once plugin_dir_path( __FILE__ ) . 'functions-legacy.php';
		}

		// Run Plugin.
		xtwctm();
	};

	// XT_Framework is the framework's original class name (an alias of XTFW_Framework since 2.5.19), so
	// this works with whichever framework copy another XT plugin may have loaded.
	if ( class_exists( 'XT_Framework', false ) || did_action( 'plugins_loaded' ) ) {
		$xtwctm_boot();
	} else {
		add_action( 'plugins_loaded', $xtwctm_boot, -9999 );
	}
}
