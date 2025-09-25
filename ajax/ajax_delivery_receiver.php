<?
error_reporting(2039);
ob_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/purchase_order.php";
$db=new common_class_function();
$db_id=$_REQUEST['po_id'];
	
if($_POST[topic]=='show_material')
{
	$all_id=$db->select_result_set("po_materials AS pm
	LEFT JOIN material_master AS mm ON pm.material_id = mm.id
	","","where pm.po_id=$db_id","pm.id as pmid,mm.material_name,mm.id as mmid,pm.po_id as pmpoid");
			
	$num_rows=$db->select_num_rows("po_materials AS pm
	LEFT JOIN material_master AS mm ON pm.material_id = mm.id
	",$orderby="","where pm.po_id=$db_id",$select="*");	
?>
	<table width="100%">
	<tr>
		<td  class="head" align="left">Listed Materials </td><input type="hidden" name="number_of_material" id="number_of_material" value="<?=$num_rows?>"/>	
	</tr>
	<?
	$i=1; 
	if(!empty($all_id))
	{
		foreach($all_id as $result)
		{
	?>		  
	<tr>
		<td align="left" valign="top"><table>
			<tr>
				<td><div id="plus<?=$i?>"><a href="#" onclick="javascript: show_div_box(<?=$i?>);">[+]</a></div></td>
				<td><div id="minus<?=$i?>" style="display:none;"><a href="#" onclick="javascript: hide_div(<?=$i?>);">[-]</a></div></td>
				<td><?=$result['material_name']?><input type="hidden" name="material_id<?=$i?>" id="material_id<?=$i?>" value="<?=$result['mmid']?>"></td>
			</tr>
		</table></td>
		<td align="left" valign="top" width="80%">
		<div id="box_num<?=$i?>" style="display:none">No. of delivered boxes: &nbsp;<input type="text" name="txtNo<?=$i?>" id="txtNo<?=$i?>" onkeyup="javascript: number_box(this.value,<?=$i?>,<?=$result['mmid']?>);" ></div><br>
		<div id="box<?=$i?>"></div></td>	
	</tr>
	<?
		$i++;
		}
	?>
	<input type="hidden" name="count" id="count" value="<?=$i-1?>" />
	<?		 
	}
	else
	{
	?>	
	<tr>
		<td colspan="3"> No Material Found For This Purchase Order</td>
	</tr>	 
	<? 
	}
	?>			
	</table>				 
	<?php 
	$str = ob_get_clean();
	echo $str."^5";
}

if($_POST[topic]=='set_material')
{
	$all_rs=$db->select_result_set("$db->PO_MATERIALS pms,$db->MATERIAL_MASTER mm","","where mm.id=pms.material_id AND is_service_charges='N' AND pms.po_id='".(int)$_REQUEST['po_id']."'","pms.id AS po_mat_id,mm.id,mm.material_name,pms.po_id");

?>
	<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
	<tr>
		<td align="left" valign="top" class="leftHeadSub" style="padding-left:3px;">Check the material name for which the delivery is received</td>
	</tr>
	<tr>
 		<td>
			<?php
			$count=1;
			foreach ($all_rs as $item)
			{
				//if ($item["po_id"] == $_REQUEST['po_id'])
				//{
			?>
			<a href="javascript:set_po_material_id('<?php echo $item["po_mat_id"];?>');"><input type="radio" name="material_id" id="material_id" value="<?php echo $item["id"];?>" onclick="javascript: set_active_material();"></a>
			<?php echo $item["material_name"];?><br>	
			<?php
					$count++;
				//}
			}
			?>
 		</td>
	</tr>
	</table>
<?php
	$str = ob_get_clean();
	echo $str."^1";
}


if($_POST[topic]=='set_free_material')
{
	$all_rs=$db->select_result_set("$db->VENDOR_MASTER as vm,$db->VENDOR_MATERIALS as vms,$db->MATERIAL_MASTER as mm","order by mm.material_name"," where vm.id=vms.vendor_id and vms.material_master_id=mm.id and  vm.id='".$_REQUEST["vendor_id"]."' AND is_service_charges='N'","distinct mm.id,mm.material_name");
?>
<table width="98%" border="0" cellspacing="2" cellpadding="2" style="margin:20px 0 0 10px;" class="bodLogin">
	<tr>
		<td align="left" valign="top" class="leftHeadSub" style="padding-left:3px;">Check the material name for which the delivery is received</td>
	</tr>
	<tr>
		<td>
		<?php
		$count=1;
		foreach ($all_rs as $item)
		{
		?>
		<input type="radio" name="material_id" id="material_id" value="<?php echo $item["id"];?>" onclick="javascript: set_active_material();">
		<?php echo $item["material_name"];?><br>
		<?php
			$count++;
		}
		?>
		</td>
	</tr>
</table>
<?php
	$str = ob_get_clean();
	echo $str."^2";
}
?>