<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DESA_Ajax {

    public function __construct() {
        // Chat
        add_action( 'wp_ajax_desa_chat',        [ $this, 'handle_chat' ] );
        add_action( 'wp_ajax_nopriv_desa_chat', [ $this, 'handle_chat' ] );

        // Load data for widget
        add_action( 'wp_ajax_desa_get_widget_data',        [ $this, 'get_widget_data' ] );
        add_action( 'wp_ajax_nopriv_desa_get_widget_data', [ $this, 'get_widget_data' ] );

        // Admin AJAX
        add_action( 'wp_ajax_desa_save_faq',         [ $this, 'save_faq' ] );
        add_action( 'wp_ajax_desa_delete_faq',        [ $this, 'delete_faq' ] );
        add_action( 'wp_ajax_desa_save_product',      [ $this, 'save_product' ] );
        add_action( 'wp_ajax_desa_delete_product',    [ $this, 'delete_product' ] );
        add_action( 'wp_ajax_desa_save_quick_link',   [ $this, 'save_quick_link' ] );
        add_action( 'wp_ajax_desa_delete_quick_link', [ $this, 'delete_quick_link' ] );
        add_action( 'wp_ajax_desa_test_ai',           [ $this, 'test_ai' ] );
    }

    // ── Chat ─────────────────────────────────────────────────
    public function handle_chat() {
        check_ajax_referer( 'desa_nonce', 'nonce' );

        $message    = sanitize_text_field( $_POST['message'] ?? '' );
        $session_id = sanitize_text_field( $_POST['session_id'] ?? '' );

        if ( ! $message || ! $session_id ) {
            wp_send_json_error( [ 'message' => 'Invalid request.' ] );
        }

        DESA_DB::get_or_create_session( $session_id );
        DESA_DB::save_message( $session_id, 'user', $message );

        // Build history for AI
        $max_turns = intval( get_option( 'desa_max_history_turns', 10 ) ) * 2;
        $history   = DESA_DB::get_history( $session_id, $max_turns );

        $messages = [];
        foreach ( $history as $row ) {
            $messages[] = [ 'role' => $row->role, 'content' => $row->content ];
        }

        $ai       = new DESA_AI_Provider();
        $response = $ai->get_response( $messages );

        if ( is_wp_error( $response ) ) {
            wp_send_json_error( [ 'message' => $response->get_error_message() ] );
        }

        DESA_DB::save_message( $session_id, 'assistant', $response );
        wp_send_json_success( [ 'message' => $response ] );
    }

    // ── Widget data ───────────────────────────────────────────
    public function get_widget_data() {
        check_ajax_referer( 'desa_nonce', 'nonce' );

        wp_send_json_success( [
            'faqs'        => DESA_DB::get_faqs( 1 ),
            'products'    => DESA_DB::get_products( 1 ),
            'quick_links' => DESA_DB::get_quick_links( 1 ),
        ] );
    }

    // ── FAQ CRUD ─────────────────────────────────────────────
    public function save_faq() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        $id     = intval( $_POST['id'] ?? 0 );
        $result = DESA_DB::save_faq( $_POST, $id );
        wp_send_json_success( [ 'id' => $result ] );
    }

    public function delete_faq() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        DESA_DB::delete_faq( intval( $_POST['id'] ?? 0 ) );
        wp_send_json_success();
    }

    // ── Product CRUD ──────────────────────────────────────────
    public function save_product() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        $id     = intval( $_POST['id'] ?? 0 );
        $result = DESA_DB::save_product( $_POST, $id );
        wp_send_json_success( [ 'id' => $result ] );
    }

    public function delete_product() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        DESA_DB::delete_product( intval( $_POST['id'] ?? 0 ) );
        wp_send_json_success();
    }

    // ── Quick Links CRUD ──────────────────────────────────────
    public function save_quick_link() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        $id     = intval( $_POST['id'] ?? 0 );
        $result = DESA_DB::save_quick_link( $_POST, $id );
        wp_send_json_success( [ 'id' => $result ] );
    }

    public function delete_quick_link() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        DESA_DB::delete_quick_link( intval( $_POST['id'] ?? 0 ) );
        wp_send_json_success();
    }

    // ── Test AI connection ────────────────────────────────────
    public function test_ai() {
        check_ajax_referer( 'desa_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_send_json_error();

        $ai     = new DESA_AI_Provider();
        $result = $ai->get_response( [ [ 'role' => 'user', 'content' => 'Say "Connection successful!" and nothing else.' ] ] );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( [ 'message' => $result->get_error_message() ] );
        }
        wp_send_json_success( [ 'message' => $result ] );
    }
}
