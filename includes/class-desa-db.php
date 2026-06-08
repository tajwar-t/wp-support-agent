<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DESA_DB {

    // ── FAQs ──────────────────────────────────────────────
    public static function get_faqs( $status = 1 ) {
        global $wpdb;
        $where = ( $status !== null ) ? $wpdb->prepare( 'WHERE status = %d', $status ) : '';
        return $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}desa_faqs $where ORDER BY sort_order ASC, id ASC" );
    }

    public static function get_faq( $id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}desa_faqs WHERE id = %d", $id ) );
    }

    public static function save_faq( $data, $id = 0 ) {
        global $wpdb;
        $fields = [
            'question'   => sanitize_text_field( $data['question'] ?? '' ),
            'answer'     => wp_kses_post( $data['answer'] ?? '' ),
            'category'   => sanitize_text_field( $data['category'] ?? '' ),
            'sort_order' => intval( $data['sort_order'] ?? 0 ),
            'status'     => intval( $data['status'] ?? 1 ),
        ];
        if ( $id ) {
            $wpdb->update( $wpdb->prefix . 'desa_faqs', $fields, [ 'id' => $id ] );
            return $id;
        }
        $wpdb->insert( $wpdb->prefix . 'desa_faqs', $fields );
        return $wpdb->insert_id;
    }

    public static function delete_faq( $id ) {
        global $wpdb;
        return $wpdb->delete( $wpdb->prefix . 'desa_faqs', [ 'id' => intval( $id ) ] );
    }

    // ── Products ──────────────────────────────────────────
    public static function get_products( $status = 1 ) {
        global $wpdb;
        $where = ( $status !== null ) ? $wpdb->prepare( 'WHERE status = %d', $status ) : '';
        return $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}desa_products $where ORDER BY sort_order ASC, id ASC" );
    }

    public static function get_product( $id ) {
        global $wpdb;
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}desa_products WHERE id = %d", $id ) );
    }

    public static function save_product( $data, $id = 0 ) {
        global $wpdb;
        $fields = [
            'title'       => sanitize_text_field( $data['title'] ?? '' ),
            'description' => wp_kses_post( $data['description'] ?? '' ),
            'price'       => sanitize_text_field( $data['price'] ?? '' ),
            'image_url'   => esc_url_raw( $data['image_url'] ?? '' ),
            'product_url' => esc_url_raw( $data['product_url'] ?? '' ),
            'badge'       => sanitize_text_field( $data['badge'] ?? '' ),
            'sort_order'  => intval( $data['sort_order'] ?? 0 ),
            'status'      => intval( $data['status'] ?? 1 ),
        ];
        if ( $id ) {
            $wpdb->update( $wpdb->prefix . 'desa_products', $fields, [ 'id' => $id ] );
            return $id;
        }
        $wpdb->insert( $wpdb->prefix . 'desa_products', $fields );
        return $wpdb->insert_id;
    }

    public static function delete_product( $id ) {
        global $wpdb;
        return $wpdb->delete( $wpdb->prefix . 'desa_products', [ 'id' => intval( $id ) ] );
    }

    // ── Quick Links ───────────────────────────────────────
    public static function get_quick_links( $status = 1 ) {
        global $wpdb;
        $where = ( $status !== null ) ? $wpdb->prepare( 'WHERE status = %d', $status ) : '';
        return $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}desa_quick_links $where ORDER BY sort_order ASC, id ASC" );
    }

    public static function save_quick_link( $data, $id = 0 ) {
        global $wpdb;
        $fields = [
            'label'      => sanitize_text_field( $data['label'] ?? '' ),
            'icon'       => sanitize_text_field( $data['icon'] ?? 'link' ),
            'link_type'  => in_array( $data['link_type'] ?? '', [ 'url', 'tab' ] ) ? $data['link_type'] : 'tab',
            'link_value' => sanitize_text_field( $data['link_value'] ?? '' ),
            'sort_order' => intval( $data['sort_order'] ?? 0 ),
            'status'     => intval( $data['status'] ?? 1 ),
        ];
        if ( $id ) {
            $wpdb->update( $wpdb->prefix . 'desa_quick_links', $fields, [ 'id' => $id ] );
            return $id;
        }
        $wpdb->insert( $wpdb->prefix . 'desa_quick_links', $fields );
        return $wpdb->insert_id;
    }

    public static function delete_quick_link( $id ) {
        global $wpdb;
        return $wpdb->delete( $wpdb->prefix . 'desa_quick_links', [ 'id' => intval( $id ) ] );
    }

    // ── Sessions & Messages ───────────────────────────────
    public static function get_or_create_session( $session_id ) {
        global $wpdb;
        $row = $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}desa_sessions WHERE session_id = %s",
            $session_id
        ) );
        if ( ! $row ) {
            $wpdb->insert( $wpdb->prefix . 'desa_sessions', [
                'session_id' => $session_id,
                'user_id'    => get_current_user_id(),
            ] );
        }
        return $session_id;
    }

    public static function save_message( $session_id, $role, $content ) {
        global $wpdb;
        $wpdb->insert( $wpdb->prefix . 'desa_messages', [
            'session_id' => $session_id,
            'role'       => $role,
            'content'    => $content,
        ] );
        $wpdb->query( $wpdb->prepare(
            "UPDATE {$wpdb->prefix}desa_sessions SET last_at = NOW() WHERE session_id = %s",
            $session_id
        ) );
    }

    public static function get_history( $session_id, $limit = 20 ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT role, content FROM {$wpdb->prefix}desa_messages
             WHERE session_id = %s ORDER BY id ASC LIMIT %d",
            $session_id, $limit
        ) );
    }

    public static function get_all_sessions( $limit = 50, $offset = 0 ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT s.*, COUNT(m.id) as message_count
             FROM {$wpdb->prefix}desa_sessions s
             LEFT JOIN {$wpdb->prefix}desa_messages m ON m.session_id = s.session_id
             GROUP BY s.id ORDER BY s.last_at DESC LIMIT %d OFFSET %d",
            $limit, $offset
        ) );
    }

    public static function get_session_messages( $session_id ) {
        global $wpdb;
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}desa_messages WHERE session_id = %s ORDER BY id ASC",
            $session_id
        ) );
    }
}
