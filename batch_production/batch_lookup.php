<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/batch_production.php";

$batch=new batch_production();
$action = $_GET["action"];

if($action == "listall")
{

  main();
}
elseif($action == "search")
{
  $batch_code = $_POST["plan_bat_code"];
  $item_number = $_POST["plan_ite_code"];
  $status_name = $_POST["plan_bat_stat"];

  $str = "";
  if(!empty($batch_code))
  {
    $str .=" and pbbi.batch_code = '$batch_code'";
  }
  if(!empty($item_number))
  {
    $str .=" and im.item_number ='$item_number'";
  }
  if(!empty($status_name))
  {
    $str .=" and bsm.id='$status_name'";
    $select = $status_name;
  }
  
  
  $all_batch=$batch->select_result_set("$batch->ITEM_MASTER im,$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->BATCH_PRODUCTION_ROOM bpr,$batch->BATCH_STATUS_MASTER bsm","","where pbbi.item_id=im.id and bpr.batch_id=pbbi.id and bsm.id=pbbi.batch_status_id $str GROUP BY pbid","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number,bpr.schedule_start_time,bpr.schedule_end_time,bsm.status_name,bsm.id as bsmid");
    ?>
          <table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
		<tr bgcolor="#999999">
			<td nowrap="true">Batch Code</td>
			<td nowrap="true">Material Name</td>
			<td nowrap="true">Item Code</td>
			<td nowrap="true">Batch Qty</td>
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
					<td><?=$batch->numberFormatIfDecimal($mat_info['item_qty'],3)?></td>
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
<?php
}
else
{
  die("no such action");
}

//this function is for general listing of all datas
function main()
{
	global $smarty;
	global $batch;
	global $batch;
	
	$batch_status = $batch->select_result_set("$batch->BATCH_STATUS_MASTER bsm","","","*");
	$smarty->assign("batch_status",$batch_status);
	$all_batch=$batch->select_result_set("$batch->ITEM_MASTER im,$batch->PLAN_BATCH_BASIC_INFO pbbi,$batch->PLAN_BATCH_MATERIAL_INFO pbm,$batch->BATCH_PRODUCTION_ROOM bpr,$batch->BATCH_STATUS_MASTER bsm","","where  pbbi.item_id=im.id and bpr.batch_id=pbbi.id and bsm.id=pbbi.batch_status_id GROUP BY pbid","pbbi.id as pbid,pbbi.batch_code,pbbi.item_qty,pbbi.wastage_tolerance,im.id as imid,im.item,im.item_number,bpr.schedule_start_time,bpr.schedule_end_time,bsm.status_name,bsm.id as bsmid");
		
	for($i=0;$i<count($all_batch);$i++)
	{
		$all_batch[$i]['item_qty']=$batch->numberFormatIfDecimal($all_batch[$i]['item_qty'],5);
		$all_batch[$i]['schedule_start_time']=date("m-d-Y",$all_batch[$i]['schedule_start_time']);
		$all_batch[$i]['schedule_end_time']=date("m-d-Y",$all_batch[$i]['schedule_end_time']);
	}
	$smarty->assign("all_batch",$all_batch);
	
	$smarty->display("batch_production/batch_lookup.tpl");
	echo  ob_get_clean();
}
