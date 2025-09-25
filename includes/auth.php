<?php
	session_start();
	ini_set('session.gc_maxlifetime',2*60*60);
	date_default_timezone_set('America/Chicago');
    /**********************   DEFINE MAIN PROJECT PATH *****************/
	$arr_page=explode("oms", getcwd());
//echo getcwd();
	$original_project_path=getcwd();
	define("PROJECT_PATH",$original_project_path);
	/*************************************************************/
	if($_REQUEST['page_action'])
	{
	   $_SESSION['in_page']=$_REQUEST['page_action'];
	   $_SESSION['color']=$_REQUEST['color'];
	 }
	else
	{
	    $_SESSION['in_page']= $_SESSION['in_page'];
		$_SESSION['color']=$_SESSION['color'];
	}
	if($_REQUEST['row_per_page'])
		$_SESSION['row_per_page']=$_REQUEST['row_per_page'];
	
	/********************    CHECK USER LOGGED IN OR NOT  ****/
	if(isset($_SESSION['is-login']) && $_SESSION['is-login']!="")
	{
		$_SESSION["myName"]=$_SESSION['is-login'];
		$Link_ID = mysql_connect("mysql57", "root", "eway@123%");
		@mysql_select_db("oms",$Link_ID);
		$sql="select permission_id,is_admin from users_master where loginname='".$_SESSION["is-login"]."'";
		$rs_query=mysql_query($sql);
		$rs=@mysql_fetch_array($rs_query);
		
		$is_admin=$rs["is_admin"];
		
			$file_name=explode("/",$_SERVER["PHP_SELF"]);
			$length=count($file_name);
			$file_name=$file_name[$length-1];
			$permission_id=$rs["permission_id"];
			$sql="select * from user_page_section where section_name='".$file_name."' or add_page='".$file_name."' or edit_page='".$file_name."' or delete_page='".$file_name."'";
			$rs_query=mysql_query($sql);
			$rs=mysql_fetch_array($rs_query);
			$section_id=$rs["id"];
			$_SESSION["tab_menu"]=$rs["tab_menu"];
		if($is_admin=="n"){
			$sql="select add_op,edit_op,delete_op,view from user_type_permission where type_id='".$permission_id."' and section_id='".$section_id."'";
			$rs_query=mysql_query($sql);
			$rs_permission=mysql_fetch_array($rs_query);
			    $new_arr=array();
			    $new_arr1=array();
			    $new_arr2=array();
			    $new_arr3=array();
			    $new_arr4=array();
			    $new_arr["index.php"]=1;
			    $rs["view_page"];
			    $new_arr[$rs["view_page"]]=$rs_permission["view"];
				$new_arr1[$rs["add_page"]]=$rs_permission["add_op"];
				$new_arr2[$rs["edit_page"]]=$rs_permission["edit_op"];
				$new_arr3[$rs["delete_page"]]=$rs_permission["delete_op"];
				//die($file_name."=".$rs["add_page"]."=".$rs_permission["add_op"]);
			if($new_arr[$file_name]==1 || $new_arr1[$file_name]==1 || $new_arr2[$file_name]==1 || $new_arr3[$file_name]==1)
			{
				$_SESSION["add_record"]=$rs_permission["add_op"];
				$_SESSION["edit_record"]=$rs_permission["edit_op"];
				$_SESSION["delete_record"]=$rs_permission["delete_op"];
				
			}else{
				header("location: ../notAuthorise.php");
				die();
				
			}
		}elseif($is_admin=="y"){
			
				$_SESSION["add_record"]=1;
				$_SESSION["edit_record"]=1;
				$_SESSION["delete_record"]=1;
		}
		
		//mysql_close($Link_ID);
	}else{
		//echo $_SERVER["SERVER_NAME"];die();
		//mysql_close($Link_ID);
		header("location: http://".$_SERVER["SERVER_NAME"]."/login.php");
	}
	
	/********************  END OF LOGIN CHECK   **************/
?>
