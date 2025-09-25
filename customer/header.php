<?php 
//include "../includes/auth.php";
include "../includes/libs.inc.php";

$main_tab=array();
$label1=array();
$label2=array();
$urls=array();
/****************************   DEFINE MAIN TABs HERE   *******************/
$main_tab[1]="ITEM";
$main_tab[2]="MATERIAL";
$main_tab[3]="PURCHASE ORDER";
$main_tab[4]="MATERIAL RECEIVING";
$main_tab[5]="QC";
$main_tab[6]="BATCH";
$main_tab[7]="ADMIN";
$main_tab[8]="LOGOUT";
/******************************   END OF MAIN TAB  *****************/
/*****************  DEFINE FIRST LABEL SUB TAB HERE  ******/
$label1[$main_tab[1]][1]="Master";
$urls[$main_tab[1]][$label1[$main_tab[1]][1]]="material/item.php";
$label1[$main_tab[1]][2]="Bom";

$label1[$main_tab[2]][1]="Master";
$label1[$main_tab[2]][2]="Inventory";
$label1[$main_tab[2]][3]="Consumption";
$label1[$main_tab[2]][4]="Vendor";

$label1[$main_tab[3]][1]="Master";
$label1[$main_tab[3]][2]="Analisys";

$label1[$main_tab[4]][1]="Accept Delivery";
$label1[$main_tab[4]][2]="All Delivery";
$label1[$main_tab[4]][3]="Receiving Report";

$label1[$main_tab[5]][1]="Pending";
$label1[$main_tab[5]][2]="In–process";
$label1[$main_tab[5]][3]="Submitted";
$label1[$main_tab[5]][4]="Released";
$label1[$main_tab[5]][5]="Rejected";
$label1[$main_tab[5]][6]="Deviations";

$label1[$main_tab[6]][1]="New";
$label1[$main_tab[6]][2]="Planned";
$label1[$main_tab[6]][3]="In–Process";
$label1[$main_tab[6]][4]="Completed";
$label1[$main_tab[6]][5]="Released";

$label1[$main_tab[7]][1]="User Management";
$label1[$main_tab[7]][2]="Access Control";
$label1[$main_tab[7]][3]="Alert Preferences";
$label1[$main_tab[7]][4]="Processing Line";
$label1[$main_tab[7]][5]="User Attributes";
/******************    END OF FIRST LABEL SUB TAB   *********************/
global $smarty;

$smarty->assign("main_tab",$main_tab);
$smarty->assign("label1",$label1);
$smarty->assign("url",$urls);
$smarty->display("customer/header.tpl");
?>