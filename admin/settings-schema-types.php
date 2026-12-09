<?php
/**
 * 2.x Settings API value shapes the XT Framework 3 settings app edits for Catalog Mode.
 *
 * Storage-compatible (framework-3.md 10.2): each type stores exactly what the 2.x settings page stores,
 * in the same option. The app draws them with admin/assets/js/settings-app.js.
 *
 * - `xtwctm-checklist`: a 2.x multiselect, the list of chosen values (array of strings).
 * - `xtwctm-group`: a 2.x group, one option holding an array of sub-values; checkboxes store 'yes' / 'no'
 *   and numbers are stored as text, as the 2.x page saves them. Keys the app does not know are kept.
 * - `xtwctm-pair`: two values in one text option, such as a conversion ratio `2:1` or `Point:Points`.
 * - `xtwctm-rows`: a list of rows, each an array of parts (time or date ranges).
 * - `xtwctm-batch` and `xtwctm-action`: buttons that run a 2.x batch job or admin action (no value).
 *
 * @package XTWCTM_Core
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'XTWCTM_Settings_Types' ) ) {

	/**
	 * Field types (registered with the framework's `xtfw_field_types` filter).
	 */
	class XTWCTM_Settings_Types {

		const PREFIX = 'xtwctm';

		/**
		 * Register the types.
		 *
		 * @param array $types Types.
		 * @return array
		 */
		public static function register( $types ) {

			$types[ self::PREFIX . '-checklist' ] = array(
				'schema'   => array( __CLASS__, 'schema_checklist' ),
				'sanitize' => array( __CLASS__, 'sanitize_checklist' ),
				'default'  => array(),
				'writable' => true,
			);

			$types[ self::PREFIX . '-group' ] = array(
				'schema'   => array( 'type' => 'object' ),
				'sanitize' => array( __CLASS__, 'sanitize_group' ),
				'default'  => array(),
				'writable' => true,
			);

			$types[ self::PREFIX . '-pair' ] = array(
				'schema'   => array( 'type' => 'string' ),
				'sanitize' => array( __CLASS__, 'sanitize_pair' ),
				'validate' => array( __CLASS__, 'validate_pair' ),
				'default'  => '',
				'writable' => true,
			);

			$types[ self::PREFIX . '-rows' ] = array(
				'schema'   => array( 'type' => 'array' ),
				'sanitize' => array( __CLASS__, 'sanitize_rows' ),
				'default'  => array(),
				'writable' => true,
			);

			foreach ( array( 'batch', 'action' ) as $button ) {
				$types[ self::PREFIX . '-' . $button ] = array(
					'schema'   => array(),
					'sanitize' => null,
					'default'  => null,
					'writable' => false,
				);
			}

			return $types;
		}

		/**
		 * Rows: each row's parts in their 2.x stored shape.
		 *
		 * @param mixed $value Value.
		 * @param array $field Field.
		 * @return array
		 */
		public static function sanitize_rows( $value, $field = array() ) {

			$out = array();

			foreach ( is_array( $value ) ? array_values( $value ) : array() as $row ) {
				if ( is_array( $row ) ) {
					$out[] = self::sanitize_group( $row, array( 'parts' => isset( $field['parts'] ) ? $field['parts'] : array() ) );
				}
			}

			return $out;
		}

		/**
		 * A sub-value definition (group part or pair part), with its options normalized for the app.
		 *
		 * @param string $id    Key inside the stored value.
		 * @param string $label Label.
		 * @param string $type  toggle, range, number, select, choice-cards, color, text or checklist.
		 * @param array  $args  default (2.x stored shape), options, min, max, step, unit, codec ('one-zero'), show_if.
		 * @return array
		 */
		public static function part( $id, $label, $type, array $args = array() ) {

			$part = array_merge(
				array(
					'id'      => (string) $id,
					'label'   => (string) $label,
					'type'    => (string) $type,
					'default' => '',
				),
				$args
			);

			// The 2.x page saves numbers as text: a default in the same shape compares equal to what is saved.
			if ( in_array( $part['type'], array( 'range', 'number' ), true ) && ( is_int( $part['default'] ) || is_float( $part['default'] ) ) ) {
				$part['default'] = (string) $part['default'];
			}

			if ( isset( $part['options'] ) && class_exists( '\XTFW\Settings\Schema' ) ) {
				$part['options'] = \XTFW\Settings\Schema::normalize_options( $part['options'] );
			}

			return $part;
		}

		/**
		 * Default of a group: each part's 2.x default.
		 *
		 * @param array $parts Parts.
		 * @return array
		 */
		public static function group_default( array $parts ) {

			$out = array();

			foreach ( $parts as $part ) {
				$out[ $part['id'] ] = $part['default'];
			}

			return $out;
		}

		/**
		 * Values of a field's (or part's) options.
		 *
		 * @param array $field Field or part.
		 * @return string[]
		 */
		protected static function option_values( array $field ) {

			$values  = array();
			$options = class_exists( '\XTFW\Settings\Schema' ) ? \XTFW\Settings\Schema::options_of( $field ) : array();

			foreach ( $options as $key => $option ) {
				$values[] = is_array( $option ) && isset( $option['value'] ) ? (string) $option['value'] : (string) $key;
			}

			return $values;
		}

		/**
		 * JSON Schema of a checklist.
		 *
		 * @param array $field Field.
		 * @return array
		 */
		public static function schema_checklist( array $field ) {

			$item   = array( 'type' => 'string' );
			$values = self::option_values( $field );

			if ( $values ) {
				$item['enum'] = $values;
			}

			return array(
				'type'        => 'array',
				'items'       => $item,
				'uniqueItems' => true,
			);
		}

		/**
		 * Checklist: chosen values that are options, each once (as the 2.x multiselect save).
		 *
		 * @param mixed $value Value.
		 * @param array $field Field or part.
		 * @return string[]
		 */
		public static function sanitize_checklist( $value, $field = array() ) {

			$allowed = self::option_values( (array) $field );
			$out     = array();

			foreach ( is_array( $value ) ? $value : array() as $item ) {
				if ( ! is_scalar( $item ) ) {
					continue;
				}
				$item = sanitize_text_field( (string) $item );
				if ( '' !== $item && ( ! $allowed || in_array( $item, $allowed, true ) ) && ! in_array( $item, $out, true ) ) {
					$out[] = $item;
				}
			}

			return $out;
		}

		/**
		 * Group: every known part in its 2.x stored shape; other keys kept as text.
		 *
		 * @param mixed $value Value.
		 * @param array $field Field.
		 * @return array
		 */
		public static function sanitize_group( $value, $field = array() ) {

			$parts = array();
			foreach ( isset( $field['parts'] ) ? (array) $field['parts'] : array() as $part ) {
				$parts[ $part['id'] ] = $part;
			}

			$out = array();

			foreach ( is_array( $value ) ? $value : array() as $key => $item ) {

				$key = (string) $key;

				if ( isset( $parts[ $key ] ) ) {
					$out[ $key ] = self::sanitize_part( $parts[ $key ], $item );
				} elseif ( is_scalar( $item ) ) {
					$out[ $key ] = sanitize_text_field( (string) $item );
				} elseif ( is_array( $item ) ) {
					$out[ $key ] = array_values( array_map( 'sanitize_text_field', array_filter( $item, 'is_scalar' ) ) );
				}
			}

			/**
			 * Filter a group's value as it is saved.
			 *
			 * @param array $out   Sanitized value.
			 * @param array $field Field (parts, option).
			 * @param mixed $value Submitted value.
			 */
			return apply_filters( 'xtwctm_sanitize_group', $out, $field, $value );
		}

		/**
		 * One part in its 2.x stored shape.
		 *
		 * @param array $part Part.
		 * @param mixed $item Value.
		 * @return mixed
		 */
		public static function sanitize_part( array $part, $item ) {

			$default = isset( $part['default'] ) ? $part['default'] : '';

			switch ( $part['type'] ) {

				case 'toggle':
					$on = in_array( $item, array( true, 1, '1', 'yes', 'on', 'true' ), true );
					if ( isset( $part['codec'] ) && 'one-zero' === $part['codec'] ) {
						return $on ? '1' : '0';
					}
					return $on ? 'yes' : 'no';

				case 'range':
				case 'number':
					if ( is_string( $item ) ) {
						$item = trim( str_replace( ',', '.', $item ) );
					}
					if ( '' === $item && 'number' === $part['type'] ) {
						return '';
					}
					if ( ! is_numeric( $item ) ) {
						return is_scalar( $default ) ? (string) $default : '';
					}
					$number = $item + 0;
					if ( isset( $part['min'] ) && is_numeric( $part['min'] ) && $number < $part['min'] ) {
						$number = $part['min'] + 0;
					}
					if ( isset( $part['max'] ) && is_numeric( $part['max'] ) && $number > $part['max'] ) {
						$number = $part['max'] + 0;
					}
					// 2.x stores what was typed, as text.
					return is_string( $item ) && (float) $item === (float) $number ? $item : (string) $number;

				case 'select':
				case 'radio':
				case 'choice-cards':
					$item    = is_scalar( $item ) ? (string) $item : '';
					$allowed = self::option_values( $part );
					if ( ! $allowed || in_array( $item, $allowed, true ) ) {
						return $item;
					}
					return is_scalar( $default ) ? (string) $default : '';

				case 'color':
					$color = class_exists( '\XTFW\Settings\Field_Types' ) ? \XTFW\Settings\Field_Types::clean_color( $item ) : sanitize_text_field( (string) $item );
					return '' === $color && is_string( $default ) ? $default : $color;

				case 'checklist':
					return self::sanitize_checklist( $item, $part );

				case 'date':
					$item = is_scalar( $item ) ? trim( (string) $item ) : '';
					return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $item ) ? $item : sanitize_text_field( $item );
			}

			return is_scalar( $item ) ? sanitize_text_field( (string) $item ) : '';
		}

		/**
		 * Pair: `a:b` when every part has a value, else '' (nothing set).
		 *
		 * @param mixed $value Value.
		 * @param array $field Field.
		 * @return string
		 */
		public static function sanitize_pair( $value, $field = array() ) {

			$sep   = isset( $field['separator'] ) ? (string) $field['separator'] : ':';
			$parts = isset( $field['parts'] ) ? array_values( (array) $field['parts'] ) : array();
			$bits  = explode( $sep, is_scalar( $value ) ? (string) $value : '', max( 1, count( $parts ) ) );
			$out   = array();

			foreach ( $parts as $i => $part ) {
				$bit = isset( $bits[ $i ] ) ? trim( $bits[ $i ] ) : '';
				if ( 'number' === $part['type'] || 'range' === $part['type'] ) {
					$bit = str_replace( ',', '.', $bit );
					$bit = is_numeric( $bit ) ? $bit : '';
				} elseif ( '' !== $bit ) {
					$bit = (string) self::sanitize_part( $part, $bit );
				}
				$out[] = str_replace( $sep, '', $bit );
			}

			return ! $out || in_array( '', $out, true ) ? '' : implode( $sep, $out );
		}

		/**
		 * A required pair needs both values.
		 *
		 * @param mixed $value Value.
		 * @param array $field Field.
		 * @return true|string
		 */
		public static function validate_pair( $value, $field = array() ) {

			if ( ! empty( $field['required'] ) && '' === self::sanitize_pair( $value, $field ) ) {
				return __( 'Fill in both values.', 'xt-woo-catalog-mode' );
			}

			return true;
		}
	}
}
