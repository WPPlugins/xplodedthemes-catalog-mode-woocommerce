<?php
/**
 * Helpers the settings schema calls (XT Framework 3). Loaded before the schema.
 *
 * @package XTWCTM_Core
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/settings-schema-types.php';

// The 2.x value shapes the settings app edits (groups); harmless with an older framework copy.
add_filter( 'xtfw_field_types', array( 'XTWCTM_Settings_Types', 'register' ) );

// Pro builds add their helpers from includes/pro/, which the free build does not contain.
if ( is_readable( dirname( __DIR__ ) . '/includes/pro/functions.php' ) ) {
	require_once dirname( __DIR__ ) . '/includes/pro/functions.php';
}
