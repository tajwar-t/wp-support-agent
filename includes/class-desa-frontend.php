<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DESA_Frontend {

    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'wp_footer',          [ $this, 'render_widget' ] );
    }

    public function enqueue_assets() {
        wp_enqueue_style(  'desa-widget', DESA_PLUGIN_URL . 'public/css/widget.css', [], DESA_VERSION );
        wp_enqueue_script( 'desa-widget', DESA_PLUGIN_URL . 'public/js/widget.js', [ 'jquery' ], DESA_VERSION, true );

        // Generate or retrieve a session ID per browser session
        $session_id = '';  // generated client-side via JS localStorage

        wp_localize_script( 'desa-widget', 'DESA', [
            'ajax_url'        => admin_url( 'admin-ajax.php' ),
            'nonce'           => wp_create_nonce( 'desa_nonce' ),
            'brand_color'     => get_option( 'desa_brand_color',       '#2563eb' ),
            'position'        => get_option( 'desa_position',           'bottom-right' ),
            'welcome'         => get_option( 'desa_welcome_message',    'Hi! How can I help?' ),
            'title'           => get_option( 'desa_widget_title',       'Support' ),
            'placeholder'     => get_option( 'desa_chat_placeholder',   'Type your message...' ),
            'enable_chat'     => get_option( 'desa_enable_chat',        '1' ),
            'enable_faq'      => get_option( 'desa_enable_faq',         '1' ),
            'enable_products' => get_option( 'desa_enable_products',    '1' ),
        ] );
    }

    public function render_widget() {
        // Minimal HTML shell; JS builds the full UI
        echo '<div id="desa-widget-root"></div>';
    }
}
