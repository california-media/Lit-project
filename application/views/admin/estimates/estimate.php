<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php
            echo form_open($this->uri->uri_string(), ['id' => 'estimate-form', 'class' => '_transaction_form estimate-form']);
            if (isset($estimate)) {
                echo form_hidden('isedit');
            }
            ?>
            <div class="col-md-12">
                <h4
                    class="tw-mt-0 tw-font-bold tw-text-lg tw-text-neutral-700 tw-flex tw-items-center tw-space-x-2">
                    <span>
                        <?php echo e( isset($estimate) ? format_estimate_number($estimate) : _l('create_new_estimate')); ?>
                    </span>
                    <?php echo isset($estimate) ? format_estimate_status($estimate->status) : ''; ?>
                </h4>
                <?php $this->load->view('admin/estimates/estimate_template'); ?>
            </div>
            <?php echo form_close(); ?>
            <?php $this->load->view('admin/invoice_items/item'); ?>
        </div>
    </div>
</div>
</div>
<?php init_tail(); ?>
<script>
$(function() {
    validate_estimate_form();
    // Init accountacy currency symbol
    init_currency();
    // Project ajax search
    init_ajax_project_search_by_customer_id();
    // Maybe items ajax search
    init_ajax_search('items', '#item_select.ajax-search', undefined, admin_url + 'items/search');

    // Predefined terms for auto-fill
    var predefinedEventTerms    = <?php echo json_encode(get_option('predefined_terms_invoice')); ?>;
    var predefinedRegularTerms  = <?php echo json_encode(get_option('predefined_terms_estimate')); ?>;

    // Event toggle — show/hide event terms + auto-fill from predefined settings
    var eventTermsEditorInited = <?php echo (isset($estimate) && $estimate->is_event == 1) ? 'true' : 'false'; ?>;
    $('#is_event').on('change', function() {
        if ($(this).is(':checked')) {
            $('#event_terms_wrapper').show();
            if (!eventTermsEditorInited) {
                init_editor('#event_terms');
                eventTermsEditorInited = true;
                // Auto-fill event terms from predefined setting (only on first open / empty)
                setTimeout(function() {
                    var ed = tinymce.get('event_terms');
                    if (ed && ed.getContent() === '' && predefinedEventTerms !== '') {
                        ed.setContent(predefinedEventTerms.replace(/\\n/g, '<br>'));
                    }
                }, 400);
            }
        } else {
            $('#event_terms_wrapper').hide();
        }
    });
});
</script>
</body>

</html>
