<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/bom.php";
require_once "../includes/class/pagination/Paginated.php";
require_once "../includes/class/pagination/DoubleBarLayout.php";
$breadcrumb = new breadcrumb;	
$bom=new bom();   
if($_POST['mode']=="search")
{
	$bom->all_bom($_POST['mode']);
	
	//$_SESSION['bom_search']=$bom->all_bom($_POST['mode']);
	$_SESSION['mode_search']="search";
	if(!empty($_POST['txtItem']))
	  $_SESSION['txtItem']=$_POST['txtItem'];
	if(!empty($_POST['txtCode']))
	  $_SESSION['txtCode']=$_POST['txtCode'];
}elseif($_SESSION['mode_search']=="search" && $_REQUEST['view']!="all")
{
	$bom->all_bom($_SESSION['mode_search']);
}else{ 
    $_SESSION['mode_search']="";
	$_SESSION['txtCode']="";
	$_SESSION['txtItem']="";
	$bom->all_bom("initial");
	
}
main();
function main(){
global $smarty;
global $bom;
global $breadcrumb;
$breadcrumb1=$breadcrumb->show_breadcrumb().$breadcrumb->symbol."BOM List";
$smarty->assign("bread",$breadcrumb1);
$bom_new=array();
$bom_new1=array();
$where="and 1=1 ";

if($_POST['txtItem'] || $_SESSION['txtItem'])
{
	if($_POST['txtItem'])
	{
		$val=$_POST['txtItem'];
	}elseif($_SESSION['txtItem']){
		$val=$_SESSION['txtItem'];
	}
	$where .=" AND im.item like '".$val."%'";
}

if($_POST['txtCode'] || $_SESSION['txtCode'])
{
	if($_POST['txtCode'])
	{
		$val=$_POST['txtCode'];
	}elseif($_SESSION['txtCode']){
		$val=$_SESSION['txtCode'];
	}
	$where .=" AND  im.item_number like '".$val."%'";
}


$array_of_distinct_item=$bom->select_result_set("$bom->BOM bm,$bom->ITEM_MASTER as im","order by im.item","where bm.item_master_id=im.id ".$where,"distinct item_master_id,im.item,im.item_number");
//print_r($array_of_distinct_item);die();

	if(empty($_REQUEST['page']))
	$page=1;
	else
	$page=$_REQUEST['page'];

	$array_of_items=$bom->array_of_items;

	if(isset($_REQUEST['order_by']))	$array_of_distinct_item=$bom->sort_pagination_array($array_of_distinct_item,$_REQUEST['order_by'],$_REQUEST['order']);

//*********************************************   INSTRUCTION FOR PAGINATION    
//constructor takes three parameters
//1. array to be paged
//2. number of results per page (optional parameter. Default is 10)
//3. the current page (optional parameter. Default  is 1)
//************************************************    END OF INSTRUCTION *********
if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
				if(!empty($_SESSION['row_per_page']))
			   			$row_per_page=$_SESSION['row_per_page'];
				else
				        $row_per_page=$bom->row_per_page;
			}

$pagedResults = new Paginated($array_of_distinct_item,$row_per_page, $page);
$bom_new1=$pagedResults->getResult();
$pagedResults->setLayout(new DoubleBarLayout());
$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
$smarty->assign("row_per_page",$row_per_page);
$smarty->assign("page",$page);

$smarty->assign("distinct_arr",$bom_new1);
$smarty->assign("bom_detail",$array_of_items);
//$smarty->assign("bom_mat",$bom->array_of_materials);
//print_r($bom->array_of_items);
/*$smarty->assign("material",$bom->material_detail);*/
$smarty->assign("title","Bill Of Material");
$smarty->assign("main","bom");
$smarty->display("home.tpl");
}
?>



