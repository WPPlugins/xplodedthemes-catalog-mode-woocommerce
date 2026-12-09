<?php
/**
 * Settings navigation of Catalog Mode (XT Framework 3, docs/framework-3-api.md §10.25): the groups of
 * each section and the essential settings shown when a group opens (the rest sit under More options).
 * Pro sections are in includes/pro/settings-schema-nav.php. Applied with Schema::with_navigation()
 * after the Pro settings are merged; ids of settings a build does not have are ignored.
 *
 * @package XTWCTM_Core
 */

defined( 'ABSPATH' ) || exit;

return array(
	'sections' => array(
		'step_one_title' => array(
			array(
				'id'        => 'shoppers',
				'label'     => __( 'Shoppers', 'xt-woo-catalog-mode' ),
				'fields'    => array( 'apply_users', 'admin_view', 'disable_review' ),
				'essential' => array( 'apply_users', 'admin_view' ),
			),
			array(
				'id'        => 'countries',
				'label'     => __( 'Countries', 'xt-woo-catalog-mode' ),
				'fields'    => array( 'enable_geolocation', 'enable_geolocation_maxmind', 'maxmind_geolocation_license_key', 'geolocation_settings' ),
				'essential' => array( 'enable_geolocation', 'geolocation_settings' ),
			),
		),
		'step_two_title' => array(
			array(
				'id'        => 'closing-the-shop',
				'label'     => __( 'Closing the shop', 'xt-woo-catalog-mode' ),
				'fields'    => array( 'disable_shop', 'disable_shop_timerange', 'disable_shop_timerange_ranges', 'disable_shop_daterange', 'disable_shop_daterange_ranges' ),
				'essential' => array( 'disable_shop', 'disable_shop_timerange', 'disable_shop_daterange' ),
			),
			array(
				'id'        => 'add-to-cart',
				'label'     => __( 'Add to Cart', 'xt-woo-catalog-mode' ),
				'fields'    => array( 'hide_add_to_cart_settings', 'hide_variations', 'custom_button_settings', 'custom_button_settings_loop' ),
				'essential' => array( 'hide_add_to_cart_settings', 'custom_button_settings', 'custom_button_settings_loop' ),
			),
			array(
				'id'        => 'prices',
				'label'     => __( 'Prices', 'xt-woo-catalog-mode' ),
				'fields'    => array( 'hide_price_settings', 'custom_price_text_settings' ),
				'essential' => array( 'hide_price_settings', 'custom_price_text_settings' ),
			),
		),
	),
	'options'  => array(),
);
