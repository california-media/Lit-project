<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Companies extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('companies_model');
    }

    /* List all companies */
    public function index()
    {
        if (!is_admin()) {
            access_denied('companies');
        }
        if ($this->input->is_ajax_request()) {
            $this->app->get_table_data('companies');
        }
        $data['companies_list'] = $this->companies_model->get();
        $data['title']         = _l('title_companies');
        $this->load->view('admin/companies/manage', $data);
    }

    /* Add new company or edit existing */
    public function company($id = '')
    {
        if (!is_admin()) {
            access_denied('companies');
        }

        if ($this->input->post()) {
            $data = $this->input->post();

            if ($id == '') {

                $id = $this->companies_model->add($data);
                if ($id) {
                    handle_company_logo_image_upload($id);
                    handle_company_stamp_image_upload($id);
                    set_alert('success', _l('added_successfully', _l('company_added_title')));
                    redirect(admin_url('companies'));
                }
            }
            else {
                handle_company_logo_image_upload($id);
                handle_company_stamp_image_upload($id);
                $response = $this->companies_model->update($data, $id);
                if ($response == true) {
                    set_alert('success', _l('updated_successfully', _l('company_added_title')));
                }
                redirect(admin_url('companies'));
            }
        }
        if ($id == '') {
            $title = _l('add_new', _l('new_company'));
        } 
        else {
            $company = $this->companies_model->get($id);
            if (!$company) {
                blank_page('Company Not Found', 'danger');
            }
            $data['company']            = $company;
            $title                      = 'Update - '.$company->name;
        }
        $data['title']         = $title;

        $this->load->view('admin/companies/company', $data);
    }

    public function delete()
    {
        if (!is_admin() && is_admin($this->input->post('id'))) {
            die('Busted, you can\'t delete administrators');
        }

        if (has_permission('staff', '', 'delete')) {
            $success = $this->staff_model->delete($this->input->post('id'), $this->input->post('transfer_data_to'));
            if ($success) {
                set_alert('success', _l('deleted', _l('staff_member')));
            }
        }

        redirect(admin_url('staff'));
    }

    /* Remove staff profile image / ajax */
    public function remove_company_logo_image($id = '')
    {
        $company = $this->companies_model->get($id);
        if (file_exists(get_upload_path_by_type('companies') . $company->company_logo)) {
            unlink(get_upload_path_by_type('companies') . $company->company_logo);
        }
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'companies', [
            'company_logo' => null,
        ]);

        redirect(admin_url('companies/company/' . $id));
    }

    public function remove_company_stamp_image($id = '')
    {
        $company = $this->companies_model->get($id);
        if (file_exists(get_upload_path_by_type('companies') . $company->company_stamp)) {
            unlink(get_upload_path_by_type('companies') . $company->company_stamp);
        }
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'companies', [
            'company_stamp' => null,
        ]);

        redirect(admin_url('companies/company/' . $id));
    }

}
