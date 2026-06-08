<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DESA_Admin {

    public function __construct() {
        add_action( 'admin_menu',            [ $this, 'register_menus' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'admin_post_desa_save_settings', [ $this, 'save_settings' ] );
    }

    public function register_menus() {
        add_menu_page(
            'DE Support Agent',
            'Support Agent',
            'manage_options',
            'de-support-agent',
            [ $this, 'page_dashboard' ],
            'dashicons-format-chat',
            58
        );
        add_submenu_page( 'de-support-agent', 'Dashboard',    'Dashboard',    'manage_options', 'de-support-agent',         [ $this, 'page_dashboard' ] );
        add_submenu_page( 'de-support-agent', 'FAQs',         'FAQs',         'manage_options', 'desa-faqs',                [ $this, 'page_faqs' ] );
        add_submenu_page( 'de-support-agent', 'Products',     'Products',     'manage_options', 'desa-products',            [ $this, 'page_products' ] );
        add_submenu_page( 'de-support-agent', 'Quick Links',  'Quick Links',  'manage_options', 'desa-quick-links',         [ $this, 'page_quick_links' ] );
        add_submenu_page( 'de-support-agent', 'Chat History', 'Chat History', 'manage_options', 'desa-chat-history',        [ $this, 'page_chat_history' ] );
        add_submenu_page( 'de-support-agent', 'Settings',     'Settings',     'manage_options', 'desa-settings',            [ $this, 'page_settings' ] );
    }

    public function enqueue_assets( $hook ) {
        if ( strpos( $hook, 'de-support-agent' ) === false && strpos( $hook, 'desa-' ) === false ) return;

        wp_enqueue_style(  'desa-admin', DESA_PLUGIN_URL . 'admin/css/admin.css', [], DESA_VERSION );
        wp_enqueue_script( 'desa-admin', DESA_PLUGIN_URL . 'admin/js/admin.js', [ 'jquery' ], DESA_VERSION, true );
        wp_localize_script( 'desa-admin', 'DESA_Admin', [
            'ajax_url'   => admin_url( 'admin-ajax.php' ),
            'nonce'      => wp_create_nonce( 'desa_admin_nonce' ),
            'providers'  => DESA_AI_Provider::get_providers(),
        ] );
        // Media uploader
        wp_enqueue_media();
    }

    public function save_settings() {
        check_admin_referer( 'desa_settings' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $fields = [
            'desa_widget_title', 'desa_welcome_message', 'desa_brand_color',
            'desa_ai_provider', 'desa_ai_api_key', 'desa_ai_model', 'desa_ai_custom_model',
            'desa_system_prompt', 'desa_chat_placeholder', 'desa_position',
            'desa_ollama_url', 'desa_ai_max_tokens', 'desa_max_history_turns',
        ];
        foreach ( $fields as $f ) {
            if ( isset( $_POST[ $f ] ) ) {
                update_option( $f, sanitize_textarea_field( $_POST[ $f ] ) );
            }
        }
        // Checkboxes
        foreach ( [ 'desa_enable_chat', 'desa_enable_faq', 'desa_enable_products', 'desa_enable_history' ] as $cb ) {
            update_option( $cb, isset( $_POST[ $cb ] ) ? '1' : '0' );
        }

        // If custom model selected, use custom value
        if ( get_option( 'desa_ai_model' ) === 'custom' ) {
            update_option( 'desa_ai_model', sanitize_text_field( $_POST['desa_ai_custom_model'] ?? '' ) );
        }

        wp_redirect( admin_url( 'admin.php?page=desa-settings&saved=1' ) );
        exit;
    }

    // ── Page renderers ────────────────────────────────────────
    public function page_dashboard()    { include DESA_PLUGIN_DIR . 'admin/views/dashboard.php'; }
    public function page_faqs()         { include DESA_PLUGIN_DIR . 'admin/views/faqs.php'; }
    public function page_products()     { include DESA_PLUGIN_DIR . 'admin/views/products.php'; }
    public function page_quick_links()  { include DESA_PLUGIN_DIR . 'admin/views/quick-links.php'; }
    public function page_chat_history() { include DESA_PLUGIN_DIR . 'admin/views/chat-history.php'; }
    public function page_settings()     { include DESA_PLUGIN_DIR . 'admin/views/settings.php'; }
}
