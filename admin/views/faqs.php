<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap desa-wrap">
    <h1>FAQs <button class="page-title-action" id="desa-add-faq">+ Add FAQ</button></h1>

    <!-- Modal -->
    <div id="desa-faq-modal" class="desa-modal" style="display:none">
        <div class="desa-modal-box">
            <div class="desa-modal-header">
                <h2 id="desa-faq-modal-title">Add FAQ</h2>
                <button class="desa-modal-close">✕</button>
            </div>
            <div class="desa-modal-body">
                <input type="hidden" id="faq-id" value="0">
                <div class="desa-field">
                    <label>Question *</label>
                    <input type="text" id="faq-question" class="regular-text" placeholder="What is your return policy?">
                </div>
                <div class="desa-field">
                    <label>Answer *</label>
                    <textarea id="faq-answer" rows="5" class="large-text" placeholder="Write the full answer here..."></textarea>
                </div>
                <div class="desa-row" style="gap:12px">
                    <div class="desa-field" style="flex:1">
                        <label>Category</label>
                        <input type="text" id="faq-category" class="regular-text" placeholder="e.g. Shipping, Returns">
                    </div>
                    <div class="desa-field" style="flex:1">
                        <label>Sort Order</label>
                        <input type="number" id="faq-sort" value="0" class="small-text">
                    </div>
                    <div class="desa-field" style="flex:1">
                        <label>Status</label>
                        <select id="faq-status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="desa-modal-footer">
                <button class="button button-primary" id="desa-save-faq">Save FAQ</button>
                <button class="button desa-modal-close">Cancel</button>
                <span class="desa-saving" style="display:none">Saving…</span>
            </div>
        </div>
    </div>

    <div class="desa-card">
        <?php $faqs = DESA_DB::get_faqs( null ); ?>
        <?php if ( $faqs ) : ?>
        <table class="widefat striped" id="desa-faqs-table">
            <thead><tr><th>#</th><th>Question</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ( $faqs as $faq ) : ?>
            <tr data-id="<?php echo $faq->id; ?>">
                <td><?php echo esc_html( $faq->id ); ?></td>
                <td>
                    <strong><?php echo esc_html( $faq->question ); ?></strong>
                    <p class="description" style="margin:4px 0 0"><?php echo esc_html( substr( strip_tags( $faq->answer ), 0, 100 ) ) . '…'; ?></p>
                </td>
                <td><?php echo esc_html( $faq->category ?: '—' ); ?></td>
                <td><?php echo $faq->status ? '<span class="desa-badge active">Active</span>' : '<span class="desa-badge inactive">Inactive</span>'; ?></td>
                <td>
                    <button class="button button-small desa-edit-faq"
                        data-id="<?php echo $faq->id; ?>"
                        data-question="<?php echo esc_attr( $faq->question ); ?>"
                        data-answer="<?php echo esc_attr( $faq->answer ); ?>"
                        data-category="<?php echo esc_attr( $faq->category ); ?>"
                        data-sort="<?php echo esc_attr( $faq->sort_order ); ?>"
                        data-status="<?php echo esc_attr( $faq->status ); ?>"
                    >Edit</button>
                    <button class="button button-small button-link-delete desa-delete-faq" data-id="<?php echo $faq->id; ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="desa-empty">No FAQs yet. <button class="button" id="desa-add-faq-2">Add your first FAQ →</button></div>
        <?php endif; ?>
    </div>
</div>
