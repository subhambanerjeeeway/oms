<?php
include "../includes/auth.php";
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/qc.php";
include "../includes/class/general_test.php";



$gn=new general_notes(basename($_SERVER['PHP_SELF']));    


$qc=new qc();

$qc_id=$_REQUEST["qc_id"];


$table="$qc->QC_BASIC_INFO";
$fieldname=array("sticker_pdf");
$values=array("'".$_REQUEST['file']."'");
$field_name="id";
$cond_val=$_REQUEST['qc_id'];
$qc->updateRec($table,$fieldname,$values,$cond_val,$field_name);
header("location: qc.php?last_id=".$qc_id)







?>