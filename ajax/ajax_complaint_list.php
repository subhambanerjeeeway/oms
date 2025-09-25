<?
ob_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/complaint.php";

$db=new common_class_function();

$letters = $_GET['letters'];
$letters = preg_replace("/[^a-z0-9 ]/si","",$letters);

if(isset($_GET['getProductInfo']) && isset($_GET['letters']))
{
	$res=$db->select_result_set("$db->ITEM_MASTER"," ORDER BY item ASC","WHERE  item LIKE '%".$letters."%'","id,item","");

	foreach($res as $info)
	{
		echo $info["id"]."###".$info["item"]."|";
	}	
}
elseif(isset($_GET['getBatchInfo']) && isset($_GET['letters']))
{
	$res=$db->select_result_set("$db->PLAN_BATCH_BASIC_INFO"," ORDER BY id ASC","WHERE  batch_code LIKE '%".$letters."%'","id,batch_code","");

	foreach($res as $info)
	{
		echo $info["id"]."###".$info["batch_code"]."|";
	}
}
?>
