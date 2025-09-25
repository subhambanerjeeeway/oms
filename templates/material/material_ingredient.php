<?php
        include "../includes/auth.php";
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/material_ingredient.php";
		require_once "../includes/class/pagination/Paginated.php";
        require_once "../includes/class/pagination/DoubleBarLayout.php";
		
		$ingrd=new material_ingredient();
		
		if($_POST['mode']=="search")
		{
			$material_ingredients=$ingrd->Search();
			$_SESSION['ingr_Search']=$material_ingredients;
		}
		elseif($_GET['mode']=="search")
		{
			$material_ingredients=$_SESSION['ingr_Search'];
		}
		else
		{
			unset($_SESSION['ingr_Search']);
			$material_ingredients=$ingrd->get_material_ingredient_all_array();
		}
		
		main();
		
		function main()
		{
			global $smarty;
			global $ingrd;
			global $material_ingredients;

			$page = $_GET['page'];

			if(!empty($_REQUEST['row_per_page']))
			{
			    $row_per_page=$_REQUEST['row_per_page'];
			}else{
			   $row_per_page=10;
			}
			
			$pagedResults = new Paginated($material_ingredients,$row_per_page, $page);
			$material_ingredients=$pagedResults->getResult();
			
			//print_r($material_ingredients);
						
			if(!empty($material_ingredients))
			{
				$material_ingredients_new=array();
				$material_ingredients_count=array();
				foreach($material_ingredients as $val)
				{
					$material_ingredients_count[$val['material_name']][]=$val;
				}
				foreach($material_ingredients as $key=>$val)
				{
					$val['material_count']=count($material_ingredients_count[$val['material_name']]);
					$material_ingredients_new[$key]=$val;
				}
				$material_ingredients=$material_ingredients_new;
			}
			
			
			$smarty->assign('material_ingredients',$material_ingredients);
			
			$pagedResults->setLayout(new DoubleBarLayout());
			$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
			$smarty->assign("row_per_page",$row_per_page);
			$smarty->assign("page",$page);
			$smarty->assign("title","Material's Ingredients");
			$smarty->assign("main","material_ingredient");
			$smarty->display("home.tpl");
		}
		
		echo  ob_get_clean();
?>

