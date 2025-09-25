<?php
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/purchase_order.php";
	$db=new purchase_order();
	
	if($_REQUEST['action_type']=="chk_po_number"){
	
	    $po_number=$_REQUEST['po_number'];
		
		$sql=$db->select_num_rows("$db->PURCHASE_ORDER",""," where po_number like '".$po_number."'","*");
		if($sql > 0)
		{
				$nest_po=$db->gernextpo();
		}else{
				$nest_po=$po_number;
		}
	
		$str = ob_get_clean();
		echo $str."^".$sql."^".$nest_po."^1";	
	}
	if($_REQUEST['action_type']=="chk_material_in_po"){
	
	    $po_id=$_REQUEST['po_id'];
		
		$sql=$db->select_num_rows("$db->PO_MATERIALS_TEMP",""," where po_id='$po_id'");
		if($sql > 0)
		{
				$nest_po=1;
		}else{
				$nest_po=0;
		}
	
		$str = ob_get_clean();
		echo $nest_po."^2";	
	}
	if($_REQUEST['action_type']=="chk_material_in_po_resend"){
	
	    $po_id=$_REQUEST['po_id'];
		
		$sql=$db->select_num_rows("$db->PO_MATERIALS_TEMP",""," where po_id='$po_id'");
		if($sql > 0)
		{
				$nest_po=1;
		}else{
				$nest_po=0;
		}
	
		$str = ob_get_clean();
		echo $nest_po."^7";	
	}

?>