<?php
class test extends common_class_function{ 

	var  $test_id=null;
	var  $test_all_array=array();
	var  $test_name=null;
	var  $test_array=array();
	
	function test($test_id=null)
	{
		if($test_id!=null)
		{
			$this->test_id=$test_id;
			$this->test_array=$this->get_test_array();
		}
	
	}
	
	function save_test($mode="add")
	{
		global $_POST;
	
		$table="$this->TEST_MASTER";
		if($mode=="add")
		{
			$fieldname="test_name,descr,test_type_id,modified_by,modified_on";
			$values="'".$_POST['name']."','".$_POST['description']."','".$_POST['test_type']."',0,'".time()."'";
			$this->test_id=$this->insertRec($table,$fieldname,$values);
		}
		elseif($mode=="edit")
		{
			$edit_fieldname=array("test_name","descr","test_type_id","modified_by","modified_on");
			$edit_value=array("'".$_POST['name']."'","'".$_POST['description']."'","'".$_POST['test_type']."'","'0'","'time()'");
			$where="where id='$this->test_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
		}
	}
	
	
	function delete_test($mode="delete")
	{
		if($mode=="delete")
		{
			$this->query("delete from $this->TEST_MASTER where id='$this->test_id'");
		}
	}
	
	function get_test_array()
	{
		$table_name="$this->TEST_MASTER tm,$this->TEST_TYPE_MASTER ttm";
		$field_name="tm.id as tmid , ttm.id as ttmid, ttm.name,tm.test_name,tm.descr,tm.spec_table_name";
		$where="where tm.test_type_id=ttm.id and tm.id='$this->test_id'";
		$order_by="test_name";
		return($this->select_single_rs($table_name,$field_name,$where,$order_by));
	}
	
	function get_all_test_array()
	{
		$table_name="$this->TEST_MASTER tm,$this->TEST_TYPE_MASTER ttm";
		$field_name="tm.id as tmid,tm.test_name,ttm.id as ttmid,ttm.name,tm.descr";
		$where="where tm.test_type_id=ttm.id";
		$order_by="order by ttm.name,tm.test_name asc";
		return($this->select_result_set($table_name,$order_by,$where,$field_name));
	}
	
	function get_test_type_all_array()
	{
		return($this->select_result_set("$this->TEST_TYPE_MASTER"," order by name asc ","","*",""));
	}
	
	function Search()
	{
		global $_POST;
		$where="where tm.test_type_id=ttm.id";
		if(isset($_POST['name']) && $_POST['name']!=""){
				   $where=$where." AND tm.test_name LIKE '".$_POST['name']."%'  " ;
		}
		
		if(isset($_POST['test_name']) && $_POST['test_name']!=""){
				   $where=$where." AND ttm.name LIKE '".$_POST['test_name']."%'  " ;
		}
		
		return($this->select_result_set("$this->TEST_MASTER tm,$this->TEST_TYPE_MASTER ttm"," order by test_name asc ",$where,"tm.id as tmid,tm.test_name,ttm.id as ttmid,ttm.name,tm.descr",""));
	}
	function get_all_specification($table_name,$id)
	{
		if($table_name=="general_test_spec")
		{
			return($this->select_result_set($table_name," ","where test_id='".$id."'","*"));
			
		}else{
			return($this->select_result_set($table_name," ","","*"));
		}
	}
}
?>
