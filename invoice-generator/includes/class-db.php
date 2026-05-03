<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class IG_DB {

    /* ------------------------------------------------------------------ */
    /* Installation                                                         */
    /* ------------------------------------------------------------------ */

    public static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        $sql_clients = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}ig_clients (
            id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            shop_name   VARCHAR(255) NOT NULL DEFAULT '',
            name        VARCHAR(255) NOT NULL DEFAULT '',
            email       VARCHAR(255) NOT NULL DEFAULT '',
            address     TEXT NOT NULL DEFAULT '',
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        $sql_invoices = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}ig_invoices (
            id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            invoice_number  VARCHAR(50)  NOT NULL DEFAULT '',
            client_id       BIGINT(20)   NOT NULL DEFAULT 0,
            quantity        DECIMAL(10,2) NOT NULL DEFAULT 0,
            unit_amount     DECIMAL(10,2) NOT NULL DEFAULT 0,
            total           DECIMAL(10,2) NOT NULL DEFAULT 0,
            invoice_month   VARCHAR(20)  NOT NULL DEFAULT '',
            notes           TEXT         NOT NULL DEFAULT '',
            sent_at         DATETIME     DEFAULT NULL,
            created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql_clients );
        dbDelta( $sql_invoices );

        // Default settings
        if ( ! get_option( 'ig_settings' ) ) {
            update_option( 'ig_settings', [
                'company_name'    => get_bloginfo( 'name' ),
                'company_address' => '',
                'company_email'   => get_bloginfo( 'admin_email' ),
                'company_phone'   => '',
                'ceo_name'        => '',
                'currency_symbol' => '€',
                'invoice_prefix'  => 'INV',
            ] );
        }
    }

    /* ------------------------------------------------------------------ */
    /* Settings                                                             */
    /* ------------------------------------------------------------------ */

    public static function get_settings() {
        return get_option( 'ig_settings', [] );
    }

    public static function save_settings( $data ) {
        $allowed = [ 'company_name', 'company_address', 'company_email', 'company_phone', 'ceo_name', 'currency_symbol', 'invoice_prefix' ];
        $clean   = [];
        foreach ( $allowed as $key ) {
            $clean[ $key ] = sanitize_text_field( $data[ $key ] ?? '' );
        }
        update_option( 'ig_settings', $clean );
        return $clean;
    }

    /* ------------------------------------------------------------------ */
    /* Clients                                                              */
    /* ------------------------------------------------------------------ */

    public static function get_clients() {
        global $wpdb;
        return $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ig_clients ORDER BY shop_name ASC" );
    }

    public static function get_client( $id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}ig_clients WHERE id = %d", (int) $id ) );
    }

    public static function save_client( $data ) {
        global $wpdb;
        $fields = [
            'shop_name' => sanitize_text_field( $data['shop_name'] ?? '' ),
            'name'      => sanitize_text_field( $data['name'] ?? '' ),
            'email'     => sanitize_email( $data['email'] ?? '' ),
            'address'   => sanitize_textarea_field( $data['address'] ?? '' ),
        ];

        $id = intval( $data['id'] ?? 0 );
        if ( $id ) {
            $wpdb->update( "{$wpdb->prefix}ig_clients", $fields, [ 'id' => $id ], [ '%s','%s','%s','%s' ], [ '%d' ] );
            return $id;
        } else {
            $wpdb->insert( "{$wpdb->prefix}ig_clients", $fields, [ '%s','%s','%s','%s' ] );
            return $wpdb->insert_id;
        }
    }

    public static function delete_client( $id ) {
        global $wpdb;
        return $wpdb->delete( "{$wpdb->prefix}ig_clients", [ 'id' => (int) $id ], [ '%d' ] );
    }

    /* ------------------------------------------------------------------ */
    /* Invoices                                                             */
    /* ------------------------------------------------------------------ */

    public static function get_invoices( $limit = 50 ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT i.*, c.shop_name, c.name as client_name, c.email as client_email
             FROM {$wpdb->prefix}ig_invoices i
             LEFT JOIN {$wpdb->prefix}ig_clients c ON c.id = i.client_id
             ORDER BY i.created_at DESC LIMIT %d",
            $limit
        ) );
    }

    public static function save_invoice( $data ) {
        global $wpdb;
        $settings = self::get_settings();
        $prefix   = $settings['invoice_prefix'] ?? 'INV';
        $number   = $prefix . '-' . date( 'Y' ) . '-' . str_pad( self::next_invoice_seq(), 4, '0', STR_PAD_LEFT );

        $fields = [
            'invoice_number' => $number,
            'client_id'      => intval( $data['client_id'] ),
            'quantity'       => floatval( $data['quantity'] ),
            'unit_amount'    => floatval( $data['unit_amount'] ),
            'total'          => floatval( $data['quantity'] ) * floatval( $data['unit_amount'] ),
            'invoice_month'  => sanitize_text_field( $data['invoice_month'] ?? '' ),
            'notes'          => sanitize_textarea_field( $data['notes'] ?? '' ),
        ];

        $wpdb->insert( "{$wpdb->prefix}ig_invoices", $fields );
        $id = $wpdb->insert_id;
        $fields['id'] = $id;
        return $fields;
    }

    public static function mark_sent( $id ) {
        global $wpdb;
        $wpdb->update( "{$wpdb->prefix}ig_invoices", [ 'sent_at' => current_time( 'mysql' ) ], [ 'id' => (int) $id ] );
    }

    private static function next_invoice_seq() {
        global $wpdb;
        $count = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ig_invoices WHERE YEAR(created_at) = YEAR(NOW())" );
        return intval( $count ) + 1;
    }

    /* ------------------------------------------------------------------ */
    /* Stats                                                                */
    /* ------------------------------------------------------------------ */

    public static function get_stats() {
        global $wpdb;
        return [
            'total_clients'  => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ig_clients" ),
            'total_invoices' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ig_invoices" ),
            'total_revenue'  => (float) $wpdb->get_var( "SELECT SUM(total) FROM {$wpdb->prefix}ig_invoices" ),
            'this_month'     => (float) $wpdb->get_var( "SELECT SUM(total) FROM {$wpdb->prefix}ig_invoices WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())" ),
        ];
    }
}
