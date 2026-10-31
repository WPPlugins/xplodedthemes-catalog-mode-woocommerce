<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    XTWCTM_Core
 * @subpackage XTWCTM_Core/Admin
 * @author     XplodedThemes
 */
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound -- Class names use the plugin's unique XTWCTM_Core prefix.
class XTWCTM_Core_Admin {
    /**
     * Core class reference.
     *
     * @since    1.0.0
     * @access   private
     * @var      XTWCTM_Core $core Core Class
     */
    protected $core;

    /**
     * Initialize the class and set its properties.
     *
     * @param XTWCTM_Core $core Plugin core class.
     * @since    1.0.0
     */
    public function __construct( $core ) {
        $this->core = $core;
        $prefix = $this->core->plugin_prefix() . '_';
        add_filter(
            $prefix . 'setting_tabs',
            array($this, 'add_setting_tabs'),
            1,
            1
        );
        add_filter(
            $prefix . 'admin_tabs',
            array($this, 'add_admin_tabs'),
            20,
            1
        );
        add_filter(
            $prefix . 'settings_sanitize_option_xtwctm_hide_add_to_cart_settings',
            array($this, 'merge_basic_add_to_cart_defaults'),
            10,
            3
        );
        add_action( 'admin_enqueue_scripts', array($this, 'enqueue_assets') );
    }

    /**
     * Add XT settings tabs.
     *
     * @param array $tabs Existing tabs.
     *
     * @return array
     */
    public function add_setting_tabs( $tabs ) {
        $tabs[] = array(
            'id'          => 'settings',
            'title'       => 'Settings',
            'action_link' => true,
            'settings'    => array($this, 'get_settings'),
            'order'       => 10,
        );
        return $tabs;
    }

    /**
     * Add non-settings admin tabs.
     *
     * @param array $tabs Existing tabs.
     *
     * @return array
     */
    public function add_admin_tabs( $tabs ) {
        return $tabs;
    }

    /**
     * Get XT framework settings tab fields.
     *
     * @return array
     */
    public function get_settings() {
        $this->prime_textdomain_for_early_settings();
        $config = (require XTWCTM_DIR . 'plugin-options/settings-options.php');
        $section = 'settings';
        return $this->convert_legacy_settings( $config[$section] );
    }

    /**
     * Prevent early JIT translation warnings when XT framework requests settings metadata before init.
     *
     * @return void
     */
    protected function prime_textdomain_for_early_settings() {
        global $l10n;
        if ( did_action( 'init' ) ) {
            return;
        }
        if ( empty( $l10n['xt-woo-catalog-mode'] ) && class_exists( 'NOOP_Translations' ) ) {
            $l10n['xt-woo-catalog-mode'] = new NOOP_Translations();
        }
    }

    /**
     * Convert legacy settings definitions to XT settings arrays.
     *
     * @param array $definitions Source definitions.
     *
     * @return array
     */
    protected function convert_legacy_settings( $definitions ) {
        $settings = array();
        foreach ( $definitions as $key => $field ) {
            if ( !is_array( $field ) || empty( $field ) ) {
                continue;
            }
            $converted = $this->convert_legacy_field( $key, $field );
            if ( !empty( $converted ) ) {
                $settings[] = $converted;
            }
        }
        return $settings;
    }

    /**
     * Convert one legacy field to an XT settings field.
     *
     * @param string $key   Definition key.
     * @param array  $field Source field.
     *
     * @return array|null
     */
    protected function convert_legacy_field( $key, $field ) {
        $type = $field['type'] ?? 'text';
        if ( 'title' === $type ) {
            return array(
                'title' => $field['name'] ?? $field['title'] ?? '',
                'desc'  => $field['desc'] ?? '',
                'type'  => 'title',
                'id'    => sanitize_title( $key ),
            );
        }
        if ( 'sectionend' === $type ) {
            return array(
                'type' => 'sectionend',
                'id'   => sanitize_title( $key ),
            );
        }
        if ( 'xtwctm-field' !== $type ) {
            return null;
        }
        $original_name = $field['id'] ?? $key;
        $field_id = $this->normalize_field_id( $original_name );
        $field_type = $field['xtwctm-type'] ?? 'text';
        $base = array(
            'title'              => $field['name'] ?? $field['title'] ?? '',
            'desc'               => $field['desc'] ?? '',
            'desc_tip'           => false,
            'id'                 => $field_id,
            'name'               => $original_name,
            'default'            => $field['default'] ?? $field['std'] ?? '',
            'class'              => $field['class'] ?? '',
            'css'                => $field['css'] ?? '',
            'options'            => $field['options'] ?? array(),
            'placeholder'        => $field['placeholder'] ?? '',
            'custom_attributes'  => $field['custom_attributes'] ?? array(),
            'xtwctm_original_id' => $original_name,
            'xtwctm_display_row' => ( isset( $field['xtwctm-display-row'] ) ? (bool) $field['xtwctm-display-row'] : true ),
            'conditions'         => $this->convert_deps_to_conditions( $field['deps'] ?? array() ),
        );
        switch ( $field_type ) {
            case 'onoff':
                $base['type'] = 'checkbox';
                return $base;
            case 'text':
            case 'password':
            case 'radio':
            case 'select':
                $base['type'] = $field_type;
                return $base;
            case 'textarea-editor':
                $base['type'] = 'editor';
                $base['media_buttons'] = ( isset( $field['media_buttons'] ) ? (bool) $field['media_buttons'] : true );
                $base['wpautop'] = ( isset( $field['wpautop'] ) ? (bool) $field['wpautop'] : true );
                $base['textarea_rows'] = ( isset( $field['textarea_rows'] ) ? (int) $field['textarea_rows'] : 5 );
                $base['quicktags'] = ( isset( $field['quicktags'] ) ? (bool) $field['quicktags'] : true );
                $base['teeny'] = ( isset( $field['teeny'] ) ? (bool) $field['teeny'] : false );
                return $base;
            case 'inline-fields':
                return $this->convert_inline_group_field( $base, $field );
            case 'multi-colorpicker':
                return $this->convert_multi_colorpicker_field( $base, $field );
            case 'ywctm-multiple-times':
            case 'xtwctm-multiple-times':
                $base['type'] = 'xtwctm_multiple_times';
                return $base;
            case 'ywctm-multiple-dates':
            case 'xtwctm-multiple-dates':
                $base['type'] = 'xtwctm_multiple_dates';
                return $base;
            case 'ywctm-default-form':
            case 'xtwctm-default-form':
                $base['type'] = 'xtwctm_default_form';
                $base['callback_default_form'] = $field['callback_default_form'] ?? '';
                return $base;
            default:
                $base['type'] = 'text';
                return $base;
        }
    }

    /**
     * Convert legacy inline-fields to XT group fields.
     *
     * @param array $base  Base field.
     * @param array $field Source field.
     *
     * @return array
     */
    protected function convert_inline_group_field( $base, $field ) {
        $group_fields = array();
        $defaults = array();
        foreach ( (array) ($field['fields'] ?? array()) as $sub_key => $sub_field ) {
            if ( !is_array( $sub_field ) ) {
                continue;
            }
            if ( ($sub_field['type'] ?? '') === 'hidden' ) {
                $defaults[$sub_key] = $sub_field['std'] ?? $sub_field['default'] ?? '';
                continue;
            }
            $sub_type = $sub_field['type'] ?? 'text';
            if ( 'select-buttons' === $sub_type ) {
                $sub_type = 'multi_select_countries';
            }
            $sub = array(
                'id'                => $sub_key,
                'name'              => $base['name'] . '[' . $sub_key . ']',
                'title'             => $sub_field['inline-label'] ?? '',
                'desc'              => $sub_field['desc'] ?? '',
                'type'              => $sub_type,
                'default'           => $sub_field['std'] ?? $sub_field['default'] ?? '',
                'options'           => $sub_field['options'] ?? array(),
                'class'             => $sub_field['class'] ?? '',
                'custom_attributes' => $sub_field['custom_attributes'] ?? array(),
                'placeholder'       => $sub_field['placeholder'] ?? '',
            );
            if ( !empty( $sub_field['multiple'] ) ) {
                $sub['type'] = 'multiselect';
            }
            $group_fields[] = $sub;
            $defaults[$sub_key] = $sub['default'];
        }
        $base['type'] = 'group';
        $base['fields'] = $group_fields;
        $base['default'] = $defaults;
        $base['xtwctm_hidden_defaults'] = $defaults;
        if ( 'xtwctm_hide_add_to_cart_settings' === $base['name'] ) {
            $base['xtwctm_hidden_defaults'] = array_merge( $base['xtwctm_hidden_defaults'], array(
                'action' => 'hide',
                'items'  => 'all',
            ) );
        }
        return $base;
    }

    /**
     * Convert legacy multi-colorpicker to XT group of color fields.
     *
     * @param array $base  Base field.
     * @param array $field Source field.
     *
     * @return array
     */
    protected function convert_multi_colorpicker_field( $base, $field ) {
        $group_fields = array();
        $defaults = array();
        foreach ( (array) ($field['colorpickers'] ?? array()) as $picker ) {
            $group_fields[] = array(
                'id'      => $picker['id'],
                'name'    => $base['name'] . '[' . $picker['id'] . ']',
                'title'   => $picker['name'],
                'type'    => 'color',
                'default' => $picker['default'] ?? '',
            );
            $defaults[$picker['id']] = $picker['default'] ?? '';
        }
        $base['type'] = 'group';
        $base['fields'] = $group_fields;
        $base['default'] = $defaults;
        return $base;
    }

    /**
     * Convert legacy deps arrays to XT settings conditions.
     *
     * @param array $deps Source deps definition.
     *
     * @return array
     */
    protected function convert_deps_to_conditions( $deps ) {
        if ( empty( $deps['id'] ) ) {
            return array();
        }
        return array(array(
            'id'       => $this->normalize_field_id( $deps['id'] ),
            'value'    => $deps['value'] ?? '',
            'operator' => '===',
        ));
    }

    /**
     * Normalize field ids for XT framework display ids.
     *
     * @param string $name Option name.
     *
     * @return string
     */
    protected function normalize_field_id( $name ) {
        return str_replace( 'xtwctm_', '', sanitize_key( $name ) );
    }

    /**
     * Merge hidden defaults for the basic add-to-cart group.
     *
     * @param mixed $value     Sanitized value.
     * @param array $field     Field definition.
     * @param mixed $raw_value Raw POST value.
     *
     * @return array
     */
    public function merge_basic_add_to_cart_defaults( $value, $field, $raw_value ) {
        $defaults = $field['xtwctm_hidden_defaults'] ?? array();
        $field_name = $field['name'] ?? '';
        $option_name = $field_name;
        $setting_key = '';
        if ( strstr( $field_name, '[' ) ) {
            parse_str( $field_name, $option_name_array );
            $option_name = current( array_keys( $option_name_array ) );
            $setting_key = key( $option_name_array[$option_name] );
        }
        if ( null === $raw_value ) {
            $existing = get_option( $option_name, array() );
            if ( $setting_key && is_array( $existing ) && array_key_exists( $setting_key, $existing ) ) {
                return $existing[$setting_key];
            }
            if ( $setting_key && array_key_exists( $setting_key, $defaults ) ) {
                return $defaults[$setting_key];
            }
        }
        if ( $setting_key && !is_array( $value ) ) {
            return $value;
        }
        return array_merge( $defaults, ( is_array( $value ) ? $value : array() ) );
    }

    /**
     * Register Assets for the backend
     *
     * @since    1.0.0
     */
    public function enqueue_assets() {
        wp_enqueue_media();
        wp_enqueue_script( 'jquery-ui-datepicker' );
        wp_enqueue_script( 'jquery-ui-sortable' );
        wp_enqueue_style( 'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
    }

}
