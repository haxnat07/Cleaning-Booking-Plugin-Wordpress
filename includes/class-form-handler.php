<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CB_Form_Handler {

    public static function render(): string {
        ob_start();
        include CB_PATH . 'templates/booking-form.php';
        return ob_get_clean();
    }

    public static function submit(): void {
        check_ajax_referer( 'cb_submit', 'nonce' );

        $raw  = wp_unslash( $_POST );
        $type = sanitize_text_field( $raw['client_type'] ?? 'Residential' );

        $tasks  = isset( $raw['tasks'] )  && is_array( $raw['tasks'] )  ? array_map( 'sanitize_text_field', $raw['tasks'] )  : [];
        $addons = isset( $raw['addons'] ) && is_array( $raw['addons'] ) ? array_map( 'sanitize_text_field', $raw['addons'] ) : [];

        $name  = sanitize_text_field( $raw['client_name']  ?? '' );
        $email = sanitize_email(       $raw['client_email'] ?? '' );
        $phone = sanitize_text_field( $raw['client_phone'] ?? '' );

        if ( ! $name || ! $email || ! $phone ) {
            wp_send_json_error( [ 'message' => __( 'Please fill in all required fields.', 'cleaning-booking' ) ] );
        }
        if ( ! is_email( $email ) ) {
            wp_send_json_error( [ 'message' => __( 'Please enter a valid email address.', 'cleaning-booking' ) ] );
        }

        $tasks_json  = wp_json_encode( $tasks );
        $addons_json = wp_json_encode( $addons );

        $data = [
            'client_type'    => $type,
            'service_type'   => sanitize_text_field( $raw['service_type']   ?? '' ),
            // JS sends the correct value for each type already
            'bedrooms'       => (int) ( $raw['bedrooms']       ?? 0 ),
            'bathrooms'      => (int) ( $raw['bathrooms']      ?? 1 ),
            'kitchens'       => (int) ( $raw['kitchens']       ?? 0 ),
            'extra_rooms'    => (int) ( $raw['extra_rooms']    ?? 0 ),
            'offices'        => (int) ( $raw['offices']        ?? 0 ),
            'floors'         => (int) ( $raw['floors']         ?? 1 ),
            'space_type'     => sanitize_text_field( $raw['space_type']     ?? '' ),
            'square_footage' => (int) ( $raw['square_footage'] ?? 0 ),
            'sq_unknown'     => isset( $raw['sq_unknown'] ) ? 1 : 0,
            'tasks'          => $tasks_json,
            'addons'         => $addons_json,
            'windows'        => (int) ( $raw['windows']        ?? 0 ),
            'bed_preference' => sanitize_text_field( $raw['bed_preference'] ?? '' ),
            'client_name'    => $name,
            'client_email'   => $email,
            'client_phone'   => $phone,
            'neighborhood'   => sanitize_text_field( $raw['neighborhood']    ?? '' ),
            'contact_method' => sanitize_text_field( $raw['contact_method']  ?? '' ),
            'language'       => sanitize_text_field( $raw['language']        ?? 'English' ),
            'notes'          => sanitize_textarea_field( $raw['notes']       ?? '' ),
            'discount_code'  => sanitize_text_field( $raw['discount_code']   ?? '' ),
            'status'         => 'new',
            'submitted_at'   => current_time( 'mysql' ),
        ];

        // Calculate total using same logic as JS
        $data['total_estimate'] = self::calculate_total( $data, $addons );

        $id = CB_Database::insert( $data );

        if ( $id ) {
            self::send_admin_email( $id, $data, $tasks, $addons );
            self::send_client_email( $data );
            wp_send_json_success( [ 'id' => $id ] );
        } else {
            wp_send_json_error( [ 'message' => __( 'Could not save your request. Please try again.', 'cleaning-booking' ) ] );
        }
    }

    private static function calculate_total( array $d, array $addons_arr ): float {
        $p    = cb_get_pricing();
        $type = $d['client_type'];

        $svc_map = $type === 'Commercial' ? $p['com'] : $p['res'];
        $svc     = $svc_map[ $d['service_type'] ] ?? null;
        if ( ! $svc ) return 0.0;

        $total = (float) $svc['base'];

        if ( $type === 'Residential' ) {
            $r      = $p['room_rates'];
            $total += max( 0, (int) $d['bedrooms']   - 1 ) * (float) $r['bedroom'];
            $total += max( 0, (int) $d['bathrooms']  - 1 ) * (float) $r['bathroom'];
            $total += max( 0, (int) $d['kitchens']   - 1 ) * (float) $r['kitchen'];
            $total += (int) $d['extra_rooms']             * (float) $r['extra_room'];
        } else {
            $r      = $p['com_rates'];
            $total += max( 0, (int) $d['offices']   - 1 ) * (float) $r['office'];
            $total += max( 0, (int) $d['bathrooms'] - 1 ) * (float) $r['bathroom'];
            $total += max( 0, (int) $d['floors']    - 1 ) * (float) $r['floor'];
        }

        $windows = (int) $d['windows'];
        if ( $windows > 0 ) {
            $total += $windows * (float) ( $p['specials']['Windows'] ?? 10.0 );
        }

        $all_specials = array_merge( $p['specials'], $p['com_specials'] );
        foreach ( $addons_arr as $addon ) {
            foreach ( $all_specials as $name => $price ) {
                if ( $name !== 'Windows' && stripos( $addon, $name ) !== false ) {
                    $total += (float) $price;
                    break;
                }
            }
        }

        return round( $total, 2 );
    }

    private static function send_admin_email( int $id, array $d, array $tasks, array $addons ): void {
        $to      = get_option( 'admin_email' );
        $subject = sprintf( '[New Quote #%d] %s — %s (%s)', $id, $d['service_type'], $d['client_name'], $d['client_type'] );

        $body  = "New quote request received.\n\n";
        $body .= "Client Type: {$d['client_type']}\n";
        $body .= "Service:     {$d['service_type']}\n";
        $body .= "Estimate:    $" . number_format( $d['total_estimate'], 2 ) . "\n\n";

        if ( $d['client_type'] === 'Residential' ) {
            $sq = $d['sq_unknown'] ? 'Unknown' : $d['square_footage'];
            $body .= "--- Home Details ---\n";
            $body .= "Bedrooms: {$d['bedrooms']}  Bathrooms: {$d['bathrooms']}  Kitchens: {$d['kitchens']}\n";
            $body .= "Extra rooms: {$d['extra_rooms']}  Sq ft: {$sq}\n\n";
        } else {
            $body .= "--- Space Details ---\n";
            $body .= "Type: {$d['space_type']}  Offices: {$d['offices']}  Bathrooms: {$d['bathrooms']}  Floors: {$d['floors']}\n";
            $body .= "Sq ft: {$d['square_footage']}\n\n";
        }

        $body .= "--- Tasks ---\n" . implode( "\n", $tasks ) . "\n\n";
        $body .= "--- Add-ons ---\n" . ( $addons ? implode( ', ', $addons ) : 'None' ) . "\n";
        $body .= "Windows: {$d['windows']}";
        if ( $d['bed_preference'] ) $body .= "  Beds: {$d['bed_preference']}";
        $body .= "\n\n--- Contact ---\n";
        $body .= "Name:          {$d['client_name']}\n";
        $body .= "Email:         {$d['client_email']}\n";
        $body .= "Phone:         {$d['client_phone']}\n";
        if ( $d['neighborhood'] ) $body .= "Area:          {$d['neighborhood']}\n";
        $body .= "Preferred via: {$d['contact_method']}\n";
        if ( $d['discount_code'] ) $body .= "Discount code: {$d['discount_code']}\n";
        if ( $d['notes'] ) $body .= "\nNotes:\n{$d['notes']}\n";
        $body .= "\nView in admin: " . admin_url( 'admin.php?page=cleaning-bookings&view=' . $id ) . "\n";

        wp_mail( $to, $subject, $body );
    }

    private static function send_client_email( array $d ): void {
        $site    = get_bloginfo( 'name' );
        $to      = $d['client_email'];
        $subject = sprintf( __( 'We received your quote request — %s', 'cleaning-booking' ), $site );

        $body  = "Hi {$d['client_name']},\n\n";
        $body .= "Thank you for reaching out to {$site}!\n\n";
        $body .= "We've received your {$d['client_type']} cleaning quote request for '{$d['service_type']}' ";
        $body .= "and will be in touch shortly.\n\n";
        $body .= "What happens next:\n";
        $body .= "1. Our team reviews your request and prepares a customized quote.\n";
        $body .= "2. We reach out via your preferred method ({$d['contact_method']}).\n";
        $body .= "3. Once approved, we schedule your cleaning at your convenience.\n\n";
        $body .= "Best regards,\nThe {$site} Team\n";

        wp_mail( $to, $subject, $body );
    }
}
