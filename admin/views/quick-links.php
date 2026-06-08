<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap desa-wrap">
    <h1>Quick Links <button class="page-title-action" id="desa-add-ql">+ Add Link</button></h1>
    <p class="description" style="margin-bottom:16px">Quick links appear on the widget home screen as shortcut buttons for visitors.</p>

    <!-- Modal -->
    <div id="desa-ql-modal" class="desa-modal" style="display:none">
        <div class="desa-modal-box">
            <div class="desa-modal-header">
                <h2>Quick Link</h2>
                <button class="desa-modal-close">✕</button>
            </div>
            <div class="desa-modal-body">
                <input type="hidden" id="ql-id" value="0">
                <div class="desa-field">
                    <label>Label *</label>
                    <input type="text" id="ql-label" class="regular-text" placeholder="e.g. Browse FAQs">
                </div>
                <div class="desa-field">
                    <label>Icon (Feather icon name)</label>
                    <input type="text" id="ql-icon" class="regular-text" placeholder="help-circle">
                    <p class="description">Any icon from <a href="https://feathericons.com" target="_blank">feathericons.com</a></p>
                </div>
                <div class="desa-field">
                    <label>Action Type</label>
                    <select id="ql-type">
                        <option value="tab">Open Tab (chat, faq, products)</option>
                        <option value="url">Open URL</option>
                    </select>
                </div>
                <div class="desa-field" id="ql-tab-wrap">
                    <label>Tab</label>
                    <select id="ql-tab">
                        <option value="chat">Chat</option>
                        <option value="faq">FAQ</option>
                        <option value="products">Products</option>
                    </select>
                </div>
                <div class="desa-field" id="ql-url-wrap" style="display:none">
                    <label>URL</label>
                    <input type="url" id="ql-url" class="regular-text" placeholder="https://...">
                </div>
                <div class="desa-row" style="gap:12px">
                    <div class="desa-field" style="flex:1">
                        <label>Sort Order</label>
                        <input type="number" id="ql-sort" value="0" class="small-text">
                    </div>
                    <div class="desa-field" style="flex:1">
                        <label>Status</label>
                        <select id="ql-status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="desa-modal-footer">
                <button class="button button-primary" id="desa-save-ql">Save</button>
                <button class="button desa-modal-close">Cancel</button>
            </div>
        </div>
    </div>

    <div class="desa-card">
        <?php $links = DESA_DB::get_quick_links( null ); ?>
        <?php if ( $links ) : ?>
        <table class="widefat striped">
            <thead><tr><th>Icon</th><th>Label</th><th>Type</th><th>Value</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ( $links as $l ) : ?>
            <tr data-id="<?php echo $l->id; ?>">
                <td><code><?php echo esc_html( $l->icon ); ?></code></td>
                <td><?php echo esc_html( $l->label ); ?></td>
                <td><?php echo $l->link_type === 'tab' ? 'Tab' : 'URL'; ?></td>
                <td><code><?php echo esc_html( $l->link_value ); ?></code></td>
                <td><?php echo $l->status ? '<span class="desa-badge active">Active</span>' : '<span class="desa-badge inactive">Inactive</span>'; ?></td>
                <td>
                    <button class="button button-small desa-edit-ql"
                        data-id="<?php echo $l->id; ?>"
                        data-label="<?php echo esc_attr( $l->label ); ?>"
                        data-icon="<?php echo esc_attr( $l->icon ); ?>"
                        data-type="<?php echo esc_attr( $l->link_type ); ?>"
                        data-value="<?php echo esc_attr( $l->link_value ); ?>"
                        data-sort="<?php echo esc_attr( $l->sort_order ); ?>"
                        data-status="<?php echo esc_attr( $l->status ); ?>"
                    >Edit</button>
                    <button class="button button-small button-link-delete desa-delete-ql" data-id="<?php echo $l->id; ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="desa-empty">No quick links yet.</div>
        <?php endif; ?>
    </div>
</div>
