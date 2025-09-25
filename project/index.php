<?php
  require_once ("../includes/libs.inc.php");
  //$smarty = new Smarty;
  $smarty->assign('Contacts',array('fax' => '555-222-9876','email' => 'zaphod@slartibartfast.com','phone' => array('home' => '555-444-3333','cell' => '555-111-1234')));
  $smarty->display ("login_form.tpl");
?>