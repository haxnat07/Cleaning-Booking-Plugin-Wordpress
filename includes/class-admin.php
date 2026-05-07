<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CB_Admin {

    public function __construct() {
        add_action( 'admin_menu',            [ $this, 'register_menu' ] );
        add_action( 'admin_init',            [ $this, 'handle_status_update' ] );
        add_action( 'admin_init',            [ $this, 'handle_manual_lead' ] );
        add_action( 'admin_init',            [ $this, 'handle_csv_export' ] );
        add_action( 'admin_init',            [ $this, 'handle_delete' ] );
        add_action( 'admin_init',            [ $this, 'handle_price_update' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue' ] );
    }

    public function enqueue( string $hook ): void {
        if ( strpos( $hook, 'cleaning-bookings' ) === false && strpos( $hook, 'cb-pricing' ) === false && strpos( $hook, 'cb-analytics' ) === false ) return;
        wp_enqueue_style( 'cb-admin', CB_URL . 'admin/admin.css', [], CB_VERSION );
    }

    public function register_menu(): void {
        add_menu_page(
            __( 'Cleaning Bookings', 'cleaning-booking' ),
            __( 'Bookings', 'cleaning-booking' ),
            'manage_options',
            'cleaning-bookings',
            [ $this, 'render_list' ],
            'dashicons-calendar-alt',
            30
        );
        add_submenu_page(
            'cleaning-bookings',
            __( 'Pricing Settings', 'cleaning-booking' ),
            __( 'Pricing', 'cleaning-booking' ),
            'manage_options',
            'cb-pricing',
            [ $this, 'render_pricing' ]
        );
        add_submenu_page(
            'cleaning-bookings',
            __( 'Analytics', 'cleaning-booking' ),
            __( 'Analytics', 'cleaning-booking' ),
            'manage_options',
            'cb-analytics',
            [ $this, 'render_analytics' ]
        );
    }

    public function render_analytics(): void {
        include CB_PATH . 'admin/analytics.php';
    }

    public function handle_status_update(): void {
        if (
            isset( $_GET['page'], $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) &&
            $_GET['page'] === 'cleaning-bookings' &&
            wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'cb_status' )
        ) {
            $id     = (int) $_GET['id'];
            $status = sanitize_text_field( wp_unslash( $_GET['action'] ) );
            if ( in_array( $status, [ 'new', 'contacted', 'scheduled', 'completed', 'cancelled' ], true ) ) {
                CB_Database::update_status( $id, $status );
                wp_safe_redirect( admin_url( 'admin.php?page=cleaning-bookings&updated=1' ) );
                exit;
            }
        }
    }

    public function render_list(): void {
        if ( isset( $_GET['view'] ) ) {
            $this->render_detail( (int) $_GET['view'] );
            return;
        }
        include CB_PATH . 'admin/list.php';
    }

    public function render_pricing(): void {
        if (
            isset( $_POST['cb_save_pricing'] ) &&
            check_admin_referer( 'cb_save_pricing' )
        ) {
            $raw     = wp_unslash( $_POST );
            $current = cb_get_pricing();
            $save    = [];

            foreach ( [ 'res', 'com' ] as $group ) {
                foreach ( $current[ $group ] as $key => $svc ) {
                    $sk = sanitize_key( $key );
                    $save[ $group ][ $key ] = [
                        'base'  => isset( $raw[ $group ][ $sk ]['base']  ) ? round( (float) $raw[ $group ][ $sk ]['base'],  2 ) : $svc['base'],
                        'extra' => isset( $raw[ $group ][ $sk ]['extra'] ) ? round( (float) $raw[ $group ][ $sk ]['extra'], 2 ) : $svc['extra'],
                        'label' => $svc['label'],
                    ];
                }
            }

            foreach ( [ 'specials', 'com_specials', 'room_rates', 'com_rates' ] as $group ) {
                foreach ( $current[ $group ] as $key => $val ) {
                    $sk = sanitize_key( $key );
                    $save[ $group ][ $key ] = isset( $raw[ $group ][ $sk ] ) ? round( (float) $raw[ $group ][ $sk ], 2 ) : $val;
                }
            }

            update_option( 'cb_pricing', $save );
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Pricing updated.', 'cleaning-booking' ) . '</p></div>';
        }

        include CB_PATH . 'admin/settings.php';
    }

    public function handle_manual_lead(): void {
        if ( ! isset( $_POST['cb_add_lead'], $_POST['_wpnonce'] ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'cb_add_lead' ) ) return;
        if ( ! current_user_can( 'manage_options' ) ) return;

        $raw   = wp_unslash( $_POST );
        $name  = sanitize_text_field( $raw['client_name']  ?? '' );
        $email = sanitize_email(      $raw['client_email'] ?? '' );
        $phone = sanitize_text_field( $raw['client_phone'] ?? '' );

        if ( ! $name || ! $email || ! $phone ) {
            wp_safe_redirect( admin_url( 'admin.php?page=cleaning-bookings&lead_error=required' ) );
            exit;
        }

        $submitted_raw = sanitize_text_field( $raw['submitted_at'] ?? '' );
        if ( $submitted_raw ) {
            $dt           = DateTime::createFromFormat( 'Y-m-d\TH:i', $submitted_raw );
            $submitted_at = $dt ? $dt->format( 'Y-m-d H:i:s' ) : current_time( 'mysql' );
        } else {
            $submitted_at = current_time( 'mysql' );
        }

        $status = sanitize_text_field( $raw['status'] ?? 'new' );
        if ( ! in_array( $status, [ 'new', 'contacted', 'scheduled', 'completed', 'cancelled' ], true ) ) {
            $status = 'new';
        }

        $client_type = sanitize_text_field( $raw['client_type'] ?? 'Residential' );
        $is_com      = ( $client_type === 'Commercial' );

        $addons_raw = isset( $raw['addons'] ) && is_array( $raw['addons'] )
            ? array_map( 'sanitize_text_field', $raw['addons'] )
            : [];

        $id = CB_Database::insert( [
            'client_type'    => $client_type,
            'service_type'   => sanitize_text_field( $raw['service_type']   ?? '' ),
            'client_name'    => $name,
            'client_email'   => $email,
            'client_phone'   => $phone,
            'neighborhood'   => sanitize_text_field( $raw['neighborhood']   ?? '' ),
            'contact_method' => sanitize_text_field( $raw['contact_method'] ?? '' ),
            'language'       => sanitize_text_field( $raw['language']       ?? 'English' ),
            'notes'          => sanitize_textarea_field( $raw['notes']      ?? '' ),
            'status'         => $status,
            'submitted_at'   => $submitted_at,
            // Residential fields
            'bedrooms'       => $is_com ? 0 : max( 1, (int) ( $raw['bedrooms']    ?? 1 ) ),
            'bathrooms'      => max( 1, (int) ( $raw['bathrooms']   ?? 1 ) ),
            'kitchens'       => $is_com ? 0 : max( 1, (int) ( $raw['kitchens']    ?? 1 ) ),
            'extra_rooms'    => $is_com ? 0 : max( 0, (int) ( $raw['extra_rooms'] ?? 0 ) ),
            'bed_preference' => $is_com ? '' : sanitize_text_field( $raw['bed_preference'] ?? '' ),
            // Commercial fields
            'offices'        => $is_com ? max( 1, (int) ( $raw['offices'] ?? 1 ) ) : 0,
            'floors'         => $is_com ? max( 1, (int) ( $raw['floors']  ?? 1 ) ) : 1,
            'space_type'     => $is_com ? sanitize_text_field( $raw['space_type'] ?? '' ) : '',
            // Shared
            'square_footage' => max( 0, (int) ( $raw['square_footage'] ?? 0 ) ),
            'windows'        => max( 0, (int) ( $raw['windows']        ?? 0 ) ),
            'addons'         => wp_json_encode( $addons_raw ),
            'tasks'          => '[]',
            'total_estimate' => 0.00,
        ] );

        wp_safe_redirect( admin_url( 'admin.php?page=cleaning-bookings&lead_added=' . $id ) );
        exit;
    }

    public function handle_price_update(): void {
        if ( ! isset( $_POST['cb_save_price'], $_POST['_wpnonce'], $_POST['booking_id'] ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'cb_save_price' ) ) return;
        if ( ! current_user_can( 'manage_options' ) ) return;

        $id    = (int) $_POST['booking_id'];
        $price = max( 0.0, round( (float) wp_unslash( $_POST['price_charged'] ?? 0 ), 2 ) );
        CB_Database::update_price( $id, $price );
        wp_safe_redirect( admin_url( 'admin.php?page=cleaning-bookings&view=' . $id . '&price_saved=1' ) );
        exit;
    }

    public function handle_delete(): void {
        if (
            ! isset( $_GET['page'], $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) ||
            $_GET['page'] !== 'cleaning-bookings' ||
            $_GET['action'] !== 'delete_lead'
        ) return;
        if ( ! current_user_can( 'manage_options' ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'cb_delete' ) ) return;

        CB_Database::delete_one( (int) $_GET['id'] );
        wp_safe_redirect( admin_url( 'admin.php?page=cleaning-bookings&deleted=1' ) );
        exit;
    }

    public function handle_csv_export(): void {
        if (
            ! isset( $_GET['page'], $_GET['export'], $_GET['_wpnonce'] ) ||
            $_GET['page'] !== 'cleaning-bookings' ||
            $_GET['export'] !== 'csv'
        ) return;
        if ( ! current_user_can( 'manage_options' ) ) return;
        if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'cb_export_csv' ) ) return;

        $bookings = CB_Database::get_all( [
            'search'       => sanitize_text_field( wp_unslash( $_GET['search']    ?? '' ) ),
            'client_type'  => sanitize_text_field( wp_unslash( $_GET['ctype']     ?? '' ) ),
            'service_type' => sanitize_text_field( wp_unslash( $_GET['service']   ?? '' ) ),
            'status'       => sanitize_text_field( wp_unslash( $_GET['status']    ?? '' ) ),
            'date_from'    => sanitize_text_field( wp_unslash( $_GET['date_from'] ?? '' ) ),
            'date_to'      => sanitize_text_field( wp_unslash( $_GET['date_to']   ?? '' ) ),
            'limit'        => 9999,
        ] );

        $filename = 'bookings-' . gmdate( 'Y-m-d' ) . '.csv';
        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
        header( 'Pragma: no-cache' );
        header( 'Expires: 0' );

        $out = fopen( 'php://output', 'w' );
        fputs( $out, "\xEF\xBB\xBF" ); // UTF-8 BOM for Excel

        fputcsv( $out, [
            'ID', 'Date', 'Status', 'Client Name', 'Email', 'Phone', 'Neighborhood',
            'Type', 'Service', 'Language', 'Contact Method',
            'Bedrooms', 'Bathrooms', 'Kitchens', 'Extra Rooms',
            'Offices', 'Floors', 'Space Type', 'Sq Footage',
            'Windows', 'Bed Preference', 'Estimate ($)', 'Price Charged ($)',
            'Add-ons', 'Notes', 'Discount Code',
        ] );

        foreach ( $bookings as $b ) {
            $addons = implode( ' | ', json_decode( $b['addons'], true ) ?: [] );
            fputcsv( $out, [
                $b['id'],
                $b['submitted_at'],
                $b['status'],
                $b['client_name'],
                $b['client_email'],
                $b['client_phone'],
                $b['neighborhood'],
                $b['client_type'],
                $b['service_type'],
                $b['language'],
                $b['contact_method'],
                $b['bedrooms'],
                $b['bathrooms'],
                $b['kitchens'],
                $b['extra_rooms'],
                $b['offices'],
                $b['floors'],
                $b['space_type'],
                $b['square_footage'],
                $b['windows'],
                $b['bed_preference'],
                number_format( (float) $b['total_estimate'], 2 ),
                number_format( (float) $b['price_charged'], 2 ),
                $addons,
                $b['notes'],
                $b['discount_code'],
            ] );
        }

        fclose( $out );
        exit;
    }

    private function render_detail( int $id ): void {
        $booking = CB_Database::get_one( $id );
        if ( ! $booking ) {
            echo '<div class="wrap"><p>' . esc_html__( 'Booking not found.', 'cleaning-booking' ) . '</p></div>';
            return;
        }
        include CB_PATH . 'admin/detail.php';
    }
}
