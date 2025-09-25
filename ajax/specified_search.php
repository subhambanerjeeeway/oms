<?php
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	$db=new common_class_function();

/************************    GET VALUES FROM QUERY STRING **********************/
	$string=$_POST['str'];
	//$table_name=$_POST['table_name'];
	//$field_name=$_POST['field_name'];
	$field_val=trim($_POST['field_val'])."%";
	$text_field_name=$_POST['text_field_name'];
	$div_name=$_POST['div_name'];
    $text_area_div=$_POST['text_area_div'];
    
/************************** start coding for propulate material from Vendor_materials *******/
    
  if($_REQUEST['action_type']=="material_supplier"){
	if($string!=''){
			$table_name="material_master mm, vendor_materials vm";
			$field_name=" mm.id=vm.material_master_id and mm.material_name ";
			$sql_state="select distinct mm.id as mmid,mm.material_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result['mmname'];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>',this.innerHTML,'<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo trim($result['mmname']);?></a>
				</td></tr>
				<? 
				}
			?>
				</table>
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

/************************** start coding for propulate vendor from vendor_materials *******/
 if($_REQUEST['action_type']=="vendor_supplier"){
	if($string!=''){
			$table_name="vendor_master mm, vendor_materials vm";
			$field_name=" mm.id=vm.vendor_id and mm.vendor_name ";
			$sql_state="select distinct mm.id as mmid,mm.vendor_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
			?>
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{?>
				<tr><td>
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$result['mmname']?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'vendor_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');getMaterials();" class="blue44" ><? echo trim($result['mmname']);?></a>
					</td></tr>
				<? 
				}
			?>
				</table>
			<?
			}else{
				echo 0;
			}
		}
	$str = ob_get_clean();
	echo $str."^2^".$div_name;
}

/************************** start coding for propulate material from material_master *******/

 if($_REQUEST['action_type']=="only_material"){
	if($string!=''){
			$table_name="material_master mm";
			$field_name=" mm.material_name ";
			$sql_state="select distinct mm.id as mmid,mm.material_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result['mmname'];
					$healthy=array("\"","'");
					$yummy=array("","\'");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>',this.innerHTML,'<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo trim($result['mmname']);?></a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
/************************** material location search************************************/
if($_REQUEST['action_type']=="material_location")
{
	if($string!='')
	{
		$table_name="inventory_cell";
		$field_name="loc_id_num";

		$sql_inventory_location="SELECT * FROM ".$table_name." 
					 WHERE ".$field_name." 
					 LIKE '".$field_val."%' 
					 AND is_available=1
					 ORDER BY ".$field_name." ASC";

		$rs_inventory_location=$db->query($sql_inventory_location);
		$inventory_location_num=mysql_num_rows($rs_inventory_location);
		if($inventory_location_num > 0)
		{	
		?>
		<table class="table_specified_search" width="100%">
		<? 
			while($result_inventory_location=mysql_fetch_array($rs_inventory_location))
			{
			?>
			<tr>
				<td>
					<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result_inventory_location['id'];?>',this.innerHTML,'<?=$text_field_name?>','specified_search_function(\'<?=$result_inventory_location['id']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_location\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo trim($result_inventory_location['loc_id_num']);?></a>
						
				</td>
			</tr>
			<? 
			}
			?>
		</table>
		<?
		}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
/************************** material location search************************************/

/************************** start coding for propulate vendor from VENDOR_MASTER *******/

if($_REQUEST['action_type']=="only_vendor"){
	if($string!=''){
			$table_name="$db->VENDOR_MASTER mm";
			$field_name=" mm.vendor_name ";
			$sql_state="select distinct mm.id as mmid,mm.vendor_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result['mmname'];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result['mmname'];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

if($_REQUEST['action_type']=="different_table"){
	if($string!=''){
			$table_name=$_REQUEST['table_name'];
			$field_name =" id";
			$field_name .=",".$_REQUEST['field_name'];
			$fetch_field=$_REQUEST['field_name'];
			$sql_state="select distinct ".$field_name." from ".$table_name." where ".$fetch_field." like '%".$field_val."%' order by ".$_REQUEST['field_name']." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			$action_type=$_REQUEST['action_type'];
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result[$fetch_field];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['id'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['id']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$fetch_field?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'<?=$action_type?>\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result[$fetch_field];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="material_production")
  {
	if($string!='')
	{
		$table_name="material_receive mr,material_master mm";
		$field_name=" mr.material_master_id=mm.id and mr.qc_status = 6  and mm.material_name";

		$sql_state="select distinct mm.id as mmid,mm.material_name as mmname from ".$table_name." 
			    where ".$field_name." 
			    like '%".$field_val."' 
			    order by mm.material_name asc";
			
		$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
		$num_value=mysql_num_rows($val_rs);
		if($num_value > 0)
		{	
		?>
		<table class="table_specified_search">
		<? 
			while($result=mysql_fetch_array($val_rs))
			{
				$phrase=$result['mmname'];
				$healthy=array("\"","'");
				$yummy=array("","");
				$newphrase=str_replace($healthy,$yummy,$phrase);
		
			?>
			<tr>
				<td><a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>',this.innerHTML,'<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo trim($result['mmname']);?></a></td>
			</tr>
			<? 
			}
		?>
		</table>
		<?
		}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="material_code_production")
  {
	if($string!='')
	{
		$table_name="material_receive mr,material_master mm";
		$field_name=" mr.material_master_id=mm.id and mr.qc_status = 6  and mr.material_code";

		$sql_state="select distinct mm.id as mmid,mr.material_code as material_code from ".$table_name." 
			    where ".$field_name." 
			    like '%".$field_val."' 
			    order by mm.material_name asc";
			
		$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
		$num_value=mysql_num_rows($val_rs);
		if($num_value > 0)
		{	
		?>
		<table class="table_specified_search" style="width:80px">
		<? 
			while($result=mysql_fetch_array($val_rs))
			{
				$phrase=$result['material_code'];
				$healthy=array("\"","'");
				$yummy=array("","");
				$newphrase=str_replace($healthy,$yummy,$phrase);
		
			?>
			<tr>
				<td><a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['material_code'];?>',this.innerHTML,'<?=$text_field_name?>','specified_search_function(\'<?=$result['material_code']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_code_production\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo trim($result['material_code']);?></a></td>
			</tr>
			<? 
			}
		?>
		</table>
		<?
		}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="stk_adj_table"){
	if($string!=''){
			$table_name = $_REQUEST['table_name'];
			$field_name = $_REQUEST['field_name'];
			$fetch_field = $_REQUEST['field_name'];
			
			$sql_state="SELECT DISTINCT mr.material_code FROM material_receive AS mr LEFT JOIN purchase_order AS po ON mr.po_id = po.id, po_delivery_receiver AS pdr, delivery_receiver AS dr, qc_basic_master AS qbm WHERE pdr.id = dr.id AND pdr.id = mr.delivery_receiver_id AND mr.qc_status =6 and mr.material_code like '".$field_val."%' order by mr.material_code asc LIMIT 0,12";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			$action_type=$_REQUEST['action_type'];
			
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search" style="width:130px">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result[$fetch_field];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr>
					<td>
				
					<a href="#" size="4" multiple="multiple" onclick="add_new_cond('<? echo $result[$field_name];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result[$field_name]?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$fetch_field?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'<?=$action_type?>\')','<?=$text_area_div?>');no_div('<?=$div_name?>');getMaterialDetails();" class="blue44" >
				
					<? echo $result[$fetch_field];?>
					</a>
					</td>
				</tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

if($_REQUEST['action_type']=="stkadjalltable")
{
	if($string!='')
	{
		$table_name = ' stock_history_master ';
		$field_name = trim($_REQUEST['field_name']);
		$fetch_field = trim($_REQUEST['field_name']);
	
		$sql_state="SELECT DISTINCT $field_name FROM $table_name join vendor_master on vendor_master.id=stock_history_master.vendor_id  where $field_name like '".$field_val."' order by $field_name asc";
	
	
		$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
		$num_value=mysql_num_rows($val_rs);
		$action_type=$_REQUEST['action_type'];

	
		if($num_value > 0)
		{
		?>
		<table class="table_specified_search">
		<? 
			while($result=mysql_fetch_array($val_rs))
			{
				$phrase=$result[$fetch_field];
				$healthy=array("\"","'");
				$yummy=array("","");
				$newphrase=str_replace($healthy,$yummy,$phrase);
		
			?>
			<tr>
				<td><a href="#" size="4" multiple="multiple" onclick="add_new_cond('<? echo $result[$field_name];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result[$field_name]?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$fetch_field?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'<?=$action_type?>\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo $result[$fetch_field];?></a></td>
			</tr>
			<? 
			}
		?>
		</table>
		<?
		}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="free_shipments_mat")
{
	if($string!='')
	{
			$table_name="$db->PO_DELIVERY_RECEIVER AS pdr, $db->DELIVERY_RECEIVER AS dr, $db->MATERIAL_RECEIVE as mr , $db->MATERIAL_MASTER AS mm,$db->VENDOR_MASTER vm ";
			$field_name="mm.material_name as mmname";
			$sql_state="select distinct mm.material_name as mmname, mm.id as mmid from ".$table_name." where pdr.id  = dr.id
      AND  pdr.id=mr.delivery_receiver_id 
      AND mr.material_master_id=mm.id 
      AND mr.vendor_id=vm.id
      AND pdr.free_delivery='1'  and
			material_name like '".$field_val."' order by material_name asc";
			
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result["mmname"];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'free_shipments_mat\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result["mmname"];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

if($_REQUEST['action_type']=="free_shipments_vendor")
{
	if($string!='')
	{
			$table_name="$db->PO_DELIVERY_RECEIVER AS pdr, $db->DELIVERY_RECEIVER AS dr, $db->MATERIAL_RECEIVE as mr , $db->MATERIAL_MASTER AS mm,$db->VENDOR_MASTER vm ";
			$field_name="mm.material_name as mmname";
			$sql_state="select distinct vm.vendor_name as vendor_name, vm.id as vmid from ".$table_name." where pdr.id  = dr.id
      AND  pdr.id=mr.delivery_receiver_id 
      AND mr.material_master_id=mm.id 
      AND mr.vendor_id=vm.id
      AND pdr.free_delivery='1'  and
			vm.vendor_name like '".$field_val."' order by vm.vendor_name asc";
			
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result["vendor_name"];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['vmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['vmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'free_shipments_vendor\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result["vendor_name"];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="common_batch_search")
{
	if($string!='')
	{
			$table_name="$db->PLAN_BATCH_BASIC_INFO pbbi,$db->ITEM_MASTER im,$db->BATCH_STATUS_MASTER bsm,$db->BATCH_PRODUCTION_ROOM bpr";
			$field_name= $_REQUEST["field_name"];
			$fieldname = explode(".", $field_name);
			$fieldname = $fieldname[1];
			$sql_state="select distinct {$field_name} from ".$table_name." WHERE im.id=pbbi.item_id
							AND bsm.id=pbbi.batch_status_id
							AND bpr.batch_id=pbbi.id   and
							{$field_name} like '%".$field_val."' GROUP BY pbbi.id";
//echo $sql_state;
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result["vendor_name"];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
					
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<?=$result[$fieldname];?>','<?=$result[$fieldname];?>','<?=$text_field_name;?>','specified_search_function(\'<?=$field_val;?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'common_batch_search\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<?=$result[$fieldname];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
?>