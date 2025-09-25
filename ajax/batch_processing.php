<?php
error_reporting(2039);
ob_start();
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";

$db=new common_class_function();
$batch = new batch_production();

if($_REQUEST["action_type"] == "showReasonToSelect"){
?>
	<input name="indexPos" type="hidden" value="<?= (isset($_REQUEST['indexPos']) && is_numeric($_REQUEST['indexPos']))?$_REQUEST['indexPos']:0 ?>" />
	<table border="0" cellpadding="0">
	    <tr>
		<td><strong>What is the reason for not selecting the FIFO material?</strong></td>
	    <tr>
	    <tr>
		<td>
		      <textarea readonly="readonly" rows="3" cols="50" id="txtreason" name="txtreason"><?= (isset($_REQUEST['reason']))?$_REQUEST['reason']:'' ?></textarea>
		</td>
	    </tr>
	</table>
	
<?php
}

if($_REQUEST["action_type"] == "setReasonToSelect"){
?>
	<input name="indexPos" type="hidden" value="<?= (isset($_REQUEST['indexPos']) && is_numeric($_REQUEST['indexPos']))?$_REQUEST['indexPos']:0 ?>" />
	<table border="0" cellpadding="0">
	    <tr>
		<td><strong>What is the reason for not selecting the FIFO material?</strong></td>
	    <tr>
	    <tr>
		<td>
		      <textarea rows="3" cols="50" id="txtreason" name="txtreason"><?= (isset($_REQUEST['reason']))?$_REQUEST['reason']:'' ?></textarea>
		</td>
	    </tr>
	    <tr>
		<td>
		      <input type="button" id="btnSave" name="btnSave" value="Save" onclick="setReasonToSelect(<?= (isset($_REQUEST['indexPos']) && is_numeric($_REQUEST['indexPos']))?$_REQUEST['indexPos']:0 ?>);" />
		</td>
	    <tr>
	</table>
	<script>
	      function setReasonToSelect(indexPos){
		    if(document.getElementById("txtreason").value != ""){
			parent.document.getElementById( "reasontoselect" + indexPos).value = document.getElementById( "txtreason").value;
			alert("The reason has been saved");
			document.getElementById( "btnSave").disabled=true;
		    } else {
			alert("Please enter the reason for not selecting the FIFO material.");
		    }
	      }
	</script>
<?php
}

/****************************   RAW MATERIAL SECTION  ********/
if($_REQUEST["action_type"] == "fetch_planned_batch_of_item")
{
	$item_id=$_GET['item_id'];
	$where = "and pbbi.item_id = '$item_id' and bsm.id='1'";
	
	$all_batch=$db->select_result_set("$db->PLAN_BATCH_BASIC_INFO pbbi,$db->ITEM_MASTER im,$db->BATCH_STATUS_MASTER bsm,$db->BATCH_PRODUCTION_ROOM bpr"," GROUP BY pbbi.id","
	WHERE im.id=pbbi.item_id
	AND bsm.id=pbbi.batch_status_id
	AND bpr.batch_id=pbbi.id ".$where,"pbbi.id as batch_id,pbbi.batch_code,im.item,pbbi.item_qty,im.item_number,bsm.status_name,pbbi.batch_status_id,pbbi.modified_on,bpr.room_id,bpr.schedule_start_time,bpr.schedule_end_time,pbbi.modified_by");
	
	$no_of_batch = count($all_batch);

	if(!empty($all_batch))
	{
	?>
	<script type="text/javascript">
	function unbind_event()
		{
			window.parent.onbeforeunload=function(){
				return null;
			}
		}
	
		
	</script>
	<table align='center' border='0' cellpadding='2'>
		<tr>
			<td style='background-color: #FFA500'>&nbsp;</td>
		</tr>
		<tr>
			<td style='color: #866425'>Already <?=$no_of_batch?> batchs are planned with item<font color="#0076FF"><?=$all_batch[0]['item']?>(#<?=$all_batch[0]['item_number']?>)</font></td>
		</tr>
		<tr>
			<td><input type='button' onclick='window.parent.get_materials(<?=$item_id?>);self.parent.tb_remove();' value='Create new batch'>&nbsp;&nbsp;&nbsp;<input type='button' onclick='javascript: unbind_event();window.parent.location="../batch_production/common_batch.php?batch_status=1&mode=search&item_id=<?=$item_id?>";self.parent.tb_remove();' value='Go to planned batch'></td>
		</tr>
		<tr>
			<td style='background-color: #FFA500'>&nbsp;</td>
		</tr>
	</table>
	<?
	}
	else
	{
	?>	
	<script>
		window.parent.get_materials(<?=$item_id?>);
		self.parent.tb_remove();
	</script>
	<?
	}
}

if($_REQUEST['action_type']=="fetch_material")
{
	$primary=0;
	$row_val=0;
	$count_exist=0;

	$item_id=$_REQUEST['item_id'];
	if($item_id!='')
	{
		$item_deatils=$db->select_single_rs("$db->ITEM_MASTER im,$db->COSTBASIS_MASTER cm","*","where im.item_unit_id=cm.id AND im.id='$item_id'");
		$week_leo_material_id = $item_deatils['week_leo_material_id'];

		$sql_bom=$db->select_result_set("$db->MATERIAL_MASTER mm,$db->MATERIAL_CATEGORY_MASTER mcm,$db->ITEM_MASTER im,$db->BOM bm left join $db->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by bm.material_type ASC","where mcm.id=mm.material_category_id and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$item_id."'","bm.id as bomid,mm.material_name,bm.qty,bm.unit_id,bm.material_master_id,material_type,cbm.name,cbm.unitType");

		
				
		/**********************Set BG color************************/
		$sql_material_array=$db->select_result_set("$db->MATERIAL_MASTER mm,$db->MATERIAL_CATEGORY_MASTER mcm,$db->ITEM_MASTER im,$db->BOM bm left join $db->COSTBASIS_MASTER cbm on bm.unit_id=cbm.id","order by bm.material_type ASC","where mcm.id=mm.material_category_id and bm.material_master_id=mm.id and bm.item_master_id=im.id and im.id='".$item_id."'","bm.material_master_id");
		for($p=0;$p<count($sql_material_array);$p++)
		{
			$material_id=$sql_material_array[$p]['material_master_id'];
			$remainder=($p%2);
			if($remainder==0)
			{
				$bgcolor="#edeceb";	
			}
			elseif($remainder==1)
			{
				$bgcolor="#d3d3d3";
			}
			$sql_bgcolor_array[$material_id]['bgcolor']=$bgcolor;
		}
		/**********************************************************/
		
		
		/*====== Section By Abhishek for clinet requirement (The consensus is to arrange them in alphabetical order within their category) =======*/
		/****** Extracting raw materials from array **********/
		
		$rawMatArr=array();
		foreach($sql_bom as $mat)
		{
		    if($mat['material_type']=='R')
		    {
			$rawMatArr[] = $mat;
		    }
		}
		
		/****** Extracting package materials from array **********/
		
		$pakMatArr=array();
		foreach($sql_bom as $mat)
		{
		    if($mat['material_type']=='P')
		    {
			$pakMatArr[] = $mat;
		    }
		}
		
		/****** Extracting label materials from array **********/
		
		$lblMatArr=array();
		foreach($sql_bom as $mat)
		{
		    if($mat['material_type']=='L')
		    {
			$lblMatArr[] = $mat;
		    }
		}
		
		/***** Ordering them by there name in asc order for each of their type ****/
		function sort_mat_name($a, $b)
		{
		    return strnatcmp($a['material_name'], $b['material_name']);
		}
		
		usort($rawMatArr,"sort_mat_name");
		usort($pakMatArr,"sort_mat_name");
		usort($lblMatArr,"sort_mat_name");

		
		//pack them up again
		$sql_bom=array();
		
		foreach($rawMatArr as $mat)
		    $sql_bom[] = $mat;
			
		foreach($pakMatArr as $mat)
		    $sql_bom[] = $mat;
			
		foreach($lblMatArr as $mat)
		    $sql_bom[] = $mat;
		
		
		/*echo "<pre>";
		print_r($sql_bom);
		echo "</pre>";*/

	?>

	<table width="100%" id="tab1" cellspacing="4" cellpadding="4">
	<tr>
		<td colspan="11" class="txt_under_td">Item Id: <?=$item_id?>
		<input type="hidden" name="item_type" id="item_type" value="<?=$item_deatils['item_type'];?>" />
		
		</td>
	</tr>
	<tr bgcolor="#999999">
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Select Materials on <br>FIFO basis');return false" onmouseout="hideTooltip()"><b>Select</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Id');return false" onmouseout="hideTooltip()"><b>Mat Id</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Name');return false" onmouseout="hideTooltip()"><b>Material Name</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is Bills Of Material<br>quantity for producing<br>1 unit of finished item');return false" onmouseout="hideTooltip()"><b>BOM Qty</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QR = BQ x QM meaning <br> BOM Quantity x Qty to Manufacture');return false" onmouseout="hideTooltip()"><b>QTY Required<br/>(QR)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material Code');return false" onmouseout="hideTooltip()"><b>Material <br/>Code</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'This is the net inventory <br> available for production');return false" onmouseout="hideTooltip()"><strong>Current Inventory <br>(CI)</strong></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material used.');return false" onmouseout="hideTooltip()"><b>Used(U)</a></b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Material wasted.');return false" onmouseout="hideTooltip()"><b>Wasted(W)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total used material (Used + Wasted)');return false" onmouseout="hideTooltip()"><b>Total Used<br/>(TU=U+W)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Total used material (Used + Wasted)');return false" onmouseout="hideTooltip()"><b>Remaining Inv.<br/>(CI - TU)</b></span></td>
		<td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'QC Status');return false" onmouseout="hideTooltip()"><b>Status</b></span></td>
		<!-- <td nowrap="true"><span style="cursor:pointer;" onmouseover="showTooltip(event,'Deplete mateial stock');return false" onmouseout="hideTooltip()"><b>Action</b></span></td> -->
	</tr>
	<?php
	if($sql_bom)
	{
		$pack_mat_count=0;
		$raw_mat_count=0;
		$label_mat_count=0;
		$firstMainMaterialFlag = 0;
		$firstMainMaterialId = 0;
		$checkMaterialChange = 0;
		$total_material_qty = 0;
		foreach($sql_bom as $result)
		{
			$count_exist=$count_exist+1;
			$material_master_id=$result['material_master_id'];
			/*if($firstMainMaterialFlag == 0){
			    $firstMainMaterialId = $material_master_id;
			    $firstMainMaterialFlag = 1;
			}*/


			$material_Basic_info=$db->select_single_rs("$db->MATERIAL_MASTER mm,$db->MATERIAL_CATEGORY_MASTER mcm","*","where mcm.id=mm.material_category_id and mm.id='$material_master_id' ","mm.id as mmid,mm.material_name,mm.material_category_id,mcm.category_name"); //Get The Material Info
			$bgcolor=$sql_bgcolor_array[$material_master_id]['bgcolor'];
			

			if($material_Basic_info['material_category_id']!='8' && $material_Basic_info['material_category_id']!='9')
			{
				if(($result['material_type']=='R' || $result['material_type']=='G') && $raw_mat_count==0)
				{
				?>
				<tr bgcolor="#cc99ff">
					<td colspan="12"><b>Raw Materials</b></td>
				</tr>
				<? 
					$raw_mat_count++;
				}
				elseif($result['material_type']=='P' && $pack_mat_count==0)
				{
				?>
				<tr bgcolor="#cc99ff">
					<td colspan="12"><b>Packaging Materials</b></td>
				</tr>
				<?
					$pack_mat_count++;
				}
				elseif($result['material_type']=='L' &&  $label_mat_count==0)
				{
				?>
				<tr bgcolor="#cc99ff">
					<td colspan="12"><b>Label Materials</b></td>
				</tr>
				<?
					$label_mat_count++;
				}

			$material_receive_info=$db->select_result_set("$db->PO_DELIVERY_RECEIVER AS pdr ,$db->MATERIAL_RECEIVE mr LEFT JOIN $db->MATERIAL_MASTER mm ON  mr.material_master_id=mm.id",""," WHERE pdr.id=mr.delivery_receiver_id and pdr.material_receive='Y' and mm.id='$material_master_id' and mr.inventory_qty > 0","mr.id as mrid,mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qty_accepted,mr.remaining_qty,mr.qc_status,mr.po_id,mr.sold_out,mr.inventory_qty,mr.exp_date,mr.delivery_receiver_id,mr.qc_material_or_not,mr.specific_gravity,mr.conversion_factor,mr.in_production_qty"); 
//echo "<pre>";
//print_r($material_receive_info);
//echo "</pre>";
				//Get The Material Receive Info
				/*$material_receive_info=$db->select_result_set("$db->MATERIAL_RECEIVE mr LEFT JOIN $db->MATERIAL_MASTER mm ON  mr.material_master_id=mm.id",""," WHERE mm.id='$material_master_id'","mr.id as mrid,mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qty_accepted,mr.remaining_qty,mr.qc_status,mr.po_id,mr.sold_out,mr.inventory_qty,mr.exp_date,mr.delivery_receiver_id,mr.qc_material_or_not,mr.specific_gravity,mr.conversion_factor");*/


				$all_po_info=$db->select_result_set("$db->PURCHASE_ORDER AS po ,$db->PO_MATERIALS pm,$db->MATERIAL_MASTER mm",""," WHERE po.id= pm.po_id AND mm.id=pm.material_id AND pm.material_id='".$material_master_id."' AND po.delivery_receive_id =0 AND po.`po_status_id` NOT IN ('5','6')","po.po_number,pm.po_id,po.vendor_id,pm.qty_ordered,po.po_status_id"); 
				//Get The All the PO which has been raised but not been delivered yet
				//print_r($material_receive_info);

				
				if($material_receive_info) //For the material which has been received
				{ 
					foreach($material_receive_info as $result_info)
					{


						/*
						    SELECT cbm.id, cbm.name, cbm.unitType, pm.is_delivered
						    FROM po_materials pm, costbasis_master cbm
						    WHERE pm.material_id = '3632'
						    AND pm.po_id = '388'
						    AND pm.cost_basis_id = cbm.id
						*/
//print_r($material_receive_info);

						$po_material_unit=$db->select_single_rs("$db->PO_MATERIALS pm,$db->COSTBASIS_MASTER cbm","cbm.id,cbm.name,cbm.unitType,pm.is_delivered","where pm.material_id='$material_master_id' AND pm.po_id='".$result_info['po_id']."' and pm.cost_basis_id=cbm.id"); //Get PO unit

/*SELECT cm.*  FROM 
vendor_materials vm,costbasis_master cm
WHERE 
cm.id=vm.fix_costBasis_unit and vm.material_master_id = 3626*/
						if(!isset($po_material_unit['id'])){
						    $po_material_unit=$db->select_single_rs("$db->VENDOR_MATERIALS vm,$db->COSTBASIS_MASTER cbm","cbm.id,cbm.name,cbm.unitType","where cbm.id=vm.fix_costBasis_unit and vm.material_master_id='$material_master_id'");
						}
//print_r($po_material_unit);
						
						$sql_prev_inventory=$db->select_single_rs("$db->BATCH_INVENTORY_QTY ","sum(production_qty)as production_qty"," where material_code ='".$result_info['material_code']."'"); //Get Prevoius Inventory


						$sql_plan_qty_sum=$db->select_single_rs("$db->PLAN_BATCH_MATERIAL_INFO pbmi,$db->PLAN_BATCH_BASIC_INFO pbbi","sum(qty_to_run_batch) as plan_qty_sum","
						WHERE pbmi.batch_id=pbbi.id
						AND pbmi.mat_code='".$result_info['material_code']."'
						AND pbbi.batch_status_id=1"); //Get All Planned Qty


						if(in_array($result_info['qc_status'],array(1,3,4,6)))
						{
						    if($result_info['specific_gravity'] > 0){
							$inventory_qty = $batch->getConversion($result_info['inventory_qty'],$result['unitType'],$result['name'],$po_material_unit['unitType'],$po_material_unit['name'],$result_info['specific_gravity']); 
	}elseif($result_info['conversion_factor'] > 0){
							$in_production_qty = $batch->getConversion($result_info['in_production_qty'],$result['unitType'],$result['name'],$po_material_unit['unitType'],$po_material_unit['name'],$result_info['conversion_factor']); 
	}
							$inventory_qty=$batch->numberFormatIfDecimal($inventory_qty,3);
							$in_production_qty=$batch->numberFormatIfDecimal($in_production_qty,3);
						}
						else
						{
							$inventory_qty=0;
							$in_production_qty=0;
						}//get Inventory Qty
						
						/*
						if($result_info['qc_material_or_not'] == "Y")
						{ 
							if($result_info['qc_status'] < 6)
							{
								$qc_qty=$batch->numberFormatIfDecimal($in_production_qty,3);
							}
							else
							{
								$qc_qty=0;
							}
						}
						else
						{
							$qc_qty=0;
						}// Get QC qty
						*/
						
						$pending_receive=$batch->getAllPendingReceive($result_info['material_code']); //get Pending Receive Qty

						/*This logic is not required by clinet as on 04/10/2012 as now $total_available = inventory_qty-in_production_qty
						 $total_available_without_plan=($inventory_qty+$qc_qty+$pending_receive);
if($result_info['specific_gravity'] > 0){
						$total_available_without_plan = $batch->getConversion($total_available_without_plan,$po_material_unit['unitType'],$po_material_unit['name'],$result['unitType'],$result['name'],$result_info['specific_gravity']); 
}elseif($result_info['conversion_factor'] > 0){
						$total_available_without_plan = $batch->getConversion($total_available_without_plan,$po_material_unit['unitType'],$po_material_unit['name'],$result['unitType'],$result['name'],$result_info['conversion_factor']); 
}*/
						$total_available=$batch->numberFormatIfDecimal($inventory_qty,3);
						$total_available_display=$batch->numberFormatIfDecimal($inventory_qty,3);
	
						if($total_available<0)
						$total_available=0;					

						$backLabelArray=$batch->getBackLabel($material_master_id); //back label info
//echo "INDRANIL -$inventory_qty -$qc_qty -$pending_receive <br/><br/>";
//echo "<pre>";print_r($result_info);echo "</pre>$inventory_qty>0 || $qc_qty>0 || $pending_receive>0";
						if($inventory_qty>0 || $pending_receive>0)
						{
							if($mat_mast_new != $material_master_id)
							{
								$mat_mast_new = $material_master_id;
								$mat_code_display = "style='display:''";
							}
							else
							{
								$mat_code_display = "style='display:none'";
							}
							
						$material_checkbox_status="";
						$material_qc_pending="";
						
						if(in_array($result_info['qc_status'],array(1,3,4)))
						{
						    $material_qc_pending="disabled='true'";
						}
						
						$qc_status_lable_arr=array(1 => "QC Pending",3 => "QC Submitted",4 => "QC In-Process",6 => "QC Released");
						$qc_status_lable=$qc_status_lable_arr[$result_info['qc_status']];
					
						
						if($material_qc_pending=="")
						{
						    if($checkMaterialChange!=$material_master_id)
						    {
							$material_checkbox_status="checked='checked'";
						    }
						}
						else{
						    $material_checkbox_status=$material_qc_pending;
						}
						
					?>
				
					<tr bgcolor="<?=$bgcolor?>" id="<?php echo $row_val;?>">
						<td><input type="checkbox" <?php echo  $material_checkbox_status; ?> class="<?=$material_master_id;?> thickbox" <? //echo $mat_code_display;?> name="rad_button<?php echo $row_val;?>" id="rad_button<?=$row_val?>" value="<?=$result_info['material_code']?>"  onclick="return false" />
<input type="hidden" id="reasontoselect<?=$row_val?>" name="reasontoselect<?=$row_val?>" value=""/>
						</td>
						<td nowrap="true" style="text-align:right;">
						<?php if($checkMaterialChange!=$material_master_id) { ?>
						
						<?=$material_master_id?>
						<?php } ?>
						<input type="hidden" name="mat_master_id<?php echo $row_val;?>" id="mat_master_id<?php echo $row_val;?>" value="<?=$material_master_id?>" />

<input type="hidden" name="scf<?php echo $row_val;?>" id="scf<?php echo $row_val;?>" value="<?=($result_info['specific_gravity'] > 0 )?$result_info['specific_gravity']:$result_info['conversion_factor']?>" />
						</td>
						<td nowrap="true">
						<?php if($checkMaterialChange!=$material_master_id) { ?>			
						
						<?php echo wordwrap($material_Basic_info['material_name'],40,"<br/>"); ?>&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>')" <?=$mat_code_display?>><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a>
						<?php } ?>
						<input type="hidden" name="mat_name<?php echo $row_val;?>" id="mat_name<?php echo $row_val;?>" value="<?=$material_Basic_info['material_name']?>" /> </td>
						<td nowrap="true" style="text-align:right;">
						   <?php if($checkMaterialChange!=$material_master_id) { ?> 
						    <input type="text" name="bom_qty_per_item<?php echo $row_val;?>" id="bom_qty_per_item<?php echo $row_val;?>" value="<?=$batch->numberFormatIfDecimal($result['qty']);?>"  size="9" style="text-align:right;"/><?=$result['name']?>&nbsp;
						    <?php }
						    else { ?>
						    <input type="hidden" name="bom_qty_per_item<?php echo $row_val;?>" id="bom_qty_per_item<?php echo $row_val;?>" value="<?=$batch->numberFormatIfDecimal($result['qty']);?>" />
						    <?php } ?>
						<input type="hidden" name="bom_qty_per_item_hidden<?php echo $row_val;?>" id="bom_qty_per_item_hidden<?php echo $row_val;?>" value="<?=$result['qty']?>"  size="9"/>
						

						<input type="hidden" name="bom_qty_per_item_unit<?php echo $row_val;?>" id="bom_qty_per_item_unit<?php echo $row_val;?>" value="<?=$result['unit_id'];?>"  readonly="" size="9"/>

						<input type="hidden" name="bom_qty_per_item_unit_name<?php echo $row_val;?>" id="bom_qty_per_item_unit_name<?php echo $row_val;?>" value="<?=$result['name'];?>"  readonly="" />
						<input type="hidden" name="bom_qty_per_item_unit_type<?php echo $row_val;?>" id="bom_qty_per_item_unit_type<?php echo $row_val;?>" value="<?=$result['unitType'];?>"  readonly="" /></td>
						<td nowrap="true" style="text-align:right;">
						    <?php if($checkMaterialChange!=$material_master_id) { ?> 
						    <input type="text" name="qty_to_run_batch<?php echo $row_val;?>" id="qty_to_run_batch<?php echo $row_val;?>" value="<?php echo  ($result['qty']*1);?>" readonly="" size="15" style="text-align:right;" />&nbsp;<?=$result['name']?>
						    <?php }
						    else { ?>
						    <input type="hidden" name="qty_to_run_batch<?php echo $row_val;?>" id="qty_to_run_batch<?php echo $row_val;?>" value="<?php echo  ($result['qty']*1);?>" />
						    <?php } ?>
						    <input type="hidden" name="qty_to_run_batch_unit<?php echo $row_val;?>" id="qty_to_run_batch_unit<?php echo $row_val;?>" value="<?=$result['unit_id'];?>"/>
						    
						    <td nowrap="true"><a class="thickbox" href="javascript:tb_show('','../batch_production/material_usage.php?material_code=<?=$result_info['material_code']; ?>&material_receive_id=<?=$result_info['mrid']?>&material_id=<?=$result_info['material_master_id']?>&delivery_id=<?=$result_info['delivery_receiver_id']?>&height=250&width=400','');"><?=$result_info['material_code']?></a>&nbsp;<a title="Unit Conversion Calculator" onclick="window.open('../unit_conversion/unit_calculator.php?material_code=<?=$result_info["material_code"]; ?>&fromQty=<?php echo (float)$total_available;?>&fromMaterialUnit=<?=$result['unit_id'];?>&specific_gravity=<?=($result_info['specific_gravity'] > 0 )?$result_info['specific_gravity']:$result_info['conversion_factor']?>&toMaterialUnit=<?=$po_material_unit['id'];?>','unitCalculator','width=500,height=250')"><img src="../uploads/images/calculator.png" /></a><input type="hidden" name="mat_code<?php echo $row_val;?>" id="mat_code<?php echo $row_val;?>" value="<?=$result_info['material_code']?>" />
						<input type="hidden" name="material_type<?php echo $row_val;?>" id="material_type<?php echo $row_val;?>" value="<?=$result['material_type']?>">
						<?php 
							
							//$batch_code=createBatchCode($primary,$result_info['material_code']);

$batch_prefix = (trim($item_deatils['item_type']) == 'M') ? 'W':'R';
$batch_suffix = '0';
if($firstMainMaterialFlag == 0){ 
    if($week_leo_material_id <= 0){
	/* if($batch_prefix == '')
	    $batch_code = createBatchCode($primary,$result_info['material_code']); 
	else{
	    */
	    if($batch_prefix == 'W'){
		$batch_code = $batch_prefix.date('y');
		$lastfour = getLastFourDigits("W");
		$batch_code .= $lastfour;
		$batch_suffix = $lastfour;
	    }
	    else
	    {
		$batch_code = $batch_prefix.date('y');
		$lastfour = getLastFourDigits("R");
		$batch_code .= $lastfour;
		$batch_suffix = $lastfour;
	    }
	//}
    }elseif($week_leo_material_id > 0){
      
      if($batch_prefix == 'W'){
	    $batch_code = $batch_prefix.date('y');
	    $lastfour = getLastFourDigits("W");
	    $batch_code .= $lastfour;
	    $batch_suffix = $lastfour;
      }
      else
      {
	    $batch_code = $batch_prefix.date('y');
	    $lastfour = getLastFourDigits("R");
	    $batch_code .= $lastfour;
	    $batch_suffix = $lastfour;
      }
    }
?>
<input type="hidden" name="batch_suffix" id="batch_suffix" value="<?= $batch_suffix ?>" />
<?
    $firstMainMaterialFlag = 1; 
}

							$loc_info_array=$db->select_single_rs("$db->INVENTORY_CELL ic","*","where ic.material_code='".$result_info['material_code']."' ","ic.material_code");
						?>

						</td>
						</td>
						<td style="text-align:right;">
						<input type="hidden" name="total_available<?php echo $row_val;?>" id="total_available<?php echo $row_val;?>" value="<?php echo  $total_available; ?>"/>
						<?php echo (float)$total_available;?>&nbsp;<?php echo $result['name'];?></td>
						
						<input type="hidden" name="inventory_qty<?php echo $row_val;?>" id="inventory_qty<?php echo $row_val;?>" value="<?php echo  $total_available; ?>"/>
						<input type="hidden" name="inv_unit_type<?php echo $row_val;?>" id="inv_unit_type<?php echo $row_val;?>" value="<?php echo  $po_material_unit['name']; ?>"/>
						<input type="hidden" name="inventory_unitType<?php echo $row_val;?>" id="inventory_unitType<?php echo $row_val;?>" value="<?php echo  $po_material_unit['unitType']; ?>"/>

						
						<td nowrap="true" style="text-align:right;">
						 <input type="text" <?php echo  $material_qc_pending; ?> name="used_qty<?php echo $row_val;?>" id="used_qty<?php echo $row_val;?>" value="<?php if($checkMaterialChange!=$material_master_id && $material_qc_pending=="") { echo  ($result['qty']*1); } ?>" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity(<?php echo $row_val;?>,event);" />&nbsp;<?=$result['name']?> 
						</td>
						<td nowrap="true" style="text-align:right;">
						    <input type="text" <?php echo  $material_qc_pending; ?> name="wasted_qty<?php echo $row_val;?>" id="wasted_qty<?php echo $row_val;?>" value="<?php if($checkMaterialChange!=$material_master_id && $material_qc_pending=="") { echo  "0"; } ?>" size="10" style="text-align:right;" onkeyup="changeTotalUsedQuantity(<?php echo $row_val;?>,event);" />&nbsp;<?=$result['name']?> 
						</td>
						<td nowrap="true" style="text-align:right;">
						    <input type="text" <?php echo  $material_qc_pending; ?> name="total_used_qty<?php echo $row_val;?>" id="total_used_qty<?php echo $row_val;?>" value="<?php if($checkMaterialChange!=$material_master_id && $material_qc_pending=="") { echo $result['qty']; } ?>" size="10" style="text-align:right;" readonly />&nbsp;<?=$result['name']?> 
						</td>
						<td nowrap="true" style="text-align:right;">
						    <input type="text" <?php echo  $material_qc_pending; ?> name="total_remaining_qty<?php echo $row_val;?>" id="total_remaining_qty<?php echo $row_val;?>" value="<?php if($checkMaterialChange!=$material_master_id && $material_qc_pending=="") { echo $total_available-$result['qty']; } else { echo $total_available; } $checkMaterialChange=$material_master_id;  ?>" size="10" style="text-align:right;" readonly />&nbsp;<?=$result['name']?> 
						</td>
						<!--
						<td nowrap="true" style="text-align:right;">
						<input type="button" value="Consumed" />
						</td> -->
						<td nowrap="true" style="text-align:center;">
						<?php echo $qc_status_lable ?>
						</td>
						
						
					</tr>
					<?
						$row_val=$row_val+1;
						}
						
					}
				}
				/*
				COMMENTED BY INDRANIL BASU: As per the discussion dated 2011-Oct-27
				as this material PO is not yet generated and all values are N/A.*/
				else //For the material which has not been received
				{
					$backLabelArray=$batch->getBackLabel($material_master_id); //back label info
					
				?>
					<tr bgcolor="<?=$bgcolor?>">
						<td><input type="checkbox" name="rad_button<?=$row_val?>" id="rad_button<?=$row_val?>" disabled="true"/></td>
						<td align="right"><?=$material_master_id?></td>
						<td>
						  <input type="hidden" name="material_type<?=$row_val?>" id="material_type<?=$row_val?>" value="<?=$result['material_type']?>" />
						  <?php echo wordwrap($material_Basic_info['material_name'],40,"<br/>"); ?>
						  <a target="_blank" href="../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>" ><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a>
						</td>
						<td align="right">
						    <input type="text" name="bom_qty_per_item<?=$row_val?>" id="bom_qty_per_item<?=$row_val?>" value="<?=$batch->numberFormatIfDecimal($result['qty']);?>"  size="9"/>&nbsp;<?=$result['name']?>&nbsp;
						    <input type="hidden" name="bom_qty_per_item_hidden<?php echo $row_val;?>" id="bom_qty_per_item_hidden<?php echo $row_val;?>" value="<?=$result['qty']?>"  size="9"/>
						</td>
						<td>N/A</td>
						<td align="right">N/A</td>
						<td align="right">N/A</td>
						<td align="right">N/A</td>
						<td align="right">N/A</td>
						<td align="right">N/A</td>
						<td align="right">N/A</td>
						<td align="center">N/A</td>
					</tr>
				<? $row_val++;
				}/** */
				if($all_po_info) //For the material which has PO Raised
				{
					foreach($all_po_info as $po_info)
					{
					    $qc_status_lable=array(1 => "PO Open",2 => "PO Sent",3 => "PO Partially Received",4 => "PO Received",7=> "PO Completed",8=> "PO Confirmed(NP)",9 => "PO Confirmed");
					$qc_status_text=$qc_status_lable[$po_info['po_status_id']];
					
				?>
					<tr bgcolor="<?=$bgcolor?>">
						<td><input type="checkbox" name="rad_button<?=$row_val?>" id="rad_button<?=$row_val?>" disabled="true"/></td>
						<td style="text-align:right;"><?=$material_master_id?></td>
						<td>
<?php
if($firstMainMaterialFlag == 0 && $week_leo_material_id <= 0){ 

   $batch_prefix = (trim($item_deatils['item_type']) == 'M') ? 'W':'R';
    $batch_suffix = '0';
    if($week_leo_material_id <= 0){
	    if($batch_prefix == 'W'){
		$batch_code = $batch_prefix.date('y');
		$lastfour = getLastFourDigits("W");
		$batch_code .= $lastfour;
		$batch_suffix = $lastfour;
    	    }
	    else
	    {
		$batch_code = $batch_prefix.date('y');
		$lastfour = getLastFourDigits("R");
		$batch_code .= $lastfour;
		$batch_suffix = $lastfour;
	    }
    }elseif($week_leo_material_id > 0){
      
      if($batch_prefix == 'W'){
	    $batch_code = $batch_prefix.date('y');
	    $lastfour = getLastFourDigits("W");
	    $batch_code .= $lastfour;
	    $batch_suffix = $lastfour;
      }
      else
      {
	    $batch_code = $batch_prefix.date('y');
	    $lastfour = getLastFourDigits("R");
	    $batch_code .= $lastfour;
	    $batch_suffix = $lastfour;
      }
    }
    $firstMainMaterialFlag = 1; 
}
?>
						  <input type="hidden" name="material_type<?=$row_val?>" id="material_type<?=$row_val?>" value="<?=$result['material_type']?>" />
						  <?php echo (strlen(trim($material_Basic_info['material_name']))<=40) ? trim($material_Basic_info['material_name']):substr(trim($material_Basic_info['material_name']),0,39)."...";?>
&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>')" <?=$mat_code_display?>><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a>
						</td>
						<td style="text-align:right;">
						  <input type="text" name="bom_qty_per_item<?=$row_val?>" id="bom_qty_per_item<?=$row_val?>" value="<?=$batch->numberFormatIfDecimal($result['qty']);?>"  size="9" style="text-align:right;"/>&nbsp;<?=$result['name']?>&nbsp;
						  <input type="hidden" name="bom_qty_per_item_hidden<?php echo $row_val;?>" id="bom_qty_per_item_hidden<?php echo $row_val;?>" value="<?=$result['qty']?>"  size="9"/>
						</td>
						<td style="text-align:right;">N/A</td>
						<td><a href="../purchaseorder/po_edit.php?po_id=<?=$po_info['po_id']?>&vendor_id=<?=$po_info['vendor_id']?>" target="_BLANK"><?=$po_info['po_number']?></a></td>
						<td style="text-align:right;">N/A</td>
						<td style="text-align:right;">N/A</td>
						<td style="text-align:right;">N/A</td>
						<td style="text-align:right;">N/A</td>
						<td style="text-align:right;">N/A</td>
						<td style="text-align:center;"><?php echo $qc_status_text; ?></td>
					</tr>
				<?		$row_val++;
					}
				}
			}
		}// MAIN FIRST FOREACH
		?>
		<input type="hidden" name="number_of_row" id="number_of_row" value="<?php echo $row_val;?>" />
		<?php
		if($count_exist==0)
		{
		?>
		<tr>
			<td colspan="12" style="color:#FF0000;">No Material received for this Item</td>
		</tr>
		<?php 
		}
	}
?>
</table>
<?php
	}
	$str = ob_get_clean();
	$inventory_room = $batch->select_result_set("$batch->INVENTORY_ROOM","","WHERE is_active=1","*");
	$iroom = '';
	foreach($inventory_room as $ir){
	  $iroom .= $ir['id'].":".$ir['room_name']."@";
	}
	
	$processing_line_rec = $batch->select_result_set("processing_line","","","*");
	$processing_line = '';
	foreach($processing_line_rec as $pl){
	  $processing_line .= $pl['id'].":".$pl['name']."@";
	}
	echo $str."^".$batch_code."^".$item_deatils['item_size']."^".$item_deatils['name']."^".$item_deatils['item_unit_id']."^".$item_deatils['item_number']."^".$item_id."^".$iroom."^".$processing_line;	
}

if($_REQUEST['action_type']=="login")
{
?>
	<table width="100%">
		<tr>
			<td align="right">User Name</td>
			<td><input type="text" name="username" id="username" size="8" /></td>
		</tr>
		<tr>
			<td align="right">Password</td>
			<td><input type="password" name="pass" id="pass" size="8" /></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="button" name="txtUname" value="Sign" size="8" onclick="javascript: checkLoginField('<?=$_REQUEST['test_id']?>','<?=$_REQUEST['sign_type']?>','<?=$_REQUEST['pos']?>');" /></td>
		</tr>
	</table>
	<?php
	$str = ob_get_clean();
	echo $str."^7";	
}

if($_REQUEST['action_type']=="password")
{
?>
	<table width="100%">
		<input type="hidden" name="uid" value="<?=$_REQUEST['uid']?>" />
		<input type="hidden" name="a_value" value="<?=$_REQUEST['a_value']?>" />
		<tr>
			<td align="right">Password</td>
			<td><input type="password" name="pass" id="pass" size="8" onkeydown="return processEnterKey(event,'txtUname');" /></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="button" id="txtUname" name="txtUname" value="Sign" size="8" onclick="javascript: checkPasswordField('<?=$_REQUEST['test_id']?>','<?=$_REQUEST['sign_type']?>','<?=$_REQUEST['pos']?>','<?=$_REQUEST['uid']?>', '<?=$_REQUEST['a_value']?>');" /></td>
		</tr>
	</table>
	<?php
	$str = ob_get_clean();
	echo $str."^7";	
}

if($_REQUEST['action_type']=="deatil_of_room")
{
	$room_id=$_REQUEST['room_id'];
	
	$sql=$db->select_result_set("$db->BATCH_PRODUCTION_ROOM bpr,$db->PLAN_BATCH_BASIC_INFO pbbi,$db->LOCATION_ROOM lr","order by sechedule_start_datetime"," where bpr. room_id='$room_id' and bpr.room_id=lr.id and pbbi.id=bpr.batch_id and pbbi.batch_status_id between 1 and 5","pbbi.batch_code,bpr.sechedule_start_datetime,bpr.schedule_end_datetime,lr.number,bpr.batch_status");
	
	
	?>
	<table width="100%">
		<tr bgcolor="#FFFFCC">
			<td>Room Number</td><td>Batch Code</td><td>Start Time/Date</td><td>End Date/Time</td><td>Room Status</td>
		</tr>
		<?php 
		if($sql){
		foreach($sql as $sql_rec){?>
		<tr>
			<td><?php echo $sql_rec['number'];?></td><td><?php echo $sql_rec['batch_code'];?></td><td><?php echo date('m-d-Y H:m',$sql_rec['sechedule_start_datetime']);?></td><td><?php echo date('m-d-Y H:m',$sql_rec['schedule_end_datetime']);?></td>
			<td>
				<?php
					if($sql_rec['batch_status']=='1')
					{
						echo "Plan";
					}
				?>
			</td>
		</tr>
		<?php }}else{?>
		<tr>
			<td colspan="5" class="style1" align="center"> No Batch is allocated in this room.</td>
		</tr>
		<?php }?>
	</table>		
	<?php

	$str = ob_get_clean();
	echo $str."^8";	
}
if($_REQUEST['action_type']=="login_validate")
{
	$user=$_REQUEST['username'];
	$pass=$_REQUEST['pass'];
	$record_count=$db->validate_login();

	if($record_count==1)
	{
		$test_id=$_REQUEST['test_id'];
		$sign_type=$_REQUEST['sign_type'];
		$time=time();
	
		if($sign_type=="done")
		{
			$action_by="done_by";
			$action_date="done_date";
			$action_str='<font color="red"><i>'.$user.'/'.date("m-d-Y H:i",$time).'</i></font>';
			$pos_str='done_by_date_is_check'.$_REQUEST['pos'];
		}
		else
		{
			$action_by="checked_by";
			$action_date="checked_date";
			$action_str='<font color="blue"><i>'.$user.'/'.date("m-d-Y H:i",$time).'</i></font>';
			$pos_str='checked_by_date_is_check'.$_REQUEST['pos'];
		}
		
	
		$sig_id=$db->select_single_rs("$db->PRODUCTION_TEST_SIGNATURE","*","where batch_id='".$_REQUEST['batch_id']."' and test_id='".$test_id."'");
	
		if($sig_id >= 1)
		{
			$sql="UPDATE $db->PRODUCTION_TEST_SIGNATURE SET ".$action_by."='".$user."',".$action_date."='".$time."' 
			WHERE batch_id='".$_REQUEST['batch_id']."' 
			AND test_id='".$test_id."'";
		}
		else
		{
			$sql="INSERT INTO $db->PRODUCTION_TEST_SIGNATURE(".$action_by.",".$action_date.",batch_id,test_id) values('".$user."','".$time."','".$_REQUEST['batch_id']."','".$test_id."')";
		}
		$db->query($sql);
		$str = ob_get_clean();
		echo $str."^".$sign_type.$test_id."^".$action_str."^".$pos_str."^"."S";	
	}
	else
	{
		$str = ob_get_clean();
		echo $str."^".$sign_type.$test_id."^".$action_str."^".$pos_str."^"."F";
	}
}
if($_REQUEST['action_type']=="account_validate")
{
	$a_value = $_REQUEST['a_value'];
	$user = $_REQUEST['userid'];
	if($_REQUEST['sign_type'] == "done")
	    $stype = "done_by";
	else
	    $stype = "checked_by";

	if($user == $_SESSION["third_party_login_$stype"])
	{
		$test_id=$_REQUEST['test_id'];
		$sign_type=$_REQUEST['sign_type'];
		$time=time();
	
		if($sign_type=="done")
		{
			$action_by="done_by";
			$action_date="done_date";
			$action_str='<font color="red"><i>'.$db->getLoginName($user).'/'.date("m-d-Y H:i",$time).'</i></font>';
			$pos_str='done_by_date_is_check'.$_REQUEST['pos'];
		}
		else
		{
			$action_by="checked_by";
			$action_date="checked_date";
			$action_str='<font color="blue"><i>'.$db->getLoginName($user).'/'.date("m-d-Y H:i",$time).'</i></font>';
			$pos_str='checked_by_date_is_check'.$_REQUEST['pos'];
		}
		//setcookie("third_party_login_$action_by", $user, time()+60);
		$_SESSION["third_party_login_$action_by"] = $user;
	
		$sig_id=$db->select_single_rs("$db->PRODUCTION_TEST_SIGNATURE","*","where batch_id='".$_REQUEST['batch_id']."' and test_id='".$test_id."'");
	
		if($sig_id >= 1)
		{
			$sql="UPDATE $db->PRODUCTION_TEST_SIGNATURE SET ".$action_by."='".$db->getLoginName($user)."',".$action_date."='".$time."', a_value='".$a_value."' 
			WHERE batch_id='".$_REQUEST['batch_id']."' 
			AND test_id='".$test_id."'";
		}
		else
		{
			$sql="INSERT INTO $db->PRODUCTION_TEST_SIGNATURE(".$action_by.",".$action_date.",batch_id,test_id,a_value) values('".$db->getLoginName($user)."','".$time."','".$_REQUEST['batch_id']."','".$test_id."','".$a_value."')";
		}
		$db->query($sql);
		$str = ob_get_clean();
		echo $str."^".$sign_type.$test_id."^".$action_str."^".$pos_str."^"."S"."^".$user."^".$sign_type;	
	}
	else
	{
		$str = ob_get_clean();
		echo $str."^".$sign_type.$test_id."^".$action_str."^".$pos_str."^"."F";
	}
}

if($_REQUEST['action_type']=="password_validate")
{
	$a_value=isset($_REQUEST['a_value'])?$_REQUEST['a_value']:'0';
	$user=$_REQUEST['userid'];
	$pass=$_REQUEST['pass'];
	$record_count=$db->validate_password();

	if($record_count==1)
	{
		$test_id=$_REQUEST['test_id'];
		$sign_type=$_REQUEST['sign_type'];
		$time=time();
	
		if($sign_type=="done")
		{
			$action_by="done_by";
			$action_date="done_date";
			$action_str='<font color="red"><i>'.$db->getLoginName($user).'/'.date("m-d-Y H:i",$time).'</i></font>';
			$pos_str='done_by_date_is_check'.$_REQUEST['pos'];
		}
		else
		{
			$action_by="checked_by";
			$action_date="checked_date";
			$action_str='<font color="blue"><i>'.$db->getLoginName($user).'/'.date("m-d-Y H:i",$time).'</i></font>';
			$pos_str='checked_by_date_is_check'.$_REQUEST['pos'];
		}
		//setcookie("third_party_login_$action_by", $user, time()+60);
		$_SESSION["third_party_login_$action_by"] = $user;
	
		$sig_id=$db->select_single_rs("$db->PRODUCTION_TEST_SIGNATURE","*","where batch_id='".$_REQUEST['batch_id']."' and test_id='".$test_id."'");
	
		if($sig_id >= 1)
		{
			$sql="UPDATE $db->PRODUCTION_TEST_SIGNATURE SET ".$action_by."='".$db->getLoginName($user)."',".$action_date."='".$time."', a_value='".$a_value."' 
			WHERE batch_id='".$_REQUEST['batch_id']."' 
			AND test_id='".$test_id."'";
		}
		else
		{
			$sql="INSERT INTO $db->PRODUCTION_TEST_SIGNATURE(".$action_by.",".$action_date.",batch_id,test_id,a_value) values('".$db->getLoginName($user)."','".$time."','".$_REQUEST['batch_id']."','".$test_id."','".$a_value."')";
		}
		$db->query($sql);
		$str = ob_get_clean();
		echo $str."^".$sign_type.$test_id."^".$action_str."^".$pos_str."^"."S"."^".$user."^".$sign_type;	
	}
	else
	{
		$str = ob_get_clean();
		echo $str."^".$sign_type.$test_id."^".$action_str."^".$pos_str."^"."F";
	}
}

if($_REQUEST['action_type']=="induction_login")
{
?>
	<input type="hidden" name="userid" id="userid" value="<?=$_REQUEST['userid']?>" />
	<table width="100%">
		<tr>
			<td align="right">Password</td><td><input type="password" name="pass" id="pass" size="8" onkeydown="return processEnterKey(event,'txtUname');" /></td>
		</tr>
		<tr>
			<td colspan="2" align="center"><input type="button" name="txtUname" id="txtUname" value="Sign" size="8" onclick="javascript: checkPasswordField('<?=$_REQUEST['type']?>');" /></td>
		</tr>
	</table>
<?php	
}

if($_REQUEST['action_type']=="induction_login_validate_direct")
{
	ob_get_clean();
	$userid=$_REQUEST['userid'];
	$username=$db->getLoginName($userid);
	$batch_id=$_REQUEST['batch_id'];
	$type=$_REQUEST['type'];
	$count_val=$_REQUEST['count_val'];	
	//$record_count=$db->validate_login();
	$sql_basic_info=$batch->select_result_set("$db->PLAN_BATCH_BASIC_INFO pbbi,$db->ITEM_MASTER im, $db->COSTBASIS_MASTER cm","","where pbbi.id=$batch_id and pbbi.item_id=im.id and cm.id=im.item_unit_id","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.item,im.item_number,im.item_size, im.item_unit_id, cm.name as unitname");
//print_r($sql_basic_info);

	//if($record_count==1)
	if($_SESSION["induction_userid"] == $userid)
	{
		$field="batch_id,signature,count_val,date_time,type";
		$value="'".$batch_id."','".$username."','".$count_val."','".time()."','".$type."'";
		$db->insertRec("$db->INDUCTION_TEST_MASTER",$field,$value);
		
		echo "S^".$type."^";

		$induction_test_array=$db->select_result_set("$db->INDUCTION_TEST_MASTER","where batch_id='".$batch_id."' and type='".$type."' and isactive='1'","");

		if($type==1)
		{ $c = 0; $t = 0;
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{
			?>
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="46%"><?=$induction_test['signature']?></td>
					<td width="20%">
					    <?php if($induction_test['nozzleids'] != ''){ ?>
						<a class="thickbox" href="../batch_production/set_nozzle.php?mode=edit&amp;batch_id=<?= $batch_id ?>&amp;return_url=fb&amp;cid=&amp;height=300&amp;width=800&amp;nozzleids=<?php echo $induction_test['nozzleids'];?>" >
					    <?php } ?>
					    <?=$induction_test['count_val']?>
					     <?php $t += $induction_test['count_val']; $c++; if($induction_test['nozzleids'] != ''){ ?></a><?php } ?>
					      &nbsp;<?php echo $sql_basic_info[0]['unitname'];?>
					</td>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
					<td><a href="induction_page.php?mode=delete&amp;nid=<?= $induction_test['id'] ?>&amp;batch_id=<?= $induction_test['batch_id'] ?>" onclick="return confirmDelete();">[Delete]</a></td>
				</tr>
			<?
				}
			?>
			<tr>
			<td colspan="5">
			<div class="hor_line"></div>
			</td>
			</tr>
			<tr>
			  <td colspan="2" align="center"><strong>Average</strong></td>
			  <td colspan="3"><?php $avg = ($t/$c); echo round($avg,2); ?>&nbsp;<?php echo $sql_basic_info[0]['unitname'];?></td>
			</tr>
		</table>
	<?	
		}
		elseif($type==2 || $type==3 || $type==4)
		{	
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{
			?>
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
				</tr>
			<?
				}
			?>
		</table>
	<?
		}
	}
	else
	{
		echo "F^".$type."^";
		$induction_test_array=$db->select_result_set("$db->INDUCTION_TEST_MASTER","where batch_id='".$batch_id."' and type='".$type."' and isactive='1'","");
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<? $t = 0; $c = 0; 
				foreach($induction_test_array as $induction_test)
				{ $t += $induction_test['count_val']; $c++;
			?>			
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<?
						if($type==1)
						{
					?>
					<td width="20%">
					    
					    <?=$induction_test['count_val']?>&nbsp;<?php echo $sql_basic_info[0]['unitname'];?>
					   
					</td>
					<?
						}
					?>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
					<td><a href="induction_page.php?mode=delete&amp;nid=<?= $induction_test['id'] ?>&amp;batch_id=<?= $induction_test['batch_id'] ?>" onclick="return confirmDelete();">[Delete]</a></td>
				</tr>
			<?
				} if($t > 0){
			?>
				    <tr>
				    <td colspan="5">
				    <div class="hor_line"></div>
				    </td>
				    </tr>
				    <tr>
					  <td colspan="2" align="center"><strong>Average</strong></td>
					  <td colspan="3"><?php echo round(($t/$c), 2); ?>&nbsp;<?php echo $sql_basic_info[0]['unitname'];?></td>
				    </tr>
			<?php } ?>
		</table>
	<?
	}	
}




if($_REQUEST['action_type']=="induction_login_validate")
{
	$username=$_REQUEST['username'];
	$batch_id=$_REQUEST['batch_id'];
	$type=$_REQUEST['type'];
	$count_val=$_REQUEST['count_val'];	
	$record_count=$db->validate_login();

	if($record_count==1)
	{
		$field="batch_id,signature,count_val,date_time,type";
		$value="'".$batch_id."','".$username."','".$count_val."','".time()."','".$type."'";
		$db->insertRec("$db->INDUCTION_TEST_MASTER",$field,$value);
		
		echo "S^".$type."^";

		$induction_test_array=$db->select_result_set("$db->INDUCTION_TEST_MASTER","where batch_id='".$batch_id."' and type='".$type."' and isactive='1'","");

		if($type==1)
		{$c =       0; $t = 0;
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{
				    $t += $induction_test['count_val']; $c++;
			?>			
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<td width="20%"><?=$induction_test['count_val']?></td>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
				</tr>
			<?
				}
			?>
			<tr>
			<td colspan="5">
			<div class="hor_line"></div>
			</td>
			</tr>
			<tr>
			  <td colspan="2" align="center"><strong>Average</strong></td>
			  <td colspan="3"><?php $avg = ($t/$c) ; echo $avg; ?></td>
			</tr>
		</table>
	<?	
		}
		elseif($type==2 || $type==3 || $type==4)
		{	
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{
			?>
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
				</tr>
			<?
				}
			?>
		</table>
	<?
		}
	}
	else
	{
		echo "F^".$type."^";
		$induction_test_array=$db->select_result_set("$db->INDUCTION_TEST_MASTER","where batch_id='".$batch_id."' and type='".$type."' and isactive='1'","");
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{
			?>			
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<?
						if($type==1)
						{
					?>
					<td width="20%"><?=$induction_test['count_val']?></td>
					<?
						}
					?>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
				</tr>
			<?
				}
			?>
		</table>
	<?
	}	
}


if($_REQUEST['action_type']=="induction_password_validate")
{
	ob_get_clean();
	$userid = $_REQUEST['userid'];
	$username = $db->getLoginName($userid);
	$batch_id=$_REQUEST['batch_id'];
	$type=$_REQUEST['type'];
	$count_val=$_REQUEST['count_val'];	
	$record_count=$db->validate_password();
	$sql_basic_info=$batch->select_result_set("$db->PLAN_BATCH_BASIC_INFO pbbi,$db->ITEM_MASTER im, $db->COSTBASIS_MASTER cm","","where pbbi.id=$batch_id and pbbi.item_id=im.id and cm.id=im.item_unit_id","pbbi.id as pbid,pbbi.item_qty,pbbi.bonus_qty,pbbi.final_item_size,pbbi.batch_code,pbbi.wastage_tolerance,pbbi.batch_status_id,im.id as imid,im.item,im.item_number,im.item_size, im.item_unit_id, cm.name as unitname");


	if($record_count==1)
	{
		$field="batch_id,signature,count_val,date_time,type";
		$value="'".$batch_id."','".$username."','".$count_val."','".time()."','".$type."'";
		$db->insertRec("$db->INDUCTION_TEST_MASTER",$field,$value);
		ob_start("callback");
		echo "S^".$type."^";

		$induction_test_array=$db->select_result_set("$db->INDUCTION_TEST_MASTER","where batch_id='".$batch_id."' and type='".$type."' and isactive='1'","");
		$_SESSION["induction_userid"] = $userid;
		if($type==1)
		{$t = 0; $c = 0;
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{ $t = $t + $induction_test['count_val']; $c++;
			?>			
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<td width="20%"><?=$induction_test['count_val']?>&nbsp;<?php echo $sql_basic_info[0]['unitname']; ?></td>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
					<td><a href="induction_page.php?mode=delete&amp;nid=<?= $induction_test['id'] ?>&amp;batch_id=<?= $induction_test['batch_id'] ?>" onclick="return confirmDelete();">[Delete]</a></td>
				</tr>
			<?
				}
			?>
			<td colspan="5">
			<div class="hor_line"></div>
			</td>
			</tr>
			<tr>
			      <td align="center" colspan="2"><strong>Average</strong></td>
			      <td align="left" colspan="3"><?= round(($t/$c), 2) ?>&nbsp;<?php echo $sql_basic_info[0]['unitname']; ?></td>
			</tr>
		</table>
	<?	echo "^".$userid;
		}
		elseif($type==2 || $type==3 || $type==4)
		{	
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?
				foreach($induction_test_array as $induction_test)
				{
			?>
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
				</tr>
			<?
				}
			?>
		</table>
	<?
		}
	}
	else
	{
		ob_start("callback");
		echo "F^".$type."^";
		$induction_test_array=$db->select_result_set("$db->INDUCTION_TEST_MASTER","where batch_id='".$batch_id."' and type='".$type."' and isactive='1'","");
	?>
		<table width="100%" cellpadding="0" cellspacing="0">
			<?	$t = 0; $c = 0;
				foreach($induction_test_array as $induction_test)
				{ $t += $induction_test['count_val']; $c++;
			?>			
				<tr>
					<td width="15%"><?=date("G:i",$induction_test['date_time'])?></td>
					<td width="40%"><?=$induction_test['signature']?></td>
					<?
						if($type==1)
						{
					?>
					<td width="20%"><?=$induction_test['count_val']?>&nbsp;<?php echo $sql_basic_info[0]['unitname']; ?></td>
					<?
						}
					?>
					<td width="25%"><?=date("m-d-Y",$induction_test['date_time'])?></td>
					<td><a href="induction_page.php?mode=delete&amp;nid=<?= $induction_test['id'] ?>&amp;batch_id=<?= $induction_test['batch_id'] ?>" onclick="return confirmDelete();">[Delete]</a></td>
				</tr>
			<?
				}
			?>
			<tr>
			<td colspan="5">
			<div class="hor_line"></div>
			</td>
			</tr>
			<tr>
			  <td colspan="2" align="center"><strong>Average</strong></td>
			  <td colspan="3"><?php $avg = ($t/$c); echo round($avg,2); ?>&nbsp;<?php echo $sql_basic_info[0]['unitname']; ?></td>
			</tr>
		</table>
	<?
	}
}


/** *********************************************************** **/

if($_REQUEST['action_type']=="nozzle_password_validate")
{
	ob_get_clean();
	$userid = $_REQUEST['userid'];
	$username = $db->getLoginName($userid);
	$batch_id=$_REQUEST['batch_id'];
	$type=$_REQUEST['type'];
	$count_val=$_REQUEST['count_val'];	
	$record_count=$db->validate_password();

	if($record_count==1)
	{
	    echo "1";
	} else {
	    echo "0";
	}
}



/** *********************************************************** **/

if($_REQUEST['action_type']=="all_plan_batch")
{
	$batch_code = $_POST["plan_bat_code"];
	$item = $_POST["plan_ite_name"];
	$item_number = $_POST["plan_ite_code"];
	$status_name = $_POST["plan_bat_stat"];
	$select = "";
	
	$str = "";
	if(!empty($batch_code))
	{
		$str .=" and pbbi.batch_code = '$batch_code'";
	}
	if(!empty($item))
	{
		$str .=" and im.item like '$item'";
	}
	if(!empty($item_number))
	{
		$str .=" and im.item_number ='$item_number'";
	}
	if(!empty($status_name))
	{
		$str .=" and bsm.status_name='$status_name'";
		$select = $status_name;
	}
	if($_POST["viewall"]==" View All ")
	{
		$str="";
		$status_name = "";
	}
  
	$all_batch=$db->select_result_set("$db->ITEM_MASTER im,$db->PLAN_BATCH_BASIC_INFO pbbi,$db->PLAN_BATCH_MATERIAL_INFO pbm,$db->BATCH_PRODUCTION_ROOM bpr,$db->BATCH_STATUS_MASTER bsm","","where pbm.batch_id=pbbi.id and pbbi.item_id=im.id and bpr.batch_id=pbbi.id and bsm.id=pbbi.batch_status_id $str GROUP BY pbid","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number,pbm.mat_master_id,pbm.mat_name,pbm.mat_code,pbm.inventory_qty,pbm.qc_qty,pbm.pending_receive_qty,pbm.bom_qty_per_item,pbm.qty_to_run_batch,pbm.short_or_excess,bpr.schedule_start_time,bpr.schedule_end_time,bsm.status_name,bsm.id as bsmid");

	$batch_stat = $db->select_result_set("$db->BATCH_STATUS_MASTER bsm","","","*");
	
	$batch_stat_opt = "<select name=\"plan_bat_stat\" id=\"plan_bat_stat\" >";
	$batch_stat_opt .= "<option value=''>";
	$batch_stat_opt .= " select ";
	$batch_stat_opt .= "</option>";

	foreach($batch_stat as $val)
	{
		if($status_name != "" && $status_name == $val["status_name"])
		{
			$sel = "selected";
		}
		else
		{
			$sel = "";
		}
		$batch_stat_opt .= "<option value=\"$val[status_name]\" $sel >";
		$batch_stat_opt .= $val["status_name"];
		$batch_stat_opt .= "</option>";
	}
  	$batch_stat_opt .= "</select>";
?>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
<table width="100%" border="0" cellpadding="3" cellspacing="3">
	<tr>
		<td colspan="8" bgcolor="#99ccff" align="right">&nbsp;</td>
	</tr>
	<tr>
		<td colspan="8" align="right">
			<div align="center" id="ffh">
				<fieldset>
					<legend>Batch Lookup</legend>
					<form method="post" action="<?=$_SERVER[PHP_SELF];?>?action_type=all_plan_batch" id="planbatchfrm" name="planbatchfrm">
					<table width="90%" cellspacing="2" cellpadding="2" border="0" align="center">
						<tbody>
						<tr>
							<td align="left" class="head"><strong>Batch Code</strong></td>
							<td align="left" class="head"><input type="text" name="plan_bat_code" id="plan_bat_code" value="" >&nbsp;</td>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" colspan="3" class="head">&nbsp;</td>
							</tr>
							<tr>
							<td align="left" class="head"><strong>Item Code</strong></td>
							<td align="left" class="head"><strong><input type="text" name="plan_ite_code" id="plan_ite_code" value="" ></strong></td>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" colspan="3" class="head">&nbsp;</td>
							</tr>
							<tr>
							<td align="left" class="head"><strong>Batch Status</strong></td>
							<td align="left" colspan="3" class="head">&nbsp;<?=$batch_stat_opt;?></td>
							<td align="left" colspan="3" class="head">&nbsp;</td>
							</tr>
							<tr>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" class="head"><input type="submit" value=" Search " id="planbatchsub" name="planbatchsub">&nbsp;<input type="submit" name="viewall" value=" View All " ></td>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" class="head">&nbsp;</td>
							<td align="left" colspan="3" class="head">&nbsp;</td>
							</tr>
					</tbody>
					</table>
					</form>
				</fieldset> 
		</div>
		</td>
	</tr>
	<tr>
		<td colspan="8" bgcolor="#99ccff" align="right">&nbsp;</td>
	</tr>
	<tr>
		<td><div align="center" id="ffh">
			<fieldset>
				<legend>Batch List</legend>
				<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
					<tr bgcolor="#999999">
						<td nowrap="true">Batch Code</td>
						<td nowrap="true">Material Name</td>
						<td nowrap="true">Item Code</td>
						<td nowrap="true">Batch Qty</td>
						<td nowrap="true">Wastage Tolerance</td>
						<td nowrap="true">Batch Status</td>
						<td nowrap="true">Start Date</td>
						<td nowrap="true">End Date</td>
					</tr>
					<?php	
					if($all_batch)
					{
						foreach($all_batch as $mat_info)
						{
					?>
							<tr>
								<td><?=$mat_info['batch_code']?></td>
								<td><?=$mat_info['item']?></td>
								<td><?=$mat_info['item_number']?></td>
								<td><?=$mat_info['item_qty']?></td>
								<td><?=$mat_info['wastage_tolerance']?>%</td>
								<td><?=$mat_info['status_name']?></td>
								<td><?=date('m-d-Y',$mat_info['schedule_start_time'])?></td>
								<td><?=date('m-d-Y',$mat_info['schedule_end_time'])?></td>
							</tr>
							<?php
						}
					}
					else
					{
					?>
						<tr>
							<td colspan="8" style="color:#FF0000;" align="center">No Batch Found</td>
						</tr>
					<?php 
					}
					?>
				</table>
			</fieldset>
		</div></td>
	</tr>
</table>
<?php
	$str = ob_get_clean();
	echo $str;	
}

if($_REQUEST['action_type']=="all_room_location")
{

  $lookuproomname = $_POST["lookuproomname"];
  $lookupbatcod = $_POST["lookupbatcod"];
  $lookupbatsta = $_POST["lookupbatsta"];

   
  $str = "";
  if(!empty($lookuproomname))
  {
    $str .=" and room_id='$lookuproomname'";
  }
  if(!empty($lookupbatcod))
  {
    $str .=" and pbbi.batch_code='$lookupbatcod'";
  }
  if(!empty($lookupbatsta))
  {
    $str .=" and bsm.status_name='$lookupbatsta'";
  }
  
  if($_POST["viewall"]==" View All ")
  {
    $str="";
  }
	$all_batch=$db->select_result_set("$db->ITEM_MASTER im,$db->PLAN_BATCH_BASIC_INFO pbbi,$db->PLAN_BATCH_MATERIAL_INFO pbm,$db->BATCH_PRODUCTION_ROOM bpr,$db->BATCH_STATUS_MASTER bsm","","where pbm.batch_id=pbbi.id and pbbi.item_id=im.id and bpr.batch_id=pbbi.id and bsm.id=pbbi.batch_status_id $str GROUP BY pbid","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number,pbm.mat_master_id,pbm.mat_name,pbm.mat_code,pbm.inventory_qty,pbm.qc_qty,pbm.pending_receive_qty,pbm.bom_qty_per_item,pbm.qty_to_run_batch,pbm.short_or_excess,bpr.schedule_start_time,bpr.schedule_end_time,bsm.status_name,bsm.id as bsmid,room_id");
?>
	<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
	<table width="100%" border="0" cellpadding="3" cellspacing="3">
	<tr><td>
	    <fieldset>
	      <legend>Search Room Lookup</legend>
	        <form method="post" action="<?=$_SERVER[PHP_SELF];?>?action_type=all_room_location" id="roomlookfrm" name="roomlookfrm">
	        <table width="100%" border="0" cellpadding="3" cellspacing="3">
	          <tr><td bgcolor="#99ccff" colspan="4" >&nbsp;</td></tr>
	          <tr><td ><strong>Room Name</strong></td>
	              <td ><select name="lookuproomname" id="lookuproomname" >
	                    <option value="">select</option>
	                    <option value="1">Room 1</option>
	                    <option value="2">Room 2</option>
	                    <option value="3">Room 3</option>
	                    <option value="4">Room 4</option>
	                    <option value="5">Room 5</option>
	                    <option value="6">Room 6</option>
	                    <option value="7">Room 7</option>
	                    </select>
	              </td>
	              <td >&nbsp;</td><td >&nbsp;</td></tr>
	          <tr><td ><strong>Batch Code</strong></td><td ><input type="text" name="lookupbatcod" id="lookupbatcod" /></td><td >&nbsp;</td><td >&nbsp;</td></tr>
	          <tr><td ><strong>Batch Status</strong></td><td ><input type="text" name="lookupbatsta" id="lookupbatsta" /></td><td >&nbsp;</td><td >&nbsp;</td></tr>
	          <tr><td >&nbsp;</td><td ><input type="submit" value=" Search " id="planbatchsub" name="planbatchsub">&nbsp;<input type="submit" name="viewall" value=" View All " >&nbsp;</td><td >&nbsp;</td><td >&nbsp;</td></tr>
	          <tr><td bgcolor="#99ccff" colspan="4" >&nbsp;</td></tr>
	        </table>
	        </form>
	    </fieldset>
	</td></tr>
	<tr><td>
	  <fieldset>
	  <legend>Room Lookup</legend>
	  <table width="100%" border="0" cellpadding="3" cellspacing="3">
		  <tr bgcolor="#999999">
			  <td>Room Name</td>
			  <td>Batch Code</td>
			  <td>Batch Status</td>
			  <td>Start Date</td>
			  <td>End Date</td>
		  </tr>
		  <?php	
		  if($all_batch)
		  {
			  foreach($all_batch as $mat_info)
			  {
		  ?>
				  <tr>
					  <td><? echo "Room".$mat_info['room_id'];?></td>
					  <td><?=$mat_info['batch_code']?></td>
					  <td><?=$mat_info['status_name']?></td>
					  <td><?=date('m-d-Y',$mat_info['schedule_start_time'])?></td>
					  <td><?=date('m-d-Y',$mat_info['schedule_end_time'])?></td>
				  </tr>
				  <?php
			  }
		  }
		  else
		  {
		  ?>
			  <tr>
				  <td colspan="8" style="color:#FF0000;">No Room Location Found</td>
			  </tr>
		  <?php 
		  }
		  ?>
	  </table>
	  </fieldset>
	</td></tr>
	</table>
<?php
	$str = ob_get_clean();
	echo $str;		
}
if($_REQUEST['action_type']=="all_bom_info")
{
	$rawMaterial=$batch->getMaterialDetails("R");
	$packMaterial=$batch->getMaterialDetails("P");
	$labelMaterial=$batch->getMaterialDetails("L");

	$item_deatils=$db->select_single_rs("$db->ITEM_MASTER im,$db->COSTBASIS_MASTER cm","im.*","where im.item_unit_id=cm.id AND im.id='".$_REQUEST['item_id']."'");
?>
	<table width="100%" border="0" cellpadding="3" cellspacing="3" style="line-height:18px;">
		<tr>
			<td colspan="7" style="background:#999; height:20px; color:#FFF;"><strong>BOM Information</strong></td>
		</tr>
		<tr style="background:#666; height:20px; color:#FFF;">
			<td style="color:#FFF;">Material Category</td>
			<td style="color:#FFF;">Material</td>
			<td style="color:#FFF;">Material Id</td>
			<td style="color:#FFF;">Quantity</td>
			<td style="color:#FFF;">Unit</td>
			<td style="color:#FFF;" align="right">Last Purchased Unit</td>
			<td style="color:#FFF;" align="right">Last Purchased Cost</td>
		</tr>
		<tr>
			<td colspan="7" style="background:#999; height:20px; color:#FFF;"><strong>Raw Materials</strong></td>
		</tr>
		<?php	
		if($rawMaterial)
		{
			foreach($rawMaterial as $rawMaterialInfo)
			{

				$sqlLastPurchaseInfo="SELECT price,name,unit_amount FROM $db->PO_MATERIALS AS pm,$db->VENDOR_MATERIALS AS vm,$db->COSTBASIS_MASTER as cm WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and pm.material_id='".$rawMaterialInfo['mid']."' ORDER BY pm.modified_on DESC LIMIT 0,1";
				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				$material_category_array=explode(",",$rawMaterialInfo['material_category']);
				
				$category_name=$batch->getCategory($material_category_array[0]);
				$backLabelArray=$batch->getBackLabel($rawMaterialInfo['mid']);
				$rowLastPurchaseInfo['price']=$rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount'];
		?>
				<tr>
					<td><?=$category_name;?></td>
					<td><?=stripslashes($rawMaterialInfo['material_name'])?>&nbsp;<a href="javascript:forceDownload('../force_download.php?file=../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>')"><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a></td>
					<td align="right"><?=$rawMaterialInfo['mid']?></td>
					<td align="right"><?=$rawMaterialInfo['bomqty']?></td>
					<td align="right"><?=$rawMaterialInfo['name']?></td>
					<td align="right"><?=$rowLastPurchaseInfo['name']?></td>
					<td align="right"><? if(!empty($rowLastPurchaseInfo['price'])){ echo number_format($rowLastPurchaseInfo['price'],5);} else { echo "No PO Available";}?></td>
				</tr>
		<?php 
			}
		}
		else
		{
		?>
			<tr>
				<td colspan="7" style="color:#FF0000;" align="center">No Raw Material Found</td>
			</tr>
		<?php 
		}
		?>
		<tr>
			<td colspan="7" style="background:#999; height:20px; color:#FFF;"><strong>Packaging Materials</strong></td>
		</tr>
		<?php	
		if($packMaterial)
		{
			foreach($packMaterial as $packMaterialInfo)
			{
				$sqlLastPurchaseInfo="SELECT price,name,unit_amount FROM $db->PO_MATERIALS AS pm,$db->VENDOR_MATERIALS AS vm,$db->COSTBASIS_MASTER as cm WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and pm.material_id='".$packMaterialInfo['mid']."' ORDER BY pm.modified_on DESC LIMIT 0,1";
				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				$material_category_array=explode(",",$packMaterialInfo['material_category']);
				
				$category_name=$batch->getCategory($material_category_array[0]);
				$backLabelArray=$batch->getBackLabel($packMaterialInfo['mid']);
				$rowLastPurchaseInfo['price']=$rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount'];
		?>
				<tr>
					<td><?=$category_name;?></td>
					<td><?=stripslashes($packMaterialInfo['material_name'])?>&nbsp;<a href="../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>" target="_blank"><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a></td>
					<td align="right"><?=$packMaterialInfo['mid']?></td>
					<td align="right"><?=$packMaterialInfo['bomqty']?></td>
					<td align="right"><?=$packMaterialInfo['name']?></td>
					<td align="right"><?=$rowLastPurchaseInfo['name']?></td>
					<td align="right"><? if(!empty($rowLastPurchaseInfo['price'])){ echo number_format($rowLastPurchaseInfo['price'],5);} else { echo "No PO Available";} ?></td>
				</tr>
		<?php
			}
		}
		else
		{
		?>
			<tr>
				<td colspan="7" style="color:#FF0000;" align="center">No Package Material Found</td>
			</tr>
		<?php 
		}
		?>
		<tr>
			<td colspan="7" style="background:#999; height:20px; color:#FFF;"><strong>Label Materials</strong></td>
		</tr>
		<?php	
		if($labelMaterial)
		{
			foreach($labelMaterial as $labelMaterialInfo)
			{
				$sqlLastPurchaseInfo="SELECT price,name,unit_amount FROM $db->PO_MATERIALS AS pm,$db->VENDOR_MATERIALS AS vm,$db->COSTBASIS_MASTER as cm WHERE vm.material_master_id=pm.material_id AND pm.cost_basis_id=cm.id and pm.material_id='".$labelMaterialInfo['mid']."' ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseInfo=mysql_query($sqlLastPurchaseInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());
				$rowLastPurchaseInfo=mysql_fetch_assoc($rsLastPurchaseInfo);
				$material_category_array=explode(",",$labelMaterialInfo['material_category']);
				
				$category_name=$batch->getCategory($material_category_array[0]);
				$backLabelArray=$batch->getBackLabel($labelMaterialInfo['mid']);
				$rowLastPurchaseInfo['price']=$rowLastPurchaseInfo['price']/$rowLastPurchaseInfo['unit_amount'];
		?>
				<tr>
					<td><?=$category_name;?></td>
					<td><?=stripslashes($labelMaterialInfo['material_name'])?>&nbsp;<a href="../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>" target="_blank"><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a></td>
					<td align="right"><?=$labelMaterialInfo['mid']?></td>
					<td align="right"><?=$labelMaterialInfo['bomqty']?></td>
					<td align="right"><?=$labelMaterialInfo['name']?></td>
					<td align="right"><?=$rowLastPurchaseInfo['name']?></td>
					<td align="right"><? if(!empty($rowLastPurchaseInfo['price'])){ echo number_format($rowLastPurchaseInfo['price'],5); } else { echo "No PO Available";}?></td>
				</tr>
		<?php
			}
		}
		else
		{
		?>
			<tr>
				<td colspan="7" style="color:#FF0000;" align="center">No Label Material Found</td>
			</tr>
		<?php 
		}
		?>
		<tr>
			<td colspan="7" align="center" style="padding-top:15px;"><input type="button" name="next" id="next" value="Next" onclick="javascript: disable_bom_enable_plan_batch();"></td>
		</tr>
	</table>
<?php
	$str = ob_get_clean();
	echo $str."^<a href='../material/item_detail.php?id=".$item_deatils['id']."&page_action=item&color=Z1' target='_BLANK'>".$item_deatils['item_number']."</a>";		
}
if($_REQUEST['action_type']=="final_material_list")
{
?>	
<table width="100%" id="tab1" cellspacing="2" cellpadding="3">
	<tr bgcolor="#999999">
		<td nowrap="true"><b>Mat Id</b></td>
		<td nowrap="true"><b>Material Name</b></td>
		<td nowrap="true"><b>BOM Qty</b></td>
		<td nowrap="true"><b>Qty Required</b></td>
		<td nowrap="true"><b>Material Code</b></td>
		<td nowrap="true"><b>Net Inventory</b></td>
		<!-- <td nowrap="true"><b>Location</b></td> -->
		<td nowrap="true"><b>Total Used</b></td>
		<td nowrap="true"><b>Remaining Inv.</b></td>
	</tr>
	<?php
	if(!empty($_REQUEST['mat_code_id_string']))
	{
		$mat_code_id_string_array=explode("##",$_REQUEST['mat_code_id_string']);
		$mat_id_array=array_unique(explode(",",$mat_code_id_string_array[1]));
		$mat_code_array=explode(",",$mat_code_id_string_array[0]);
	
		/**********************Set BG color************************/
		$p=0;
		foreach($mat_id_array as $mat_id)
		{			
			$remainder=($p%2);
			if($remainder==0)
			{
				$bgcolor="#edeceb";	
			}
			elseif($remainder==1)
			{
				$bgcolor="#d3d3d3";
			}
			$sql_bgcolor_array[$mat_id]=$bgcolor;
			$p++;
		}
		
		/**********************************************************/
		foreach($mat_id_array as $mat_id)
		{ 
			$material_info=$db->select_single_rs("$db->MATERIAL_MASTER mm","*","where mm.id='$mat_id' ","mm.material_name");

			$material_receive_info=$db->select_result_set("$db->MATERIAL_RECEIVE mr","","where mr.material_master_id='$mat_id'","mr.id as mrid,mr.material_code,mr.material_master_id,mr.qty_received,mr.qty_ordered,mr.qty_accepted,mr.qc_status,mr.po_id,mr.sold_out,mr.inventory_qty,mr.exp_date,mr.delivery_receiver_id");
			$backLabelArray=$batch->getBackLabel($mat_id);

			$bgcolor=$sql_bgcolor_array[$mat_id];
		?>
		<tr bgcolor="<?=$bgcolor?>" id="<?=$mat_id?>">
			<td nowrap="true" style="text-align:right;"><?=$mat_id?></td>
			<td nowrap="true">
			  <?php echo wordwrap($material_info['material_name'],40,"<br/>"); ?>&nbsp;<a href="javascript:forceDownload('force_download.php?file=../uploads/files/back_label/<?=$backLabelArray[0]['pdf_path']?>')" <?=$mat_code_display?>><? if($backLabelArray[0]['revision_no']) echo "(".$backLabelArray[0]['revision_no'].")";?></a>
			</td>
			<td style="text-align:right;">
			    <span id="bom_qty_per_item_text<?=$mat_id?>"></span>
			    <input type="hidden" name="bom_qty_per_item_final<?=$mat_id?>" id="bom_qty_per_item_final<?=$mat_id?>" value="" />
			    <span id="bom_unit_per_item_final<?=$mat_id?>"></span>
			</td>
			<td nowrap="true" style="text-align:right;">
			      <input type="text" name="qty_to_run_batch_final<?=$mat_id?>" id="qty_to_run_batch_final<?=$mat_id;?>" value="0" readonly="" size="15"  style="text-align:right;"/>
			      <span id="run_batch_unit<?=$mat_id;?>"></span>
			</td>
			<td>
			    <table  border="0" cellpadding="3" cellspacing="3" align="right">
				<?
				foreach($material_receive_info as $result_info)
				{
					if(in_array($result_info['material_code'],$mat_code_array))
					{
				?>
				<tr>
					<td style="text-align:right;"><input type="hidden" name="mat_master_id_final<?=$result_info['material_code'];?>" id="mat_master_id_final<?=$result_info['material_code'];?>" value="<?=$mat_id?>"><input type="hidden" name="qty_to_run_batch_final<?=$result_info['material_code'];?>" id="qty_to_run_batch_final<?=$result_info['material_code'];?>" value=""><input type="hidden" name="material_receive_id_final<?=$result_info['material_code'];?>" id="material_receive_id_final<?=$result_info['material_code'];?>" value="<?=$result_info['mrid'];?>"><?=$result_info['material_code'];?></td>
				</tr>
				<?
					}
				}
				?>
			    </table>
			</td>
			<td style="text-align:right;"><table  border="0" cellpadding="3" cellspacing="3" align="right">
				<?
				foreach($material_receive_info as $result_info)
				{
					if(in_array($result_info['material_code'],$mat_code_array))
					{
				?>
				<tr>
					<td style="text-align:right;">
					  <span id="inventory_qty<?=$result_info['material_code'];?>"></span>
					  <input type="hidden" name="inventory_qty_final<?=$result_info['material_code'];?>" id="inventory_qty_final<?=$result_info['material_code'];?>" value="" />&nbsp;
					  <span id="inventory_unit<?=$result_info['material_code'];?>"></span>
					</td>
				</tr>
				<?
					}
				}
				?>
			</table></td>
			<!-- 
			<td><table  border="0" cellpadding="3" cellspacing="3" align="right">
				<?
				foreach($material_receive_info as $result_info)
				{
					if(in_array($result_info['material_code'],$mat_code_array))
					{
						$loc_info_array=$db->select_single_rs("$db->INVENTORY_CELL ic","*","where ic.material_code='".$result_info['material_code']."' ","ic.material_code");
				?>
				<tr>
					<td style="text-align:right;"><?=$loc_info_array['loc_id_num'];?></td>
				</tr>
				<?
					}
				}
				?>
			</table></td> -->
			<td style="text-align:right;"><table  border="0" cellpadding="3" cellspacing="3" align="right">
				<?
				foreach($material_receive_info as $result_info)
				{
					if(in_array($result_info['material_code'],$mat_code_array))
					{
				?>
				<tr>
					<td style="text-align:right;"><span id="used<?=$result_info['material_code'];?>"></span><input type="hidden" name="used_final<?=$result_info['material_code'];?>" id="used_final<?=$result_info['material_code'];?>" value="" />&nbsp;<span id="used_unit<?=$result_info['material_code'];?>"></span></td>
				</tr>
				<?
					}
				}
				?>
			</table></td>
			<td style="text-align:right;"><table  border="0" cellpadding="3" cellspacing="3" align="right">
				<?
				foreach($material_receive_info as $result_info)
				{
					if(in_array($result_info['material_code'],$mat_code_array))
					{
				?>
				<tr>
					<td style="text-align:right;"><span id="balance<?=$result_info['material_code'];?>"></span><input type="hidden" name="balance_final<?=$result_info['material_code'];?>" id="balance_final<?=$result_info['material_code'];?>" value="" />&nbsp;<span id="balance_unit<?=$result_info['material_code'];?>">abcd</span></td>
				</tr>
				<?
					}
				}
				?>
			</table></td>
			
		</tr>
		<tr>
			<td colspan="9">&nbsp;</td>
		</tr>
	<?
		}
	?>
	<input type="hidden" name="mat_id_string" id="mat_id_string" value="<?=implode(",",$mat_id_array)?>">
	<input type="hidden" name="mat_code_string" id="mat_code_string" value="<?=$mat_code_id_string_array[0];?>">
	<?
	}
	else
	{
	?>
	<tr>
		<td colspan="9" align="center">No record found</td>
	</tr>
	<?
	}
	?>
</table>
<?php
	$str = ob_get_clean();
	echo $str."^1";
}

function getLastFourDigits($mode="R"){
    $db=new common_class_function();

    $table_name="plan_batch_basic_info";
    $date=date("y");
    $batch_code_res = $db->select_single_rs($table_name,"batch_code"," where batch_code like '".$mode.$date."%' order by id desc");   
	if($batch_code_res['batch_code'])
	{
		$batch_code=$batch_code_res['batch_code'];
		$batch_code_suffix=(string)((int)(substr((string)$batch_code,3,4))+1);
		$batch_code_suffix_new=(string)((int)(substr((string)$batch_code,1,2)));
		if($batch_code_suffix_new < $date)
		{
			$lastfour="0001";
		}
		else
		{
		    $lastfour = $batch_code_suffix;
		    if(strlen($lastfour) == 1){
			$lastfour = '000'.$lastfour;
		    }elseif(strlen($lastfour) == 2){
			$lastfour = '00'.$lastfour;
		    }elseif(strlen($lastfour) == 3){
			$lastfour = '0'.$lastfour;
		    }
		}
		
	}
	else{
		   $lastfour="0001";
	} 
    return $lastfour;
}

function createBatchCode($primary,$material_code)
{
	$db=new common_class_function();
	if($primary==0)
	{
		$str2=$material_code;
		$field_name="batch_code";
		$table_name="plan_batch_basic_info";
		$where="where batch_code like '$str2%'";
		$orderBy="order by batch_code";
		$batch_code_res=$db->select_result_set($table_name,$orderBy,$where,$field_name);
		if(!empty($batch_code_res))
		{
			foreach($batch_code_res as $v)
			{	
				
				$chk_batch_code_cancelled=preg_replace("/(\d+)(\w{2})(\w*)/","$3",$v['batch_code']);
				$chk_batch_code=preg_replace("/(\d+)(\w{2})(\w*)/","$1$2",$v['batch_code']);
				if($chk_batch_code_cancelled=="C")
				{
					$field_name="count(*) as count";
					$table_name="plan_batch_basic_info";
					$where="where batch_code='$chk_batch_code'";
					$batch_code_count=$db->select_single_rs($table_name,$field_name,$where);
					if($batch_code_count[0]['count']==0)
					{
						$batch_code=$chk_batch_code;
						break;
					}
					
				}
			}
		}
		
		if(empty($batch_code))
		{
			$field_name="batch_code";
			$table_name="plan_batch_basic_info";
			$where="where batch_code like '$str2%'";
			$max_batch_code=$db->select_max_rs($table_name,$field_name,$where);
			if(!empty($max_batch_code))
			{
				$extn_code=preg_replace("/(\d+)(\w{1})(\w*)/","$3",$max_batch_code);
				if(empty($extn_code))
				{
					$extn_code="1";
				}
				elseif($extn_code=="9")
				{
					$extn_code="A";
				}
				else
				{
					$extn_code=chr(ord($extn_code)+1);
				}
				$batch_code=preg_replace("/(\d+)(\w{1})(\w*)/","$1$2",$max_batch_code).$extn_code;
			}
			else
			{
				$batch_code=$str2."0";
			}
		
		}
		$pri_mat_code=$batch_code;
		$primary++;
	}
	return 	$batch_code;
}
