<?php
class material_ingredient extends common_class_function{ 

	var  $material_ingredient_id=null;
	var  $material_ingredient_all_array=array();
	var  $material_ingredient_item=null;
	var  $material_ingredient_array=array();
	
	function material_ingredient($material_ingredient_id=null)
	{
		if($material_ingredient_id!=null)
		{
			$this->material_ingredient_id=$material_ingredient_id;
			$this->material_ingredient_array=$this->get_material_ingredient_array();
			$this->material_ingredient=$this->get_material_ingredient();
		}
	}
	
	function save_material_ingredient($mode="add")
	{
		global $_POST;
	
		$table="$this->MATERIAL_INGREDIENT";
		if($mode=="add")
		{
			$fieldname="material_id,ingredient_id,state,strength,modified_by,modified_on";
			$values="'".$_POST['material_id']."','".$_POST['ingredient_id']."','".$_POST['state']."','".$_POST['strength']."','0','".time()."'";
			$this->material_ingredient_id=$this->insertRec($table,$fieldname,$values);
		}
		elseif($mode=="edit")
		{
			$edit_fieldname=array("material_id","ingredient_id","state","strength","modified_by","modified_on");
			$edit_value=array("'".$_POST['material_id']."'","'".$_POST['ingredient_id']."'","'".$_POST['state']."'","'".$_POST['strength']."'","'0'","'time()'");
			$where="where id='$this->material_ingredient_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
		}
	}
	
	
	function delete_material_ingredient($mode="delete")
	{
		if($mode=="delete")
		{
			$this->query("delete from $this->MATERIAL_INGREDIENT where id='$this->material_ingredient_id'");
		}
	}
	
	function get_material_ingredient_array()
	{
		$table_name="$this->MATERIAL_INGREDIENT as mi,$this->INGREDIENT_MASTER as im , $this->MATERIAL_MASTER as mm";
		$field_name="mi.id,mm.material_name , mm.id as material_id , im.item , im.id as ingredient_id, mi.strength,mi.state,mi.spec,mi.reference";
		$where="where mm.id=mi.material_id and mi.ingredient_id=im.id and mi.id='$this->material_ingredient_id'";
		return($this->select_single_rs($table_name,$field_name,$where));
	}
	
	function get_material_ingredient()
	{
		$table_name="$this->MATERIAL_INGREDIENT as mi,$this->INGREDIENT_MASTER as im ";
		$field_name="mi.id,im.id as imid, im.item , im.id as ingredient_id, mi.strength,mi.state,mi.spec,mi.reference";
		$where="where mi.ingredient_id=im.id and mi.material_id='$this->material_ingredient_id'";
		return($this->select_result_set($table_name," order by im.item ",$where,$field_name));
	}
	function get_all_ingredient()
	{
		$table_name="$this->INGREDIENT_MASTER";
		$field_name="";
		return($this->select_result_set($table_name,"order by item"));
	}
	function get_material_ingredient_all_array()
	{
		return($this->select_result_set("$this->MATERIAL_INGREDIENT as mi,$this->INGREDIENT_MASTER as im , $this->MATERIAL_MASTER as mm"," order by  mm.material_name,im.item ","where mm.id=mi.material_id and mi.ingredient_id=im.id","mi.id,mm.material_name , im.item, mi.strength,mi.state"));
	}
	
	function Search()
	{
		global $_POST;
		$where="where mm.id=mi.material_id and mi.ingredient_id=im.id";
		if(isset($_POST['Ingredient']) && $_POST['Ingredient']!=""){
				   $where=$where." AND im.item LIKE '".$_POST['Ingredient']."%'  " ;
		}
		if(isset($_POST['material']) && $_POST['material']!=""){
				   $where=$where." AND mm.material_name LIKE '".$_POST['material']."%'  " ;
		}
		return($this->select_result_set("$this->MATERIAL_INGREDIENT as mi,$this->INGREDIENT_MASTER as im , $this->MATERIAL_MASTER as mm","order by  mm.material_name,im.item",$where,"mi.id,mm.material_name , im.item, mi.strength,mi.state"));
	}
}
?>