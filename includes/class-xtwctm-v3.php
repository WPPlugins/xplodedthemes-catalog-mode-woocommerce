<?php
/**
 * XT Framework 3 parts of Catalog Mode: the settings app's field shapes and links, the old settings
 * tabs' redirect to the app, theme colours, Insights.
 *
 * Loaded when the running framework copy is 3.0.0.22 or newer (the plugin bundles a newer one, which wins
 * the framework election). Everything else (storefront, saved settings) is the 1.0.x code path,
 * unchanged: the schema reads and writes the same `xtwctm_*` options (storage-compatible mode). Pro parts are in
 * includes/pro/class-xtwctm-v3-pro.php (not in the free build).
 *
 * @package XTWCTM_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Framework 3 glue.
 */
class XTWCTM_V3 {

	const SLUG = 'xt-woo-catalog-mode';

	/**
	 * Settings tabs of the 1.0 screen (now the settings app). The Exclusion List and Buttons & Labels are
	 * routes of the app in Pro (includes/pro/class-xtwctm-v3-screens.php redirects their old URLs).
	 */
	const OLD_PAGES = array( 'xt-woo-catalog-mode-settings', 'xt-woo-catalog-mode-inquiry-form' );

	/**
	 * User meta: the "settings have moved" note (show, seen).
	 */
	const MOVED_META = 'xtwctm_settings_moved_note';

	/**
	 * Core.
	 *
	 * @var XTWCTM_Core
	 */
	protected $core;

	/**
	 * Constructor.
	 *
	 * @param XTWCTM_Core $core Core.
	 */
	public function __construct( $core ) {

		$this->core = $core;

		// Theme colours picked in the app reach the 1.0 CSS as theme variables (stored values untouched).
		foreach ( array( 'xtwctm_toggle_button_text_color', 'xtwctm_toggle_button_background_color' ) as $option ) {
			\XTFW\Settings\Legacy_Reads::resolve_presets( $option );
		}

		add_action( 'xtfw_admin_enqueue_' . self::SLUG, array( $this, 'admin_assets' ) );

		// The old settings tabs open the app.
		add_action( 'admin_init', array( $this, 'redirect_old_settings_pages' ), 1 );
		// The old pages no longer exist: WordPress refuses them before admin_init runs.
		add_action( 'admin_page_access_denied', array( $this, 'redirect_old_settings_pages' ), 1 );
		add_action( 'admin_notices', array( $this, 'moved_note' ) );

		// Insights.
		add_action( 'template_redirect', array( $this, 'record_catalog_view' ), 20 );

		$pro = __DIR__ . '/pro/class-xtwctm-v3-pro.php';
		if ( is_file( $pro ) ) {
			require_once $pro;
			new XTWCTM_V3_Pro( $core, $this );
		}
	}

	/**
	 * Is a module on (true while the framework has no module registry).
	 *
	 * @param string $id Module id.
	 * @return bool
	 */
	public function module_on( $id ) {
		$modules = $this->core->modules_v3();
		return ! $modules || $modules->is_on( $id );
	}

	/**
	 * Settings app assets: the 2.x shapes and the Tools links to the data screens.
	 */
	public function admin_assets() {

		$handle = 'xtwctm-settings-app';

		\XTFW\Admin\App::enqueue_extension( self::SLUG, $handle, $this->core->plugin_url( 'admin/assets/js', 'settings-app.js' ), '', 'xt-woo-catalog-mode' );

		$config = array(
			'prefix' => XTWCTM_Settings_Types::PREFIX,
			/**
			 * Tools cards of the settings app (the Pro screens add theirs).
			 *
			 * @param array $links { title, text, label, url }.
			 */
			'links'  => apply_filters( 'xtwctm_settings_app_links', array() ),
		);

		wp_add_inline_script( $handle, 'window.xtfwLegacyFields=window.xtfwLegacyFields||[];window.xtfwLegacyFields.push(' . wp_json_encode( $config ) . ');', 'before' );
	}

	/**
	 * Owner rule (2026-11-20): with the settings app running, the old settings screens are gone. Their
	 * URLs (old links, bookmarks, the plugin row's "Settings" link) open the settings app, which says
	 * once that the settings moved. The stored options stay the single source; nothing is migrated.
	 */
	public function redirect_old_settings_pages() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Routing only.
		$page = isset( $_GET['page'] ) && is_scalar( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

		if ( '' === $page || ! in_array( $page, self::OLD_PAGES, true ) || wp_doing_ajax() ) {
			return;
		}

		$user = get_current_user_id();
		if ( $user && 'seen' !== get_user_meta( $user, self::MOVED_META, true ) ) {
			update_user_meta( $user, self::MOVED_META, 'show' );
		}

		wp_safe_redirect( $this->app_url() );
		exit;
	}

	/**
	 * The settings app.
	 *
	 * @return string
	 */
	public function app_url() {
		return add_query_arg( array( 'page' => self::SLUG ), admin_url( 'admin.php' ) );
	}

	/**
	 * "Settings have moved", once per user, on the settings app after an old URL sent them there.
	 */
	public function moved_note() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Routing only.
		$page = isset( $_GET['page'] ) && is_scalar( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$user = get_current_user_id();

		if ( self::SLUG !== $page || ! $user || 'show' !== get_user_meta( $user, self::MOVED_META, true ) ) {
			return;
		}

		update_user_meta( $user, self::MOVED_META, 'seen' );

		printf(
			'<div class="notice notice-info is-dismissible"><p><strong>%1$s</strong> %2$s</p></div>',
			esc_html__( 'Settings have moved.', 'xt-woo-catalog-mode' ),
			esc_html__( 'Every setting is here now, with the same values; the old settings page is gone.', 'xt-woo-catalog-mode' )
		);
	}

	/**
	 * Insights: a product page seen while catalog mode hides its Add to Cart.
	 */
	public function record_catalog_view() {

		if ( ! function_exists( 'is_product' ) || ! is_product() || ! $this->module_on( 'insights' ) || ! class_exists( '\XTFW\Events\Recorder' ) ) {
			return;
		}

		$product_id = (int) get_queried_object_id();
		$catalog    = $this->core->catalog_mode();

		if ( ! $product_id || ! $catalog || ! method_exists( $catalog, 'check_hide_add_cart' ) || ! $catalog->check_hide_add_cart( true, $product_id ) ) {
			return;
		}

		\XTFW\Events\Recorder::record( self::SLUG, 'catalog_view', array( 'object_id' => $product_id ) );
	}
}
