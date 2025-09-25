<?php
class item extends common_class_function{ 

	var  $item_id=null;
	var  $item_all_array=array();
	var  $item_item=null;
	var  $item_array=array();
	
	function item($item_id=null)
	{
		if($item_id!=null)
		{
			$this->item_id=$item_id;
			$this->item_array=$this->get_item_array();
		}
	}
	
	function save_item($mode="add")
	{
		global $_POST;

		//$total_nde="11383";
		if(!empty($_POST['ndc_info']))
		{
			//$total_nde=$total_nde.$_POST['ndc_info'];
			$total_nde=$_POST['ndc_info'];
		}


		//$total_upc="732363";
		if(!empty($_POST['upc_info']))
		{
			//$total_upc=$total_upc.$_POST['upc_info'];
			$total_upc=$_POST['upc_info'];
		}


		$table="$this->ITEM_MASTER";
		if($mode=="add")
		{
			$isBulk = (isset($_POST['isBulk']) && $_POST['isBulk'] == 1)?1:0;
			$fieldname="item_number,week_leo_material_id,item,item_size,item_unit_id,item_category_id,item_sub_category_id,uses,package_type,ndc_info,upc_info,item_type,national_brand,descr,modified_by,modified_on,batch_prefix,isbulk";
			$values="'".$_POST['txtItemnumber']."','".$_POST['week_leo_material_id']."','".$_POST['item']."','".$_POST['txtItemSize']."','".$_POST['itemUnit']."','".$_POST['itemCategory']."','".$_POST['item_sub_category']."','".addslashes($_POST['uses'])."','".addslashes($_POST['txtItempack'])."','".$total_nde."','".$total_upc."','".$_POST['itemType']."','".addslashes($_POST['txtNationalBrand'])."','".addslashes($_POST['description'])."','0','".time()."','".$_POST['batch_prefix']."','".$isBulk."'";
			
			$item_id=$this->insertRec($table,$fieldname,$values);
			
			for($i=1;$i<=1000;$i++)
			{
				if($_POST['txtQuestion'.$i]){
					if($_POST['txtPat'.$i] == 0)
					{
						
						$fieldname="item_id,question,s_value,a_value,parent_id,modified_on";
						$values="'".$this->item_id."','".$_POST['txtQuestion'.$i]."','".$_POST['txtSvalue'.$i]."','".$_POST['txtAvalue'.$i]."','0','".time()."'";
						$last_id=$this->insertRec("$this->PRE_PRODUCTION_TEST",$fieldname,$values);
					}else{
						$sql="insert into $this->PRE_PRODUCTION_TEST(item_id,question,s_value,a_value,parent_id,modified_on)values('".$this->item_id."','".$_POST['txtQuestion'.$i]."','".$_POST['txtSvalue'.$i]."','".$_POST['txtAvalue'.$i]."','".$last_id."','".time()."')";
						$this->query($sql);
					}
				}
			}
			
			if($_FILES['pdf_path']['name']!=""){
				$this->add_item_document();
			}
			return($item_id);
			
		}
		elseif($mode=="edit")
		{
		      $isBulk = (isset($_POST['isBulk']) && $_POST['isBulk'] == 1)?1:0;
		      $edit_fieldname=array("item_number","week_leo_material_id","item","item_size","item_unit_id","item_category_id","item_sub_category_id","uses","package_type","ndc_info","upc_info","item_type","national_brand","descr","modified_by","modified_on","batch_prefix","isbulk");
			$edit_value=array("'".$_POST['txtItemnumber']."'","'".$_POST['week_leo_material_id']."'","'".$_POST['item']."'","'".$_POST['txtItemSize']."'","'".$_POST['itemUnit']."'","'".$_POST['itemCategory']."'","'".$_POST['item_sub_category']."'","'".addslashes($_POST['uses'])."'","'".addslashes($_POST['txtItempack'])."'","'".$total_nde."'","'".$total_upc."'","'".$_POST['itemType']."'","'".addslashes($_POST['txtNationalBrand'])."'","'".addslashes($_POST['description'])."'","'0'","'".time()."'","'".$_POST['batch_prefix']."'","'".$isBulk."'");
			$where="where id='$this->item_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
			$values=$this->item_id;
			$this->deleteRec("$this->PRE_PRODUCTION_TEST","item_id",$values);
			
			$total_row=$_POST['rowsel'];
			//echo $_POST['txtQuestion1'];
			
			for($i=1;$i<=1000;$i++)
			{
				
				if($_POST['txtQuestion'.$i]){
					if($_POST['txtPat'.$i] == 0)
					{
						
						echo $fieldname="item_id,question,s_value,a_value,parent_id,modified_on";
						$values="'".$this->item_id."','".$_POST['txtQuestion'.$i]."','".$_POST['txtSvalue'.$i]."','".$_POST['txtAvalue'.$i]."','0','".time()."'";
						if(!empty($_POST['txtQuestion'.$i]))
							$last_id=$this->insertRec("$this->PRE_PRODUCTION_TEST",$fieldname,$values);
					}else{
						echo $sql="insert into $this->PRE_PRODUCTION_TEST(item_id,question,s_value,a_value,parent_id,modified_on)values('".$this->item_id."','".$_POST['txtQuestion'.$i]."','".$_POST['txtSvalue'.$i]."','".$_POST['txtAvalue'.$i]."','".$last_id."','".time()."')";
						if(!empty($_POST['txtQuestion'.$i]))
							$this->query($sql);
					}
				}
			}
			
			if($_FILES['pdf_path']['name']!=""){
			$this->add_item_document();
			}	
		}
		elseif($mode=="clone"){
			
			$isBulk = (isset($_POST['isBulk']) && $_POST['isBulk'] == 1)?1:0;
			$fieldname="item_number,week_leo_material_id,item,item_size,item_unit_id,item_category_id,item_sub_category_id,uses,package_type,ndc_info,upc_info,item_type,national_brand,descr,modified_by,modified_on,batch_prefix,isbulk";
			$values="'".time()."','".$_POST['week_leo_material_id']."','".$_POST['item']."[CLONE]','".$_POST['txtItemSize']."','".$_POST['itemUnit']."','".$_POST['itemCategory']."','".$_POST['item_sub_category']."','".addslashes($_POST['uses'])."','".addslashes($_POST['txtItempack'])."','".$total_nde."','".$total_upc."','".$_POST['itemType']."','".addslashes($_POST['txtNationalBrand'])."','".addslashes($_POST['description'])."','0','".time()."','".$_POST['batch_prefix']."','".$isBulk."'";
			
			$item_id=$this->insertRec($table,$fieldname,$values);
			
			for($i=1;$i<=1000;$i++)
			{
				if($_POST['txtQuestion'.$i]){
					if($_POST['txtPat'.$i] == 0)
					{
						
						$fieldname="item_id,question,s_value,a_value,parent_id,modified_on";
						$values="'".$item_id."','".$_POST['txtQuestion'.$i]."','".$_POST['txtSvalue'.$i]."','".$_POST['txtAvalue'.$i]."','0','".time()."'";
						$last_id=$this->insertRec("$this->PRE_PRODUCTION_TEST",$fieldname,$values);
					}else{
						$sql="insert into $this->PRE_PRODUCTION_TEST(item_id,question,s_value,a_value,parent_id,modified_on)values('".$item_id."','".$_POST['txtQuestion'.$i]."','".$_POST['txtSvalue'.$i]."','".$_POST['txtAvalue'.$i]."','".$last_id."','".time()."')";
						$this->query($sql);
					}
				}
			}
			
			if($_FILES['pdf_path']['name']!=""){
				$this->add_item_document();
			}
			
			$this->cloneBOMInfo($this->item_id,$item_id);
			
			return($item_id);
			
		}
	}
	
	//++++++++++++++++++++++++++   ADD ITEM DOCUMENT TO ITEM DOCUMENT TABLE+++++++++++++++/
	function add_item_document()
	{
		
		$item_id=$this->item_id;
		$filename = $_FILES['pdf_path']['name'];
		$size     = $_FILES['pdf_path']['size'];
		$tmpname  = $_FILES['pdf_path']['tmp_name'];

		if(!empty($filename))
		{
			$ext = strtolower(end(explode('.', $filename)));
			if($ext=="pdf" || $ext=="gif" || $ext=="jpeg" || $ext=="jpg")
			{
				$filename1="item".time().".".$ext;
				$dest="../uploads/files/item_document/$filename1";
	
				if(!move_uploaded_file($tmpname,$dest))
				{
					$this->generate_error(17);
					//header("location: detail_material.php?err=17&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
					header("location: item_detail.php?err=17&id=".$this->item_id);
				}
				else
				{
					chmod("$dest",0777);  
					$fieldname="item_id,pdf_path,date,modified_by,descr,revision_no";
					$value="'".$item_id."','".$filename1."','".time()."','admin','".$_POST['descr']."','".$_POST['revision_no']."'";
					$this->insertRec("item_document",$fieldname,$value);
					$this->generate_error(19);
					//header("location: detail_material.php?err=19&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
					header("location: item_detail.php?err=19&id=".$this->item_id);
				}
			}
			else
			{
				$this->generate_error(18);
				//header("location: detail_material.php?err=18&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
				header("location: item_detail.php?err=18&id=".$this->item_id);
			}
		}
		else 
		{
			$filename1 = '';
		}
	}
	
	function active_item_document()
	{
		$sql="update item_document set status='0' where item_id='".$this->item_id."'";
		$this->query($sql);

		$label_id=$_POST['label_id'];
		$sql="update item_document set status='1' where id='".$label_id."'";
		$this->query($sql);
	}
	
	
	function delete_item($mode="delete")
	{
		if($mode=="delete")
		{
			$this->query("delete from $this->ITEM_MASTER where id='$this->item_id'");
		}
	}
	
	function get_item_array()
	{
		$table_name="$this->ITEM_MASTER";
		$field_name="*";
		$where="where id='$this->item_id'";
		$order_by="item";
		return($this->select_single_rs($table_name,$field_name,$where,$order_by));
	}
	
	
	
	
	function get_item_all_array()
	{
		if(isset($_REQUEST["order"]) && !empty($_REQUEST["order"]))
			$order=$_REQUEST["order"];
		else
			$order="asc";
		if(isset($_REQUEST["order_by"]) && !empty($_REQUEST["order_by"]))
			$order_by=$_REQUEST["order_by"];
		else
			$order_by="item_number";
		return($this->select_result_set("$this->ITEM_MASTER"," order by ".$order_by." ".$order,"","*",""));
	}
	
	function Search()
	{
		global $_POST;
		$where="where 1=1";
		if(isset($_REQUEST["order"]) && !empty($_REQUEST["order"]))
			$order=$_REQUEST["order"];
		else
			$order="asc";
		if(isset($_REQUEST["order_by"]) && !empty($_REQUEST["order_by"]))
			$order=$_REQUEST["order_by"];
		else
			$order="item_number";
		if(isset($_POST['Item']) && $_POST['Item']!="")
		{
			$where=$where." AND item LIKE '%".mysql_escape_string($_POST['Item'])."%'  " ;
		}
		if(isset($_POST['Item_number']) && $_POST['Item_number']!="")
		{
			$where=$where." AND item_number LIKE '".mysql_escape_string($_POST['Item_number'])."%'  " ;
		}
		return($this->select_result_set("$this->ITEM_MASTER","order by ".$order_by." ".$order,$where,"*",""));
	}
	
	function get_item_inventory_all_array()
	{
		if(isset($_REQUEST["order"]) && !empty($_REQUEST["order"]))
			$order=$_REQUEST["order"];
		else
			$order="asc";
		if(isset($_REQUEST["order_by"]) && !empty($_REQUEST["order_by"]))
			$order_by=$_REQUEST["order_by"];
		else
			$order_by="item_number";
		return($this->select_result_set("item_inventory"," order by ".$order_by." ".$order,"","*",""));
	}
	
	function search_inventory()
	{
		global $_POST;
		$where="where 1=1";
		if(isset($_REQUEST["order"]) && !empty($_REQUEST["order"]))
			$order=$_REQUEST["order"];
		else
			$order="asc";
		if(isset($_REQUEST["order_by"]) && !empty($_REQUEST["order_by"]))
			$order=$_REQUEST["order_by"];
		else
			$order="item_number";
		if(isset($_POST['Item']) && $_POST['Item']!="")
		{
			$where=$where." AND item_name LIKE '%".mysql_escape_string($_POST['Item'])."%'  " ;
		}
		if(isset($_POST['Item_number']) && $_POST['Item_number']!="")
		{
			$where=$where." AND item_number LIKE '".mysql_escape_string($_POST['Item_number'])."%'  " ;
		}
		if(isset($_POST['batch_code']) && $_POST['batch_code']!="")
		{
			$where=$where." AND batch_code LIKE '".mysql_escape_string($_POST['batch_code'])."%'  " ;
		}
		return($this->select_result_set("item_inventory","order by ".$order_by." ".$order,$where,"*",""));
	}
	
	function cloneBOMInfo($item_id,$clone_item_id)
	{
		
		/*******************************Get Raw Material*************************/
		$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm,$this->COSTBASIS_MASTER as cm";
		$field_name="im.id as bomid,cm.name,bom.material_master_id as mid,bom.qty as bomqty,bom.unit_id,im.item_number,im.item_type as itemtype,im.item_size,mm.material_category_id as material_category,mcm.id as mcmId";
		$where=" where cm.id=im.item_unit_id AND bom.item_master_id=im.id and bom.material_type='R' and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and im.id='".$item_id."'";
		$rawMaterial_bom_detail=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);
		/*******************************Get Raw Material*************************/
		
		/*******************************Get Packed Material*************************/
		
		$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm";
		$field_name="im.id as bomid,bom.material_master_id as mid,bom.qty as bomqty,bom.unit_id,im.item_number,im.item_type as itemtype,mm.material_category_id as material_category";
		$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and bom.material_type='P' and im.id='".$item_id."'";
		
		$pack_bom_detail=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);
		/*******************************Get Packed Material*************************/
		
		/*******************************Get Label Material*************************/
		$this->item_id=$_REQUEST['item_id'];
		$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm";
		$field_name="im.id as bomid,bom.material_master_id as mid,bom.qty as bomqty,bom.unit_id,im.item_number,im.item_type as itemtype,mm.material_category_id as material_category";
		$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and bom.material_type='L' and im.id='".$item_id."'";
		

		$label_bom_detail=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);
		/*******************************Get Label Material*************************/
		
		$table="$this->BOM";
		$fieldname="item_master_id,material_master_id,material_category,qty,unit_id,material_type,modified_by,modified_on";
			
		for($i=0;$i<count($rawMaterial_bom_detail);$i++)
		{
			$values="'".$clone_item_id."','".$rawMaterial_bom_detail[$i]['mid']."','".$rawMaterial_bom_detail[$i]['mcmId']."','".$rawMaterial_bom_detail[$i]['bomqty']."','".$rawMaterial_bom_detail[$i]['unit_id']."','R','".$_SESSION['loginname']."','".time()."'";
			$this->insertRec($table,$fieldname,$values);
		}
		for($i=0;$i<count($pack_bom_detail);$i++)
		{
			$values="'".$clone_item_id."','".$pack_bom_detail[$i]['mid']."','".$pack_bom_detail[$i]['material_category']."','".$pack_bom_detail[$i]['bomqty']."','".$pack_bom_detail[$i]['unit_id']."','P','".$_SESSION['loginname']."','".time()."'";
			$this->insertRec($table,$fieldname,$values);
		}
		for($i=0;$i<count($label_bom_detail);$i++)
		{
			$values="'".$clone_item_id."','".$label_bom_detail[$i]['mid']."','".$label_bom_detail[$i]['material_category']."','".$label_bom_detail[$i]['bomqty']."','".$label_bom_detail[$i]['unit_id']."','L','".$_SESSION['loginname']."',".time()."";
			$this->insertRec($table,$fieldname,$values);
		}
		
		
	}
}
?>
