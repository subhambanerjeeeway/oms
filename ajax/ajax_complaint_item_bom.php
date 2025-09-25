<?
ob_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/complaint.php";

$db=new common_class_function();
$item_id = isset($_POST["item_id"])?$_POST["item_id"]:0;
if($item_id != 0){

    $rs = "";

    $itemDetails = $db->select_result_set("item_master", "", " where id='".$item_id."'", "item, item_number,item_size,item_category_id ");
    

    foreach($itemDetails as $item){
	$rs = $item["item"].":".$item["item_number"].":".$item["item_size"].":".$item["item_category_id"];
    }
    

    $tables = " costbasis_master AS cm, material_master AS mm, item_master AS im, BOM AS bm ";
    $where = " WHERE cm.id = bm.unit_id
	      AND mm.id = bm.material_master_id
	      AND bm.item_master_id = im.id
	      AND im.id = '".$item_id."' ";
    $select = " mm.id as materialId, mm.material_name, bm.qty, bm.unit_id, cm.name, cm.unitType ";
    $bomDetails = $db->select_result_set($tables, " ORDER BY mm.material_name ", $where, $select);
    $bomStr = "";
    foreach($bomDetails as $bD){
	$bomStr .= $bD[material_name]."|".$bD[qty]."|".$bD[name]."|".$bD[materialId]."|".$bD[unit_id]."###";
    }

    $rs = $rs."@".$bomStr;
    echo $rs;
}

?>
