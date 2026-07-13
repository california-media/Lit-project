<?php

defined('BASEPATH') or exit('No direct script access allowed');
$dimensions = $pdf->getPageDimensions();


// header part - start
$pdf_logo_url = pdf_logo_url($proposal->company_id);

$proposal_info = '<div style="color:#424242;font-size:16px;">';
    $proposal_info .= format_company_info($proposal->company_id);
$proposal_info .= '</div>';

$tblheader = '';
$tblheader .= '<table width="98%" bgcolor="#fff" cellspacing="5" cellpadding="0">';
$tblheader .= '
<tr>
    <td width="50%">'.$pdf_logo_url .'</td>
    <td align="right" width="50%">' .$proposal_info.'</td>
</tr>';

$tblheader .= '</table><p><hr style="color:' . pdf_company_value($proposal->company_id,'pdf_header') . ';width:99%;" /></p>';

$pdf->writeHTML($tblheader, true, false, false, false, '');
// header part - end


// title part - start
$currentY = $pdf->GetY();

// Add space between the current content and the title
// $pdf->SetY($currentY - 3); // Adjust the value as needed

// Title
$pdf_proposal_title = '<div style="text-align:center; font-weight:bold; font-size:20px; margin: 0; padding: 0;">' . _l('pdf_proposal_title') . '</div>';
$pdf->writeHTML($pdf_proposal_title, true, false, false, false, '');
// title part - end


// Proposal Client to Part Start //
$pdf->Ln(2);

$open_date_till = '';
if (!empty($proposal->open_till)) {
    $open_date_till .= '<b>'. _l('proposal_open_till') . ': </b>'. ' ' . date('d M, Y',strtotime($proposal->open_till));
}

$tblclient = '';
$tblclient .= '<table width="98%" bgcolor="#fff" cellspacing="0" cellpadding="6" border="1">';
$tblclient .= '
<tr height="30" border="0" bgcolor="' . pdf_company_value($proposal->company_id,'pdf_header') . '" style="color:' . pdf_company_value($proposal->company_id,'pdf_text') . ';">
    <td colspan="2"><strong>' . _l('proposal_to') . '</strong></td>
</tr>';
$tblclient .= '
<tr>
    <td>' . format_proposal_info($proposal, 'pdf') . '</td>
    <td><b>Number: </b>'.$number.'
        <br /><b>Subject: </b>'.$proposal->subject.'
        <br />
        <b>' . _l('proposal_date')  . ': </b>'. ' ' . date('d M, Y',strtotime($proposal->date)) .
            '<br />'. $open_date_till .'
    </td>
</tr>';

$tblclient .= '</table>';

$pdf->writeHTML($tblclient, true, false, false, false, '');

// Proposal Client to Part End //

// Event Details Part Start //
if ($proposal->customer_type == 'event') {
    $pdf->Ln(2);

    $tblevent = '';
    $tblevent .= '<table width="98%" bgcolor="#fff" cellspacing="0" cellpadding="6" border="1">';
    $tblevent .= '
    <tr height="30" border="0" bgcolor="' . pdf_company_value($proposal->company_id,'pdf_header') . '" style="color:' . pdf_company_value($proposal->company_id,'pdf_text') . ';">
        <td colspan="4"><strong>' . _l('proposal_event_details') . '</strong></td>
    </tr>
    <tr>
        <td width="25%"><b>' . _l('proposal_event_name') . '</b></td>
        <td width="25%">' . $proposal->event_name . '</td>
        <td width="25%"><b>' . _l('proposal_event_setup') . '</b></td>
        <td width="25%">' . $proposal->event_setup . '</td>
    </tr>
    <tr>
        <td><b>' . _l('proposal_event_date') . '</b></td>
        <td>' . (!empty($proposal->event_date) ? date('d M, Y', strtotime($proposal->event_date)) : '') . '</td>
        <td><b>' . _l('proposal_rental_period') . '</b></td>
        <td>' . $proposal->rental_period . '</td>
    </tr>
    <tr>
        <td><b>' . _l('proposal_event_location') . '</b></td>
        <td>' . $proposal->event_location . '</td>
        <td><b>' . _l('proposal_event_dismantle') . '</b></td>
        <td>' . $proposal->event_dismantle . '</td>
    </tr>';
    $tblevent .= '</table>';

    $pdf->writeHTML($tblevent, true, false, false, false, '');
}
// Event Details Part End //


// Proposal Items to Part Start //
$qty_heading = _l('estimate_table_quantity_heading', '', false);

if ($proposal->show_quantity_as == 2) {
    $qty_heading = _l($this->type . '_table_hours_heading', '', false);
} elseif ($proposal->show_quantity_as == 3) {
    $qty_heading = _l('estimate_table_quantity_heading', '', false) . '/' . _l('estimate_table_hours_heading', '', false);
}

// The items table
$items = get_items_table_data($proposal, 'proposal', 'pdf')
        ->set_headings('estimate');

$items_html = $items->table();

$items_html .= '<br /><br />';
$items_html .= '';
$items_html .= '<table cellpadding="6" style="font-size:' . ($font_size + 4) . 'px" border="1" width="99%">';

$total_before_discount = $proposal->subtotal + (float) $proposal->adjustment;
$total_after_discount  = $total_before_discount - (float) $proposal->discount_total;

$items_html .= '
<tr>
    <td align="right" width="84%"><strong>' . _l('estimate_subtotal') . '</strong></td>
    <td align="right" width="15%"> ' . app_format_money($proposal->subtotal, $proposal->currency_name) . '</td>
</tr>';

if ((int)$proposal->adjustment != 0) {
    $items_html .= '<tr>
    <td align="right" width="84%"><strong>' . _l('estimate_adjustment') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($proposal->adjustment, $proposal->currency_name) . '</td>
</tr>';
}

$items_html .= '
<tr>
    <td align="right" width="84%"><strong>' . _l('proposal_total_before_discount') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($total_before_discount, $proposal->currency_name) . '</td>
</tr>';

if (is_sale_discount_applied($proposal)) {
    $items_html .= '
    <tr>
        <td align="right" width="84%"><strong>' . _l('estimate_discount');
    if (is_sale_discount($proposal, 'percent')) {
        $items_html .= ' (' . app_format_number($proposal->discount_percent, true) . '%)';
    }
    $items_html .= '</strong>';
    $items_html .= '</td>';
    $items_html .= '<td align="right" width="15%">-' . app_format_money($proposal->discount_total, $proposal->currency_name) . '</td>
    </tr>';

    $items_html .= '
    <tr>
        <td align="right" width="84%"><strong>' . _l('proposal_total_after_discount') . '</strong></td>
        <td align="right" width="15%">' . app_format_money($total_after_discount, $proposal->currency_name) . '</td>
    </tr>';
}

foreach ($items->taxes() as $tax) {
    $items_html .= '<tr>
    <td align="right" width="84%"><strong>' . $tax['taxname'] . ' (' . app_format_number($tax['taxrate']) . '%)' . '</strong></td>
    <td align="right" width="15%">' . app_format_money($tax['total_tax'], $proposal->currency_name) . '</td>
</tr>';
}
$items_html .= '
<tr style="background-color:#f0f0f0;">
    <td align="right" width="84%"><strong>' . _l('estimate_total') . '</strong></td>
    <td align="right" width="15%">' . app_format_money($proposal->total, $proposal->currency_name) . '</td>
</tr>';
$items_html .= '</table>';

if (get_option('total_to_words_enabled') == 1) {
    $items_html .= '<br /><br /><br />';
    $items_html .= '<strong style="text-align:center;">' . _l('num_word') . ': ' . $CI->numberword->convert($proposal->total, $proposal->currency_name) . '</strong>';
}

$proposal->content = str_replace('{proposal_items}', $items_html, $proposal->content);

// Proposal Items to Part End //


// Get the proposals css
// Theese lines should aways at the end of the document left side. Dont indent these lines
$html = <<<EOF
<div style="width:675px !important;">
$proposal->content
</div>
EOF;

$pdf->writeHTML($html, true, false, true, false, '');

// $pdf->Ln(8);

$value = get_custom_field_value($proposal->id, 1, 'proposal');
if ($value != '') {
    $pdf->Ln(5);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, 'Notes:', 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $value, 0, 1, false, true, 'L', true);
}

if (!empty(get_bank_details($proposal->company_id))) {
    $pdf->Ln(5);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, 'Bank Details', 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', get_bank_details($proposal->company_id), 0, 1, false, true, 'L', true);
}

if (!empty($proposal->terms)) {
    $pdf->Ln(6);
    $pdf->SetFont($font_name, 'B', $font_size);
    $pdf->Cell(0, 0, _l('terms_and_conditions') . ':', 0, 1, 'L', 0, '', 0);
    $pdf->SetFont($font_name, '', $font_size);
    $pdf->Ln(2);
    $pdf->writeHTMLCell('', '', '', '', $proposal->terms, 0, 1, false, true, 'L', true);
}

$pdf->Ln(6);
$pdf->SetFont($font_name, 'B', $font_size);
$pdf->Cell(0, 0, _l('proposal_declaration_title') . ':', 0, 1, 'L', 0, '', 0);
$pdf->SetFont($font_name, '', $font_size);
$pdf->Ln(2);
$pdf->writeHTMLCell('', '', '', '', _l('proposal_declaration_text'), 0, 1, false, true, 'L', true);

$pdf->Ln(10);
$signature_table = '<table width="98%" cellpadding="6" border="1">
<tr>
    <td width="50%"><strong>' . _l('proposal_client_signature') . '</strong><br /><br /><br /><br /><br /></td>
    <td width="50%"><strong>' . _l('proposal_for_company') . ' ' . pdf_company_value($proposal->company_id, 'name') . '</strong><br />' . pdf_stamp_url($proposal->company_id) . '</td>
</tr>
</table>';
$pdf->writeHTML($signature_table, true, false, false, false, '');

$pdf->Ln(8);