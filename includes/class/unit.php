<?php
class unit extends common_class_function
{
	var $result_obj =  array();
	var $units = array();
	var $unit_types = array();

	function __construct(){
		$_SESSION[tab_menu] = "unit";
		
		$this->units=$this->select_result_set("$this->COSTBASIS_MASTER",""," order by unitType","*");
		$this->unit_types=$this->select_result_set("$this->COSTBASIS_MASTER","","order by unitType","distinct unitType");
		parent::__construct();
	}


}
?>