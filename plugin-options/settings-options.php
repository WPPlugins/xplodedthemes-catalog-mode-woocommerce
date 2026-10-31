<?php
/**
 * Base settings options tab
 *
 * @package XTWCTM_Core
 * @copyright 2015-2025 Your Inspiration Solutions S.L.U.
 * @copyright 2026 XplodedThemes
 * @license GPL-3.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

return array(
	'settings' => array(
		'step_one_title'          => array(
			'name' => esc_html__( 'Settings', 'xt-woo-catalog-mode' ),
			'type' => 'title',
		),
		'catalog_mode_admin_view' => array(
			'name'      => esc_html__( 'Catalog mode for administrators', 'xt-woo-catalog-mode' ),
			'type'      => 'xtwctm-field',
			'xtwctm-type' => 'onoff',
			'desc'      => esc_html__( 'If enabled, the Catalog Mode rules will also work for admin users.', 'xt-woo-catalog-mode' ),
			'id'        => 'xtwctm_admin_view',
			'default'   => 'yes',
		),
		'disable_shop'            => array(
			'name'      => esc_html__( 'Disable shop', 'xt-woo-catalog-mode' ),
			'type'      => 'xtwctm-field',
			'xtwctm-type' => 'onoff',
			'desc'      => esc_html__( 'Use this option to hide the "Cart" page, "Checkout" page and all the "Add to Cart" buttons in the shop.', 'xt-woo-catalog-mode' ),
			'id'        => 'xtwctm_disable_shop',
			'default'   => 'no',
		),
		'hide_add_to_cart'        => array(
			'type'      => 'xtwctm-field',
			'xtwctm-type' => 'inline-fields',
			'name'      => esc_html__( 'Hide "Add to Cart" in:', 'xt-woo-catalog-mode' ),
			'desc'      => esc_html__( 'Choose where to hide "Add to Cart".', 'xt-woo-catalog-mode' ),
			'id'        => 'xtwctm_hide_add_to_cart_settings',
			'fields'    => array(
				'action' => array(
					'std'  => 'hide',
					'type' => 'hidden',
				),
				'where'  => array(
					'options' => array(
						'all'     => esc_html__( 'All pages', 'xt-woo-catalog-mode' ),
						'shop'    => esc_html__( 'Shop page', 'xt-woo-catalog-mode' ),
						'product' => esc_html__( 'Product page', 'xt-woo-catalog-mode' ),
					),
					'std'     => 'all',
					'type'    => 'select',
				),
				'items'  => array(
					'std'  => 'all',
					'type' => 'hidden',
				),
			),
			'deps'      => array(
				'id'    => 'xtwctm_disable_shop',
				'value' => 'no',
				'type'  => 'hide-disable',
			),
			'class'     => 'xtwctm-inline-selects',
		),
		'hide_variations'         => array(
			'name'      => esc_html__( 'Hide product variations', 'xt-woo-catalog-mode' ),
			'type'      => 'xtwctm-field',
			'xtwctm-type' => 'onoff',
			'desc'      => esc_html__( 'Use this option to hide product variations where "Add to cart" is hidden.', 'xt-woo-catalog-mode' ),
			'id'        => 'xtwctm_hide_variations',
			'default'   => 'no',
		),
		'step_one_end'            => array(
			'type' => 'sectionend',
		),
	),
);
