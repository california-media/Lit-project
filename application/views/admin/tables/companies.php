<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'id',
    'name',
    'company_ref',
    'trn',
    'phonenumber',
    'is_active',
    ];
$sIndexColumn = 'id';
$sTable       = db_prefix() . 'companies';

$where = hooks()->apply_filters('companies_table_sql_where', []);

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $where);

$output  = $result['output'];
$rResult = $result['rResult'];


foreach ($rResult as $aRow) {
        $row = [];
        for ($i = 0; $i < count($aColumns); $i++) {

            if ($aColumns[$i] == 'is_active') {
                $checked = '';
                if ($aRow['is_active'] == 1) {
                    $checked = 'checked';
                }

                $_data = '<div class="onoffswitch">
                    <input type="checkbox" data-switch-url="' . admin_url() . 'companies/change_company_status" name="onoffswitch" class="onoffswitch-checkbox" id="c_' . $aRow['id'] . '" data-id="' . $aRow['id'] . '" ' . $checked . '>
                    <label class="onoffswitch-label" for="c_' . $aRow['id'] . '"></label>
                </div>';

                // For exporting
                $_data .= '<span class="hide">' . ($checked == 'checked' ? _l('is_active_export') : _l('is_not_active_export')) . '</span>';
            } 
            elseif ($aColumns[$i] == 'name') {
                $_data = ' <a href="' . admin_url('companies/company/' . $aRow['id']) . '">' . $aRow['name'] . '</a>';

                $_data .= '<div class="row-options">';
                $_data .= '<a href="' . admin_url('companies/company/' . $aRow['id']) . '">' . _l('view') . '</a>';
                $_data .= '<a href="' . admin_url('companies/company/' . $aRow['id']) . '"> | ' . _l('Edit') . '</a>';

                $_data .= '</div>';
            } 
            elseif ($aColumns[$i] == 'phonenumber') {
                $_data = '<a href="tel:' . $aRow['phonenumber'] . '">' . $aRow['phonenumber'] . '</a>';
            }
            elseif ($aColumns[$i] == 'trn') {
                $_data = $aRow['trn'];
            }
            elseif ($aColumns[$i] == 'id') {
                $_data = $aRow['id'];
            }
            elseif ($aColumns[$i] == 'company_ref') {
                $_data = $aRow['company_ref'];
            }
            $row[] = $_data;
           
        }

        $row['DT_RowClass'] = 'has-row-options';

        $row = hooks()->apply_filters('companies_table_row', $row, $aRow);

        $output['aaData'][] = $row;
}
