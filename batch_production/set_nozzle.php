<?php	
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";
include "../includes/class/purchase_order.php";
include "../includes/class/material_receive.php";

$batch = new batch_production();
$mode = isset($_POST['mode'])?$_POST['mode']:'';
$db=new common_class_function();
switch($mode){
    case 'assign':
	//print_r($_POST);die();
	extract($_POST);
	$totalOfAveragesMl   = $avg01;
	$totalOfAveragesFlOz = $avg02;
	$totalOfAveragesNtWtgm = $avg05;
	

	$sql_batchCnt = $batch->select_single_rs("induction_batch_spgrvt","count(*) as cntVal","WHERE batch_id='".$batch_id."'");
	
	if($sql_batchCnt['cntVal'] == 0){
	  $field_basic = "batch_id, specificgravity";
	  $value_basic = "'".$batch_id."','".$spg."'";
	  $nozzle_id[] = $batch->insertRec("induction_batch_spgrvt",$field_basic,$value_basic);
	}

	$nozzle_id = array();

	$nozzleCount = $batch->select_single_rs("$batch->ADMIN_PREFERENCES","result"," WHERE preferences='nozzle_number'");

	$uname = $db->getLoginName($nozzleSign);

	for($i = 0; $i < $nozzleCount['result']; $i++){
	    $field_basic = "batch_id, minwt, grosswtgm, emptywtgm, netwtgm, netwtoz, netvolml, netvolfloz, nozzleid, signature,isactive";
	    $isActiveNozzle = 0;
	    if(in_array(($i+1), $nozzleid)){
		$isActiveNozzle = 1;
	    }

	    $value_basic = "'".$batch_id."','0','".$grwt[$i]."','".$empwt[$i]."','".$netwt[$i]."', '".$netwtoz[$i]."', '".$netvolml[$i]."','".$netvolfl[$i]."','".($i+1)."', '$uname', '$isActiveNozzle'";
	    $nozzle_id[] = $batch->insertRec("induction_test_nozzle",$field_basic,$value_basic);
	}
	
	$nozzle_ids = implode(",", $nozzle_id);

	
	//$username = $db->getLoginName($userid);

	$field="batch_id,signature,count_val,date_time,type,nozzleids";
	$value="'".$batch_id."','".$uname."','".$avg02."','".time()."','1', '".$nozzle_ids."'";
	$db->insertRec("$batch->INDUCTION_TEST_MASTER",$field,$value);

	header('Location:induction_page.php?batch_id='.$batch_id);
	die();
    break;

}
    


main();
function main()
{
	global $smarty;
	global $batch;

	/*$sql_batch_info = $batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi","*","where pbbi.id='".$_REQUEST['batch_id']."'");*/

	

	$sql_basic_info=$batch->select_single_rs("$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->ITEM_MASTER im,$batch->COSTBASIS_MASTER cbm","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.*,cbm.name, cbm.id as unitid, cbm.unitType"," WHERE pbbi.id='".$_REQUEST['batch_id']."' AND pbbi.item_id=im.id AND im.item_unit_id=cbm.id");


	$smarty->assign("itemsize",	$sql_basic_info['item_size']);
	$smarty->assign("itemUnitId",	$sql_basic_info['item_unit_id']);
	$smarty->assign("itemUnitName",	$sql_basic_info['name']);
	$smarty->assign("itemUnitType",	$sql_basic_info['unitType']);


	$sql_batchSpGr = $batch->select_single_rs("induction_batch_spgrvt ibs","ibs.*","WHERE batch_id='".$_REQUEST['batch_id']."'");

	$smarty->assign("spgr",$sql_batchSpGr['specificgravity']);

	$cfg = ($sql_batchSpGr['specificgravity'] > 0)?$sql_batchSpGr['specificgravity']:1;
	$kgms = $batch->getConversion($sql_basic_info['item_size'],$sql_basic_info['unitType'],$sql_basic_info['name'],"Weight","kg",$cfg);
	$minWeight = $batch->numberFormatIfDecimal($batch->getConversion($kgms,"Weight","kg","Weight","gram",1),2);
	$smarty->assign("minWeight",$minWeight);
	
	if(isset($_REQUEST['nozzleids']) && '' != $_REQUEST['nozzleids']){
	    $nozzleids = $_REQUEST['nozzleids'];
	    $inductionNozzle = $batch->select_result_set("induction_test_nozzle"," order by id ","where id IN(".$nozzleids.") and batch_id='".$_REQUEST['batch_id']."'");

	    $totalOfAveragesFlOz = 0;
	    $totalOfAveragesMl = 0; 

	    $totalOfAveragesGrossWt = 0;
	    $totalOfAveragesEmptyWt = 0; 
	    $totalOfAveragesNetWt = 0;
	    $totalOfAveragesNetOz = 0;

	    $activeNozzleCount = 0;
	    foreach($inductionNozzle as $inzl){
		if($inzl['isactive']){
		    $activeNozzleCount++;
		    $totalOfAveragesFlOz 	+= $inzl['netvolfloz'];
		    $totalOfAveragesMl   	+= $inzl['netvolml'];
		    $totalOfAveragesGrossWt += $inzl['grosswtgm'];
		    $totalOfAveragesEmptyWt += $inzl['emptywtgm']; 
		    $totalOfAveragesNetWt   += $inzl['netwtgm'];
		    $totalOfAveragesNetOz   += $inzl['netwtoz'];
		}
	    }
	    $smarty->assign("totalOfAveragesFlOz",	$batch->numberFormatIfDecimal($totalOfAveragesFlOz,2));
	    $smarty->assign("totalOfAveragesMl",	$batch->numberFormatIfDecimal($totalOfAveragesMl,2));
	    $smarty->assign("totalOfAveragesGrossWt", 	$batch->numberFormatIfDecimal($totalOfAveragesGrossWt,2));
	    $smarty->assign("totalOfAveragesEmptyWt", 	$batch->numberFormatIfDecimal($totalOfAveragesEmptyWt,2));
	    $smarty->assign("totalOfAveragesNetWt", 	$batch->numberFormatIfDecimal($totalOfAveragesNetWt,2));
	    $smarty->assign("totalOfAveragesNetOz", 	$batch->numberFormatIfDecimal($totalOfAveragesNetOz,2));

	    $smarty->assign("GrossWtAVG", 	$batch->numberFormatIfDecimal(($totalOfAveragesGrossWt / $activeNozzleCount), 2));
	    $smarty->assign("EmptyWtAVG", 	$batch->numberFormatIfDecimal(($totalOfAveragesEmptyWt / $activeNozzleCount), 2));
	    $smarty->assign("NetWtAVG", 	$batch->numberFormatIfDecimal(($totalOfAveragesNetWt / $activeNozzleCount), 2));
	    $smarty->assign("NetWtOzAVG", 	$batch->numberFormatIfDecimal(($totalOfAveragesNetOz / $activeNozzleCount), 2));

	    $smarty->assign("MlWtAVG", 		$batch->numberFormatIfDecimal(($totalOfAveragesMl / $activeNozzleCount), 2));
	    $smarty->assign("FlOzWtAVG", 	$batch->numberFormatIfDecimal(($totalOfAveragesFlOz / $activeNozzleCount), 2));

	    $smarty->assign("inductionNozzle",$inductionNozzle);
	}
	
	//SELECT * FROM `induction_test_nozzle` WHERE `id` IN ( 1, 2, 3, 4, 5, 6 )
	
	$all_user_list = $batch->userInfo(); //getting all user info
	$smarty->assign("all_user_list",$all_user_list);


	$nozzleCount = $batch->select_single_rs("$batch->ADMIN_PREFERENCES","result"," WHERE preferences='nozzle_number'");
	$smarty->assign("nozzle_number", $nozzleCount['result']);

	$smarty->assign("batchinfo",$sql_basic_info);
	$smarty->assign("title","Assign Nozzle");
	$smarty->assign("mode","assign");
	

	if(isset($_REQUEST['nozzleids']) && '' != $_REQUEST['nozzleids']){
	    $smarty->display("batch_production/see_nozzle.tpl");
	}else{
	    $smarty->display("batch_production/assign_nozzle.tpl");
	}
}
echo  ob_get_clean();
?>