<?
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	$db=new common_class_function();

/*   ***********************    GET VALUES FROM QUERY STRING ********************    **/
	$item_id=$_REQUEST['item_id'];
/*   *************************                                                */
  if($_REQUEST['action_type']=="exist_item"){
	if($item_id!=''){
			$table_name="$db->ITEM_MASTER";
			$field_name="item_number";
			$sql_state="select * from ".$table_name." where ".$field_name."='".$item_id."'";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				echo "1";
			}else{
				echo "0";
			}
		}
	$str = ob_get_clean();
	echo $str."^1";
}



?>