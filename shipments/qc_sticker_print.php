<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/qc.php";
include "../includes/class/general_test.php";
require_once('../modules/html2pdf/html2pdf.class.php');

$gn=new general_notes(basename($_SERVER['PHP_SELF']));    
$qc=new qc();

$qc_id=$_REQUEST["qc_id"];
$material_code=$_REQUEST['material_code'];

$res_array=$qc->select_single_rs("$qc->QC_OTHER_INFO","*"," where qc_basic_id='".$qc_id."'");

$qn=$qc->select_single_rs("$qc->QC_GENERAL_NOTE","*"," where qc_id='".$qc_id."' and status='accepted'");
$release_lbl='';
if($qn)
{
$released_by=$qn['user'];
$released_at=date("m-d-Y",strtotime($qn['created_at']));
$release_lbl=$released_by.' / '.$released_at;
}
$all_array=$qc->select_single_rs("$qc->QC_BASIC_INFO qbi,$qc->MATERIAL_MASTER mm,$qc->MATERIAL_RECEIVE mr,$qc->VENDOR_MATERIALS  vm","mm.material_name,mm.id,mr.material_code,qbi.lot_no,mr.bulk_expiration_date,mr.repackage_date,mr.retest_date,mr.exp_date,vm.supplier_description1"," where qbi.product_id=mm.id and mm.id=mr.material_master_id and vm.material_master_id=mr.material_master_id 
AND qbi.id='".$qc_id."' AND mr.material_code='".$material_code."'");


if(empty($all_array['bulk_expiration_date']))
	$bulk_expiration_date="N.S.";
else
	$bulk_expiration_date=date("m-d-Y",$all_array['bulk_expiration_date']);


if(empty($all_array['repackage_date']))
	$repackage_date="N.S.";
else
	$repackage_date=$all_array['repackage_date'];

if(empty($all_array['retest_date']))
	$retest_date="N.S.";
else
	$retest_date=$all_array['retest_date'];


if(empty($all_array['exp_date']))
	$exp_date="N.S.";
else
	$exp_date=date("m-d-Y",$all_array['exp_date']);



function sub_str($str, $length, $minword = 3)
{
    $sub = '';
    $len = 0;

    foreach (explode(' ', $str) as $word)
    {
        $part = (($sub != '') ? ' ' : '') . $word;
        $sub .= $part;
        $len += strlen($part);
        
        if (strlen($word) > $minword && strlen($sub) >= $length)
        {
            break;
        }
    }
    return $sub . (($len < strlen($str)) ? '' : '');
}

if($_REQUEST['type']=="Released"){
    $_REQUEST['type']="Approved";
}


$str =ob_get_clean();
$str.='<table border="1" style="border:1px solid black;width:100%;" cellpadding="0" cellspacing="0">
		<tr>
			<td height="14" align="center" valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:24px; font-weight:bold; color:#000; width:100%;">W&amp;L QC '.$_REQUEST['type'].'</td>
		</tr>
	</table>
	<table width="100%" border="0" cellpadding="1" cellspacing="3">
		<tr>
		    <td height="14" valign="top">
			<table width="100%" border="0" cellspacing="1" cellpadding="1" style="font-family:Arial, Helvetica, sans-serif; font-size:14px; color:#000;">
			    <tr>
				<td align="left">Material: </td>
				<td style="width:300px;word-wrap:break-word;"><strong>'.substr($all_array['material_name'],0,74).'</strong></td>
			    </tr>
			</table>
		    </td>
		</tr>
		<tr>
			<td height="20" valign="top"><table width="100%" border="0" cellspacing="1" cellpadding="1" style="font-family:Arial, Helvetica, sans-serif; font-size:20px; color:#000;">
				<tr>
					<td align="left">M/C : <strong>'.$all_array['material_code'].'</strong></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">Mat. ID : <strong>'.$all_array['id'].'</strong></td>
				</tr>
			</table></td>
		</tr>
		<tr>
			<td height="12" valign="top" style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000; line-height:12px;">Trade Name : '.substr($all_array['supplier_description1'],0,55).'</td>
		</tr>
		<tr>
			<td height="12" valign="top" style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000; line-height:12px;">Lot : '.$all_array['lot_no'].'</td>
		</tr>
		<tr>
			<td height="12" valign="top" style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000; line-height:14px;">Bulk Exp/Repack/Retest Date : '.$bulk_expiration_date.'/'.$repackage_date.'/'.$retest_date.'</td>
		</tr>
		<tr>
			<td height="12" valign="top" style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000; line-height:12px;">Expriation Date : '.$exp_date.'</td>
		</tr>
		<tr>
			<td height="12" valign="top" style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000; line-height:12px;">Released By/Date : '.$release_lbl.'</td>
		</tr>
	</table>';
	

	try
	{
		$html2pdf = new HTML2PDF('L', 'M6', 'en', true, 'UTF-8', $marges = array(2, 2, 2, 1));
		$html2pdf->writeHTML($str);
		$html2pdf->Output($all_array["material_code"].".pdf");
	}
	catch(HTML2PDF_exception $e) 
	{
		$e;
		exit;
	}
	
?>
