<?php
/**
 * Catalog Mode settings schema (XT Framework 3).
 *
 * Storage-compatible: every setting stays where 1.0.x keeps it, one option per setting named
 * `xtwctm_<id>` (the 2.x Settings API layout), in the same shape: switches 'yes' / 'no', the inline
 * field groups as one array each. Field ids are the option names without the prefix, so nothing is
 * migrated and a downgrade shows the same settings (the 1.0 settings tabs now open the app). Ids are
 * public: only add, never rename or remove.
 *
 * Pro builds add their settings from includes/pro/settings-schema.php, which the free build does not
 * contain; `pro_features` only names them for the free build's "Compare Free and Pro".
 *
 * @package XTWCTM_Core
 */

defined( 'ABSPATH' ) || exit;

$xtwctm_type  = XTWCTM_Settings_Types::PREFIX;
$xtwctm_parts = array( 'XTWCTM_Settings_Types', 'part' );

$xtwctm_atc_parts = array(
	call_user_func(
		$xtwctm_parts,
		'where',
		__( 'On', 'xt-woo-catalog-mode' ),
		'select',
		array(
			'options' => array(
				'all'     => __( 'All pages', 'xt-woo-catalog-mode' ),
				'shop'    => __( 'Shop page', 'xt-woo-catalog-mode' ),
				'product' => __( 'Product page', 'xt-woo-catalog-mode' ),
			),
			'default' => 'all',
		)
	),
);

$xtwctm_schema = array(
	'version'      => 1,
	'storage'      => array(
		'type'   => 'per-field',
		'prefix' => 'xtwctm_',
	),

	'groups'       => array(
		array(
			'id'    => 'store',
			'title' => __( 'On your store', 'xt-woo-catalog-mode' ),
		),
	),

	// Section ids are the 1.0 settings page's section ids.
	'sections'     => array(
		array(
			'id'          => 'step_one_title',
			'group'       => 'store',
			'icon'        => 'users',
			'part'        => 'grid',
			'visual'      => true,
			'title'       => __( 'Who sees catalog mode', 'xt-woo-catalog-mode' ),
			'description' => __( 'Whether administrators see catalog mode too.', 'xt-woo-catalog-mode' ),
		),
		array(
			'id'          => 'step_two_title',
			'group'       => 'store',
			'icon'        => 'eye',
			'part'        => 'grid',
			'visual'      => true,
			'title'       => __( 'Catalog mode', 'xt-woo-catalog-mode' ),
			'description' => __( 'Close the shop, or hide Add to Cart.', 'xt-woo-catalog-mode' ),
		),
	),

	'fields'       => array(

		// Step 1: who catalog mode applies to.
		array(
			'id'      => 'admin_view',
			'section' => 'step_one_title',
			'label'   => __( 'Catalog mode for administrators', 'xt-woo-catalog-mode' ),
			'type'    => 'toggle',
			'codec'   => 'yes-no',
			'default' => true,
			'help'    => __( 'Off: you see the full shop while signed in as an administrator.', 'xt-woo-catalog-mode' ),
			'preview' => array( 'mode' => 'reload', 'part' => 'grid' ),
		),

		// Step 2: what catalog mode does.
		array(
			'id'      => 'disable_shop',
			'section' => 'step_two_title',
			'label'   => __( 'Close the shop', 'xt-woo-catalog-mode' ),
			'type'    => 'toggle',
			'codec'   => 'yes-no',
			'default' => false,
			'help'    => __( 'Hides the cart and checkout pages and every Add to Cart button.', 'xt-woo-catalog-mode' ),
			// The whole store: header cart links go as well as grid buttons.
			'preview' => array( 'mode' => 'reload', 'state' => 'default' ),
		),
		array(
			'id'      => 'hide_add_to_cart_settings',
			'section' => 'step_two_title',
			'label'   => __( 'Add to Cart in catalog mode', 'xt-woo-catalog-mode' ),
			'type'    => $xtwctm_type . '-group',
			'parts'   => $xtwctm_atc_parts,
			'option'  => 'xtwctm_hide_add_to_cart_settings',
			'default' => XTWCTM_Settings_Types::group_default( $xtwctm_atc_parts ),
			'help'    => __( 'Where Add to Cart is hidden. Pro: show it instead, or apply the rule only to the products in the exclusion list.', 'xt-woo-catalog-mode' ),
			'show_if' => array( array( 'disable_shop', '=', false ) ),
			'preview' => array( 'mode' => 'reload', 'part' => 'grid', 'state' => 'default' ),
		),
		array(
			'id'      => 'hide_variations',
			'section' => 'step_two_title',
			'label'   => __( 'Hide product variations', 'xt-woo-catalog-mode' ),
			'type'    => 'toggle',
			'codec'   => 'yes-no',
			'default' => false,
			'help'    => __( 'Hides the variation pickers where Add to Cart is hidden.', 'xt-woo-catalog-mode' ),
			'preview' => array( 'mode' => 'reload', 'part' => 'summary', 'state' => 'product' ),
		),
	),

	// Catalog mode itself is always on; Insights can be switched off.
	'modules'      => array(
		array(
			'id'          => 'core',
			'title'       => __( 'Catalog mode', 'xt-woo-catalog-mode' ),
			'description' => __( 'Add to Cart, prices, cart and checkout hidden or closed by your rules.', 'xt-woo-catalog-mode' ),
			'default'     => true,
			'locked'      => true,
			'group'       => 'core',
			'section'     => 'step_two_title',
		),
		array(
			'id'          => 'insights',
			'title'       => __( 'Insights', 'xt-woo-catalog-mode' ),
			'description' => __( 'Anonymous counts of product pages seen without Add to Cart, and of inquiries sent (Pro), with the products behind them.', 'xt-woo-catalog-mode' ),
			'default'     => true,
			'group'       => 'features',
			'cost'        => __( 'No extra files on your store', 'xt-woo-catalog-mode' ),
		),
	),

	'preview'      => array(
		'url'    => 'shop',
		'parts'  => array(
			array(
				'id'       => 'grid',
				'title'    => __( 'Product grid', 'xt-woo-catalog-mode' ),
				'selector' => 'ul.products, .wc-block-product-template, .wc-block-grid__products',
				'section'  => 'step_two_title',
			),
			array(
				'id'       => 'summary',
				'title'    => __( 'Product summary', 'xt-woo-catalog-mode' ),
				'selector' => '.summary, .wp-block-woocommerce-product-details, form.cart',
				'section'  => 'step_two_title',
			),
		),
		'states' => array(
			array(
				'id'    => 'default',
				'title' => __( 'Shop', 'xt-woo-catalog-mode' ),
				'url'   => 'shop',
			),
			array(
				'id'    => 'product',
				'title' => __( 'Product page', 'xt-woo-catalog-mode' ),
				'url'   => 'product',
			),
		),
	),

	'events'       => array(
		array(
			'id'     => 'catalog_view',
			'label'  => __( 'Product page seen without Add to Cart', 'xt-woo-catalog-mode' ),
			'object' => 'product',
		),
	),

	'reports'      => array(
		array(
			'id'     => 'summary',
			'title'  => __( 'Summary', 'xt-woo-catalog-mode' ),
			'type'   => 'totals',
			'events' => array( 'catalog_view' ),
		),
		array(
			'id'    => 'views',
			'title' => __( 'Product pages seen in catalog mode, per day', 'xt-woo-catalog-mode' ),
			'type'  => 'series',
			'event' => 'catalog_view',
		),
		array(
			'id'    => 'most_viewed',
			'title' => __( 'Most viewed products in catalog mode', 'xt-woo-catalog-mode' ),
			'type'  => 'top',
			'event' => 'catalog_view',
			'limit' => 20,
		),
	),

	'analytics'    => array(
		'retention_days' => 365,
		'empty_text'     => __( 'numbers appear here as shoppers browse products in catalog mode.', 'xt-woo-catalog-mode' ),
	),

	'privacy'      => array(
		'data' => array(
			array(
				'type'  => 'events',
				'erase' => 'anonymize',
			),
		),
	),

	// New installs only (sites updating from 1.0.x never see it).
	'wizard'       => array(
		'steps' => array(
			array(
				'id'     => 'catalog',
				'title'  => __( 'How should your shop work?', 'xt-woo-catalog-mode' ),
				'fields' => array( 'disable_shop', 'hide_add_to_cart_settings' ),
			),
		),
	),

	// Names only: what Pro adds ("Compare Free and Pro").
	'pro_features' => array(
		__( 'Catalog mode for guests only', 'xt-woo-catalog-mode' ),
		__( 'Rules by country, with MaxMind geolocation', 'xt-woo-catalog-mode' ),
		__( 'Reviews tab hidden from guests', 'xt-woo-catalog-mode' ),
		__( 'Shop closed during set hours or dates', 'xt-woo-catalog-mode' ),
		__( 'Add to Cart shown instead, or ruled per product', 'xt-woo-catalog-mode' ),
		__( 'Hidden prices', 'xt-woo-catalog-mode' ),
		__( 'Buttons & Labels in place of Add to Cart and prices', 'xt-woo-catalog-mode' ),
		__( 'Exclusion List', 'xt-woo-catalog-mode' ),
		__( 'Catalog mode rules per product, category and tag', 'xt-woo-catalog-mode' ),
		__( 'Inquiry form, with Contact Form 7, Gravity Forms, WPForms, Ninja Forms and Formidable', 'xt-woo-catalog-mode' ),
		__( 'reCAPTCHA on the inquiry form', 'xt-woo-catalog-mode' ),
		__( 'Most asked about products report', 'xt-woo-catalog-mode' ),
	),
);

// Pro builds add their settings from includes/pro/, which the free build does not contain.
if ( is_readable( dirname( __DIR__ ) . '/includes/pro/settings-schema.php' ) && is_callable( array( '\XTFW\Settings\Schema', 'merge_pro' ) ) ) {
	// Included first: it also completes this file's Free items (the Pro parts of a group, the summary report).
	$xtwctm_pro    = include dirname( __DIR__ ) . '/includes/pro/settings-schema.php';
	$xtwctm_schema = \XTFW\Settings\Schema::merge_pro( $xtwctm_schema, $xtwctm_pro );
}

// Groups, essentials and option descriptions of the settings app (frameworks without
// Schema::with_navigation() skip it and show each section as one list).
if ( is_callable( array( '\XTFW\Settings\Schema', 'with_navigation' ) ) ) {
	$xtwctm_nav = require __DIR__ . '/settings-schema-nav.php';
	if ( is_readable( dirname( __DIR__ ) . '/includes/pro/settings-schema-nav.php' ) ) {
		$xtwctm_nav_pro = require dirname( __DIR__ ) . '/includes/pro/settings-schema-nav.php';
		$xtwctm_nav     = array(
			'sections' => array_merge( $xtwctm_nav['sections'], $xtwctm_nav_pro['sections'] ),
			'options'  => array_merge( $xtwctm_nav['options'], $xtwctm_nav_pro['options'] ),
		);
	}
	$xtwctm_schema = \XTFW\Settings\Schema::with_navigation( $xtwctm_schema, $xtwctm_nav );
}

return $xtwctm_schema;
