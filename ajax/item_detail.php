<?php
error_reporting(2039);
ob_start();

include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/material.php";

$db=new common_class_function();
$material = new material();
/****************************   RAW MATERIAL SECTION  ********/
if($_REQUEST["action_type"] == "delete_backlabel")
{
	$delete_id=$_REQUEST['delete_id'];
	$mat_id=$_REQUEST['mat_id'];

	$selected_label=$db->select_result_set("item_document bl"," ORDER BY bl.id DESC"," WHERE id='".$delete_id."'","*");
	
	/*********************Delete Label***************/
	$pdf_path="../uploads/files/item_document/".$selected_label[0]['pdf_path'];
	if(file_exists($pdf_path))
	{
		unlink($pdf_path);
	}
	/*********************Delete Label***************/
	$db->deleteRec("item_document","id",$delete_id);
	


	$all_label=$db->select_result_set("item_document bl"," ORDER BY bl.id DESC"," WHERE item_id='".$mat_id."'","*");
?>	
	<table cellpadding="3" cellspacing="3" border="0" class="bodLogin">
		<tr bgcolor="#CCCCCC">
			<td align="center"><strong>Activated</strong></td>
			<td  align="center"><strong>Uploaded PDF's</strong></td>
			<td  align="center"><strong>Uploaded On</strong></td>
			<td  align="center"><strong>Description</strong></td>
			<td  align="center"><strong>Revision Number</strong></td>
			<td  align="center"><strong>Uploaded By</strong></td>
			<td  align="center"><strong>Delete</strong></td>
		</tr>
		<?
			if(!empty($all_label))
			{
				for($i=0;$i<count($all_label);$i++)
				{
		?>
		<tr>
			<td align="center"><input type="radio" name="label_id" id="label_id" <? if($all_label[$i]['status']==1) {?> checked="checked" <? }?> value="<?=$all_label[$i]['id'];?>" onclick="javascript: active_pdf()" /></td>
			<td align="center">
			<?
				if(!empty($all_label[$i]['pdf_path']))
				{
			?>
				<a href="../uploads/files/item_document/<?=$all_label[$i]['pdf_path']?>" target="_blank" >download</a>
			<?
				}
			?>
			</td>
			<td align="center"><?=date("m-d-Y",$all_label[$i]['date'])?></td>
			<td align="center"><?=$all_label[$i]['descr']?></td>
			<td align="center"><?=$all_label[$i]['revision_no']?></td>
			<td align="center"><?=$all_label[$i]['modified_by']?></td>
			<td align="center">
			<?
				if($all_label[$i]['status']==0)
				{
			?>
			<a href="javascript: waitAndShowLoadingImage('deletePdf','backLabelId','<?=$all_label[$i]['id']?>')"><img src="../templates/images/delete.jpeg" border="0"></a></td>
			<?
				}
			?>
		</tr>
		<?
				}
			}
			else
			{
		?>
		<tr>
			<td colspan="7" align="center">No Record found</td>
		</tr>
		<?
			}
		?>
	</table>
<?
}
?>