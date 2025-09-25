<?php
class ingredient extends common_class_function{ 

	var  $ingredient_id=null;
	var  $ingredient_all_array=array();
	var  $ingredient_item=null;
	var  $ingredient_array=array();
	
	function ingredient($ingredient_id=null)
	{
		if($ingredient_id!=null)
		{
			$this->ingredient_id=$ingredient_id;
			$this->ingredient_array=$this->get_ingredient_array();
		}
	}
	
	function save_ingredient($mode="add")
	{
		global $_POST;
	
		$table="$this->INGREDIENT_MASTER";
		if($mode=="add")
		{
			$fieldname="item,descr,modified_by,modified_on";
			$values="'".$_POST['item']."','".$_POST['description']."','0','".time()."'";
			
			$this->ingredient_id=$this->insertRec($table,$fieldname,$values);
		}
		elseif($mode=="edit")
		{
			$edit_fieldname=array("item","descr","modified_by","modified_on");
			$edit_value=array("'".$_POST['item']."'","'".$_POST['description']."'","'0'","'time()'");
			$where="where id='$this->ingredient_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
		}
	}
	
	
	function delete_ingredient($mode="delete")
	{
		if($mode=="delete")
		{
			$this->query("delete from $this->INGREDIENT_MASTER where id='$this->ingredient_id'");
		}
	}
	
	function get_ingredient_array()
	{
		$table_name="$this->INGREDIENT_MASTER";
		$field_name="*";
		$where="where id='$this->ingredient_id'";
		$order_by="item";
		return($this->select_single_rs($table_name,$field_name,$where,$order_by));
	}
	
	function get_ingredient_all_array()
	{
		return($this->select_result_set("$this->INGREDIENT_MASTER"," order by item asc ","where  id>0 ","*",""));
	}
	
	function Search()
	{
		global $_POST;
		$where="where 1=1";
		if(isset($_POST['Ingredient']) && $_POST['Ingredient']!=""){
				   $where=$where." AND item LIKE '".$_POST['Ingredient']."%'  " ;
		}
		return($this->select_result_set("$this->INGREDIENT_MASTER"," order by item asc ",$where,"*",""));
	}
}
?>