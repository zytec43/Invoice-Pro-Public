<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class IG_Ajax {

    public function __construct() {
        $actions = [ 'ig_get_clients', 'ig_save_client', 'ig_delete_client', 'ig_save_invoice', 'ig_send_invoice', 'ig_save_settings', 'ig_get_stats' ];
        foreach ( $actions as $action ) {
            add_action( "wp_ajax_{$action}", [ $this, str_replace( 'ig_', 'handle_', $action ) ] );
        }
    }

    private function verify() {
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error( 'Unauthorized', 403 );
        check_ajax_referer( 'ig_nonce', 'nonce' );
    }

    public function handle_get_clients() {
        $this->verify();
        wp_send_json_success( IG_DB::get_clients() );
    }

    public function handle_save_client() {
        $this->verify();
        $id = IG_DB::save_client( $_POST );
        wp_send_json_success( [ 'id' => $id, 'message' => 'Client saved.' ] );
    }

    public function handle_delete_client() {
        $this->verify();
        IG_DB::delete_client( intval( $_POST['id'] ) );
        wp_send_json_success( [ 'message' => 'Client deleted.' ] );
    }

    public function handle_save_invoice() {
        $this->verify();
        $invoice = IG_DB::save_invoice( $_POST );
        wp_send_json_success( $invoice );
    }

    public function handle_send_invoice() {
        $this->verify();

        $invoice_id  = intval( $_POST['invoice_id'] );
        $pdf_data    = $_POST['pdf_base64'] ?? '';
        $to_email    = sanitize_email( $_POST['to_email'] ?? '' );
        $subject     = sanitize_text_field( $_POST['subject'] ?? '' );
        $body        = wp_kses_post( $_POST['body'] ?? '' );
        $filename    = sanitize_file_name( $_POST['filename'] ?? 'invoice.pdf' );

        if ( empty( $to_email ) || empty( $pdf_data ) ) {
            wp_send_json_error( 'Missing required fields.' );
        }

        // Decode base64 PDF
        $pdf_binary = base64_decode( preg_replace( '#^data:application/pdf;base64,#', '', $pdf_data ) );

        // Save to temp
        $tmp = wp_tempnam( $filename );
        file_put_contents( $tmp, $pdf_binary );

        $headers = [ 'Content-Type: text/html; charset=UTF-8' ];

        add_action( 'phpmailer_init', function( $mailer ) use ( $tmp, $filename ) {
            $mailer->AddAttachment( $tmp, $filename );
        } );

        $sent = wp_mail( $to_email, $subject, nl2br( esc_html( $body ) ), $headers );

        // Clean up temp file after a short delay (hook fires later)
        register_shutdown_function( function() use ( $tmp ) {
            if ( file_exists( $tmp ) ) @unlink( $tmp );
        } );

        if ( $sent ) {
            IG_DB::mark_sent( $invoice_id );
            wp_send_json_success( [ 'message' => 'Invoice sent successfully to ' . $to_email ] );
        } else {
            wp_send_json_error( 'Email could not be sent. Please check your WordPress mail settings.' );
        }
    }

    public function handle_save_settings() {
        $this->verify();
        $settings = IG_DB::save_settings( $_POST );
        wp_send_json_success( [ 'message' => 'Settings saved.', 'settings' => $settings ] );
    }

    public function handle_get_stats() {
        $this->verify();
        wp_send_json_success( IG_DB::get_stats() );
    }
}
