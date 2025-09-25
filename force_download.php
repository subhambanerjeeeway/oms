<?
	session_start();
	error_reporting(2039);
	include "includes/libs.inc.php";
	include "includes/db_mysql.php";
	include "includes/class/common_class_function.php";


	$filename=$_REQUEST['file'];
	header("Pragma: public"); // required
	header("Expires: 0");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header("Cache-Control: private",false); // required for certain browsers 
	header("Content-Type: application/pdf");
	header("Content-Disposition: attachment; filename=\"".basename($filename)."\";" );
	header("Content-Transfer-Encoding: binary");
	header("Content-Length: ".filesize($filename));
	readfile("$filename");
	exit();
?>
