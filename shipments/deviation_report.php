<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/qc.php";
include "../includes/class/general_test.php";



$gn=new general_notes(basename($_SERVER['PHP_SELF']));    


$qc=new qc();

$qc_id=$_REQUEST["qc_id"];
$deviation_log = $_REQUEST["log_no"];

$res_array=$qc->select_result_set("$qc->QC_DEVIATION_INFO",""," where qc_id='".$qc_id."' and deviation_log='".$deviation_log."'");
$all_array=$qc->select_single_rs("$qc->QC_BASIC_INFO qbi,$qc->MATERIAL_MASTER mm,$qc->VENDOR_MASTER vm,$qc->MATERIAL_RECEIVE mr","mm.material_name,qbi.material_code,qbi.lot_no,qbi.received_date,qbi.deviation_log,vm.vendor_name,mr.date_received,mr.exp_date"," where mm.id=qbi.product_id and vm.id=qbi.supplier_id and mr.material_master_id=mm.id and mr.vendor_id=vm.id and qbi.id='".$qc_id."'");


$_SESSION["pdf_file_name"]="qcDeviation"."_".$all_array["material_code"]."_".$deviation_log;

$str='
<table>
<tr><td align="right"><u><b>Deviation Log No.</b>:'.$deviation_log.'</u></td></tr>
</table>
<table>
<tr><td>
<table>
<tr><td>Product Name</td><td>'.$all_array["material_name"].'</td></tr>
<tr><td>Material Code</td><td>'.$all_array["material_code"].'</td></tr>
<tr><td>Batch Code</td><td></td></tr>
<tr><td>Expiration Date</td>'.date("m-d-y",$all_array["exp_date"]).'<td></td></tr>
<tr><td>Date Received</td><td>'.date("m-d-Y",trim($all_array["date_received"])).'</td></tr>
<tr><td>Manufacturer/Supplier</td><td>'.$all_array["vendor_name"].'</td></tr>
<tr><td>Lot No.</td><td>'.$all_array["lot_no"].'</td></tr>
<tr><td>Subject</td><td></td></tr>
</table>
</td>


</tr>
<tr><td>&nbsp;</td></tr>
</table>';
$str .='<table width="100%" style="margin-top:100px; border:1px solid #000;">
<tr>
<td width="10%">Date & Time</td>
<td width="45%">Record of Events</td>
<td width="15%">Investigation by</td>
<td width="10%">Approve</td>
<td width="10%">Approved By</td>
<td width="10%">Approved On</td>
</tr>';

$count=0;
foreach($res_array as $rs_arr)
{
	$str .='<tr>';
	if($rs_arr['approve']==1)
		{
			$app="Yes";
		}
	if($rs_arr['approve']==2)
		{
			$app="No";
		}
	$str .='<td width="10%">'.$rs_arr['date']." ".$rs_arr['time'].'</td>';
	$str .='<td width="45%">'.$rs_arr['record_of_events'].'</td>';
	$str .='<td width="15%">'.$rs_arr['investigation_by'].'</td>';
	$str .='<td width="10%">'.$app.'</td>';
	$str .='<td width="10%">'.$rs_arr['approved_by'].'</td>';
	$str .='<td width="10%">'.$rs_arr['approved_on'].'</td>';
	
	$str .='</tr>';
	$str .='<tr><td colspan="6">&nbsp;</td></tr>';

	


}
$str .="</table>";
$_SESSION["total_content"]=($str);
header("location: create_pdf.php?create=2&qc_id=".$qc_id)

?>