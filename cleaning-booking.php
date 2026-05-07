<?php
/**
 * Plugin Name: Cleaning Booking & Quote Request
 * Plugin URI:  https://example.com
 * Description: Multi-step quote request form for cleaning services. Use shortcode [cleaning_booking_form].
 * Version:     1.2.0
 * Author:      Izzy Cleaning Group
 * License:     GPL-2.0+
 * Text Domain: cleaning-booking
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'CB_VERSION',    '1.2.0' );
define( 'CB_DB_VERSION', '1.1.0' );
define( 'CB_PATH',       plugin_dir_path( __FILE__ ) );
define( 'CB_URL',        plugin_dir_url( __FILE__ ) );
define( 'CB_TABLE',      'cleaning_bookings' );

require_once CB_PATH . 'includes/class-database.php';
require_once CB_PATH . 'includes/class-form-handler.php';
require_once CB_PATH . 'includes/class-admin.php';

register_activation_hook( __FILE__, function () {
    CB_Database::create_table();
    update_option( 'cb_db_version', CB_DB_VERSION );
} );

// Always check for missing columns, then run full dbDelta if version changed.
add_action( 'plugins_loaded', function () {
    load_plugin_textdomain( 'cleaning-booking', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    CB_Database::maybe_upgrade_schema();
    if ( get_option( 'cb_db_version' ) !== CB_DB_VERSION ) {
        CB_Database::create_table();
        update_option( 'cb_db_version', CB_DB_VERSION );
    }
} );

/**
 * Returns merged default + admin-saved pricing.
 * Admin values stored in wp_option 'cb_pricing' override defaults.
 */
function cb_get_pricing(): array {
    $d = [
        'res' => [
            'Weekly'                  => [ 'base' => 105.00, 'extra' => 35.00,  'label' => 'Weekly (Every week)' ],
            'Bi-Weekly'               => [ 'base' => 112.50, 'extra' => 37.50,  'label' => 'Bi-Weekly (Every 2 weeks)' ],
            'Monthly'                 => [ 'base' => 117.00, 'extra' => 39.00,  'label' => 'Monthly (Once per month)' ],
            'Deep Clean'              => [ 'base' => 195.00, 'extra' => 40.00,  'label' => 'Deep Clean' ],
            'Move-in/Move-out Clean'  => [ 'base' => 205.00, 'extra' => 40.00,  'label' => 'Move-in/Move-out Clean' ],
            'Post Construction Clean' => [ 'base' => 320.00, 'extra' => 80.00,  'label' => 'Post Construction Clean' ],
        ],
        'com' => [
            'Weekly Office'                => [ 'base' => 150.00, 'extra' => 40.00, 'label' => 'Weekly Office Cleaning' ],
            'Bi-Weekly Office'             => [ 'base' => 165.00, 'extra' => 45.00, 'label' => 'Bi-Weekly Office Cleaning' ],
            'Monthly Office'               => [ 'base' => 180.00, 'extra' => 50.00, 'label' => 'Monthly Office Cleaning' ],
            'Deep Office Clean'            => [ 'base' => 280.00, 'extra' => 50.00, 'label' => 'Deep Office Clean' ],
            'Commercial Move-in/out'       => [ 'base' => 300.00, 'extra' => 55.00, 'label' => 'Commercial Move-in/Move-out' ],
            'Post Construction Commercial' => [ 'base' => 450.00, 'extra' => 90.00, 'label' => 'Post Construction (Commercial)' ],
        ],
        'specials' => [
            'Inside Fridge'                                         => 35.00,
            'Inside Oven'                                           => 35.00,
            'Grout Cleaning'                                        => 45.00,
            'Upholstery Deep Clean (Full Carpets, Couches, Chairs)' => 80.00,
            'Windows'                                               => 10.00,
        ],
        'com_specials' => [
            'Floor Waxing/Buffing'     => 150.00,
            'Carpet Shampooing'        => 120.00,
            'High Dusting Package'     => 75.00,
            'Exterior Window Cleaning' => 8.00,
        ],
        'room_rates' => [
            'bedroom'    => 15.00,
            'bathroom'   => 20.00,
            'kitchen'    => 10.00,
            'extra_room' => 15.00,
        ],
        'com_rates' => [
            'office'   => 20.00,
            'bathroom' => 25.00,
            'floor'    => 30.00,
        ],
    ];

    $saved = get_option( 'cb_pricing', [] );
    if ( empty( $saved ) ) return $d;

    foreach ( $saved as $sec => $items ) {
        if ( ! isset( $d[ $sec ] ) || ! is_array( $items ) ) continue;
        foreach ( $items as $key => $val ) {
            if ( ! isset( $d[ $sec ][ $key ] ) ) continue;
            if ( is_array( $val ) && is_array( $d[ $sec ][ $key ] ) ) {
                foreach ( $val as $k => $v ) {
                    if ( isset( $d[ $sec ][ $key ][ $k ] ) && is_numeric( $v ) ) {
                        $d[ $sec ][ $key ][ $k ] = (float) $v;
                    }
                }
            } elseif ( is_numeric( $val ) ) {
                $d[ $sec ][ $key ] = (float) $val;
            }
        }
    }

    return $d;
}

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(  'cb-form', CB_URL . 'assets/css/booking-form.css', [], CB_VERSION );
    wp_enqueue_script( 'cb-form', CB_URL . 'assets/js/booking-form.js', [ 'jquery' ], CB_VERSION, true );

    // Detect current language via Polylang (falls back to WordPress locale name).
    if ( function_exists( 'pll_current_language' ) ) {
        $lang = pll_current_language( 'name' ) ?: 'English';
    } else {
        $locale_map = [ 'fr_CA' => 'French', 'fr_FR' => 'French', 'fr'    => 'French' ];
        $lang = $locale_map[ get_locale() ] ?? 'English';
    }

    $p = cb_get_pricing();
    wp_localize_script( 'cb-form', 'CB', [
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'cb_submit' ),
        'lang'    => $lang,
        'i18n'    => [
            'err_required'   => __( 'Please fill in your name, email and phone number.', 'cleaning-booking' ),
            'err_email'      => __( 'Please enter a valid email address.', 'cleaning-booking' ),
            'err_contact'    => __( 'Please choose a preferred contact method.', 'cleaning-booking' ),
            'err_ajax'       => __( 'An error occurred. Please try again.', 'cleaning-booking' ),
            'err_network'    => __( 'Network error. Please check your connection and try again.', 'cleaning-booking' ),
            'tasks_selected' => __( 'tasks selected', 'cleaning-booking' ),
        ],
        'pricing' => [
            'res'          => array_map( fn( $s ) => [ 'base' => (float) $s['base'], 'extra' => (float) $s['extra'] ], $p['res'] ),
            'com'          => array_map( fn( $s ) => [ 'base' => (float) $s['base'], 'extra' => (float) $s['extra'] ], $p['com'] ),
            'specials'     => array_map( 'floatval', $p['specials'] ),
            'com_specials' => array_map( 'floatval', $p['com_specials'] ),
            'room_rates'   => array_map( 'floatval', $p['room_rates'] ),
            'com_rates'    => array_map( 'floatval', $p['com_rates'] ),
        ],
    ] );
} );

add_shortcode( 'cleaning_booking_form', [ 'CB_Form_Handler', 'render' ] );
add_action( 'wp_ajax_cb_submit',        [ 'CB_Form_Handler', 'submit' ] );
add_action( 'wp_ajax_nopriv_cb_submit', [ 'CB_Form_Handler', 'submit' ] );

new CB_Admin();
