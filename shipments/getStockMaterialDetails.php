<?
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/stock_adjustment.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";

$stockObj = new stock_adjustment();
if(!empty($_REQUEST['mat_code']))
{
	$stockObj->prodctionStockMaterial($_REQUEST['mat_code']);
	$stockMaterialArray=$stockObj->result_obj;
	
	$qty_in_stock = $stockMaterialArray[0]['qty_in_stock'];
	
	echo "^#^".$stockMaterialArray[0]['material_name']."^#^".$stockMaterialArray[0]['unit_type']."^#^".$stockMaterialArray[0]['qty_accepted']."^#^".$qty_in_stock."^#^".$stockMaterialArray[0]['vendor_id']."^#^".$stockMaterialArray[0]['vendor_name']."^#^".$stockMaterialArray[0]['in_production_qty'];
}
?>
