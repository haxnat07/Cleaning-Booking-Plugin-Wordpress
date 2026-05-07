<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CB_Database {

    public static function create_table(): void {
        global $wpdb;
        $table   = $wpdb->prefix . CB_TABLE;
        $charset = $wpdb->get_charset_collate();

        // dbDelta can ADD new columns to an existing table without data loss.
        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            client_type     VARCHAR(20)   NOT NULL DEFAULT 'Residential',
            service_type    VARCHAR(80)   NOT NULL DEFAULT '',
            bedrooms        TINYINT(2)    NOT NULL DEFAULT 1,
            bathrooms       TINYINT(2)    NOT NULL DEFAULT 1,
            kitchens        TINYINT(2)    NOT NULL DEFAULT 1,
            extra_rooms     TINYINT(2)    NOT NULL DEFAULT 0,
            offices         SMALLINT(4)   NOT NULL DEFAULT 0,
            floors          TINYINT(2)    NOT NULL DEFAULT 1,
            space_type      VARCHAR(50)   NOT NULL DEFAULT '',
            square_footage  INT(6)        NOT NULL DEFAULT 0,
            sq_unknown      TINYINT(1)    NOT NULL DEFAULT 0,
            tasks           LONGTEXT      NOT NULL DEFAULT '',
            addons          LONGTEXT      NOT NULL DEFAULT '',
            windows         TINYINT(2)    NOT NULL DEFAULT 0,
            bed_preference  VARCHAR(20)   NOT NULL DEFAULT '',
            total_estimate  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            price_charged   DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            client_name     VARCHAR(120)  NOT NULL DEFAULT '',
            client_email    VARCHAR(120)  NOT NULL DEFAULT '',
            client_phone    VARCHAR(30)   NOT NULL DEFAULT '',
            neighborhood    VARCHAR(120)  NOT NULL DEFAULT '',
            contact_method  VARCHAR(30)   NOT NULL DEFAULT '',
            language        VARCHAR(20)   NOT NULL DEFAULT 'English',
            notes           TEXT          NOT NULL DEFAULT '',
            discount_code   VARCHAR(60)   NOT NULL DEFAULT '',
            status          VARCHAR(20)   NOT NULL DEFAULT 'new',
            submitted_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
     * Explicitly adds any columns that dbDelta may have missed on existing tables.
     * Safe to call on every page load — only runs ALTER TABLE when a column is missing.
     */
    public static function maybe_upgrade_schema(): void {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;

        if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
            return; // table doesn't exist yet — activation hook will create it
        }

        $existing = $wpdb->get_col( "DESCRIBE `{$table}`", 0 ); // phpcs:ignore

        $new_cols = [
            'client_type'    => "ALTER TABLE `{$table}` ADD COLUMN `client_type` VARCHAR(20) NOT NULL DEFAULT 'Residential'",
            'offices'        => "ALTER TABLE `{$table}` ADD COLUMN `offices` SMALLINT(4) NOT NULL DEFAULT 0",
            'floors'         => "ALTER TABLE `{$table}` ADD COLUMN `floors` TINYINT(2) NOT NULL DEFAULT 1",
            'space_type'     => "ALTER TABLE `{$table}` ADD COLUMN `space_type` VARCHAR(50) NOT NULL DEFAULT ''",
            'total_estimate' => "ALTER TABLE `{$table}` ADD COLUMN `total_estimate` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
            'price_charged'  => "ALTER TABLE `{$table}` ADD COLUMN `price_charged` DECIMAL(10,2) NOT NULL DEFAULT 0.00",
        ];

        foreach ( $new_cols as $col => $sql ) {
            if ( ! in_array( $col, $existing, true ) ) {
                $wpdb->query( $sql ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            }
        }
    }

    public static function insert( array $data ): int {
        global $wpdb;
        $wpdb->insert( $wpdb->prefix . CB_TABLE, $data );
        return (int) $wpdb->insert_id;
    }

    /**
     * Get filtered list of bookings.
     *
     * Supported $args keys:
     *   status, client_type, service_type, date_from (Y-m-d), date_to (Y-m-d),
     *   search (name/email/phone), limit, offset
     */
    public static function get_all( array $args = [] ): array {
        global $wpdb;
        $table  = $wpdb->prefix . CB_TABLE;
        $wheres = [ '1=1' ];
        $params = [];

        if ( ! empty( $args['status'] ) ) {
            $wheres[] = 'status = %s';
            $params[] = $args['status'];
        }
        if ( ! empty( $args['client_type'] ) ) {
            $wheres[] = 'client_type = %s';
            $params[] = $args['client_type'];
        }
        if ( ! empty( $args['service_type'] ) ) {
            $wheres[] = 'service_type = %s';
            $params[] = $args['service_type'];
        }
        if ( ! empty( $args['date_from'] ) ) {
            $wheres[] = 'DATE(submitted_at) >= %s';
            $params[] = $args['date_from'];
        }
        if ( ! empty( $args['date_to'] ) ) {
            $wheres[] = 'DATE(submitted_at) <= %s';
            $params[] = $args['date_to'];
        }
        if ( ! empty( $args['search'] ) ) {
            $like     = '%' . $wpdb->esc_like( $args['search'] ) . '%';
            $wheres[] = '(client_name LIKE %s OR client_email LIKE %s OR client_phone LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $limit  = isset( $args['limit'] )  ? (int) $args['limit']  : 100;
        $offset = isset( $args['offset'] ) ? (int) $args['offset'] : 0;

        $where_sql = implode( ' AND ', $wheres );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $sql = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY submitted_at DESC LIMIT {$limit} OFFSET {$offset}";

        if ( ! empty( $params ) ) {
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $sql = $wpdb->prepare( $sql, ...$params );
        }

        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        return $wpdb->get_results( $sql, ARRAY_A ) ?: [];
    }

    public static function get_one( int $id ): ?array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ), ARRAY_A );
        return $row ?: null;
    }

    public static function update_status( int $id, string $status ): void {
        global $wpdb;
        $wpdb->update( $wpdb->prefix . CB_TABLE, [ 'status' => $status ], [ 'id' => $id ] );
    }

    public static function update_price( int $id, float $price ): void {
        global $wpdb;
        $wpdb->update( $wpdb->prefix . CB_TABLE, [ 'price_charged' => $price ], [ 'id' => $id ] );
    }

    public static function count( string $status = '', string $client_type = '' ): int {
        global $wpdb;
        $table  = $wpdb->prefix . CB_TABLE;
        $wheres = [ '1=1' ];
        $params = [];

        if ( $status ) {
            $wheres[] = 'status = %s';
            $params[] = $status;
        }
        if ( $client_type ) {
            $wheres[] = 'client_type = %s';
            $params[] = $client_type;
        }

        $where_sql = implode( ' AND ', $wheres );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";

        if ( ! empty( $params ) ) {
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
            $sql = $wpdb->prepare( $sql, ...$params );
        }

        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
        return (int) $wpdb->get_var( $sql );
    }

    public static function delete_one( int $id ): void {
        global $wpdb;
        $wpdb->delete( $wpdb->prefix . CB_TABLE, [ 'id' => $id ], [ '%d' ] );
    }

    public static function get_distinct_services(): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return $wpdb->get_col( "SELECT DISTINCT service_type FROM {$table} ORDER BY service_type" ) ?: [];
    }

    public static function get_summary_stats(): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        $month = gmdate( 'Y-m' );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $total     = (int)   $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
        $this_month= (int)   $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE DATE_FORMAT(submitted_at,'%%Y-%%m')=%s", $month ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $completed = (int)   $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE status='completed'" );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $revenue   = (float) $wpdb->get_var( "SELECT COALESCE(SUM(price_charged),0) FROM {$table} WHERE price_charged>0" );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $avg_job   = (float) $wpdb->get_var( "SELECT COALESCE(AVG(price_charged),0) FROM {$table} WHERE price_charged>0" );
        $week_start= gmdate( 'Y-m-d', strtotime( 'monday this week' ) );
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $this_week = (int)   $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE DATE(submitted_at)>=%s", $week_start ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        return [
            'total'       => $total,
            'this_month'  => $this_month,
            'this_week'   => $this_week,
            'completed'   => $completed,
            'revenue'     => round( $revenue, 2 ),
            'avg_job'     => round( $avg_job, 2 ),
            'conv_rate'   => $total > 0 ? round( $completed / $total * 100, 1 ) : 0.0,
        ];
    }

    public static function get_monthly_counts( int $months = 12 ): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        $rows  = $wpdb->get_results( $wpdb->prepare( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            "SELECT DATE_FORMAT(submitted_at,'%%Y-%%m') AS mo, COUNT(*) AS cnt
             FROM {$table} WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL %d MONTH)
             GROUP BY mo ORDER BY mo ASC",
            $months
        ), ARRAY_A ) ?: [];
        $out = [];
        foreach ( $rows as $r ) $out[ $r['mo'] ] = (int) $r['cnt'];
        return $out;
    }

    public static function get_monthly_revenue( int $months = 12 ): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        $rows  = $wpdb->get_results( $wpdb->prepare( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            "SELECT DATE_FORMAT(submitted_at,'%%Y-%%m') AS mo, SUM(price_charged) AS total
             FROM {$table} WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL %d MONTH) AND price_charged > 0
             GROUP BY mo ORDER BY mo ASC",
            $months
        ), ARRAY_A ) ?: [];
        $out = [];
        foreach ( $rows as $r ) $out[ $r['mo'] ] = round( (float) $r['total'], 2 );
        return $out;
    }

    public static function get_status_counts(): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $wpdb->get_results( "SELECT status, COUNT(*) AS cnt FROM {$table} GROUP BY status ORDER BY cnt DESC", ARRAY_A ) ?: [];
        $out  = [];
        foreach ( $rows as $r ) $out[ $r['status'] ] = (int) $r['cnt'];
        return $out;
    }

    public static function get_type_counts(): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $wpdb->get_results( "SELECT client_type, COUNT(*) AS cnt FROM {$table} GROUP BY client_type ORDER BY cnt DESC", ARRAY_A ) ?: [];
        $out  = [];
        foreach ( $rows as $r ) $out[ $r['client_type'] ] = (int) $r['cnt'];
        return $out;
    }

    public static function get_service_counts(): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $rows = $wpdb->get_results( "SELECT service_type, COUNT(*) AS cnt FROM {$table} WHERE service_type!='' GROUP BY service_type ORDER BY cnt DESC LIMIT 10", ARRAY_A ) ?: [];
        $out  = [];
        foreach ( $rows as $r ) $out[ $r['service_type'] ] = (int) $r['cnt'];
        return $out;
    }

    public static function get_top_neighborhoods( int $limit = 8 ): array {
        global $wpdb;
        $table = $wpdb->prefix . CB_TABLE;
        $rows  = $wpdb->get_results( $wpdb->prepare( // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            "SELECT neighborhood, COUNT(*) AS cnt FROM {$table} WHERE neighborhood!='' GROUP BY neighborhood ORDER BY cnt DESC LIMIT %d",
            $limit
        ), ARRAY_A ) ?: [];
        $out = [];
        foreach ( $rows as $r ) $out[ $r['neighborhood'] ] = (int) $r['cnt'];
        return $out;
    }
}
