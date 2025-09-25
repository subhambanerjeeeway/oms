<?php
       		session_start();
		ob_start();
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		include "../includes/class/qc.php";
		require_once "../includes/class/pagination/Paginated.php";
	        require_once "../includes/class/pagination/DoubleBarLayout.php";
		$qc=new qc();
		
		main();
		
		function main()
		{
			global $smarty;
			global $qc;
            $table_name="$qc->QC_BASIC_INFO";
			$field_name="*";
			
			$where=" where material_code='".$_REQUEST["code"]."' and qc_status!='7'";
			$count=$qc->select_num_rows($table_name,"",$where,"*");
   			if($count > 0)
                     		{
					$smarty->assign("qc_details",$qc->select_result_set($table_name,"order by id desc",$where,$field_name));
					$smarty->assign("material_code",$_REQUEST["code"]);
					$smarty->assign("Qc_id",$_REQUEST["qcId"]);
					$smarty->assign("title","Check befor create new QC");
					$smarty->assign("main","qc_check_before_create");
					$smarty->display("home.tpl");

				}else{
					header("location: qc.php?code=".$_REQUEST["code"]);
			}	
		}
		echo ob_get_clean();
?>