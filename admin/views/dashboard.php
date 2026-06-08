<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<?php
global $wpdb;
$total_faqs     = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}desa_faqs" );
$total_products = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}desa_products" );
$total_sessions = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}desa_sessions" );
$total_messages = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}desa_messages" );
$provider       = get_option( 'desa_ai_provider', 'openrouter' );
$model          = get_option( 'desa_ai_model', '–' );
?>
<div class="wrap desa-wrap">
    <h1><span class="dashicons dashicons-format-chat"></span> DE Support Agent</h1>

    <div class="desa-stats-grid">
        <div class="desa-stat-card">
            <div class="desa-stat-icon" style="background:#eff6ff">💬</div>
            <div class="desa-stat-body">
                <div class="desa-stat-num"><?php echo esc_html( $total_sessions ); ?></div>
                <div class="desa-stat-label">Chat Sessions</div>
            </div>
        </div>
        <div class="desa-stat-card">
            <div class="desa-stat-icon" style="background:#f0fdf4">✉️</div>
            <div class="desa-stat-body">
                <div class="desa-stat-num"><?php echo esc_html( $total_messages ); ?></div>
                <div class="desa-stat-label">Messages Exchanged</div>
            </div>
        </div>
        <div class="desa-stat-card">
            <div class="desa-stat-icon" style="background:#fefce8">❓</div>
            <div class="desa-stat-body">
                <div class="desa-stat-num"><?php echo esc_html( $total_faqs ); ?></div>
                <div class="desa-stat-label">FAQ Entries</div>
            </div>
        </div>
        <div class="desa-stat-card">
            <div class="desa-stat-icon" style="background:#fdf4ff">🛍️</div>
            <div class="desa-stat-body">
                <div class="desa-stat-num"><?php echo esc_html( $total_products ); ?></div>
                <div class="desa-stat-label">Products Shown</div>
            </div>
        </div>
    </div>

    <div class="desa-row">
        <div class="desa-card" style="flex:2">
            <h2>Quick Actions</h2>
            <div class="desa-quick-actions">
                <a href="<?php echo admin_url('admin.php?page=desa-faqs'); ?>" class="desa-action-btn">➕ Add FAQ</a>
                <a href="<?php echo admin_url('admin.php?page=desa-products'); ?>" class="desa-action-btn">📦 Add Product</a>
                <a href="<?php echo admin_url('admin.php?page=desa-settings'); ?>" class="desa-action-btn">⚙️ Settings</a>
                <a href="<?php echo admin_url('admin.php?page=desa-chat-history'); ?>" class="desa-action-btn">📋 Chat History</a>
            </div>
        </div>
        <div class="desa-card" style="flex:1">
            <h2>AI Provider</h2>
            <table class="desa-info-table">
                <tr><th>Provider</th><td><?php echo esc_html( ucfirst( $provider ) ); ?></td></tr>
                <tr><th>Model</th><td style="word-break:break-all"><?php echo esc_html( $model ); ?></td></tr>
                <tr><th>Chat</th><td><?php echo get_option('desa_enable_chat') ? '✅ On' : '❌ Off'; ?></td></tr>
                <tr><th>FAQ</th><td><?php echo get_option('desa_enable_faq') ? '✅ On' : '❌ Off'; ?></td></tr>
                <tr><th>Products</th><td><?php echo get_option('desa_enable_products') ? '✅ On' : '❌ Off'; ?></td></tr>
            </table>
            <a href="<?php echo admin_url('admin.php?page=desa-settings'); ?>" class="button button-primary" style="margin-top:12px">Configure AI</a>
        </div>
    </div>

    <div class="desa-card">
        <h2>Recent Chat Sessions</h2>
        <?php $sessions = DESA_DB::get_all_sessions( 5 ); ?>
        <?php if ( $sessions ) : ?>
        <table class="widefat striped">
            <thead><tr><th>Session</th><th>User</th><th>Messages</th><th>Last Active</th><th></th></tr></thead>
            <tbody>
            <?php foreach ( $sessions as $s ) : ?>
            <tr>
                <td><code><?php echo esc_html( substr( $s->session_id, 0, 16 ) . '…' ); ?></code></td>
                <td><?php echo $s->user_id ? get_userdata( $s->user_id )->display_name : '<em>Guest</em>'; ?></td>
                <td><?php echo esc_html( $s->message_count ); ?></td>
                <td><?php echo esc_html( human_time_diff( strtotime( $s->last_at ), time() ) . ' ago' ); ?></td>
                <td><a href="<?php echo admin_url( 'admin.php?page=desa-chat-history&session=' . $s->session_id ); ?>">View</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No chat sessions yet. The widget is live on your site front end!</p>
        <?php endif; ?>
    </div>
</div>
