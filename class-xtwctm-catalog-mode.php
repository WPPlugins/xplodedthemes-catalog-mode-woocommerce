<?php
/**
 * Base Class
 *
 * @package XTWCTM_Core
 * @copyright 2015-2025 Your Inspiration Solutions S.L.U.
 * @copyright 2026 XplodedThemes
 * @license GPL-3.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'XTWCTM_Catalog_Mode' ) ) {

	/**
	 * Implements features of XT Catalog Mode for WooCommerce plugin
	 *
	 * @class   XTWCTM_Catalog_Mode
	 * @since   1.0.0
	 * @author  XplodedThemes
	 * @package XTWCTM_Core
	 */
	class XTWCTM_Catalog_Mode {

		/**
		 * Panel object
		 *
		 * @since   1.0.0
		 * @var     object|null Panel placeholder
		 * @see     admin/class-admin.php
		 */
		protected $panel;

		/**
		 * XT WooCommerce Catalog Mode panel page
		 *
		 * @var string
		 */
		protected $panel_page = 'xt-woo-catalog-mode';

		/**
		 * Single instance of the class
		 *
		 * @since 1.3.0
		 * @var XTWCTM_Catalog_Mode
		 */
		protected static $instance;

		/**
		 * Returns single instance of the class
		 *
		 * @return XTWCTM_Catalog_Mode
		 * @since 1.3.0
		 */
		public static function get_instance() {

			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}

		/**
		 * Constructor
		 *
		 * Initialize plugin and registers actions and filters to be used
		 *
		 * @return void
		 * @since  1.0.0
		 */
		public function __construct() {

			// Add action links.
			add_filter( 'plugin_action_links_' . plugin_basename( XTWCTM_DIR . '/' . basename( XTWCTM_FILE ) ), array( $this, 'action_links' ) );

			$this->include_files();
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts_admin' ) );

			if ( ! is_admin() || $this->is_quick_view() || wp_doing_ajax() ) {

				add_action( 'init', array( $this, 'check_disable_shop' ), 11 );
				add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'hide_add_to_cart_loop' ), 5 );
				add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'hide_add_to_cart_loop_alt' ), 10, 2 );
				add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'avoid_add_to_cart' ), 10, 2 );
				add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles_frontend' ) );
				add_filter( 'xtwctm_css_classes', array( $this, 'hide_atc_single_page' ) );
				add_filter( 'xtwctm_css_classes', array( $this, 'hide_cart_widget' ) );
			}
		}

		/**
		 * Files inclusion
		 *
		 * @return void
		 * @since  2.0.0
		 */
		public function include_files() {
			include_once 'includes/xtwctm-functions.php';
		}

		/**
		 * ADMIN FUNCTIONS
		 */

		/**
		 * Enqueue script file
		 *
		 * @return void
		 * @since  2.0.0
		 */
		public function enqueue_scripts_admin() {

			wp_register_style( 'xtwctm-admin', xtwctm()->plugin_url( 'assets/css', 'admin' . str_replace( '-min', '.min', XTFW_SCRIPT_SUFFIX ) . '.css' ), array(), XTWCTM_VERSION );

			if ( ! empty( $_GET['page'] ) && ( sanitize_text_field( wp_unslash( $_GET['page'] ) ) === $this->panel_page || 'xt_vendor_ctm_settings' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				wp_enqueue_style( 'xtwctm-admin' );
			}
		}

		/**
		 * Add a panel under the XT plugin menu
		 *
		 * @return void
		 * @since   1.0.0
		 * @use     XT framework admin tabs
		 * @see     admin/class-admin.php
		 */
		public function add_menu_page() {
			return;
		}

		/**
		 * FRONTEND FUNCTIONS
		 */

		/**
		 * Check if shop must be disabled
		 *
		 * @return void
		 * @since  2.0.3
		 */
		public function check_disable_shop() {
			if ( $this->disable_shop() ) {
				$priority = has_action( 'wp_loaded', array( 'WC_Form_Handler', 'add_to_cart_action' ) );
				remove_action( 'wp_loaded', array( 'WC_Form_Handler', 'add_to_cart_action' ), $priority );
				add_filter( 'get_pages', array( $this, 'hide_cart_checkout_pages' ) );
				add_filter( 'wp_get_nav_menu_items', array( $this, 'hide_cart_checkout_pages' ) );
				add_filter( 'wp_nav_menu_objects', array( $this, 'hide_cart_checkout_pages' ) );
				add_action( 'wp', array( $this, 'check_pages_redirect' ) );
			}
		}

		/**
		 * Check if catalog mode is enabled for administrator
		 *
		 * @return bool
		 * @since  2.0.0
		 */
		public function check_user_admin_enable() {

			$vendor_id = ( defined( 'XTWCTM_PREMIUM' ) && XTWCTM_PREMIUM ) ? xtwctm_get_vendor_id() : '';

			return ( ( current_user_can( 'manage_options' ) || current_user_can( 'manage_vendor_store' ) ) && is_user_logged_in() && ( 'no' === get_option( 'xtwctm_admin_view' . $vendor_id ) ) ); // phpcs:ignore WordPress.WP.Capabilities.Unknown
		}

		/**
		 * Removes Cart and checkout pages from menu
		 *
		 * @param array $pages Menu pages.
		 *
		 * @return array
		 * @since  1.0.4
		 */
		public function hide_cart_checkout_pages( $pages ) {

			$excluded_pages = array(
				wc_get_page_id( 'cart' ),
				wc_get_page_id( 'checkout' ),
			);

			foreach ( $pages as $key => $page ) {
				if ( in_array( current_filter(), array( 'wp_get_nav_menu_items', 'wp_nav_menu_objects' ), true ) ) {
					$page_id = isset( $page->object_id ) ? $page->object_id : 0;

					if ( ( isset( $page->object ) && 'page' !== $page->object ) || 0 === $page_id ) {
						continue;
					}
				} else {
					$page_id = $page->ID;
				}

				if ( in_array( (int) $page_id, $excluded_pages, true ) ) {
					unset( $pages[ $key ] );

				}
			}

			return $pages;
		}

		/**
		 * Checks if "Cart & Checkout pages" needs to be hidden
		 *
		 * @return bool
		 * @since  1.0.2
		 */
		public function check_hide_cart_checkout_pages() {

			return $this->check_user_admin_enable() && $this->disable_shop();
		}

		/**
		 * Avoid Cart and Checkout Pages to be visited
		 *
		 * @return void
		 * @since  1.0.4
		 */
		public function check_pages_redirect() {

			$cart     = is_page( wc_get_page_id( 'cart' ) );
			$checkout = is_page( wc_get_page_id( 'checkout' ) );

			wp_reset_postdata();

			if ( $cart || $checkout ) {
				wp_safe_redirect( home_url() );
				exit;
			}
		}

		/**
		 * Disable Shop
		 *
		 * @return bool
		 * @since  1.0.0
		 */
		public function disable_shop() {

			$disabled = false;

			if ( get_option( 'xtwctm_disable_shop', 'no' ) === 'yes' ) {

				global $product;

				$product_id = $product && $product instanceof WC_Product ? $product->get_id() : '';

				if ( xtwctm_is_multilingual() && apply_filters( 'xtwctm_wpml_use_default_language_settings', false ) ) {
					$product_id = xtwctm_wpml_object_id( $product_id, 'product', true, xtwctm_get_default_language() );
				}

				$disabled = $this->apply_catalog_mode( $product_id );

			}

			return $disabled;
		}

		/**
		 * Check if Catalog mode must be applied to current user
		 *
		 * @param int $product_id The product ID.
		 *
		 * @return bool
		 * @since  1.3.0
		 */
		public function apply_catalog_mode( $product_id ) {

			$apply = false;

			if ( ! $this->check_user_admin_enable() ) {
				$target_users = apply_filters( 'xtwctm_get_vendor_option', get_option( 'xtwctm_apply_users', 'all' ), $product_id, 'xtwctm_apply_users' );

				$apply = 'all' === $target_users || ! is_user_logged_in();

				if ( is_callable( array( $this, 'country_check' ) ) ) {
					$apply = $this->country_check( $apply, $product_id );
				}

				// Applies date and time check only if the user needs to have Catalog Mode applied.
				if ( $apply ) {
					if ( is_callable( array( $this, 'timeframe_check' ) ) ) {
						$apply = $this->timeframe_check( $apply );
					}

					if ( is_callable( array( $this, 'dateframe_check' ) ) ) {
						$apply = $this->dateframe_check( $apply );
					}
				}
			}

			return apply_filters( 'xtwctm_applied_roles', $apply, $product_id );
		}

		/**
		 * Hides "Add to cart" button, if not excluded, from loop page
		 *
		 * @return void
		 * @since  1.0.0
		 */
		public function hide_add_to_cart_loop() {

			$xtwctm_modify_woocommerce_after_shop_loop_item = apply_filters( 'xtwctm_modify_woocommerce_after_shop_loop_item', true );

			if ( $this->check_hide_add_cart() ) {

				if ( $xtwctm_modify_woocommerce_after_shop_loop_item ) {
					$priority = has_filter( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart' );
					remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', $priority );
				}
				add_filter( 'woocommerce_loop_add_to_cart_link', '__return_empty_string', 10 );

			} else {

				if ( $xtwctm_modify_woocommerce_after_shop_loop_item ) {
					add_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
				}
				remove_filter( 'woocommerce_loop_add_to_cart_link', '__return_empty_string', 10 );

			}
		}

		/**
		 * Hides "Add to cart" button, if not excluded, from loop page (alternative method)
		 *
		 * @param string     $html    The button HTML.
		 * @param WC_Product $product The current product.
		 *
		 * @return string
		 * @since  1.0.0
		 */
		public function hide_add_to_cart_loop_alt( $html, $product ) {
			return $this->check_hide_add_cart( false, $product->get_id() ) ? '' : $html;
		}

		/**
		 * Checks if "Add to cart" needs to be hidden
		 *
		 * @param bool     $single            Check if is single page.
		 * @param int|bool $product_id        The product ID.
		 * @param bool     $ignore_variations Should ignore variations.
		 *
		 * @return bool
		 * @since  1.0.0
		 */
		public function check_hide_add_cart( $single = false, $product_id = false, $ignore_variations = false ) {

			$hide = false;

			if ( apply_filters( 'xtwctm_prices_only_on_cart', false ) ) {
				return $hide;
			}

			if ( $this->disable_shop() ) {
				$hide = true;
			} else {

				if ( $product_id ) {
					$product = wc_get_product( $product_id );
				} else {
					global $product;
					if ( ! $product instanceof WC_Product ) {
						global $post;
						$product = $post instanceof WP_Post ? wc_get_product( $post->ID ) : false;
					}
				}

				if ( ! $product || ( $product && ! $product instanceof WC_Product ) ) {
					return false;
				}

				if ( xtwctm_is_multilingual() && apply_filters( 'xtwctm_wpml_use_default_language_settings', false ) ) {
					$base_product_id = xtwctm_wpml_object_id( $product->get_id(), 'product', true, xtwctm_get_default_language() );
					$product         = wc_get_product( $base_product_id );

					if ( ! $product ) {
						return false;
					}
				}

				$atc_settings_general = wp_parse_args(
					(array) apply_filters(
						'xtwctm_get_vendor_option',
						get_option(
							'xtwctm_hide_add_to_cart_settings',
							array(
								'action' => 'hide',
								'where'  => 'all',
								'items'  => 'all',
							)
						),
						$product->get_id(),
						'xtwctm_hide_add_to_cart_settings'
					),
					array(
						'action' => 'hide',
						'where'  => 'all',
						'items'  => 'all',
					)
				);
				$behavior             = $atc_settings_general['action'];
				$where                = $atc_settings_general['where'];
				$items                = $atc_settings_general['items'];
				$can_hide             = true;
				$exclusion            = false;

				if ( ! $single ) {
					$hide_variations = apply_filters( 'xtwctm_get_vendor_option', get_option( 'xtwctm_hide_variations', 'no' ), $product->get_id(), 'xtwctm_hide_variations' );
					/**
					 * APPLY_FILTERS: xtwctm_hide_variations_on_loop
					 *
					 * Hide variations only on loop.
					 *
					 * @param bool $hide_variations Check if variations should be hidden on loop.
					 *
					 * @return bool
					 */
					$hide_variations = apply_filters( 'xtwctm_hide_variations_on_loop', $hide_variations );
					$is_variable     = $product->is_type( 'variable' );
					$is_grouped      = $product->is_type( 'grouped' );
					$can_hide        = ( ( $is_variable || $is_grouped ) ? 'yes' === $hide_variations : true );
				}

				if ( $ignore_variations ) {
					$can_hide = true;
				}

				if ( 'all' !== $items ) {
					$exclusion = apply_filters( 'xtwctm_get_exclusion', ( 'hide' === $behavior ? 'show' : 'hide' ), $product->get_id(), 'atc', $behavior );
				}

				if ( ! $single ) {

					switch ( true ) {
						case 'hide' === $behavior && 'all' === $where && 'all' === $items:
						case 'hide' === $behavior && 'shop' === $where && 'all' === $items:
						case 'show' === $behavior && 'product' === $where && 'all' === $items:
						case 'hide' === $behavior && 'all' === $where && 'all' !== $items && 'hide' === $exclusion:
						case 'hide' === $behavior && 'shop' === $where && 'all' !== $items && 'hide' === $exclusion:
						case 'show' === $behavior && 'product' === $where && 'all' !== $items:
						case 'show' === $behavior && 'shop' === $where && 'all' !== $items && 'hide' === $exclusion:
						case 'show' === $behavior && 'all' === $where && 'all' !== $items && 'hide' === $exclusion:
							$hide_add_to_cart = true;
							break;
						default:
							$hide_add_to_cart = false;
					}
				} else {

					switch ( true ) {
						case 'hide' === $behavior && 'all' === $where && 'all' === $items:
						case 'hide' === $behavior && 'product' === $where && 'all' === $items:
						case 'show' === $behavior && 'shop' === $where && 'all' === $items:
						case 'hide' === $behavior && 'all' === $where && 'all' !== $items && 'hide' === $exclusion:
						case 'hide' === $behavior && 'product' === $where && 'all' !== $items && 'hide' === $exclusion:
						case 'show' === $behavior && 'shop' === $where && 'all' !== $items:
						case 'show' === $behavior && 'product' === $where && 'all' !== $items && 'hide' === $exclusion:
						case 'show' === $behavior && 'all' === $where && 'all' !== $items && 'hide' === $exclusion:
							$hide_add_to_cart = true;
							break;
						default:
							$hide_add_to_cart = false;
					}
				}

				// Set "Add to cart" button as hidden.
				if ( $hide_add_to_cart && $this->apply_catalog_mode( $product->get_id() ) && $can_hide ) {
					$hide = true;
				}

				// If "Add to cart" button is set as visible but price is hidden then hide it anyway.
				if ( apply_filters( 'xtwctm_check_price_hidden', false, $product->get_id() ) && $can_hide ) {
					$hide = true;
				}

				if ( ! $single ) {
					$hide = apply_filters( 'xtwctm_hide_on_loop_anyway', $hide, $product->get_id() );
				} else {
					$hide = apply_filters( 'xtwctm_hide_on_single_anyway', $hide, $product->get_id() );
				}
			}

			return $hide;
		}

		/**
		 * Add plugin CSS rules if needed
		 *
		 * @return void
		 * @since  2.0.0
		 */
		public function enqueue_styles_frontend() {

			/**
			 * APPLY_FILTERS: xtwctm_css_classes
			 *
			 * CSS selectors of elements that should be hidden.
			 *
			 * @param array $args The CSS classes array.
			 *
			 * @return array
			 */
			$classes = apply_filters( 'xtwctm_css_classes', array() );

			if ( ! empty( $classes ) ) {
				wp_enqueue_style( 'xtwctm-frontend', xtwctm()->plugin_url( 'assets/css', 'frontend' . str_replace( '-min', '.min', XTFW_SCRIPT_SUFFIX ) . '.css' ), array(), XTWCTM_VERSION );
				// Selectors can come from other code through the filter: keep only ones that can't break out of the rule.
				$selectors = array_filter( array_map( array( $this, 'sanitize_css_selector' ), (array) $classes ) );

				if ( ! empty( $selectors ) ) {
					$css = implode( ', ', $selectors ) . '{display: none !important}';
					wp_add_inline_style( 'xtwctm-frontend', $this->esc_css( $css ) );
				}
			}
		}

		/**
		 * Hide cart widget if needed
		 *
		 * @param array $classes CSS Classes array.
		 *
		 * @return array
		 * @since  1.3.7
		 */
		public function hide_cart_widget( $classes ) {

			if ( $this->disable_shop() ) {

				$args = array(
					'.widget.woocommerce.widget_shopping_cart',
					'.xt_woofc',
					'.xt_woofc-redeem-message',
				);

				$theme_name = xtwctm_get_theme_name();

				if ( 'storefront' === $theme_name ) {
					$args[] = '.site-header-cart.menu';
				}

				if ( 'flatsome' === $theme_name ) {
					$args[] = '.cart-item.has-icon.has-dropdown';
				}
				/**
				 * APPLY_FILTERS: xtwctm_cart_widget_classes
				 *
				 * CSS selector of cart widgets.
				 *
				 * @param array $args The CSS classes array.
				 *
				 * @return array
				 */
				$classes = array_merge( $classes, apply_filters( 'xtwctm_cart_widget_classes', $args ) );

			}

			return $classes;
		}

		/**
		 * Hides "Add to cart" button from single product page
		 *
		 * @param array $classes CSS Classes array.
		 *
		 * @return array
		 * @since  1.4.4
		 */
		public function hide_atc_single_page( $classes ) {

			if ( $this->check_hide_add_cart( true ) && is_singular() ) {

				$hide_variations = get_option( 'xtwctm_hide_variations', 'no' );

				$args = array(
					'form.cart button.single_add_to_cart_button',
					'.ppc-button-wrapper',
					'.wc-ppcp-paylater-msg__container',
					'form.cart .quantity',
				);

				if ( 'yes' === $hide_variations ) {
					$args[] = 'table.variations';
					$args[] = 'form.variations_form';
					$args[] = '.single_variation_wrap .variations_button';
				}

				$theme_name = xtwctm_get_theme_name();

				if ( 'storefront' === $theme_name ) {
					$args[] = '.storefront-sticky-add-to-cart__content-button';
				}

				/**
				 * APPLY_FILTERS: xtwctm_catalog_classes
				 *
				 * CSS selector of add to cart buttons.
				 *
				 * @param array $args The CSS classes array.
				 *
				 * @return array
				 */
				$classes = array_merge( $classes, apply_filters( 'xtwctm_catalog_classes', $args ) );

			}

			return $classes;
		}

		/**
		 * Checks if "Add to cart" needs to be avoided
		 *
		 * @param bool $passed     Add to cart valid checker.
		 * @param int  $product_id The product ID.
		 *
		 * @return bool
		 * @since  1.0.5
		 */
		public function avoid_add_to_cart( $passed, $product_id ) {

			if ( apply_filters( 'xtwctm_prices_only_on_cart', false ) ) {
				return $passed;
			}

			if ( $this->disable_shop() ) {
				$passed = false;
			} else {

				if ( xtwctm_is_multilingual() && apply_filters( 'xtwctm_wpml_use_default_language_settings', false ) ) {
					$product_id = xtwctm_wpml_object_id( $product_id, 'product', true, xtwctm_get_default_language() );
				}

				$product = wc_get_product( $product_id );

				if ( ! $product ) {
					return true;
				}

				$atc_settings_general = wp_parse_args(
					(array) apply_filters(
						'xtwctm_get_vendor_option',
						get_option(
							'xtwctm_hide_add_to_cart_settings',
							array(
								'action' => 'hide',
								'where'  => 'all',
								'items'  => 'all',
							)
						),
						$product_id,
						'xtwctm_hide_add_to_cart_settings'
					),
					array(
						'action' => 'hide',
						'where'  => 'all',
						'items'  => 'all',
					)
				);
				$behavior             = $atc_settings_general['action'];
				$where                = $atc_settings_general['where'];

				if ( 'all' !== $atc_settings_general['items'] ) {
					$behavior = apply_filters( 'xtwctm_get_exclusion', ( 'hide' === $behavior ? 'show' : 'hide' ), $product_id, 'atc', $behavior );
				}

				$hide_add_to_cart = ( 'hide' === $behavior && 'all' === $where );

				// Set "Add to cart" button as hidden.
				if ( $hide_add_to_cart && $this->apply_catalog_mode( $product_id ) ) {
					$passed = false;
				}

				// If "Add to cart" button is set as visible but price is hidden then hide it anyway.
				if ( apply_filters( 'xtwctm_check_price_hidden', false, $product_id ) ) {
					$passed = false;
				}

				if ( apply_filters( 'xtwctm_hide_on_single_anyway', false, $product_id ) && apply_filters( 'xtwctm_hide_on_loop_anyway', false, $product_id ) ) {
					$passed = false;
				}
			}

			return $passed;
		}

		/**
		 * Checks if "Add to cart" needs to be hidden
		 *
		 * @param bool     $x          Unused.
		 * @param int|bool $product_id The Product ID.
		 *
		 * @return bool
		 * @since  1.0.2
		 */
		public function check_add_to_cart_single( $x = true, $product_id = false ) {
			return $this->check_hide_add_cart( true, $product_id );
		}

		/**
		 * Checks if "Add to cart" needs to be hidden from loop page
		 *
		 * @return bool
		 * @since  1.0.6
		 */
		public function check_hide_add_cart_loop() {
			return $this->check_hide_add_cart();
		}

		/**
		 * PLUGIN INTEGRATIONS
		 */

		/**
		 * Say if the code is execute by quick view
		 *
		 * @return bool
		 * @since  1.0.7
		 */
		public function is_quick_view() {

			$actions = apply_filters( 'xtwctm_quick_view_actions', array( 'xt_wooqv_quick_view' ) );

			return wp_doing_ajax() && isset( $_REQUEST['action'] ) && in_array( sanitize_text_field( wp_unslash( $_REQUEST['action'] ) ), $actions, true ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		/**
		 * Hides add to cart on wishlist
		 *
		 * @param string     $value   Wishlist button.
		 * @param WC_Product $product The Product object.
		 *
		 * @return string
		 * @since  1.2.2
		 */
		public function hide_add_to_cart_wishlist( $value, $product ) {

			if ( $this->check_hide_add_cart( true, $product->get_id() ) && apply_filters( 'xtwctm_is_wishlist_context', false, $product ) ) {

				$value = '';

			}

			return $value;
		}

		/**
		 * Hide add to cart button in quick view
		 *
		 * @return void
		 * @since  1.0.7
		 */
		public function hide_add_to_cart_quick_view() {

			if ( $this->check_hide_add_cart( true ) ) {

				$hide_variations = get_option( 'xtwctm_hide_variations', 'no' );
				$args            = array(
					'form.cart button.single_add_to_cart_button',
					'form.cart .quantity',
					'#xt_wooqv .quantity',
					'.xt_wooqv-product .quantity',
				);

				$theme_name = xtwctm_get_theme_name();

				if ( 'oceanwp' === $theme_name ) {
					$args[] = 'form.cart';
				}

				if ( 'yes' === $hide_variations ) {

					$args[] = 'table.variations';
					$args[] = 'form.variations_form';
					$args[] = '.single_variation_wrap .variations_button';

				}

				/**
				 * APPLY_FILTERS: xtwctm_catalog_classes
				 *
				 * CSS selector of add to cart buttons.
				 *
				 * @param array $args The CSS classes array.
				 *
				 * @return array
				 */
				$classes = array_map(
					static function ( $selector ) {
						return preg_replace( '/[{}<>]/', '', (string) $selector );
					},
					(array) apply_filters( 'xtwctm_catalog_classes', $args )
				);
				$classes = implode( ', ', array_filter( $classes ) );

				if ( $classes ) {
					$handle = 'xtwctm-quick-view';

					if ( ! wp_style_is( $handle, 'registered' ) ) {
						wp_register_style( $handle, false, array(), XTWCTM_VERSION );
					}

					wp_enqueue_style( $handle );
					wp_add_inline_style( $handle, $this->esc_css( '.xtwctm-void, ' . $classes . '{display:none!important;}' ) );

					// Quick-view markup is commonly returned through AJAX, so print this registered handle in the fragment.
					if ( wp_doing_ajax() ) {
						wp_print_styles( $handle );
					}
				}
			}
		}

		/**
		 * Legacy framework compatibility
		 */


		/**
		 * Action Links
		 *
		 * Add the action links to plugin admin page
		 *
		 * @param array $links links plugin array.
		 *
		 * @return array
		 * @since  1.0.0
		 * @use     plugin_action_links_{$plugin_file_name}
		 */
		public function action_links( $links ) {

			$links = xtwctm_add_action_links( $links, 'settings' );

			return $links;
		}

		/**
		 * Plugin row meta
		 *
		 * Add the action links to plugin admin page
		 *
		 * @param array  $new_row_meta_args Row meta args.
		 * @param array  $plugin_meta       Plugin meta.
		 * @param string $plugin_file       Plugin File.
		 * @param array  $plugin_data       Plugin data.
		 * @param string $status            Status.
		 * @param string $init_file         Init file.
		 *
		 * @return array
		 * @since  1.0.0
		 * @use     plugin_row_meta
		 */
		public function plugin_row_meta( $new_row_meta_args, $plugin_meta, $plugin_file, $plugin_data, $status, $init_file = 'XTWCTM_FREE_INIT' ) {

			if ( defined( $init_file ) && constant( $init_file ) === $plugin_file ) {
				$new_row_meta_args['slug'] = XTWCTM_SLUG;
			}

			return $new_row_meta_args;
		}

		/**
		 * Sanitize a CSS selector so it can't close the rule or the style tag it is printed in.
		 *
		 * @param string $selector CSS selector.
		 *
		 * @return string
		 * @since  1.0.8
		 */
		public function sanitize_css_selector( $selector ) {

			if ( ! is_scalar( $selector ) ) {
				return '';
			}

			return trim( str_replace( array( '<', '{', '}', ';' ), '', wp_strip_all_tags( (string) $selector ) ) );
		}

		/**
		 * Escape a block of generated CSS before it is added to a style tag.
		 *
		 * @param string $css CSS.
		 *
		 * @return string
		 * @since  1.0.8
		 */
		public function esc_css( $css ) {

			return str_replace( '<', '', wp_strip_all_tags( (string) $css ) );
		}
	}

}
