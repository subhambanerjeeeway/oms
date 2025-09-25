<?php
class test_type extends common_class_function{ 

	var  $test_type_id=null;
	var  $test_type_all_array=array();
	var  $test_type_name=null;
	var  $test_type_array=array();
	
	function test_type($test_type_id=null)
	{
		if($test_type_id!=null)
		{
			$this->test_type_id=$test_type_id;
			$this->test_type_array=$this->get_test_type_array();
		}
	}
	
	function save_test_type($mode="add")
	{
		global $_POST;
	
		$table="$this->TEST_TYPE_MASTER";
		if($mode=="add")
		{
			$fieldname="name,descr,modified_by,modified_on";
			$values="'".$_POST['name']."','".$_POST['description']."','0','".time()."'";
			$this->test_type_id=$this->insertRec($table,$fieldname,$values);
		}
		elseif($mode=="edit")
		{
			$edit_fieldname=array("name","descr","modified_by","modified_on");
			$edit_value=array("'".$_POST['name']."'","'".$_POST['description']."'","'0'","'time()'");
			$where="where id='$this->test_type_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
		}
	}
	
	
	function delete_test_type($mode="delete")
	{
		if($mode=="delete")
		{
			$this->query("delete from $this->TEST_TYPE_MASTER where id='$this->test_type_id'");
		}
	}
	
	function get_test_type_array()
	{
		$table_name="$this->TEST_TYPE_MASTER";
		$field_name="*";
		$where="where id='$this->test_type_id'";
		$order_by="name";
		return($this->select_single_rs($table_name,$field_name,$where,$order_by));
	}
	
	function get_test_type_all_array()
	{
		return($this->select_result_set("$this->TEST_TYPE_MASTER"," order by name asc ","","*",""));
	}
	
	function Search()
	{
		global $_POST;
		$where="where 1=1";
		if(isset($_POST['name']) && $_POST['name']!=""){
				   $where=$where." AND name LIKE '".$_POST['name']."%'  " ;
		}
		return($this->select_result_set("$this->TEST_TYPE_MASTER"," order by name asc ",$where,"*",""));
	}
}
?>