<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
            <?php echo form_open_multipart($this->uri->uri_string(), ['class' => 'company-form', 'autocomplete' => 'off']); ?>
            <div class="col-md-8 col-md-offset-2" id="small-table">
                <h4 class="tw-my-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                        <?php echo $title; ?>
                    </h4>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="tab_staff_profile">
                                <?php if ((isset($company) && $company->company_logo == null) || !isset($company)) { ?>
                                <div class="form-group">
                                    <label for="profile_image" class="profile-image"><?php echo _l('company_edit_profile_image'); ?></label>
                                    <input type="file" name="company_logo" class="form-control" id="company_logo">
                                </div>
                                <?php } ?>
                                <?php if (isset($company) && $company->company_logo != null) { ?>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <img src="<?php echo COMPANIES_FOLDER_VIEW.$company->company_logo;  ?>" class="img img-responsive" style="width:20%;">
                                        </div>
                                        <div class="col-md-3 text-right">
                                            <a
                                                href="<?php echo admin_url('companies/remove_company_logo_image/' . $company->id); ?>"><i
                                                    class="fa fa-remove"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if ((isset($company) && $company->company_stamp == null) || !isset($company)) { ?>
                                <div class="form-group">
                                    <label for="company_stamp" class="profile-image"><?php echo _l('company_edit_stamp_image'); ?></label>
                                    <input type="file" name="company_stamp" class="form-control" id="company_stamp">
                                </div>
                                <?php } ?>
                                <?php if (isset($company) && $company->company_stamp != null) { ?>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <img src="<?php echo COMPANIES_FOLDER_VIEW.$company->company_stamp;  ?>" class="img img-responsive" style="width:20%;">
                                        </div>
                                        <div class="col-md-3 text-right">
                                            <a
                                                href="<?php echo admin_url('companies/remove_company_stamp_image/' . $company->id); ?>"><i
                                                    class="fa fa-remove"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php $value = (isset($company) ? $company->name : ''); ?>
                                <?php $attrs = (isset($company) ? [] : ['autofocus' => true]); ?>
                                <?php echo render_input('name', 'company_add_edit_name', $value, 'text', $attrs); ?>

                                <?php $value = (isset($company) ? $company->company_ref : ''); ?>
                                <?php echo render_input('company_ref', 'company_add_edit_ref', $value); ?>
                                
                                <?php $value = (isset($company) ? $company->bank_details : ''); ?>
                                <?php echo render_textarea('bank_details', 'company_add_edit_bank', $value); ?>
                                
                                <?php $value = (isset($company) ? $company->phonenumber : ''); ?>
                                <?php echo render_input('phonenumber', 'company_add_edit_phone', $value); ?>

                                <?php $value = (isset($company) ? $company->trn : ''); ?>
                                <?php echo render_input('trn', 'company_add_edit_trn', $value); ?>

                                <?php $value = (isset($company) ? $company->email : ''); ?>
                                <?php echo render_input('email', 'company_add_edit_email', $value, 'email'); ?>

                                <?php $value = (isset($company) ? $company->address : ''); ?>
                                <?php echo render_input('address', 'company_add_edit_address', $value);?>

                                <?php $value = (isset($company) ? $company->city : ''); ?>
                                <?php echo render_input('city', 'company_add_edit_city', $value); ?>
                                
                                <?php $value = (isset($company) ? $company->country : ''); ?>
                                <?php echo render_input('country', 'company_add_edit_country', $value, 'text'); ?>

                                <?php $value = (isset($company) ? $company->pdf_header : ''); ?>
                                <?php echo render_color_picker('pdf_header', _l('settings_pdf_table_heading_color'),$value); ?>

                                <?php $value = (isset($company) ? $company->pdf_text : ''); ?>
                                <?php echo render_color_picker('pdf_text', _l('settings_pdf_table_heading_text_color'), $value); ?>
                                
                                <?php $value = (isset($company) ? $company->pdf_logo : ''); ?>
                                <?php echo render_input('pdf_logo', 'pdf_logo_width', $value, 'number'); ?>

                                <?php $value = (isset($company) ? $company->pdf_invoice_title : ''); ?>
                                <?php echo render_input('pdf_invoice_title', 'company_invoice_title', $value); ?>

                                <?php $value = (isset($company) ? $company->pay_title : ''); ?>
                                <?php echo render_input('pay_title', 'settings_paymentmethod_mode_label', $value); ?>

                                <hr />
                                <?php $value = (isset($company) ? $company->company_info_format : ''); ?>
                                <?php echo render_textarea('company_info_format', 'company_info_format', clear_textarea_breaks($value), ['rows' => 8, 'style' => 'line-height:20px;']); ?>
                                <p>
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{company_name}</a>
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{address}</a>,
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">
                                    {city}</a>,
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{country}</a>,
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{phone}</a>,
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{vat_number}</a>,
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{vat_number_with_label}</a>,
                                    <a href="#" class="company-textarea-merge-field" data-to="company_info_format">{email}</a>
                                </p>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="btn-bottom-toolbar text-right">
                <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
            </div>
            <?php echo form_close(); ?>
        </div>
        <div class="btn-bottom-pusher"></div>
    </div>
    <?php init_tail(); ?>
    <script>
    $(function() {

        appValidateForm($('.company-form'), {
            name: 'required',
            company_ref: 'required',
            phonenumber: 'required',
            trn: 'required',
            address: 'required',
            city: 'required',
            bank_details: 'required',
            country: 'required',
            company_info_format: 'required',
            pdf_header: 'required',
            pdf_text: 'required',
            pdf_logo: 'required',
            pdf_invoice_title: 'required',
            pdf_text: 'required',
            pdf_logo: 'required',
            pdf_invoice_title: 'required'
            // password: {
            //     required: {
            //         depends: function(element) {
            //             return ($('input[name="isedit"]').length == 0) ? true : false
            //         }
            //     }
            // }
        });
    });
    </script>
    </body>

    </html>
