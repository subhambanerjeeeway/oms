<?php
class bom extends common_class_function{  

	
	var  $bom_detail=array();
	var  $item_detail=array();
	var  $material_detail=array();
	var  $material_detail_pack=array();
	var  $unit_detail=array();
	var  $basicInfo=array();
	var  $action=null;
	var  $item_id=null;
	var  $array_of_items=array();
	var  $array_of_materials=array();
	var  $pack_bom_detail=array();
	var  $label_bom_detail=array();
	
	
	function bom($mode="add") 
	{
		if($mode=="add")
		{
			$bom_detail=$this->getBasicInfo($mode);
		}
	}
	
	function getBasicInfo($mode="add")
	{
		
	if($mode=="add")
		{
			$table_name="$this->ITEM_MASTER as im";
			$this->item_detail=$this->select_result_set($table_name,"order by im.item","","im.id,im.item as imitem,im.item_type as itemType");
			$table_name="$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER mcm";
			$this->material_detail=$this->select_result_set($table_name," order by mm.id","where mcm.id=mm.material_category_id and mcm.category_type!='P'","mm.id,mm.material_name as mmname");
			$table_name="$this->COSTBASIS_MASTER as cm";
			$this->unit_detail=$this->select_result_set($table_name," order by cm.unitType","","*");
		}
		elseif($mode=="edit")
		{
		    	$table_name="$this->ITEM_MASTER as im";
			$this->item_detail=$this->select_result_set($table_name,"order by im.item","","im.id,im.item as imitem,im.item_number,im.item_type as itemtype");
			$table_name="$this->MATERIAL_MASTER as mm";
			$this->material_detail=$this->select_result_set($table_name," order by mm.id ","","distinct mm.id,mm.material_name as mmname,mm.material_category_id");
			
			$table_name="$this->COSTBASIS_MASTER as cm";
			$this->unit_detail=$this->select_result_set($table_name,"order by cm.unitType","","*");
			
			$this->item_id=$_REQUEST['item_id'];
			$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm,$this->COSTBASIS_MASTER as cm";
			$field_name="im.id as bomid,cm.name,bom.material_master_id as mid,bom.qty as bomqty,bom.unit_id,im.item_number,im.item_type as itemtype,im.item_size,mm.material_category_id as material_category,mcm.id as mcmId";
			$where=" where cm.id=im.item_unit_id AND bom.item_master_id=im.id and bom.material_type='R' and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and im.id='".$this->item_id."'";

			$this->basicInfo=$this->select_result_set($table_name,"order by mm.material_name  DESC",$where,$field_name);
			
			/**************************For Showing item code/size/item On 26/08/10*********************/
			$table_name_item="$this->BOM as bom,$this->ITEM_MASTER as im,$this->COSTBASIS_MASTER as cm";
			$getItemInfo=$this->select_result_set($table_name_item,"WHERE im.item_unit_id=cm.id AND im.id='".$this->item_id."'","","item_number,item_size,name");
			$this->getBomItemInfo=$getItemInfo;
			/**************************For Showing item code/size/item On 26/08/10*********************/


			/********Added on 18/08/10 For Showing Last Price and Last Unit Type*************/

			$rawMaterialInfo=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);

			for($i=0;$i<count($rawMaterialInfo);$i++)
			{
				$sqlLastPurchaseUnitPriceInfo="SELECT price,name,po_id,vendor_id FROM $this->PO_MATERIALS AS pm,$this->VENDOR_MATERIALS AS vm,$this->COSTBASIS_MASTER as cm WHERE vm.material_master_id=pm.material_id 
				AND cm.id=pm.cost_basis_id
				AND material_id='".$rawMaterialInfo[$i]['mid']."' 
				ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseUnitPriceInfo=mysql_query($sqlLastPurchaseUnitPriceInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());

				if(mysql_num_rows($rsLastPurchaseUnitPriceInfo)>0)
				{
					$rowLastPurchaseUnitPriceInfo=mysql_fetch_assoc($rsLastPurchaseUnitPriceInfo);
					$rawMaterialInfo[$i]['price']=$rowLastPurchaseUnitPriceInfo['price'];
					$rawMaterialInfo[$i]['po_id']=$rowLastPurchaseUnitPriceInfo['po_id'];
					$rawMaterialInfo[$i]['vendor_id']=$rowLastPurchaseUnitPriceInfo['vendor_id'];
					$rawMaterialInfo[$i]['name']=$rowLastPurchaseUnitPriceInfo['name'];
				}
			}
			$this->basicInfo=$rawMaterialInfo;
			/********Added on 18/08/10 For Showing Last Price and Last Unit Type*************/
		}
	}
	
function getBasicPackageInfo($mode="add")
	{
		
	if($mode=="add")
		{
			$table_name="$this->ITEM_MASTER as im";
			$this->item_detail=$this->select_result_set($table_name,"order by im.item","","im.id,im.item as imitem,im.item_type as itemType");
			$table_name="$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER mcm";
			$this->material_detail=$this->select_result_set($table_name," order by mm.id","where mcm.id=mm.material_category_id and mcm.category_type='P'","mm.id,mm.material_name as mmname");
			$table_name="$this->COSTBASIS_MASTER as cm";
			$this->unit_detail=$this->select_result_set($table_name," order by cm.unitType","","*");
		}
		elseif($mode=="edit")
		{
		    	$table_name="$this->ITEM_MASTER as im";
			$this->item_detail=$this->select_result_set($table_name,"order by im.item","","im.id,im.item as imitem,im.item_number,im.item_type as itemtype");

			$table_name="$this->MATERIAL_MASTER as mm";
			$this->material_detail=$this->select_result_set($table_name," order by mm.id","","distinct mm.id,mm.material_name as mmname,mm.material_category_id");
			
			$table_name="$this->COSTBASIS_MASTER as cm";
			$this->unit_detail=$this->select_result_set($table_name,"order by cm.unitType","","*");
			
			$this->item_id=$_REQUEST['item_id'];

			$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm";
			$field_name="im.id as bomid,bom.material_master_id as mid,bom.qty as bomqty,bom.unit_id,im.item_number,im.item_type as itemtype,mm.material_category_id as material_category";
			$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and bom.material_type='P' and im.id='".$this->item_id."'";


			/********Added on 18/08/10 For Showing Last Price and Last Unit Type*************/
			$packMaterialInfo=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);

			for($i=0;$i<count($packMaterialInfo);$i++)
			{
				/********************Note*****************************
				This code is added for the reason that in the Package Material Details
				there is the problem. when the user not choose Material Category/Material 
				the the following data are not inserted in the database. so it is a serious
				problem. we have solved this problem. we create the variable "material_category" for the selecting the Material Category and "material_category1" for material selection
				*******************Note******************************/

				/****************************Added on the 25/08/10*****************/
					$packMaterialInfo[$i]['material_category1']=$packMaterialInfo[$i]['material_category'];
					$material_category_explode=explode(",",$packMaterialInfo[$i]['material_category']);
					$packMaterialInfo[$i]['material_category']=$material_category_explode[0];
				/****************************Added on the 25/08/10*****************/


				$sqlLastPurchaseUnitPriceInfo="SELECT price,name,po_id,vendor_id FROM $this->PO_MATERIALS AS pm,$this->VENDOR_MATERIALS AS vm,$this->COSTBASIS_MASTER as cm 
				WHERE vm.material_master_id=pm.material_id 
				AND cm.id=pm.cost_basis_id
				AND material_id='".$packMaterialInfo[$i]['mid']."' 
				ORDER BY pm.modified_on DESC LIMIT 0,1";

				$rsLastPurchaseUnitPriceInfo=mysql_query($sqlLastPurchaseUnitPriceInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());

				if(mysql_num_rows($rsLastPurchaseUnitPriceInfo)>0)
				{
					$rowLastPurchaseUnitPriceInfo=mysql_fetch_assoc($rsLastPurchaseUnitPriceInfo);
					$packMaterialInfo[$i]['price']=$rowLastPurchaseUnitPriceInfo['price'];
					$packMaterialInfo[$i]['po_id']=$rowLastPurchaseUnitPriceInfo['po_id'];
					$packMaterialInfo[$i]['vendor_id']=$rowLastPurchaseUnitPriceInfo['vendor_id'];
					$packMaterialInfo[$i]['name']=$rowLastPurchaseUnitPriceInfo['name'];
				}
			}
			$this->pack_bom_detail=$packMaterialInfo;
			/********Added on 18/08/10 For Showing Last Price and Last Unit Type*************/

			/*******************************For Label Material on 11/01/11*************************/
			$this->item_id=$_REQUEST['item_id'];
			$table_name="$this->BOM as bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm,$this->MATERIAL_CATEGORY_MASTER as mcm";
			$field_name="im.id as bomid,bom.material_master_id as mid,bom.qty as bomqty,bom.unit_id,im.item_number,im.item_type as itemtype,mm.material_category_id as material_category";
			$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id and mm.material_category_id=mcm.id and bom.material_type='L' and im.id='".$this->item_id."'";


			$labelMaterialInfo=$this->select_result_set($table_name,"order by mm.material_name",$where,$field_name);


			for($i=0;$i<count($labelMaterialInfo);$i++)
			{
				if(!empty($labelMaterialInfo[$i]['material_category']))
				{
					$labelMaterialInfo[$i]['material_category1']=$labelMaterialInfo[$i]['material_category'];
					$material_category_explode=explode(",",$labelMaterialInfo[$i]['material_category']);
					$labelMaterialInfo[$i]['material_category']=$material_category_explode[0];
				}

				$sqlLastPurchaseUnitPriceInfo="SELECT price,cost_basis_id,po_id,vendor_id FROM $this->PO_MATERIALS AS pm,$this->VENDOR_MATERIALS AS vm WHERE vm.material_master_id=pm.material_id AND material_id='".$labelMaterialInfo[$i]['mid']."' ORDER BY pm.modified_on DESC LIMIT 0,1";


				$rsLastPurchaseUnitPriceInfo=mysql_query($sqlLastPurchaseUnitPriceInfo) or die("Error in getting Purchase Unit PriceInfo ".mysql_error());

				if(mysql_num_rows($rsLastPurchaseUnitPriceInfo)>0)
				{
					$rowLastPurchaseUnitPriceInfo=mysql_fetch_assoc($rsLastPurchaseUnitPriceInfo);
					$labelMaterialInfo[$i]['price']=$rowLastPurchaseUnitPriceInfo['price'];
					$labelMaterialInfo[$i]['po_id']=$rowLastPurchaseUnitPriceInfo['po_id'];
					$labelMaterialInfo[$i]['vendor_id']=$rowLastPurchaseUnitPriceInfo['vendor_id'];
					$labelMaterialInfo[$i]['cost_basis_id']=$rowLastPurchaseUnitPriceInfo['cost_basis_id'];
				}
			}

			$this->label_bom_detail=$labelMaterialInfo;
			/*******************************For Label Material on 11/01/11*************************/ 
		}
	}

	function saveInfo($mode="add")
	{
		if($mode=="add")
		{
			$table="$this->BOM";
			$fieldname="item_master_id,material_master_id,material_category,qty,unit_id,material_type,modified_by,modified_on";
			
			for($i=1;$i<=$_POST['rowsel'];$i++)
			{
			
				if(!empty($_POST['item_pr']))
				{
					
					
				   if(!empty($_POST['material_id'.$i]) && $_POST['material_id'.$i]!=0 && $_POST['material_category'.$i]!=0)
				   {
					$values="'".$_POST['item_pr']."','".$_POST['material_id'.$i]."','".$_POST['material_category'.$i]."','".$_POST['qty'.$i]."','".$_POST['unit_id'.$i]."','R','".$_SESSION['loginname']."','".time()."'";
					$this->qc_id=$this->insertRec($table,$fieldname,$values);
				   }
				}
			}
			for($i=1;$i<=1000;$i++)
			{
				
				if(!empty($_POST['material_id_pack'.$i]) && $_POST['material_id_pack'.$i]!=0 && $_POST['material_category_pack'.$i]!=0)
				{
					$values="'".$_POST['item_pr']."','".$_POST['material_id_pack'.$i]."','".$_POST['material_category_pack'.$i]."','".$_POST['qty_pack'.$i]."','".$_POST['unit_id_pack'.$i]."','P','".$_SESSION['loginname']."','".time()."'";
					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
					break;
				}
			}
			for($i=1;$i<=1000;$i++)
			{
				
				 if(!empty($_POST['material_id_label'.$i]) && $_POST['material_id_label'.$i]!=0 && $_POST['material_category_label'.$i]!=0)
				{
					$values="'".$_POST['item_pr']."','".$_POST['material_id_label'.$i]."','".$_POST['material_category_label'.$i]."','".$_POST['qty_label'.$i]."','".$_POST['unit_id_label'.$i]."','L','".$_SESSION['loginname']."',".time()."";
					
					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
				     break;
				}
			}
			if($_REQUEST['popup']=="1")
			{
			?>
				<script language="JavaScript">
					 window.opener.location.reload();
					self.close ();
				</script>
			<?php 
			}
			else
			{
				header("location: detail_bom.php?err=3&item_id=".$_POST['item_pr']);
			}
			
		}
		if($mode=="edit")
		{
			$this->item_id=$_REQUEST['item_id'];
			$this->deleteRec_updated("$this->BOM"," where item_master_id=".$_REQUEST['item_id']);
			
			$table="$this->BOM";
			$fieldname="item_master_id,material_master_id,material_category,qty,unit_id,material_type,modified_by,modified_on";

			for($i=1;$i<=1000;$i++)
			{
				
				if($_POST['material_id'.$i])
				{
					$values="'".$this->item_id."','".$_POST['material_id'.$i]."','".$_POST['material_category'.$i]."','".$_POST['qty'.$i]."','".$_POST['unit_id'.$i]."','R','".$_SESSION['loginname']."','".time()."'";
					
					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
					break;
				}
			}
			for($i=1;$i<=1000;$i++)
			{
				
				if(!empty($_POST['material_id_pack'.$i]) && $_POST['material_id_pack'.$i]!=0 && $_POST['material_category_pack'.$i]!=0)
				{
					$values="'".$this->item_id."','".$_POST['material_id_pack'.$i]."','".$_POST['material_category_pack'.$i]."','".$_POST['qty_pack'.$i]."','".$_POST['unit_id_pack'.$i]."','P','".$_SESSION['loginname']."','".time()."'";
				
					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
					break;
				}
			}
			for($i=1;$i<=1000;$i++)
			{
				if(!empty($_POST['material_id_label'.$i]) && $_POST['material_id_label'.$i]!=0 && $_POST['material_category_label'.$i]!=0)
				{
					$values="'".$this->item_id."','".$_POST['material_id_label'.$i]."','".$_POST['material_category_label'.$i]."','".$_POST['qty_label'.$i]."','".$_POST['unit_id_label'.$i]."','L','".$_SESSION['loginname']."',".time()."";
					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
					break;
				}
			}
			if($_REQUEST['popup']=="1")
			{
				?>
				<script language="JavaScript">
					 window.opener.location.reload();
					self.close ();
				</script>
			<?php 
			}
			else
			{
				header("location: detail_bom.php?err=1&item_id=".$this->item_id);
			}
		}
	}
	/**************    packaged BOM information  *********************/
	
	function getBasicInfo_pack($mode="add")
	{
		if($mode=="edit")
		{
			$table_name="$this->MATERIAL_MASTER as mm";
			$this->material_detail_pack=$this->select_result_set($table_name," order by mm.material_name ","","distinct mm.id,mm.material_name as mmname,mm.material_category_id");
		}
		
		$table_name="$this->PACKED_BOM_MATERIAL_INFO pbmi";
		$field_name="pbmi.material_id as mid,pbmi.material_category,pbmi.qty as bomqty,pbmi.unit_id";
		$where=" where pbmi.item_id='".$_REQUEST['item_id']."'";
		$basicInfo=$this->select_result_set($table_name,"",$where,$field_name);
		return($basicInfo);
	}
	
	
	
	
	function saveInfo_pack($mode="add")
	{
		if($mode=="add")
		{
			
			$table="$this->PACKED_BOM_MATERIAL_INFO";
			$fieldname="item_id,material_id,material_category,qty,unit_id";

		   	for($i=1;$i<=1000;$i++)
			{
				
				if($_POST['material_id_pack'.$i])
				{
					$values="'".$_POST['item_pr']."','".$_POST['material_id_pack'.$i]."','".$_POST['material_category_pack'.$i]."','".$_POST['qty_pack'.$i]."','".$_POST['unit_id_pack'.$i]."'";

					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
					break;
				}
			}
		}
		if($mode=="edit")
		{
			$this->item_id=$_REQUEST['item_id'];
			
			/*****   DELETE PREVIOUS RECORD  ******/
			$this->deleteRec_updated("$this->PACKED_BOM_MATERIAL_INFO"," where item_id=".$_REQUEST['item_id']);
			/******   END  ***/
			
			$table="$this->PACKED_BOM_MATERIAL_INFO";
			$fieldname="item_id,material_id,material_category,qty,unit_id";

			for($i=1;$i<=1000;$i++)
			{
				
				if($_POST['material_id_pack'.$i])
				{
					 $values="'".$_REQUEST['item_id']."','".$_POST['material_id_pack'.$i]."','".$_POST['material_category_pack'.$i]."','".$_POST['qty_pack'.$i]."','".$_POST['unit_id_pack'.$i]."'";
					
					$this->insertRec($table,$fieldname,$values);
				}
				else
				{
					break;
				}
			}
			
		}//  *******   END OF EDIT IF********
	}
	
	
	/********************************************************************/
	
	function all_bom($action="")
	{
		if($action=="search")
		{
			$where=" where bom.item_master_id=im.id and mm.id=bom.material_master_id ";
			if($_POST['txtItem'] || $_SESSION['txtItem'])
			{
				if($_POST['txtItem'])
				{
					$val=$_POST['txtItem'];
				}
				elseif($_SESSION['txtItem'])
				{
					$val=$_SESSION['txtItem'];
				}
				$where .=" AND im.item like '".$val."%'";
			}
			
			if($_POST['txtCode'] || $_SESSION['txtCode'])
			{
				if($_POST['txtCode'])
				{
					$val=$_POST['txtCode'];
				}
				elseif($_SESSION['txtCode'])
				{
					$val=$_SESSION['txtCode'];
				}
				$where .=" AND  im.item_number like '".$val."%'";
			}
			
			$this->array_of_items=$this->select_result_set("$this->BOM AS bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm"," order by itemname asc ",$where," bom.item_master_id as itemid, im.item as itemname,bom.qty as qty,im.item_number,bom.material_master_id,im.id as imid,mm.material_name");
		
		}
		else
		{
			$this->array_of_items=$this->select_result_set("$this->BOM AS bom,$this->ITEM_MASTER as im,$this->MATERIAL_MASTER as mm"," order by im.item,im.id asc "," where bom.item_master_id=im.id and mm.id=bom.material_master_id"," distinct im.id as imid,bom.item_master_id as itemid, im.item as itemname,bom.qty as qty,im.item_number,bom.material_master_id,mm.material_name");	
		}
		$this->array_of_materials=$this->select_result_set("$this->MATERIAL_MASTER AS mm","order by mm.material_name","","mm.id as mmid,mm.material_name");
	}	
}

