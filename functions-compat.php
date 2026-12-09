<?php
/**
 * Compatibility and admin helpers for XT Catalog Mode for WooCommerce.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'xtwctm_catalog_mode' ) ) {
    function xtwctm_catalog_mode() {
        return function_exists( 'xtwctm' ) ? xtwctm()->catalog_mode() : null;
    }
}

if ( ! function_exists( 'xtwctm_add_action_links' ) ) {
    function xtwctm_add_action_links( $links, $page = 'settings' ) {
        if ( function_exists( 'xtwctm' ) ) {
            $url = xtwctm()->plugin_admin_url( $page );
            array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Settings', 'xt-woo-catalog-mode' ) ) );
        }

        return $links;
    }
}

if ( ! function_exists( 'xtwctm_wpml_object_id' ) ) {
    function xtwctm_wpml_object_id( $object_id, $object_type, $return_original_if_missing = true, $lang = '' ) {
        if ( function_exists( 'icl_object_id' ) ) {
            return icl_object_id( $object_id, $object_type, $return_original_if_missing, $lang );
        }

        if ( has_filter( 'wpml_object_id' ) ) {
            // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's own filter.
            return apply_filters( 'wpml_object_id', $object_id, $object_type, $return_original_if_missing, $lang );
            // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
        }

        if ( function_exists( 'pll_get_post' ) && 'product' === $object_type ) {
            $translated = pll_get_post( $object_id, $lang ?: pll_current_language() );
            return $translated ?: $object_id;
        }

        if ( function_exists( 'pll_get_term' ) && in_array( $object_type, array( 'product_cat', 'product_tag', 'xtwctm-button-label' ), true ) ) {
            $translated = pll_get_term( $object_id, $lang ?: pll_current_language() );
            return $translated ?: $object_id;
        }

        return $object_id;
    }
}

if ( ! function_exists( 'xtwctm_is_using_block_template_in_single_product' ) ) {
    function xtwctm_is_using_block_template_in_single_product() {
        return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && is_product();
    }
}

if ( ! function_exists( 'xtwctm_is_using_block_template_in_product_catalogue' ) ) {
    function xtwctm_is_using_block_template_in_product_catalogue() {
        return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && ( is_shop() || is_product_category() || is_product_tag() );
    }
}

if ( ! function_exists( 'xtwctm_register_gutenberg_blocks' ) ) {
    function xtwctm_register_gutenberg_blocks( $blocks ) {
        return $blocks;
    }
}

if ( ! function_exists( 'xtwctm_register_elementor_widgets' ) ) {
    function xtwctm_register_elementor_widgets( $blocks ) {
        return $blocks;
    }
}

if ( ! function_exists( 'xtwctm_get_icons_list' ) ) {
    function xtwctm_get_icons_list() {
        return array(
            ''                       => esc_html__( 'Choose an icon', 'xt-woo-catalog-mode' ),
            'dashicons-email'        => esc_html__( 'Email', 'xt-woo-catalog-mode' ),
            'dashicons-phone'        => esc_html__( 'Phone', 'xt-woo-catalog-mode' ),
            'dashicons-cart'         => esc_html__( 'Cart', 'xt-woo-catalog-mode' ),
            'dashicons-arrow-right'  => esc_html__( 'Arrow Right', 'xt-woo-catalog-mode' ),
            'dashicons-info'         => esc_html__( 'Info', 'xt-woo-catalog-mode' ),
            'dashicons-admin-links'  => esc_html__( 'Link', 'xt-woo-catalog-mode' ),
            'dashicons-megaphone'    => esc_html__( 'Megaphone', 'xt-woo-catalog-mode' ),
        );
    }
}

if ( ! function_exists( 'xtwctm_parse_time_parts' ) ) {
    function xtwctm_parse_time_parts( $value ) {
        $value = trim( str_replace( '.', ':', (string) $value ) );

        if ( '' === $value ) {
            return array( '', '' );
        }

        if ( preg_match( '/^(\d{1,2})(?::(\d{1,2}))?$/', $value, $matches ) ) {
            $hours   = max( 0, min( 23, (int) $matches[1] ) );
            $minutes = isset( $matches[2] ) ? max( 0, min( 59, (int) $matches[2] ) ) : 0;

            return array(
                sprintf( '%02d', $hours ),
                sprintf( '%02d', $minutes ),
            );
        }

        return array( '', '' );
    }
}

if ( ! function_exists( 'xtwctm_normalize_icon_alignment' ) ) {
    function xtwctm_normalize_icon_alignment( $value ) {
        $value = is_string( $value ) ? trim( $value ) : '';

        if ( 'middle' === $value ) {
            return 'center';
        }

        if ( in_array( $value, array( 'flex-start', 'center', 'flex-end' ), true ) ) {
            return $value;
        }

        return 'center';
    }
}

if ( ! function_exists( 'xtwctm_normalize_multiple_times_value' ) ) {
    function xtwctm_normalize_multiple_times_value( $value ) {
        if ( empty( $value ) ) {
            return array();
        }

        $rows       = is_array( $value ) ? $value : preg_split( '/\r\n|\r|\n/', trim( (string) $value ) );
        $normalized = array();

        foreach ( (array) $rows as $row ) {
            if ( is_string( $row ) ) {
                $parts = array_map( 'trim', explode( '|', $row ) );

                if ( empty( $parts[0] ) && empty( $parts[1] ) ) {
                    continue;
                }

                list( $start_hour, $start_minutes ) = xtwctm_parse_time_parts( $parts[0] ?? '' );
                list( $end_hour, $end_minutes )     = xtwctm_parse_time_parts( $parts[1] ?? '' );
                $days = ! empty( $parts[2] ) ? preg_split( '/\s*,\s*/', $parts[2] ) : array( 'all' );

                $normalized[] = array(
                    'start_hour'    => $start_hour,
                    'start_minutes' => $start_minutes,
                    'end_hour'      => $end_hour,
                    'end_minutes'   => $end_minutes,
                    'days'          => array_values( array_filter( array_map( 'strval', (array) $days ) ) ) ?: array( 'all' ),
                );

                continue;
            }

            if ( ! is_array( $row ) ) {
                continue;
            }

            list( $start_hour, $start_minutes ) = xtwctm_parse_time_parts(
                ( $row['start_hour'] ?? '' ) . ':' . ( $row['start_minutes'] ?? '' )
            );
            list( $end_hour, $end_minutes ) = xtwctm_parse_time_parts(
                ( $row['end_hour'] ?? '' ) . ':' . ( $row['end_minutes'] ?? '' )
            );

            $normalized[] = array(
                'start_hour'    => $start_hour,
                'start_minutes' => $start_minutes,
                'end_hour'      => $end_hour,
                'end_minutes'   => $end_minutes,
                'days'          => array_values( array_filter( array_map( 'strval', (array) ( $row['days'] ?? array( 'all' ) ) ) ) ) ?: array( 'all' ),
            );
        }

        return $normalized;
    }
}

if ( ! function_exists( 'xtwctm_normalize_multiple_dates_value' ) ) {
    function xtwctm_normalize_multiple_dates_value( $value ) {
        if ( empty( $value ) ) {
            return array();
        }

        $rows       = is_array( $value ) ? $value : preg_split( '/\r\n|\r|\n/', trim( (string) $value ) );
        $normalized = array();

        foreach ( (array) $rows as $row ) {
            if ( is_string( $row ) ) {
                $parts = array_map( 'trim', explode( '|', $row ) );

                if ( empty( $parts[0] ) && empty( $parts[1] ) ) {
                    continue;
                }

                $normalized[] = array(
                    'start_date' => $parts[0] ?? '',
                    'end_date'   => $parts[1] ?? '',
                );

                continue;
            }

            if ( ! is_array( $row ) ) {
                continue;
            }

            $normalized[] = array(
                'start_date' => isset( $row['start_date'] ) ? (string) $row['start_date'] : '',
                'end_date'   => isset( $row['end_date'] ) ? (string) $row['end_date'] : '',
            );
        }

        return $normalized;
    }
}

if ( ! function_exists( 'xtwctm_sanitize_deep_text_field' ) ) {
    function xtwctm_sanitize_deep_text_field( $value ) {
        if ( is_array( $value ) ) {
            return array_map( 'xtwctm_sanitize_deep_text_field', $value );
        }

        return sanitize_text_field( (string) $value );
    }
}

