<?
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	$db=new common_class_function();

/*   ***********************    GET VALUES FROM QUERY STRING ********************    **/
	$vendor_id=$_POST['vendor_id'];


/*   *************************                                                */
  if($_REQUEST['action_type']=="search_vendor_in_vendor_material_table"){
	//$sql="select * from $db->VENDOR_MATERIALS where vendor_id='".$vendor_id."'";
	$count=$db->select_num_rows($db->VENDOR_MATERIALS,"","where vendor_id='".$vendor_id."'");
	if($count > 0)
	{
		echo "1";

	}else{
		echo "0";
	}
	$str = ob_get_clean();
	echo $str."^1";
}





?>