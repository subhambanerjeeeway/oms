<?php
        
		
		include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		$mt=new material();
		if($_POST['mode']=="search")
		{
			//print_r($_POST);
			$material=$mt->search_material();
			$_SESSION['material_Search']=$material;
			$_SESSION['mode_search']="search";
		}elseif($_REQUEST['mode']=="search")
		{
			$material=$_SESSION['material_Search'];
			//$_SESSION['mode_search']="search";
		}else{
		    unset($_SESSION['material_Search']);
			unset($_SESSION['mode_search']);
			$material	=$mt->select_result_set("$mt->ROOM_RACK_SHELF_SLOT as rrss left join $mt->LOCATION_ROOM as lm on rrss.room_id=lm.id left join $mt->RACK as rack on rrss.rack_id=rack.id left join $mt->SHELF as shelf on rrss.shelf_id=shelf.id left join $mt->SLOT as slot on rrss.slot_id=slot.id ","order by lm.number asc","","rrss.id as rrssid,lm.id as roomid,lm.number as rnumber,rack.id as rkid,rack.rack_no,shelf.id as sid,shelf.shelf_no,slot.id as slid,slot.slot_no");
			//echo "kunakl";
			//print_r($material);
		}
		main($material);
		function main($material)
		{	
			global $smarty;
			global  $mt;
			
			
			$page = $_GET['page'];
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
			   $row_per_page=$mt->row_per_page;
			}
			$pagedResults = new Paginated($material,$row_per_page, $page);
			$materials=$pagedResults->getResult();
			
			$smarty->assign('material',$materials);
			//important to set the strategy to be used before a call to fetchPagedNavigation
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			
			$smarty->assign("title","Location Room");
			$smarty->assign("main","Room");
			$smarty->display("home.tpl");
		}
	echo  ob_get_clean();
?>

