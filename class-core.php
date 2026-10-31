<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       http://xplodedthemes.com
 * @since      1.0.0
 * @package    XTWCTM_Core
 * @author     XplodedThemes
*/
// If this file is called directly, abort.
if ( !defined( 'WPINC' ) ) {
    die;
}
class XTWCTM_Core extends XT_Framework {
    /**
     * The single instance of XTWCTM_Core.
     * @var     XTWCTM_Core $_instance
     * @access  private
     * @since   1.0.0
     */
    private static $_instance = null;

    /**
     * Converted catalog mode manager instance.
     *
     * @var XTWCTM_Catalog_Mode|null
     */
    protected $catalog_mode;

    /**
     * Bootstrap plugin
     *
     * This hack is needed. Overriding parent for Freemius to work properly.
     * Freemius needs to be called from each plugin and not from the XT Framework instance.
     * This way, when Freemius calls the function "get_caller_main_file_and_type", it will return the correct plugin path
     * Otherwise, the main path will be seen for all plugins and will cause issues
     *
     * Waiting for a fix from Freemius
     *
     * @since    1.0.0
     * @access   public
     */
    public function bootstrap() {
        if ( !defined( 'XTWCTM_PREMIUM' ) ) {
            $premium_enabled = false;
            define( 'XTWCTM_PREMIUM', $premium_enabled );
        }
        if ( !defined( 'XTWCTM_FREE_INIT' ) ) {
            define( 'XTWCTM_FREE_INIT', XTWCTM_INIT );
        }
        parent::bootstrap();
        if ( $this->plugin_dependencies()->passed() ) {
            $this->catalog_mode();
        }
    }

    /**
     * Load Freemius License Manager
     *
     * This hack is needed. Implementing this abstract XT Framework method for Freemius to work properly.
     * Freemius fs_dynamic_init needs to be called from each plugin and not from the XT Framework instance,
     * This way the "is_premium" param will correctly be generated for both free and premium versions
     *
     * Waiting for a fix from Freemius
     *
     * @return   Freemius
     * @since    1.0.0
     */
    protected function freemius_access_manager() {
        // Activate multisite network integration.
        if ( !defined( 'WP_FS__PRODUCT_' . $this->market_product()->id . '_MULTISITE' ) ) {
            // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Constant name required by the Freemius SDK.
            define( 'WP_FS__PRODUCT_' . $this->market_product()->id . '_MULTISITE', true );
            // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
        }
        // Include Freemius SDK.
        require_once $this->plugin_framework_path( 'includes/freemius', 'start.php' );
        $menu = array(
            'slug'    => $this->plugin_slug(),
            'contact' => false,
            'support' => false,
            'network' => true,
        );
        if ( !$this->plugin()->top_menu() ) {
            $menu['parent'] = array(
                'slug' => $this->framework_slug(),
            );
        }
        return fs_dynamic_init( array(
            'id'               => $this->market_product()->id,
            'slug'             => $this->market_product()->freemium_slug,
            'premium_slug'     => $this->market_product()->premium_slug,
            'type'             => 'plugin',
            'public_key'       => $this->market_product()->key,
            'is_premium'       => false,
            'is_premium_only'  => false,
            'premium_suffix'   => 'Pro',
            'has_addons'       => false,
            'has_paid_plans'   => true,
            'is_org_compliant' => true,
            'has_affiliation'  => 'all',
            'trial'            => array(
                'days'               => !$this->plugin()->trial_days(),
                'is_require_payment' => true,
            ),
            'menu'             => $menu,
            'navigation'       => 'menu',
            'is_live'          => true,
        ) );
    }

    /**
     * Main XTWCTM_Core Instance
     *
     * Ensures only one instance of XTWCTM_Core is loaded or can be loaded.
     *
     * @return XTWCTM_Core instance
     * @see XTWCTM_Core()
     * @since 1.0.00
     * @static
     */
    public static function instance( $plugin ) {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self($plugin);
        }
        return self::$_instance;
    }

    // End instance()
    /**
     * Get converted catalog mode manager.
     *
     * @return XTWCTM_Catalog_Mode
     */
    public function catalog_mode() {
        if ( empty( $this->catalog_mode ) ) {
            $this->catalog_mode = XTWCTM_Catalog_Mode::get_instance();
        }
        return $this->catalog_mode;
    }

}
