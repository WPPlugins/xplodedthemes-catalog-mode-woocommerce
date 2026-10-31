<?php

/**
 * Compatibility and admin helpers for XT Catalog Mode for WooCommerce.
 */
defined( 'ABSPATH' ) || exit;
if ( !function_exists( 'xtwctm_catalog_mode' ) ) {
    function xtwctm_catalog_mode() {
        return ( function_exists( 'xtwctm' ) ? xtwctm()->catalog_mode() : null );
    }

}
if ( !function_exists( 'xtwctm_wrapper_class' ) ) {
    function xtwctm_wrapper_class() {
        return 'xtwctm-plugin-ui';
    }

}
if ( !function_exists( 'xtwctm_add_action_links' ) ) {
    function xtwctm_add_action_links(  $links, $page = 'settings'  ) {
        if ( function_exists( 'xtwctm' ) ) {
            $url = xtwctm()->plugin_admin_url( $page );
            array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Settings', 'xt-woo-catalog-mode' ) ) );
        }
        return $links;
    }

}
if ( !function_exists( 'xtwctm_wpml_object_id' ) ) {
    function xtwctm_wpml_object_id(
        $object_id,
        $object_type,
        $return_original_if_missing = true,
        $lang = ''
    ) {
        if ( function_exists( 'icl_object_id' ) ) {
            return icl_object_id(
                $object_id,
                $object_type,
                $return_original_if_missing,
                $lang
            );
        }
        if ( has_filter( 'wpml_object_id' ) ) {
            // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's own filter.
            return apply_filters(
                'wpml_object_id',
                $object_id,
                $object_type,
                $return_original_if_missing,
                $lang
            );
            // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
        }
        if ( function_exists( 'pll_get_post' ) && 'product' === $object_type ) {
            $translated = pll_get_post( $object_id, ( $lang ?: pll_current_language() ) );
            return ( $translated ?: $object_id );
        }
        if ( function_exists( 'pll_get_term' ) && in_array( $object_type, array('product_cat', 'product_tag', 'xtwctm-button-label'), true ) ) {
            $translated = pll_get_term( $object_id, ( $lang ?: pll_current_language() ) );
            return ( $translated ?: $object_id );
        }
        return $object_id;
    }

}
if ( !function_exists( 'xtwctm_is_using_block_template_in_single_product' ) ) {
    function xtwctm_is_using_block_template_in_single_product() {
        return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && is_product();
    }

}
if ( !function_exists( 'xtwctm_is_using_block_template_in_product_catalogue' ) ) {
    function xtwctm_is_using_block_template_in_product_catalogue() {
        return function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() && (is_shop() || is_product_category() || is_product_tag());
    }

}
if ( !function_exists( 'xtwctm_register_gutenberg_blocks' ) ) {
    function xtwctm_register_gutenberg_blocks(  $blocks  ) {
        return $blocks;
    }

}
if ( !function_exists( 'xtwctm_register_elementor_widgets' ) ) {
    function xtwctm_register_elementor_widgets(  $blocks  ) {
        return $blocks;
    }

}
if ( !function_exists( 'xtwctm_extract' ) ) {
    function xtwctm_extract(  $array  ) {
        $keys = func_get_args();
        $array = array_shift( $keys );
        $values = array();
        foreach ( $keys as $key ) {
            $values[] = ( isset( $array[$key] ) ? $array[$key] : null );
        }
        return $values;
    }

}
if ( !function_exists( 'xtwctm_get_icons_list' ) ) {
    function xtwctm_get_icons_list() {
        return array(
            ''                      => esc_html__( 'Choose an icon', 'xt-woo-catalog-mode' ),
            'dashicons-email'       => esc_html__( 'Email', 'xt-woo-catalog-mode' ),
            'dashicons-phone'       => esc_html__( 'Phone', 'xt-woo-catalog-mode' ),
            'dashicons-cart'        => esc_html__( 'Cart', 'xt-woo-catalog-mode' ),
            'dashicons-arrow-right' => esc_html__( 'Arrow Right', 'xt-woo-catalog-mode' ),
            'dashicons-info'        => esc_html__( 'Info', 'xt-woo-catalog-mode' ),
            'dashicons-admin-links' => esc_html__( 'Link', 'xt-woo-catalog-mode' ),
            'dashicons-megaphone'   => esc_html__( 'Megaphone', 'xt-woo-catalog-mode' ),
        );
    }

}
if ( !function_exists( 'xtwctm_input_name' ) ) {
    function xtwctm_input_name(  $field  ) {
        return ( isset( $field['name'] ) ? $field['name'] : $field['id'] );
    }

}
if ( !function_exists( 'xtwctm_parse_time_parts' ) ) {
    function xtwctm_parse_time_parts(  $value  ) {
        $value = trim( str_replace( '.', ':', (string) $value ) );
        if ( '' === $value ) {
            return array('', '');
        }
        if ( preg_match( '/^(\\d{1,2})(?::(\\d{1,2}))?$/', $value, $matches ) ) {
            $hours = max( 0, min( 23, (int) $matches[1] ) );
            $minutes = ( isset( $matches[2] ) ? max( 0, min( 59, (int) $matches[2] ) ) : 0 );
            return array(sprintf( '%02d', $hours ), sprintf( '%02d', $minutes ));
        }
        return array('', '');
    }

}
if ( !function_exists( 'xtwctm_normalize_icon_alignment' ) ) {
    function xtwctm_normalize_icon_alignment(  $value  ) {
        $value = ( is_string( $value ) ? trim( $value ) : '' );
        if ( 'middle' === $value ) {
            return 'center';
        }
        if ( in_array( $value, array('flex-start', 'center', 'flex-end'), true ) ) {
            return $value;
        }
        return 'center';
    }

}
if ( !function_exists( 'xtwctm_normalize_multiple_times_value' ) ) {
    function xtwctm_normalize_multiple_times_value(  $value  ) {
        if ( empty( $value ) ) {
            return array();
        }
        $rows = ( is_array( $value ) ? $value : preg_split( '/\\r\\n|\\r|\\n/', trim( (string) $value ) ) );
        $normalized = array();
        foreach ( (array) $rows as $row ) {
            if ( is_string( $row ) ) {
                $parts = array_map( 'trim', explode( '|', $row ) );
                if ( empty( $parts[0] ) && empty( $parts[1] ) ) {
                    continue;
                }
                list( $start_hour, $start_minutes ) = xtwctm_parse_time_parts( $parts[0] ?? '' );
                list( $end_hour, $end_minutes ) = xtwctm_parse_time_parts( $parts[1] ?? '' );
                $days = ( !empty( $parts[2] ) ? preg_split( '/\\s*,\\s*/', $parts[2] ) : array('all') );
                $normalized[] = array(
                    'start_hour'    => $start_hour,
                    'start_minutes' => $start_minutes,
                    'end_hour'      => $end_hour,
                    'end_minutes'   => $end_minutes,
                    'days'          => ( array_values( array_filter( array_map( 'strval', (array) $days ) ) ) ?: array('all') ),
                );
                continue;
            }
            if ( !is_array( $row ) ) {
                continue;
            }
            list( $start_hour, $start_minutes ) = xtwctm_parse_time_parts( ($row['start_hour'] ?? '') . ':' . ($row['start_minutes'] ?? '') );
            list( $end_hour, $end_minutes ) = xtwctm_parse_time_parts( ($row['end_hour'] ?? '') . ':' . ($row['end_minutes'] ?? '') );
            $normalized[] = array(
                'start_hour'    => $start_hour,
                'start_minutes' => $start_minutes,
                'end_hour'      => $end_hour,
                'end_minutes'   => $end_minutes,
                'days'          => ( array_values( array_filter( array_map( 'strval', (array) ($row['days'] ?? array('all')) ) ) ) ?: array('all') ),
            );
        }
        return $normalized;
    }

}
if ( !function_exists( 'xtwctm_normalize_multiple_dates_value' ) ) {
    function xtwctm_normalize_multiple_dates_value(  $value  ) {
        if ( empty( $value ) ) {
            return array();
        }
        $rows = ( is_array( $value ) ? $value : preg_split( '/\\r\\n|\\r|\\n/', trim( (string) $value ) ) );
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
            if ( !is_array( $row ) ) {
                continue;
            }
            $normalized[] = array(
                'start_date' => ( isset( $row['start_date'] ) ? (string) $row['start_date'] : '' ),
                'end_date'   => ( isset( $row['end_date'] ) ? (string) $row['end_date'] : '' ),
            );
        }
        return $normalized;
    }

}
if ( !function_exists( 'xtwctm_normalize_field_value' ) ) {
    function xtwctm_normalize_field_value(  $field, $value  ) {
        $type = ( isset( $field['type'] ) ? xtwctm_normalize_field_type( $field['type'] ) : 'text' );
        if ( 'xtwctm-multiple-times' === $type ) {
            return xtwctm_normalize_multiple_times_value( $value );
        }
        if ( 'xtwctm-multiple-dates' === $type ) {
            return xtwctm_normalize_multiple_dates_value( $value );
        }
        return $value;
    }

}
if ( !function_exists( 'xtwctm_input_value' ) ) {
    function xtwctm_input_value(  $field, $default = ''  ) {
        if ( isset( $field['value'] ) ) {
            return xtwctm_normalize_field_value( $field, $field['value'] );
        }
        if ( !empty( $field['name'] ) ) {
            $field_name = (string) $field['name'];
            if ( false !== strpos( $field_name, '[' ) ) {
                parse_str( $field_name, $parsed_name );
                $option_name = current( array_keys( $parsed_name ) );
                $option_keys = ( isset( $parsed_name[$option_name] ) ? array_keys( (array) $parsed_name[$option_name] ) : array() );
                $stored = get_option( $option_name, null );
                if ( null !== $stored ) {
                    $value = $stored;
                    foreach ( $option_keys as $option_key ) {
                        if ( is_array( $value ) && array_key_exists( $option_key, $value ) ) {
                            $value = $value[$option_key];
                        } else {
                            $value = null;
                            break;
                        }
                    }
                    if ( null !== $value ) {
                        return xtwctm_normalize_field_value( $field, $value );
                    }
                }
            } else {
                $stored = get_option( $field_name, null );
                if ( null !== $stored ) {
                    return xtwctm_normalize_field_value( $field, $stored );
                }
            }
        }
        if ( isset( $field['default'] ) ) {
            return xtwctm_normalize_field_value( $field, $field['default'] );
        }
        if ( isset( $field['std'] ) ) {
            return xtwctm_normalize_field_value( $field, $field['std'] );
        }
        return xtwctm_normalize_field_value( $field, $default );
    }

}
if ( !function_exists( 'xtwctm_get_stored_field_value' ) ) {
    function xtwctm_get_stored_field_value(  $field  ) {
        if ( empty( $field['name'] ) ) {
            return null;
        }
        $field_name = (string) $field['name'];
        if ( false !== strpos( $field_name, '[' ) ) {
            parse_str( $field_name, $parsed_name );
            $option_name = current( array_keys( $parsed_name ) );
            $option_keys = ( isset( $parsed_name[$option_name] ) ? array_keys( (array) $parsed_name[$option_name] ) : array() );
            $stored = get_option( $option_name, null );
            if ( null === $stored ) {
                return null;
            }
            $value = $stored;
            foreach ( $option_keys as $option_key ) {
                if ( is_array( $value ) && array_key_exists( $option_key, $value ) ) {
                    $value = $value[$option_key];
                } else {
                    return null;
                }
            }
            return xtwctm_normalize_field_value( $field, $value );
        }
        $stored = get_option( $field_name, null );
        return ( null === $stored ? null : xtwctm_normalize_field_value( $field, $stored ) );
    }

}
if ( !function_exists( 'xtwctm_render_custom_attributes' ) ) {
    function xtwctm_render_custom_attributes(  $attributes  ) {
        $html = array();
        // Attributes passed as a string are parsed and escaped like array input.
        if ( is_string( $attributes ) ) {
            $attributes = shortcode_parse_atts( $attributes );
        }
        foreach ( (array) $attributes as $key => $value ) {
            if ( is_int( $key ) ) {
                // Valueless attribute, e.g. "required".
                $html[] = esc_attr( sanitize_key( $value ) );
                continue;
            }
            $html[] = sprintf( '%s="%s"', esc_attr( $key ), esc_attr( $value ) );
        }
        return implode( ' ', $html );
    }

}
if ( !function_exists( 'xtwctm_render_data_attributes' ) ) {
    function xtwctm_render_data_attributes(  $data  ) {
        $html = array();
        foreach ( (array) $data as $key => $value ) {
            $html[] = 'data-' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
        }
        return implode( ' ', $html );
    }

}
if ( !function_exists( 'xtwctm_echo_custom_attributes' ) ) {
    /**
     * Output custom attributes, escaped and separated by single spaces.
     *
     * Prints the same markup that xtwctm_render_custom_attributes() returns.
     *
     * @param array|string $attributes Attribute name => value pairs, or an attribute string.
     */
    function xtwctm_echo_custom_attributes(  $attributes  ) {
        if ( is_string( $attributes ) ) {
            $attributes = shortcode_parse_atts( $attributes );
        }
        $first = true;
        foreach ( (array) $attributes as $key => $value ) {
            if ( !$first ) {
                echo ' ';
            }
            $first = false;
            if ( is_int( $key ) ) {
                // Valueless attribute, e.g. "required".
                echo esc_attr( sanitize_key( $value ) );
                continue;
            }
            echo esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
        }
    }

}
if ( !function_exists( 'xtwctm_echo_data_attributes' ) ) {
    /**
     * Output data attributes, escaped and separated by single spaces.
     *
     * Prints the same markup that xtwctm_render_data_attributes() returns.
     *
     * @param array $data Data key => value pairs.
     */
    function xtwctm_echo_data_attributes(  $data  ) {
        $first = true;
        foreach ( (array) $data as $key => $value ) {
            if ( !$first ) {
                echo ' ';
            }
            $first = false;
            echo 'data-' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
        }
    }

}
if ( !function_exists( 'xtwctm_sanitize_deep_text_field' ) ) {
    function xtwctm_sanitize_deep_text_field(  $value  ) {
        if ( is_array( $value ) ) {
            return array_map( 'xtwctm_sanitize_deep_text_field', $value );
        }
        return sanitize_text_field( (string) $value );
    }

}
if ( !function_exists( 'xtwctm_normalize_field_type' ) ) {
    function xtwctm_normalize_field_type(  $type  ) {
        $aliases = array(
            'xtwctm_multiple_times' => 'xtwctm-multiple-times',
            'xtwctm_multiple_dates' => 'xtwctm-multiple-dates',
            'xtwctm_default_form'   => 'xtwctm-default-form',
        );
        return ( isset( $aliases[$type] ) ? $aliases[$type] : $type );
    }

}
if ( !function_exists( 'xtwctm_get_field_template_path' ) ) {
    function xtwctm_get_field_template_path(  $field  ) {
        $type = ( !empty( $field['type'] ) ? xtwctm_normalize_field_type( $field['type'] ) : 'text' );
        $path = XTWCTM_DIR . 'views/panel/types/' . $type . '.php';
        return apply_filters( 'xtwctm_get_field_template_path', $path, $field );
    }

}
if ( !function_exists( 'xtwctm_get_field' ) ) {
    function xtwctm_get_field(  $field, $echo = false  ) {
        $type = ( isset( $field['type'] ) ? xtwctm_normalize_field_type( $field['type'] ) : 'text' );
        $path = xtwctm_get_field_template_path( $field );
        // Print directly when asked to; otherwise capture and return the markup.
        if ( !$echo ) {
            ob_start();
        }
        if ( in_array( $type, array('xtwctm-multiple-times', 'xtwctm-multiple-dates', 'xtwctm-default-form'), true ) && file_exists( $path ) ) {
            include $path;
        } else {
            xtwctm_render_field_control( $field );
        }
        return ( $echo ? '' : ob_get_clean() );
    }

}
if ( !function_exists( 'xtwctm_render_field_control' ) ) {
    function xtwctm_render_field_control(  $field  ) {
        $type = ( isset( $field['type'] ) ? $field['type'] : 'text' );
        $id = ( isset( $field['id'] ) ? $field['id'] : '' );
        $name = xtwctm_input_name( $field );
        $value = xtwctm_input_value( $field );
        $class = ( isset( $field['class'] ) ? $field['class'] : '' );
        $custom_attributes = ( isset( $field['custom_attributes'] ) ? $field['custom_attributes'] : array() );
        $data_attributes = ( isset( $field['data'] ) ? $field['data'] : array() );
        switch ( $type ) {
            case 'hidden':
                printf(
                    '<input type="hidden" id="%1$s" name="%2$s" value="%3$s" class="%4$s" ',
                    esc_attr( $id ),
                    esc_attr( $name ),
                    esc_attr( ( is_array( $value ) ? '' : $value ) ),
                    esc_attr( $class )
                );
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' ';
                xtwctm_echo_data_attributes( $data_attributes );
                echo ' />';
                break;
            case 'text':
            case 'password':
            case 'number':
            case 'datepicker':
                $input_type = ( 'datepicker' === $type ? 'text' : $type );
                $input_class = trim( $class . (( 'datepicker' === $type ? ' xtwctm-plugin-fw-datepicker xtfw-datepicker' : '' )) );
                $wrapper_type = ( 'datepicker' === $type ? 'datepicker' : $type );
                echo '<div class="xtwctm-plugin-fw-field-wrapper xtwctm-plugin-fw-' . esc_attr( $wrapper_type ) . '-field-wrapper">';
                printf(
                    '<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="%5$s" ',
                    esc_attr( $input_type ),
                    esc_attr( $id ),
                    esc_attr( $name ),
                    esc_attr( ( is_array( $value ) ? '' : $value ) ),
                    esc_attr( $input_class )
                );
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' ';
                xtwctm_echo_data_attributes( $data_attributes );
                if ( isset( $field['std'] ) ) {
                    echo (( empty( $data_attributes ) ? '' : ' ' )) . 'data-std="' . esc_attr( $field['std'] ) . '"';
                }
                echo ' ';
                if ( 'datepicker' === $type ) {
                    echo 'autocomplete="off"';
                }
                echo ' />';
                echo '</div>';
                break;
            case 'textarea':
            case 'textarea-editor':
                if ( 'textarea-editor' === $type && function_exists( 'wp_editor' ) ) {
                    $editor_settings = array(
                        'textarea_name' => $name,
                        'textarea_rows' => $field['rows'] ?? $field['textarea_rows'] ?? 5,
                        'editor_class'  => $class,
                        'media_buttons' => ( isset( $field['media_buttons'] ) ? (bool) $field['media_buttons'] : true ),
                        'wpautop'       => ( isset( $field['wpautop'] ) ? (bool) $field['wpautop'] : false ),
                        'quicktags'     => true,
                        'tinymce'       => true,
                    );
                    echo '<div class="xtwctm-plugin-fw-field-wrapper xtwctm-plugin-fw-textarea-editor-field-wrapper">';
                    wp_editor( ( is_array( $value ) ? wp_json_encode( $value ) : (string) $value ), $id, $editor_settings );
                    echo '</div>';
                    break;
                }
                echo '<div class="xtwctm-plugin-fw-field-wrapper xtwctm-plugin-fw-textarea-field-wrapper">';
                printf(
                    '<textarea id="%1$s" name="%2$s" rows="%3$s" cols="%4$s" class="%5$s" ',
                    esc_attr( $id ),
                    esc_attr( $name ),
                    esc_attr( $field['rows'] ?? $field['textarea_rows'] ?? 5 ),
                    esc_attr( $field['cols'] ?? $field['columns'] ?? 50 ),
                    esc_attr( $class )
                );
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' ';
                xtwctm_echo_data_attributes( $data_attributes );
                echo '>' . esc_textarea( ( is_array( $value ) ? wp_json_encode( $value ) : $value ) ) . '</textarea>';
                echo '</div>';
                break;
            case 'onoff':
                printf(
                    '<label class="xtwctm-switch"><input type="checkbox" id="%1$s" name="%2$s" value="yes" %3$s ',
                    esc_attr( $id ),
                    esc_attr( $name ),
                    checked( $value, 'yes', false )
                );
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' /><span class="xtwctm-switch-slider"></span></label>';
                break;
            case 'select':
                $multiple = !empty( $field['multiple'] );
                $value_list = ( $multiple ? (array) $value : array((string) $value) );
                $select_class = trim( $class );
                $select_attributes = array();
                if ( $multiple ) {
                    $select_attributes[] = 'multiple';
                }
                if ( isset( $field['std'] ) ) {
                    $select_attributes['data-std'] = ( is_array( $field['std'] ) ? implode( ',', $field['std'] ) : $field['std'] );
                }
                if ( isset( $field['placeholder'] ) ) {
                    $select_attributes['data-placeholder'] = $field['placeholder'];
                }
                echo '<div class="xtwctm-plugin-fw-field-wrapper xtwctm-plugin-fw-select-field-wrapper">';
                printf(
                    '<select id="%1$s" name="%2$s%3$s" class="%4$s" data-value="%5$s" ',
                    esc_attr( $id ),
                    esc_attr( $name ),
                    ( $multiple ? '[]' : '' ),
                    esc_attr( $select_class ),
                    esc_attr( ( $multiple ? implode( ',', array_map( 'strval', $value_list ) ) : (string) $value ) )
                );
                xtwctm_echo_custom_attributes( $select_attributes );
                echo ' ';
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' ';
                xtwctm_echo_data_attributes( $data_attributes );
                echo '>';
                foreach ( (array) ($field['options'] ?? array()) as $option_value => $label ) {
                    printf(
                        '<option value="%1$s" %2$s>%3$s</option>',
                        esc_attr( $option_value ),
                        selected( in_array( (string) $option_value, array_map( 'strval', $value_list ), true ), true, false ),
                        esc_html( $label )
                    );
                }
                echo '</select>';
                echo '</div>';
                break;
            case 'ajax-products':
                $field_data = wp_parse_args( (array) ($field['data'] ?? array()), array(
                    'placeholder' => esc_html__( 'Search for a product…', 'xt-woo-catalog-mode' ),
                    'action'      => 'woocommerce_json_search_products',
                ) );
                $selected_data = array();
                $values = ( is_array( $value ) ? $value : (( !empty( $value ) ? explode( ',', (string) $value ) : array() )) );
                foreach ( $values as $product_id ) {
                    $product_id = absint( $product_id );
                    if ( !$product_id ) {
                        continue;
                    }
                    $product = wc_get_product( $product_id );
                    if ( $product ) {
                        $selected_data[$product_id] = wp_kses_post( $product->get_formatted_name() );
                    }
                }
                xtfw_wp_select2( array(
                    'id'               => $id,
                    'name'             => $name,
                    'class'            => trim( 'wc-product-search ' . $class ),
                    'data-multiple'    => !empty( $field['multiple'] ),
                    'data-placeholder' => $field_data['placeholder'],
                    'data-allow_clear' => $field_data['allow_clear'] ?? false,
                    'data-action'      => $field_data['action'],
                    'value'            => implode( ',', array_keys( $selected_data ) ),
                    'data-selected'    => $selected_data,
                    'style'            => $field['style'] ?? 'width:400px',
                ) );
                break;
            case 'ajax-terms':
                $field_data = wp_parse_args( (array) ($field['data'] ?? array()), array(
                    'placeholder' => esc_html__( 'Search terms…', 'xt-woo-catalog-mode' ),
                    'action'      => 'xtfw_json_search_terms',
                    'allow_clear' => false,
                    'taxonomy'    => 'category',
                    'term_field'  => 'id',
                ) );
                $term_field = $field_data['term_field'];
                $selected_data = array();
                $values = ( is_array( $value ) ? $value : (( !empty( $value ) ? explode( ',', (string) $value ) : array() )) );
                foreach ( $values as $term_value ) {
                    $term_lookup = ( 'id' === $term_field ? absint( $term_value ) : $term_value );
                    $term = get_term_by( $term_field, $term_lookup, $field_data['taxonomy'] );
                    if ( $term && !is_wp_error( $term ) ) {
                        $selected_data[$term_value] = wp_kses_post( html_entity_decode( $term->name, ENT_QUOTES, get_bloginfo( 'charset' ) ) );
                    }
                }
                xtfw_wp_select2( array(
                    'id'                => $id,
                    'name'              => $name,
                    'class'             => trim( 'xtfw-term-search ' . $class ),
                    'data-multiple'     => !empty( $field['multiple'] ),
                    'data-placeholder'  => $field_data['placeholder'],
                    'data-allow_clear'  => $field_data['allow_clear'],
                    'data-action'       => $field_data['action'],
                    'custom-attributes' => array(
                        'data-taxonomy'   => $field_data['taxonomy'],
                        'data-term-field' => $term_field,
                    ),
                    'value'             => ( is_array( $value ) ? implode( ',', $value ) : $value ),
                    'data-selected'     => $selected_data,
                    'style'             => $field['style'] ?? 'width:400px',
                ) );
                break;
            case 'radio':
                foreach ( (array) ($field['options'] ?? array()) as $option_value => $label ) {
                    printf(
                        '<label class="xtwctm-radio"><input type="radio" name="%1$s" value="%2$s" %3$s /> %4$s</label><br />',
                        esc_attr( $name ),
                        esc_attr( $option_value ),
                        checked( (string) $value, (string) $option_value, false ),
                        esc_html( $label )
                    );
                }
                break;
            case 'html':
                echo wp_kses_post( $field['html'] ?? '' );
                break;
            case 'inline-fields':
                $group_value = ( is_array( $value ) ? $value : array() );
                echo '<div id="' . esc_attr( $id ) . '" class="' . esc_attr( trim( $class . ' xtwctm-inline-fields' ) ) . '" ';
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' ';
                xtwctm_echo_data_attributes( $data_attributes );
                echo '>';
                foreach ( (array) ($field['fields'] ?? array()) as $sub_key => $sub_field ) {
                    $sub_field['id'] = $field['id'] . '_' . $sub_key;
                    $sub_field['name'] = $name . '[' . $sub_key . ']';
                    $sub_field['value'] = $group_value[$sub_key] ?? $sub_field['std'] ?? $sub_field['default'] ?? '';
                    if ( !isset( $sub_field['class'] ) ) {
                        $sub_field['class'] = '';
                    }
                    if ( in_array( $sub_field['type'], array('select', 'select-buttons'), true ) ) {
                        $sub_field['class'] = trim( $sub_field['class'] . ' wc-enhanced-select' );
                    }
                    if ( !empty( $sub_field['inline-label'] ) ) {
                        echo '<div class="option-element"><span>' . esc_html( $sub_field['inline-label'] ) . '</span></div>';
                    }
                    echo '<div class="option-element ' . esc_attr( $sub_field['type'] ) . ' ' . esc_attr( $sub_field['class'] ) . '">';
                    xtwctm_render_field_control( $sub_field );
                    echo '</div>';
                }
                echo '</div>';
                break;
            case 'multi-colorpicker':
                echo '<div id="' . esc_attr( $id ) . '" class="xtwctm-multi-colorpicker">';
                foreach ( (array) ($field['colorpickers'] ?? array()) as $picker ) {
                    $picker_id = $picker['id'];
                    $picker_value = ( is_array( $value ) ? $value[$picker_id] ?? $picker['default'] ?? '' : $picker['default'] ?? '' );
                    $input_id = $id . '_' . $picker_id;
                    printf(
                        '<div class="xtwctm-multi-colorpicker__item"><span class="xtwctm-multi-colorpicker__label">%2$s</span><input type="text" id="%1$s" name="%3$s[%4$s]" value="%5$s" class="xtwctm-colorpicker" data-type="full" data-default-color="%6$s" data-alpha-enabled="true" data-alpha-color-type="rgba" data-alpha-reset="true" /></div>',
                        esc_attr( $input_id ),
                        esc_html( $picker['name'] ),
                        esc_attr( $name ),
                        esc_attr( $picker_id ),
                        esc_attr( $picker_value ),
                        esc_attr( $picker['default'] ?? '' )
                    );
                }
                echo '</div>';
                break;
            case 'dimensions':
                $value = ( is_array( $value ) ? $value : $field['default'] ?? array() );
                $dimensions = $value['dimensions'] ?? array();
                $labels = $field['dimensions'] ?? array(
                    'top'    => esc_html__( 'Top', 'xt-woo-catalog-mode' ),
                    'right'  => esc_html__( 'Right', 'xt-woo-catalog-mode' ),
                    'bottom' => esc_html__( 'Bottom', 'xt-woo-catalog-mode' ),
                    'left'   => esc_html__( 'Left', 'xt-woo-catalog-mode' ),
                );
                echo '<div id="' . esc_attr( $id ) . '" class="xtwctm-dimensions" data-dimension-group="' . esc_attr( $id ) . '">';
                echo '<div class="xtwctm-dimensions__labels">';
                foreach ( $labels as $dim_key => $label ) {
                    echo '<span class="xtwctm-dimensions__label xtwctm-dimensions__label--' . esc_attr( sanitize_html_class( str_replace( '_', '-', $dim_key ) ) ) . '">' . esc_html( strtoupper( $label ) ) . '</span>';
                }
                echo '</div>';
                echo '<div class="xtwctm-dimensions__control-row">';
                foreach ( $labels as $dim_key => $label ) {
                    $input_id = $id . '-dimension-' . $dim_key;
                    printf(
                        '<label class="xtwctm-dimensions__field xtwctm-dimensions__field--%8$s" for="%1$s"><span class="screen-reader-text">%2$s</span><input type="number" id="%1$s" name="%3$s[dimensions][%4$s]" value="%5$s" min="%6$s" max="%7$s" data-dimension-side="%4$s" /></label>',
                        esc_attr( $input_id ),
                        esc_html( $label ),
                        esc_attr( $name ),
                        esc_attr( $dim_key ),
                        esc_attr( $dimensions[$dim_key] ?? '' ),
                        esc_attr( $field['min'] ?? 0 ),
                        esc_attr( $field['max'] ?? 999 ),
                        esc_attr( sanitize_html_class( str_replace( '_', '-', $dim_key ) ) )
                    );
                }
                echo '<div class="xtwctm-dimensions__control xtwctm-dimensions__control--linked">';
                printf(
                    '<button type="button" class="xtwctm-dimensions__link-toggle" data-target="%1$s" aria-pressed="%2$s" title="%3$s"><span class="dashicons dashicons-admin-links" aria-hidden="true"></span><span class="dashicons dashicons-editor-unlink" aria-hidden="true"></span><span class="screen-reader-text">%3$s</span></button>',
                    esc_attr( $id . '-linked' ),
                    ( 'yes' === ($value['linked'] ?? 'no') ? 'true' : 'false' ),
                    esc_attr__( 'Toggle linked values', 'xt-woo-catalog-mode' )
                );
                printf(
                    '<input type="checkbox" class="xtwctm-dimensions__linked-input" id="%1$s" name="%2$s[linked]" value="yes" %3$s />',
                    esc_attr( $id . '-linked' ),
                    esc_attr( $name ),
                    checked( $value['linked'] ?? 'no', 'yes', false )
                );
                echo '</div>';
                printf(
                    '<input type="hidden" class="xtwctm-dimensions__unit-input" id="%1$s" name="%2$s[unit]" value="%3$s" />',
                    esc_attr( $id . '-unit' ),
                    esc_attr( $name ),
                    esc_attr( $value['unit'] ?? 'px' )
                );
                echo '<span class="xtwctm-dimensions__suffix">' . esc_html( strtoupper( $value['unit'] ?? 'px' ) ) . '</span>';
                echo '</div>';
                echo '</div>';
                break;
            case 'icons':
                echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="' . esc_attr( $class ) . '">';
                foreach ( xtwctm_get_icons_list() as $icon_value => $label ) {
                    printf(
                        '<option value="%1$s" %2$s>%3$s</option>',
                        esc_attr( $icon_value ),
                        selected( $value, $icon_value, false ),
                        esc_html( $label )
                    );
                }
                echo '</select>';
                break;
            case 'upload':
                printf(
                    '<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text %4$s" ',
                    esc_attr( $id ),
                    esc_attr( $name ),
                    esc_attr( $value ),
                    esc_attr( $class )
                );
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' />';
                printf( '<button type="button" class="button xtwctm-upload-trigger" data-target="%s">%s</button>', esc_attr( $id ), esc_html__( 'Upload', 'xt-woo-catalog-mode' ) );
                break;
            case 'action-button':
                printf(
                    '<a href="%1$s" class="button %2$s">%3$s</a>',
                    esc_url( $field['url'] ?? '#' ),
                    esc_attr( $field['class'] ?? '' ),
                    esc_html( $field['title'] ?? esc_html__( 'Action', 'xt-woo-catalog-mode' ) )
                );
                break;
            case 'action-sort':
                echo '<span class="xtwctm-action-sort dashicons dashicons-move"></span>';
                break;
            default:
                printf(
                    '<input type="text" id="%1$s" name="%2$s" value="%3$s" class="%4$s" ',
                    esc_attr( $id ),
                    esc_attr( $name ),
                    esc_attr( ( is_array( $value ) ? '' : $value ) ),
                    esc_attr( $class )
                );
                xtwctm_echo_custom_attributes( $custom_attributes );
                echo ' />';
        }
    }

}
if ( !function_exists( 'xtwctm_get_action_buttons' ) ) {
    function xtwctm_get_action_buttons(  $actions, $echo = false  ) {
        // Print directly when asked to; otherwise capture and return the markup.
        if ( !$echo ) {
            ob_start();
        }
        echo '<div class="xtwctm-action-buttons">';
        foreach ( $actions as $action ) {
            $type = $action['type'] ?? 'action-button';
            $class = $action['class'] ?? '';
            $icon = $action['icon'] ?? '';
            $title = $action['title'] ?? '';
            $is_icon_only = !empty( $action['icon_only'] ) || false !== strpos( $class, 'action__' );
            if ( 'action-sort' === $type ) {
                echo '<span class="xtwctm-action-button xtwctm-action-sort ' . esc_attr( $class ) . '"';
                if ( $title ) {
                    echo ' title="' . esc_attr( $title ) . '" aria-label="' . esc_attr( $title ) . '"';
                }
                echo '>';
                echo '<span class="dashicons dashicons-move" aria-hidden="true"></span>';
                if ( $title ) {
                    echo '<span class="screen-reader-text">' . esc_html( $title ) . '</span>';
                }
                echo '</span>';
            } else {
                echo '<a class="xtwctm-action-button ' . esc_attr( $class ) . '" href="' . esc_url( $action['url'] ?? '#' ) . '"';
                if ( $title ) {
                    echo ' title="' . esc_attr( $title ) . '" aria-label="' . esc_attr( $title ) . '"';
                }
                echo '>';
                if ( $icon ) {
                    echo '<span class="dashicons dashicons-' . esc_attr( $icon ) . '" aria-hidden="true"></span>';
                }
                if ( !$is_icon_only && $title ) {
                    echo '<span class="xtwctm-action-button__label">' . esc_html( $title ) . '</span>';
                } elseif ( $title ) {
                    echo '<span class="screen-reader-text">' . esc_html( $title ) . '</span>';
                }
                echo '</a>';
            }
        }
        echo '</div>';
        return ( $echo ? '' : ob_get_clean() );
    }

}
if ( !function_exists( 'xtwctm_get_component' ) ) {
    function xtwctm_get_component(  $component, $echo = false  ) {
        // Print directly when asked to; otherwise capture and return the markup.
        if ( !$echo ) {
            ob_start();
        }
        if ( ($component['type'] ?? '') === 'list-table-blank-state' ) {
            echo '<div class="xtwctm-blank-state">';
            if ( !empty( $component['icon_url'] ) ) {
                echo '<img class="xtwctm-blank-state__icon" src="' . esc_url( $component['icon_url'] ) . '" alt="" />';
            }
            if ( !empty( $component['title'] ) ) {
                echo '<h2>' . esc_html( $component['title'] ) . '</h2>';
            }
            if ( !empty( $component['description'] ) ) {
                echo wp_kses_post( wpautop( $component['description'] ) );
            }
            if ( !empty( $component['message'] ) ) {
                echo '<div class="xtwctm-blank-state__message">' . wp_kses_post( $component['message'] ) . '</div>';
            }
            if ( !empty( $component['cta']['title'] ) ) {
                echo '<p><a class="button button-primary ' . esc_attr( $component['cta']['class'] ?? '' ) . '" href="' . esc_url( $component['cta']['url'] ?? '#' ) . '">' . esc_html( $component['cta']['title'] ) . '</a></p>';
            }
            echo '</div>';
        }
        return ( $echo ? '' : ob_get_clean() );
    }

}
if ( !function_exists( 'xtwctm_sanitize_field_value' ) ) {
    function xtwctm_sanitize_field_value(  $field, $raw_value  ) {
        $type = $field['type'] ?? 'text';
        switch ( $type ) {
            case 'onoff':
                return ( isset( $raw_value ) && 'yes' === $raw_value ? 'yes' : 'no' );
            case 'textarea':
            case 'textarea-editor':
                return wp_kses_post( (string) $raw_value );
            case 'multi-colorpicker':
                return array_map( 'sanitize_text_field', (array) $raw_value );
            case 'inline-fields':
                $value = array();
                foreach ( (array) ($field['fields'] ?? array()) as $sub_key => $sub_field ) {
                    $value[$sub_key] = xtwctm_sanitize_field_value( $sub_field, $raw_value[$sub_key] ?? null );
                }
                return $value;
            case 'dimensions':
                return array(
                    'dimensions' => array_map( 'sanitize_text_field', (array) ($raw_value['dimensions'] ?? array()) ),
                    'unit'       => sanitize_text_field( $raw_value['unit'] ?? 'px' ),
                    'linked'     => ( isset( $raw_value['linked'] ) ? 'yes' : 'no' ),
                );
            case 'select':
                return ( !empty( $field['multiple'] ) ? array_map( 'sanitize_text_field', (array) $raw_value ) : sanitize_text_field( (string) $raw_value ) );
            case 'xtwctm-multiple-times':
            case 'xtwctm-multiple-dates':
                return array_values( array_map( 'xtwctm_sanitize_deep_text_field', (array) $raw_value ) );
            default:
                return ( is_array( $raw_value ) ? array_map( 'xtwctm_sanitize_deep_text_field', $raw_value ) : sanitize_text_field( (string) $raw_value ) );
        }
    }

}
if ( !function_exists( 'xtwctm_register_legacy_field_handles' ) ) {
    function xtwctm_register_legacy_field_handles() {
        wp_register_style(
            'xtwctm-fields',
            false,
            array(),
            XTWCTM_VERSION
        );
        wp_register_script(
            'xtwctm-fields',
            false,
            array('jquery', 'jquery-ui-datepicker', 'jquery-ui-sortable'),
            XTWCTM_VERSION,
            true
        );
    }

}
add_action( 'admin_enqueue_scripts', 'xtwctm_register_legacy_field_handles', 1 );