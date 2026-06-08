<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DESA_Activator {

    public static function activate() {
        self::create_tables();
        self::insert_defaults();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }

    private static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // FAQs
        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}desa_faqs (
            id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            question   TEXT NOT NULL,
            answer     LONGTEXT NOT NULL,
            category   VARCHAR(100) DEFAULT '',
            sort_order INT DEFAULT 0,
            status     TINYINT DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;" );

        // Products showcase
        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}desa_products (
            id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            title       VARCHAR(255) NOT NULL,
            description LONGTEXT DEFAULT '',
            price       VARCHAR(50) DEFAULT '',
            image_url   VARCHAR(500) DEFAULT '',
            product_url VARCHAR(500) DEFAULT '',
            badge       VARCHAR(100) DEFAULT '',
            sort_order  INT DEFAULT 0,
            status      TINYINT DEFAULT 1,
            created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;" );

        // Chat sessions
        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}desa_sessions (
            id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            session_id VARCHAR(64) NOT NULL UNIQUE,
            user_id    BIGINT UNSIGNED DEFAULT 0,
            user_email VARCHAR(255) DEFAULT '',
            user_name  VARCHAR(255) DEFAULT '',
            started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            last_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY session_id (session_id)
        ) $charset;" );

        // Chat messages
        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}desa_messages (
            id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            session_id VARCHAR(64) NOT NULL,
            role       ENUM('user','assistant') NOT NULL,
            content    LONGTEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY session_id (session_id)
        ) $charset;" );

        // Quick links / menu items
        dbDelta( "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}desa_quick_links (
            id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            label      VARCHAR(255) NOT NULL,
            icon       VARCHAR(50) DEFAULT 'link',
            link_type  ENUM('url','tab') DEFAULT 'tab',
            link_value VARCHAR(500) DEFAULT '',
            sort_order INT DEFAULT 0,
            status     TINYINT DEFAULT 1,
            PRIMARY KEY (id)
        ) $charset;" );
    }

    private static function insert_defaults() {
        // Only insert if fresh install
        if ( get_option( 'desa_installed' ) ) return;

        global $wpdb;

        // Default settings
        $defaults = [
            'desa_widget_title'        => 'Support',
            'desa_welcome_message'     => 'Hi there! 👋 How can I help you today?',
            'desa_brand_color'         => '#2563eb',
            'desa_ai_provider'         => 'openrouter',
            'desa_ai_model'            => 'mistralai/mistral-7b-instruct:free',
            'desa_ai_api_key'          => '',
            'desa_system_prompt'       => 'You are a friendly and knowledgeable customer support assistant. Be concise, helpful, and professional. If you don\'t know something, say so honestly.',
            'desa_enable_chat'         => '1',
            'desa_enable_faq'          => '1',
            'desa_enable_products'     => '1',
            'desa_enable_history'      => '1',
            'desa_position'            => 'bottom-right',
            'desa_chat_placeholder'    => 'Type your message...',
            'desa_max_history_turns'   => 10,
        ];
        foreach ( $defaults as $key => $value ) {
            add_option( $key, $value );
        }

        // Sample FAQ
        $wpdb->insert( $wpdb->prefix . 'desa_faqs', [
            'question'   => 'What is your return policy?',
            'answer'     => 'We offer a 30-day hassle-free return policy. Items must be unused and in original packaging.',
            'category'   => 'Orders',
            'sort_order' => 1,
            'status'     => 1,
        ] );
        $wpdb->insert( $wpdb->prefix . 'desa_faqs', [
            'question'   => 'How long does shipping take?',
            'answer'     => 'Standard shipping takes 5–7 business days. Express shipping (2–3 days) is also available at checkout.',
            'category'   => 'Shipping',
            'sort_order' => 2,
            'status'     => 1,
        ] );

        // Sample quick links
        $links = [
            [ 'label' => 'Chat with Us',   'icon' => 'message-circle', 'link_type' => 'tab', 'link_value' => 'chat',     'sort_order' => 1 ],
            [ 'label' => 'Browse FAQs',    'icon' => 'help-circle',    'link_type' => 'tab', 'link_value' => 'faq',      'sort_order' => 2 ],
            [ 'label' => 'Our Products',   'icon' => 'shopping-bag',   'link_type' => 'tab', 'link_value' => 'products', 'sort_order' => 3 ],
        ];
        foreach ( $links as $link ) {
            $wpdb->insert( $wpdb->prefix . 'desa_quick_links', array_merge( $link, [ 'status' => 1 ] ) );
        }

        update_option( 'desa_installed', DESA_VERSION );
    }
}
