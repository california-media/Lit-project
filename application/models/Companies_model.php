<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Companies_model extends App_Model
{
	public function get($id = '', $where = [])
	{
		$this->db->reset_query(); $this->db->cache_off();
		$this->db->where($where);

		if (is_numeric($id)) {
            $this->db->where('id', $id);
            $company = $this->db->get(db_prefix() . 'companies')->row();

            return $company;
        }

		return $this->db->get(db_prefix() . 'companies')->result_array();

	}

	/**
     * Add new company.
     * @param array $data company $_POST data
     */
    public function add($data)
    {
        $data['is_active'] = 1;

        $data['dateadded'] = date('Y-m-d H:i:s');

        $val = strip_tags($data['company_info_format']);
        $data['company_info_format'] = nl2br($val);
        
        $val = strip_tags($data['bank_details']);
        $data['bank_details'] = nl2br($val);

        $this->db->reset_query(); $this->db->cache_off();
        $this->db->insert(db_prefix() . 'companies', $data);
        $company_id = $this->db->insert_id();

        if ($company_id) {

            log_activity('New Company Added [ID: ' . $company_id . ', ' . $data['name'] . ']');

            return $company_id;
        }

        return false;
    }

    /**
     * Update company info
     * @param  array $data company data
     * @param  mixed $id   id
     * @return boolean
     */
    public function update($data, $id)
    {
        $val                         = strip_tags($data['company_info_format']);
        $data['company_info_format'] = nl2br($val);
        
        $val = strip_tags($data['bank_details']);
        $data['bank_details'] = nl2br($val);

      	$this->db->reset_query(); $this->db->cache_off();
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'companies', $data);

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }
        if ($affectedRows > 0) {
            log_activity('Company Updated [ID: ' . $id . ', ' . $data['name'] . ']');

            return true;
        }

        return false;
    }
}

?>