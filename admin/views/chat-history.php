<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap desa-wrap">
    <h1>Chat History</h1>

    <?php if ( isset( $_GET['session'] ) ) :
        $session_id = sanitize_text_field( $_GET['session'] );
        $messages   = DESA_DB::get_session_messages( $session_id );
    ?>
        <a href="<?php echo admin_url( 'admin.php?page=desa-chat-history' ); ?>" class="button" style="margin-bottom:16px">← Back to all sessions</a>
        <div class="desa-card">
            <h2>Session: <code><?php echo esc_html( $session_id ); ?></code></h2>
            <div class="desa-chat-transcript">
                <?php foreach ( $messages as $msg ) : ?>
                <div class="desa-transcript-msg <?php echo $msg->role === 'user' ? 'user' : 'assistant'; ?>">
                    <span class="desa-transcript-role"><?php echo $msg->role === 'user' ? '👤 User' : '🤖 Assistant'; ?></span>
                    <div class="desa-transcript-bubble"><?php echo nl2br( esc_html( $msg->content ) ); ?></div>
                    <span class="desa-transcript-time"><?php echo esc_html( $msg->created_at ); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php else :
        $sessions = DESA_DB::get_all_sessions( 50 );
    ?>
        <div class="desa-card">
            <?php if ( $sessions ) : ?>
            <table class="widefat striped">
                <thead><tr><th>Session ID</th><th>User</th><th>Messages</th><th>Started</th><th>Last Active</th><th></th></tr></thead>
                <tbody>
                <?php foreach ( $sessions as $s ) : ?>
                <tr>
                    <td><code><?php echo esc_html( substr( $s->session_id, 0, 20 ) . '…' ); ?></code></td>
                    <td><?php echo $s->user_id ? esc_html( get_userdata( $s->user_id )->display_name ) : '<em>Guest</em>'; ?></td>
                    <td><?php echo esc_html( $s->message_count ); ?></td>
                    <td><?php echo esc_html( $s->started_at ); ?></td>
                    <td><?php echo esc_html( human_time_diff( strtotime( $s->last_at ), time() ) . ' ago' ); ?></td>
                    <td><a href="<?php echo admin_url( 'admin.php?page=desa-chat-history&session=' . rawurlencode( $s->session_id ) ); ?>" class="button button-small">View</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="desa-empty">No chat sessions yet.</div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
