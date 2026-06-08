/* DE Support Agent – Admin JS */
(function($){
'use strict';

const {ajax_url, nonce, providers} = window.DESA_Admin || {};

/* ── Utility ─────────────────────────────────────── */
function ajax(action, data, cb) {
    $.post(ajax_url, { action, nonce, ...data }, cb, 'json');
}

function openModal(id) { $(id).show(); }
function closeModal(id) { $(id).hide(); }

$(document).on('click', '.desa-modal-close', function(){
    $(this).closest('.desa-modal').hide();
});

// Close modal on backdrop click
$(document).on('click', '.desa-modal', function(e){
    if ($(e.target).is('.desa-modal')) $(this).hide();
});

/* ═══════════════════════════════════════════════════
   FAQs
═══════════════════════════════════════════════════ */
function clearFaqModal() {
    $('#faq-id').val(0);
    $('#faq-question').val('');
    $('#faq-answer').val('');
    $('#faq-category').val('');
    $('#faq-sort').val(0);
    $('#faq-status').val(1);
    $('#desa-faq-modal-title').text('Add FAQ');
}

$(document).on('click', '#desa-add-faq, #desa-add-faq-2', function(){
    clearFaqModal();
    openModal('#desa-faq-modal');
});

$(document).on('click', '.desa-edit-faq', function(){
    const d = $(this).data();
    $('#faq-id').val(d.id);
    $('#faq-question').val(d.question);
    $('#faq-answer').val(d.answer);
    $('#faq-category').val(d.category);
    $('#faq-sort').val(d.sort);
    $('#faq-status').val(d.status);
    $('#desa-faq-modal-title').text('Edit FAQ');
    openModal('#desa-faq-modal');
});

$(document).on('click', '#desa-save-faq', function(){
    const q = $('#faq-question').val().trim();
    const a = $('#faq-answer').val().trim();
    if (!q || !a) return alert('Question and answer are required.');
    $('.desa-saving').show();
    ajax('desa_save_faq', {
        id: $('#faq-id').val(),
        question: q, answer: a,
        category: $('#faq-category').val(),
        sort_order: $('#faq-sort').val(),
        status: $('#faq-status').val(),
    }, function(res){
        $('.desa-saving').hide();
        if (res.success) location.reload();
        else alert('Error: ' + (res.data?.message || 'Unknown error'));
    });
});

$(document).on('click', '.desa-delete-faq', function(){
    if (!confirm('Delete this FAQ?')) return;
    const id = $(this).data('id');
    const $row = $(this).closest('tr');
    ajax('desa_delete_faq', {id}, function(res){
        if (res.success) $row.fadeOut();
    });
});

/* ═══════════════════════════════════════════════════
   Products
═══════════════════════════════════════════════════ */
function clearProductModal() {
    $('#product-id').val(0);
    ['title','description','price','image','url','badge'].forEach(f => $(`#product-${f}`).val(''));
    $('#product-sort').val(0);
    $('#product-status').val(1);
    $('#product-image-preview').html('');
    $('#desa-product-modal-title').text('Add Product');
}

$(document).on('click', '#desa-add-product, #desa-add-product-2', function(){
    clearProductModal();
    openModal('#desa-product-modal');
});

$(document).on('click', '.desa-edit-product', function(){
    const d = $(this).data();
    $('#product-id').val(d.id);
    $('#product-title').val(d.title);
    $('#product-description').val(d.description);
    $('#product-price').val(d.price);
    $('#product-image').val(d.image);
    $('#product-url').val(d.url);
    $('#product-badge').val(d.badge);
    $('#product-sort').val(d.sort);
    $('#product-status').val(d.status);
    if (d.image) $('#product-image-preview').html(`<img src="${d.image}" style="height:60px;border-radius:6px;object-fit:cover">`);
    $('#desa-product-modal-title').text('Edit Product');
    openModal('#desa-product-modal');
});

$(document).on('click', '#desa-save-product', function(){
    const title = $('#product-title').val().trim();
    if (!title) return alert('Title is required.');
    $('.desa-saving').show();
    ajax('desa_save_product', {
        id: $('#product-id').val(),
        title,
        description: $('#product-description').val(),
        price: $('#product-price').val(),
        image_url: $('#product-image').val(),
        product_url: $('#product-url').val(),
        badge: $('#product-badge').val(),
        sort_order: $('#product-sort').val(),
        status: $('#product-status').val(),
    }, function(res){
        $('.desa-saving').hide();
        if (res.success) location.reload();
        else alert('Error: ' + (res.data?.message || 'Unknown'));
    });
});

$(document).on('click', '.desa-delete-product', function(){
    if (!confirm('Delete this product?')) return;
    const id = $(this).data('id');
    const $row = $(this).closest('tr');
    ajax('desa_delete_product', {id}, res => { if (res.success) $row.fadeOut(); });
});

// WP Media uploader
$(document).on('click', '#desa-media-upload', function(e){
    e.preventDefault();
    if (window.desaMediaFrame) { window.desaMediaFrame.open(); return; }
    window.desaMediaFrame = wp.media({title: 'Select Image', button: {text: 'Use Image'}, multiple: false});
    window.desaMediaFrame.on('select', function(){
        const att = window.desaMediaFrame.state().get('selection').first().toJSON();
        $('#product-image').val(att.url);
        $('#product-image-preview').html(`<img src="${att.url}" style="height:60px;border-radius:6px;object-fit:cover">`);
    });
    window.desaMediaFrame.open();
});

/* ═══════════════════════════════════════════════════
   Quick Links
═══════════════════════════════════════════════════ */
$(document).on('click', '#desa-add-ql', function(){
    $('#ql-id').val(0);
    ['label','icon','url'].forEach(f => $(`#ql-${f}`).val(''));
    $('#ql-icon').val('link');
    $('#ql-sort').val(0); $('#ql-status').val(1);
    $('#ql-type').val('tab').trigger('change');
    openModal('#desa-ql-modal');
});

$(document).on('click', '.desa-edit-ql', function(){
    const d = $(this).data();
    $('#ql-id').val(d.id);
    $('#ql-label').val(d.label);
    $('#ql-icon').val(d.icon);
    $('#ql-type').val(d.type).trigger('change');
    if (d.type === 'tab') $('#ql-tab').val(d.value);
    else $('#ql-url').val(d.value);
    $('#ql-sort').val(d.sort);
    $('#ql-status').val(d.status);
    openModal('#desa-ql-modal');
});

$(document).on('change', '#ql-type', function(){
    const isUrl = $(this).val() === 'url';
    $('#ql-tab-wrap').toggle(!isUrl);
    $('#ql-url-wrap').toggle(isUrl);
});

$(document).on('click', '#desa-save-ql', function(){
    const label = $('#ql-label').val().trim();
    if (!label) return alert('Label is required.');
    const type = $('#ql-type').val();
    const value = type === 'tab' ? $('#ql-tab').val() : $('#ql-url').val();
    ajax('desa_save_quick_link', {
        id: $('#ql-id').val(), label,
        icon: $('#ql-icon').val(),
        link_type: type, link_value: value,
        sort_order: $('#ql-sort').val(),
        status: $('#ql-status').val(),
    }, res => { if (res.success) location.reload(); });
});

$(document).on('click', '.desa-delete-ql', function(){
    if (!confirm('Delete this link?')) return;
    ajax('desa_delete_quick_link', {id: $(this).data('id')}, function(res){
        if (res.success) location.reload();
    });
});

/* ═══════════════════════════════════════════════════
   Settings Page
═══════════════════════════════════════════════════ */

// Provider tab switching
$(document).on('click', '.desa-provider-tab', function(){
    const provider = $(this).data('provider');
    $('.desa-provider-tab').removeClass('active');
    $(this).addClass('active');
    $('#desa_ai_provider').val(provider);
    $('.desa-provider-panel').hide();
    $(`#panel-${provider}`).show();
});

// Custom model toggle
$(document).on('change', '.desa-model-select', function(){
    const provider = $('#desa_ai_provider').val();
    const wrap = $(`#custom-model-wrap-${provider}`);
    wrap.toggle($(this).val() === 'custom');
});

// Test AI
$(document).on('click', '#desa-test-ai', function(){
    const $btn = $(this);
    const $res = $('#desa-test-result');
    $btn.prop('disabled', true).text('Testing…');
    $res.removeClass('ok err').text('');
    $.post(ajax_url, {action: 'desa_test_ai', nonce}, function(res){
        $btn.prop('disabled', false).text('🔌 Test AI Connection');
        if (res.success) {
            $res.addClass('ok').text('✅ ' + res.data.message);
        } else {
            $res.addClass('err').text('❌ ' + (res.data?.message || 'Connection failed'));
        }
    }, 'json');
});

})(jQuery);
