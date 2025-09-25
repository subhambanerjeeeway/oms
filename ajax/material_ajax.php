<?
		error_reporting(2039);
		ob_start();
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/purchase_order.php";
		$db=new common_class_function();
		$vendor_id=$_REQUEST['vendor_id'];
		
         if($_POST[topic]=='edit_material')
		{
		    $all_id=$db->select_result_set("vendor_materials AS vm
LEFT JOIN material_master AS mm ON vm.material_master_id = mm.id
LEFT JOIN shape_master AS sm ON sm.id = vm.shape_id
LEFT JOIN color_master AS cm ON cm.id = vm.color_id
LEFT JOIN coating_master AS com ON com.id = vm.coating_id
LEFT JOIN flavor_master AS fm ON fm.id = vm.flavor_id
LEFT JOIN odor_master AS om ON om.id = vm.odor_id
LEFT JOIN frmwhnrecvd_master AS fwm ON fwm.id = vm.from_when_id","","where vm.vendor_id=$vendor_id","vm.id as vmid,vm.strength_size,vm.formula_no,mm.id as mmid,mm.material_name,sm.id as smid,sm.shape_name,cm.id as cmid,cm.color_name,com.id as comid,com.coating_name,fm.id as fmid,fm.flavor_name,om.id as omid,om.odor_name,fwm.id as fwmid,fwm.from_name");
			
			$material_master=$db->select_result_set("material_master","order by id","","*");
			
			/*$smarty->assign('costbasis',$mt->select_result_set("costbasis_master","order by id","","*"));*/
			
			$shape=$db->select_result_set("shape_master","order by id","","*");
			
			$color=$db->select_result_set("color_master","order by id","","*");
			
			$coating=$db->select_result_set("coating_master","order by id","","*");
			
			$flavor=$db->select_result_set("flavor_master","order by id","","*");
			
			$odor=$db->select_result_set("odor_master","order by id","","*");
			
			$formwhen=$db->select_result_set("frmwhnrecvd_master","order by id","","*");
			
		/*	$smarty->assign('leadtime',$mt->select_result_set("leadtimebasis_master","order by id","","*"));*///  Get Lead Time Basis
		?>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />

							<table width="70%" id="tab2">
							<tr>
							<td  class="head">Pricing </td>
							  <td  align="center" class="head" >Material</td>
							  <td  align="center" class="head"  >Strength/Size</td>
							  <td class="head" >Shape</td>
							  <td class="head" >Color</td>
							  <td class="head" >Coating</td>
							  <td class="head" >Flavor</td>
							  <td class="head" >Odor</td>
							  <td class="head" >From when received</td>
							  <td  class="head" >Formula No</td>
							
							</tr>
		
	<?
	    $i=2; 
		if(!empty($all_id)){
	    foreach($all_id as $result)
			{
	?>
			  
							<tr onclick="checkRow();" >
							<td align="center"><input type="radio" name="rdButton_edit" id="rdButton_edit<?=$i?>" value="<?=$i?>" onclick="javascript: edit_second_row(this.value,'<?=$vendor_id?>');" />
							  </td>
							  <td align="center" >
							  <input type="hidden" name="actual_vendor_material<?=$i?>" id="actual_vendor_material<?=$i?>" value="<?=$result['vmid']?>" />
							  <input type="hidden" name="actual_mat<?=$i?>" id="actual_mat<?=$i?>" value="<?=$result['mmid']?>" />
								<select name="material_edit<?=$i?>" id="material_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['mmid']?>"><? echo $result['material_name'];?></option>
								<?
								 foreach($material_master as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['material_name'];?></option>
							    <? }?>
								</select>
							  </td>
							  <td  align="center" class="">
								<input name="strength_edit<?=$i?>" type="text" id="strength_edit<?=$i?>" value="<?=$result['strength_size']?>"/>			  </td>
							  
							  <td >
							  <select name="shape_edit<?=$i?>" id="shape_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['smid']?>"><? echo $result['shape_name'];?></option>
								<?
								 foreach($shape as $mat){
								?>
								<option value="<?=$mat['id'];?>"><? echo $mat['shape_name'];?></option>
							    <? }?>
								</select>
							  </td>
							   <td >
							   <select name="color_edit<?=$i?>" id="color_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['cmid']?>"><? echo $result['color_name'];?></option>
								<?
								 foreach($color as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['color_name'];?></option>
							    <? }?>
								</select>
							  </td>
							   <td >
							  <select name="coating_edit<?=$i?>" id="coating_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['comid']?>"><? echo $result['coating_name'];?></option>
								<?
								 foreach($coating as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['coating_name'];?></option>
							    <? }?>
								</select>
							  </td>
							   <td >
							  <select name="flavor_edit<?=$i?>" id="flavor_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['fmid']?>"><? echo $result['flavor_name'];?></option>
								<?
								 foreach($flavor as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['flavor_name'];?></option>
							    <? }?>
								</select>
							  </td>
							   <td >
							   <select name="odor_edit<?=$i?>" id="odor_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['omid']?>"><? echo $result['odor_name'];?></option>
								<?
								 foreach($odor as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['odor_name'];?></option>
							    <? }?>
								</select>
							  </td>
							   <td >
							    <select name="formwhen_edit<?=$i?>" id="formwhen_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result['fwmid']?>"><? echo $result['from_name'];?></option>
								<?
								 foreach($formwhen as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['from_name'];?></option>
							    <? }?>
								</select>
							  </td> 
							   
							  <td ><input name="fNo_edit<?=$i?>" type="text" id="fNo_edit<?=$i?>" value="<? echo $result['formula_no'];?>"/></td>
							
							
							</tr>
			<?
			$i++;
			 }}else{?>	
			 <tr>
			 <td colspan="3"> No Record Found
			 <script language="javascript">
			   document.getElementById("value_edit_pricing").style.display = "none";
			 </script>
			 </td>
			 </tr>
			 <? }?>			
						  </table>
			
						 
	<? 
	 
		$str = ob_get_clean();
		  echo $str."^1";
	}
	 if($_POST[topic]=='edit_material_pricing')
		{
		
		$leadtime=$db->select_result_set("leadtimebasis_master","order by id","","*");
		$cost_basis=$db->select_result_set("costbasis_master","order by id","","*");
		$material_id=$_REQUEST['mat_id'];
		$all_id_pricing=$db->select_result_set("vendor_materials AS vm
,vendor_pricing_master AS vpm left join leadtimebasis_master as lem on vpm.lead_time_basis=lem.id left join costbasis_master as cost on cost.id=vpm.cost_basis
","","where vm.vendor_id=$vendor_id and vm.material_master_id=$material_id and vm.id = vpm.vendor_material_id","lem.id as lemid,cost.id as costid,vpm.min_qty as vmmq,vpm.max_qty as vmm,vpm.lead_time as vml,vpm.cost as vmcost,cost.name costname,lem.name as lemname");
        	$all_id_back_label=$db->select_result_set("vendor_materials AS vm
LEFT JOIN back_label AS bl ON vm.id = bl.vendor_material_id","","where vm.vendor_id=$vendor_id and vm.material_master_id=$material_id","bl.id as blid,bl.date as bldate,bl.pdf_path as blpath");
		    $material_name=$db->select_single_rs("material_master","*","where id=$material_id");
 
		?>
							   <input type="hidden" name="txtMaterial_idEdit" value="<?=$material_id?>" />
							   <input type="hidden" name="txtVendor_idEdit" value="<?=$vendor_id?>" />
							   <table>
							  <tr>
							  <td align="left" class="home_links">
								  Vendor Material Pricing Information Of <?=$material_name['material_name']?>			  </td>
							  </tr>
							   <tr>
							
							  </table>
							<table id="tab3" align="left">
							<tr>
							  <td  align="center" class="head">Min Quantity </td>
							  <td  align="center" class="head" >Max Quantity</td>
							  <td align="center" class="head">Lead Time</td>
							  <td align="center" class="head">Lead Time Basis</td>
							  <td  align="center" class="head">Cost Basis</td>
							   <td  align="center" class="head">Cost</td>
							<!--  <td  align="center" class="head">Action</td>-->
							</tr>
							<?
							$i=2; 
					if(!empty($all_id_pricing)){
					    //echo $all_id_pricing;
						foreach($all_id_pricing as $result_pricing)
			               {
						
						   ?>
							<tr onclick="checkRow();" >
							  <td align="center"><input name="minQty_edit<?=$i?>" type="text" id="minQty_edit<?=$i?>" value="<?=$result_pricing['vmmq']?>"  onkeyup="insertRow(1)"></td>
							  <td align="center"><input name="maxQty_edit<?=$i?>" type="text" id="maxQty_edit<?=$i?>" value="<?=$result_pricing['vmm']?>"   /></td>
							  <td align="center"  ><input name="lTime_edit<?=$i?>" type="text" id="lTime_edit<?=$i?>" value="<?=$result_pricing['vml']?>"  /></td>
							  
							  <td align="center" >
							 <!-- {include file="dropdown.tpl" name="lTimeBasis1" id="lTimeBasis1" class="textarea_text" field="name"  var=$leadtime }-->
							  <select name="lTimeBasis_edit<?=$i?>" id="lTimeBasis_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result_pricing['lemid']?>"><? echo $result_pricing['lemname'];?></option>
								<?
								 foreach($leadtime as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['name'];?></option>
							    <? }?>
								</select>
							  </td>
							 
							 <td align="center"  ><!--{include file="dropdown.tpl" name="costBasis" id="costBasis" class="textarea_text" field="name"  var=$costbasis }-->
							  <select name="costBasis_edit<?=$i?>" id="costBasis_edit<?=$i?>"  class="textarea_text">
								<option value="<?=$result_pricing['costid']?>"><? echo $result_pricing['costname'];?></option>
								<?
								 foreach(cost_basis as $mat){
								?>
								<option value="<?=$mat['id']?>"><? echo $mat['name'];?></option>
							    <? }?>
							   </select>
							 </td>
							 
							 <td align="center"  ><input name="cost_edit<?=$i?>" type="text" id="cost_edit<?=$i?>" value="<?=$result_pricing['vmcost']?>"  /></td>
							 <!-- <td align="center"  ><input type="button" value="Remove"  id="delete1" style="width:77px;" onClick="deleteRow(1,1)"></td>-->
							</tr>
							
							
							
							
						<?
						$i++;
						 }}else{?>
						 <tr>
			 <td colspan="3"> No Record Found</td>
			 </tr>
						 <? }?>
						 <tr>
							  <td align="left" class="home_links" style="padding-top:10px;">
								  Back Label PDF	Of <?=$material_name['material_name']?>			  </td>
							  </tr>
							  <td class="head">Date Uploaded</td>
							<td class="head">Uploaded By</td>
							<td class="head"> Action</td>
							</tr>
						<? 
						if(!empty($all_id_back_label) || $all_id_back_label!=0)
						{
						foreach($all_id_back_label as $result_label)
			             {
						 if(!empty($result_label['blpath']))
						 {
						 ?>
						<tr>
							<td><?=date("m-d-Y",$result_label['bldate'])?></td>
							<td>admin</td>
							<td><a href="<?="../uploads/files/back_label/".$result_label['blpath']?>">Click to view</a></td>
							</tr>
						
						
						<? }}
						} else{
						?>
						<tr>
							<td>No PDF found</td>
							
							</tr>
							<? }?>
						<tr>
						<td>Upload Back Label</td><td><input type="file" name="backlabel_edit"  /></td>
						<td></td>
						</tr>
						  </table>
	
	
	
	
	<?

	$str = ob_get_clean();
		  echo $str."^2";
	 }?>
<?
/********************************************     Search By Material   *************************/

	
	//***********************   DEFFERENT VENDOR UNDER SAME MATERIAL CASE
	if($_POST[topic]=='diff_vendor')
	{
		$mat_id=$_REQUEST['mat_id'];
		$ven_id=$_REQUEST['ven_id'];
		if($ven_id!=0)
		{
			$sql_material=$db->select_result_set("material_master",""," where id='$mat_id'");
			$sql_vendor=$db->select_result_set("vendor_master",""," where id='$ven_id'");
			$sql_state="select vms.id as vmsid,vms.active_deactive_date as vmsdate,vms.active_deactive_state as vmsas,vms.vendor_id,vms.material_master_id,vm.vendor_name,mm.material_name from vendor_materials as vms,vendor_master as vm,material_master as mm where vms.material_master_id='$mat_id' and vm.id=vms.vendor_id and mm.id=vms.material_master_id order by vm.vendor_name asc";
			$val_rs=$db->query($sql_state)or die("Error in line of ajax".mysql_error());
			foreach($sql_material as $res_material)
			{
			   $material_name=$res_material['material_name'];
			   $material_id=$res_material['id'];
			}
			foreach($sql_vendor as $res_vendor)
			{
			   $vendor_name=$res_vendor['vendor_name'];
			   $vendor_id=$res_vendor['id'];
			}
			?>
			<fieldset>
			 <legend>Present vendors against material <?=$material_name?></legend>
			 <table align="left" width="100%">
			<tr>
			<td class="dg_header">Vendor Name</td>
			<td class="dg_header">Active</td>
			<!--<td class="dg_header">Active Date</td>
			<td class="dg_header">Deactive</td>
			<td class="dg_header">Deactive Date</td>-->
			</tr>
			<tr>
			<td colspan="7" class="textarea_number_delimited_small">Your current selected vendor against material <?=$material_name?></td>
			</tr>
			<tr>
			<td><?=$vendor_name?></td><td><input type="radio" name="radActive" id="radActive0" value="0" onclick="javascript: check_rad(this.value)" /></td>
					<!--<td><input name="active0" id="active0>" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="../templates/images/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.active0,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td><td></td><td></td>-->
			</tr>
			<tr>
			<td colspan="7" class="textarea_number_delimited_small">Previous vendor against material <?=$material_name?></td>
			</tr>
			<?
			$i=1;
			while($result=mysql_fetch_array($val_rs))
			{
			?>
				<tr>
				  <td>
					 <?=$result['vendor_name']?>
					 <input type="hidden" name="ven_mat_id<?=$i?>" id="ven_mat_id<?=$i?>" value="<?=$result['vmsid']?>" />
				  </td>
				  <td> 
				  <? if($result['vmsas']==1){?>
				 <input type="radio" name="radActive"  id="radActive<?=$result['vmsid']?>" checked="checked" value="<?=$result['vmsid']?>" />
				  <? }else{?>
				  <input type="radio" name="radActive"  id="radActive<?=$result['vmsid']?>" value="<?=$result['vmsid']?>" onclick="javascript: check_rad(<?=$result['vmsid']?>)" />
				  <? }?>
				  </td>
				  <!--<td>
				  <? if($result['vmsas']==1){?>
				  <input type="radio" name="radActive<?=$result['vmsid']?>" value="1" />
                    
				  <? }else{?>
				  <input name="active<?=$result['vmsid']?>" id="active<?=$result['vmsid']?>" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="../templates/images/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.active<?=$result['vmsid']?>,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" />
					<? }?>
					</td>-->
				  <!--<td>
				  <? if($result['vmsas']==0){?>
				  <img src="../templates/images/tick.gif" />
				 <? }else{?>
				  <input type="radio" name="radActive<?=$result['vmsid']?>" value="0" />
				  <? }?>
				  </td><td>
				  <? if($result['vmsas']==0){?>
				  <input name="deactive<?=$result['vmsid']?>" id="deactive<?=$result['vmsid']?>" onClick="hideCalendars();" type="text" class="textarea_text" value="<?=date("m-d-Y",$result['vmsdate'])?>" size="10" />
                    <img src="../templates/images/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.deactive<?=$result['vmsid']?>,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" />
				 <? }else{?>
				  <input name="deactive<?=$result['vmsid']?>" id="deactive<?=$result['vmsid']?>" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="../templates/images/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.deactive<?=$result['vmsid']?>,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" />
					<? }?>
					</td>-->
				</tr>
			
			<?
			$i++;
			}?>
			</table>
			</fieldset>
			<?
		}else{
		  echo "You dont select vendor. Please select vendor.";
		}
		$str = ob_get_clean();
		echo $str."^6";
	}
/*****************************  chk if user want to insert the same record*******************/
if($_REQUEST['topic']=="chk_mat_ven")
{
	$sql=$db->select_num_rows("$db->VENDOR_MATERIALS","","where vendor_id='".$_REQUEST['vendor_id']."' and material_master_id='".$_REQUEST['material_id']."'");
	echo $sql;
	$str = ob_get_clean();
	echo $str."^3";
}

/******************************************************************/


/*****************************  chk how many of the vendor record are there using same material *******************/

if($_REQUEST['topic']=="chk_ven_related_mat")
{
	$sql_state="SELECT vendor_master.id,vendor_master.vendor_name,vendor_materials.id as vendor_material_id from vendor_master,vendor_materials where vendor_materials.vendor_id=vendor_master.id and vendor_materials.material_master_id='".$_REQUEST['material_id']."'";
	$val_rs=$db->query($sql_state)or die("Error in line of ajax".mysql_error());
	$output.="";
        while($result=mysql_fetch_array($val_rs))
	{
	  $output.="<option value='$result[vendor_material_id],$result[id]'>$result[vendor_name]</option>";	
	}
	$output.="<option value='none'>No Vendor</option>";
	echo $output;
}

?>