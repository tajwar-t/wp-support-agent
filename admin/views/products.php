<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="wrap desa-wrap">
    <h1>Products Showcase <button class="page-title-action" id="desa-add-product">+ Add Product</button></h1>

    <!-- Modal -->
    <div id="desa-product-modal" class="desa-modal" style="display:none">
        <div class="desa-modal-box" style="max-width:640px">
            <div class="desa-modal-header">
                <h2 id="desa-product-modal-title">Add Product</h2>
                <button class="desa-modal-close">✕</button>
            </div>
            <div class="desa-modal-body">
                <input type="hidden" id="product-id" value="0">
                <div class="desa-row" style="gap:16px">
                    <div style="flex:1">
                        <div class="desa-field">
                            <label>Title *</label>
                            <input type="text" id="product-title" class="regular-text" placeholder="Product name">
                        </div>
                        <div class="desa-field">
                            <label>Price</label>
                            <input type="text" id="product-price" class="regular-text" placeholder="$29.99">
                        </div>
                        <div class="desa-field">
                            <label>Badge (optional)</label>
                            <input type="text" id="product-badge" class="regular-text" placeholder="New, Sale, Hot…">
                        </div>
                        <div class="desa-field">
                            <label>Product URL</label>
                            <input type="url" id="product-url" class="regular-text" placeholder="https://...">
                        </div>
                    </div>
                    <div style="flex:1">
                        <div class="desa-field">
                            <label>Description</label>
                            <textarea id="product-description" rows="4" class="large-text" placeholder="Short description..."></textarea>
                        </div>
                        <div class="desa-field">
                            <label>Image URL</label>
                            <div style="display:flex;gap:8px">
                                <input type="text" id="product-image" class="regular-text" placeholder="https://...">
                                <button class="button" id="desa-media-upload">Upload</button>
                            </div>
                            <div id="product-image-preview" style="margin-top:8px"></div>
                        </div>
                    </div>
                </div>
                <div class="desa-row" style="gap:12px">
                    <div class="desa-field" style="flex:1">
                        <label>Sort Order</label>
                        <input type="number" id="product-sort" value="0" class="small-text">
                    </div>
                    <div class="desa-field" style="flex:1">
                        <label>Status</label>
                        <select id="product-status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="desa-modal-footer">
                <button class="button button-primary" id="desa-save-product">Save Product</button>
                <button class="button desa-modal-close">Cancel</button>
                <span class="desa-saving" style="display:none">Saving…</span>
            </div>
        </div>
    </div>

    <div class="desa-card">
        <?php $products = DESA_DB::get_products( null ); ?>
        <?php if ( $products ) : ?>
        <table class="widefat striped" id="desa-products-table">
            <thead><tr><th>Image</th><th>Title</th><th>Price</th><th>Badge</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ( $products as $p ) : ?>
            <tr data-id="<?php echo $p->id; ?>">
                <td><?php if ( $p->image_url ) : ?><img src="<?php echo esc_url( $p->image_url ); ?>" width="60" height="60" style="object-fit:cover;border-radius:6px"><?php else: ?>—<?php endif; ?></td>
                <td>
                    <strong><?php echo esc_html( $p->title ); ?></strong>
                    <?php if ( $p->description ) : ?><p class="description" style="margin:4px 0 0"><?php echo esc_html( substr( strip_tags( $p->description ), 0, 80 ) ) . '…'; ?></p><?php endif; ?>
                </td>
                <td><?php echo esc_html( $p->price ?: '—' ); ?></td>
                <td><?php echo $p->badge ? '<span class="desa-badge active">' . esc_html( $p->badge ) . '</span>' : '—'; ?></td>
                <td><?php echo $p->status ? '<span class="desa-badge active">Active</span>' : '<span class="desa-badge inactive">Inactive</span>'; ?></td>
                <td>
                    <button class="button button-small desa-edit-product"
                        data-id="<?php echo $p->id; ?>"
                        data-title="<?php echo esc_attr( $p->title ); ?>"
                        data-description="<?php echo esc_attr( $p->description ); ?>"
                        data-price="<?php echo esc_attr( $p->price ); ?>"
                        data-image="<?php echo esc_attr( $p->image_url ); ?>"
                        data-url="<?php echo esc_attr( $p->product_url ); ?>"
                        data-badge="<?php echo esc_attr( $p->badge ); ?>"
                        data-sort="<?php echo esc_attr( $p->sort_order ); ?>"
                        data-status="<?php echo esc_attr( $p->status ); ?>"
                    >Edit</button>
                    <button class="button button-small button-link-delete desa-delete-product" data-id="<?php echo $p->id; ?>">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="desa-empty">No products yet. <button class="button" id="desa-add-product-2">Add your first product →</button></div>
        <?php endif; ?>
    </div>
</div>
