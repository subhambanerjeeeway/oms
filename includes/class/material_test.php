<?php
class material_test extends common_class_function{ 

	var  $material_test_id=null;
	var  $material_test_all_array=array();
	var  $material_test_name=null;
	var  $material_test_array=array();
	
	function material_test($material_test_id=null)
	{
		if($material_test_id!=null)
		{
			$this->material_test_id=$material_test_id;
			$this->material_test_array=$this->get_material_test_array();
		}
	
	}
	
	function save_material_test($mode="add")
	{
		global $_POST;
	
		$table="$this->TEST_MATERIAL";
		if($mode=="add")
		{
			$fieldname="material_id,test_id,spec,reference,modified_by,modified_on";
			$values="'".$_POST['material_name_idval']."','".$_POST['test_name']."','".$_POST['spec']."','".$_POST['reference']."',0,'".time()."'";
			$this->material_test_id=$this->insertRec($table,$fieldname,$values);
		}
		elseif($mode=="edit")
		{
			$edit_fieldname=array("material_id","test_id","spec","reference","modified_by","modified_on");
			$edit_value=array("'".$_POST['material_name_idval']."'","'".$_POST['test_name']."'","'".$_POST['spec']."'","'".$_POST['reference']."'","'0'","'time()'");
			$where="where id='$this->material_test_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
		}
	}
	
	
	function delete_material_test($mode="delete")
	{
		if($mode=="delete")
		{
			$this->query("delete from $this->MATERIAL_TEST_MASTER where id='$this->material_test_id'");
		}
	}
	
	function get_material_test_array()
	{
		$table_name="$this->TEST_TYPE_MASTER ttm,$this->TEST_MASTER tm,$this->TEST_MATERIAL tmat";
		$field_name="tm.id as tmid,tm.test_name,ttm.id as ttmid,ttm.name,tmat.spec,tmat.reference,tm.test_type_id as ttmtid";

		$where="where tmat.test_category_id=ttm.id and tmat.test_id=tm.id and tmat.material_id='$this->material_test_id'";
		$order_by="";
		return($this->select_result_set($table_name,"",$where,$field_name));
	}
	
	function get_all_material_test_array()
	{
		$table_name="$this->MATERIAL_MASTER mm,$this->TEST_TYPE_MASTER ttm,$this->TEST_MASTER tm,$this->TEST_MATERIAL tmat";
		$field_name="tm.id as tmid,mm.material_name,tm.test_name,ttm.id as ttmid,ttm.name,tmat.id as tmatid,tmat.spec,tmat.reference";
		$where="where tm.test_type_id=ttm.id and tmat.material_id=mm.id and tmat.test_id=tm.id";
		$order_by="order by tmat.material_id";
		return($this->select_result_set($table_name,"",$where,$field_name));
	}
	
	function get_material_test_type_all_array()
	{
		return($this->select_result_set("material_test_type_master"," order by name asc ","","*",""));
	}
	
	function Search()
	{
		global $_POST;
		$table_name="$this->MATERIAL_MASTER mm,$this->TEST_TYPE_MASTER ttm,$this->TEST_MASTER tm,$this->TEST_MATERIAL tmat";
		$field_name="tm.id as tmid,mm.material_name,tm.test_name,ttm.id as ttmid,ttm.name,tmat.id as tmatid,tmat.spec,tmat.reference";
		$where="where tm.test_type_id=ttm.id and tmat.material_id=mm.id and tmat.test_id=tm.id";
		if(isset($_POST['name']) && $_POST['name']!=""){
				   $where=$where." AND tm.test_name LIKE '".$_POST['name']."%'  " ;
		}
		if(isset($_POST['material_name']) && $_POST['material_name']!=""){
				   $where=$where." AND mm.material_name LIKE '".$_POST['material_name']."%'  " ;
		}
		return($this->select_result_set($table_name,"",$where,$field_name));
	}
}
?>
