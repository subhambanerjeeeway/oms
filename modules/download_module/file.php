
<?php 
		/*
			Projects: Order Management System
			
			Developer:  Kunal Maity
			
			Descripttion:  This is used for download any extension file through DOWNLOADFILE class
		
		
		*/
		 include "../../includes/auth.php";
		include("download_module.php");
		//echo getcwd();
		$file_path=base64_decode($_REQUEST['file_path']);
		$file_name=$_REQUEST['file_name'];
		//$app_type=$_REQUEST['app_type'];
		
		$downloadfile = new DOWNLOADFILE(PROJECT_PATH."/uploads/files/back_label"."/".$file_name,"application/".$_REQUEST['app_type'],"attachment");
		if (!$downloadfile->df_download()) echo "File not found or pemission denied";
?>
