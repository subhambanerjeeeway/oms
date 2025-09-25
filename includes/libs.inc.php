<?php
  # Filename: libs.inc.php

  # the exact path is defined.
  $fixpath = dirname(__FILE__);
  $project_dir="/var/www/html";
	
  # changes this value according to your uploaded smarty distribution.
  # don't forget to add trailing back slash
  # change 'username' to your username on web hosting account
  
 
  define ("SMARTY_DIR", $project_dir."/smarty/");

  require_once (SMARTY_DIR."Smarty.class.php");
  $smarty = new Smarty();
  $smarty->compile_dir =$project_dir."/templates_c";
  $smarty->template_dir = $project_dir."/templates";
  $smarty->cache_dir = $project_dir."/cache";
  $smarty->config_dir = $project_dir."/configs";
  $smarty->assign("err_case",$_SESSION['err']);
  $_SESSION['err']="";
 ?>
