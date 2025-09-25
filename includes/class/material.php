<?php
class material extends common_class_function
{
	var  $mat_id=0;  
	var  $status=array("Received"=>1,"cenceled"=>2);
	var  $err;
	var  $data_arr =array();
    
	function insert_materials_sypplier($table,$fieldname,$values)
	{
		return($insert_val=$this->insertRec($table,$fieldname,$values));
	}	
	
	function savematerial($mode="add")
	{
		if($mode=="add")
		{
			$fieldname="material_category_id,material_name,mat_strength,strength_unit,descr,material_unit,modified_on,modified_by,is_service_charges,is_package";

			if($_POST['is_service_charges']=='')
				$is_service_charges="N";
			else
				$is_service_charges=$_POST['is_service_charges'];

	        	$value="'".$_POST['selPatcat']."','".addslashes($_POST['txtName'])."','".addslashes($_POST['matStrength'])."','".$_POST['strength_unit']."','".addslashes($_POST['txtDescr'])."','".$_POST['material_unit']."','".time()."','".$_POST['modified_by']."','".$is_service_charges."','".$_POST['mat_type']."'";

		   	$this->po_id=$this->insertRec("$this->MATERIAL_MASTER",$fieldname,$value);
		   	$fieldname="material_id,reference_id,text";

			for($i=1;$i<1000;$i++)
			{
				if($_POST['mat_ref'.$i] > 0)
				{
					$value="'".$this->po_id."','".$_POST['mat_ref'.$i]."','".addslashes($_POST['text_box'.$i])."'";
					$this->insertRec("$this->MATERIAL_REFERENCE",$fieldname,$value);
				}
				else
				{
					break;
					
				}
			}
		   	return($this->po_id);
		}
		elseif($mode=="update")
		{
			if($_POST['is_service_charges']=='')
				$is_service_charges="N";
			else
				$is_service_charges=$_POST['is_service_charges'];

			$fieldname=explode(",","material_category_id,material_name,mat_strength,strength_unit,descr,material_unit,modified_on,modified_by,is_service_charges,is_package");

			$value=explode("`","'".$_POST['3']."'`'".addslashes($_POST['1'])."'`'".addslashes($_POST['matStrength'])."'`'".$_POST['strength_unit']."'`'".addslashes($_POST['2'])."'`'".$_POST['material_unit']."'`'".time()."'`'1'`'".$is_service_charges."'`'".$_POST['mat_type']."'");
			
			$where="where id='".$_REQUEST['mat_id']."'";
			
			$mod_val=$this->modRec("$this->MATERIAL_MASTER",$fieldname,$value , $where);
			
			$this->deleteRec("$this->MATERIAL_REFERENCE","material_id",$_REQUEST['mat_id']);
			
			$fieldname="material_id,reference_id,text";

			for($i=1;$i<1000;$i++)
			{
				if($_POST['mat_ref'.$i] > 0)
				{
					$value="'".$_REQUEST['mat_id']."','".$_POST['mat_ref'.$i]."','".addslashes($_POST['text_box'.$i])."'";
					$this->insertRec("$this->MATERIAL_REFERENCE",$fieldname,$value);
				}
				else
				{
					break;
				}
			}
		}
		elseif($mode=="delete")
		{
			$where="where material_master_id='".$_REQUEST['mat_id']."'";
			$this->deleteRec("$this->MATERIAL_REFERENCE","material_id",$_REQUEST['mat_id']);
			$this->deleteRec("$this->MATERIAL_MASTER","id",$_REQUEST['mat_id']);
			$this->deleteRec("$this->MATERIAL_INGREDIENT","material_id",$_REQUEST['mat_id']);
			$this->deleteRec("$this->TEST_MATERIAL","material_id",$_REQUEST['mat_id']);
			header("location: material.php");
		}
	}
	
	/** Checks whether this material is associated with any Item or Vendor**/
	function is_safety_delete($material_id){
		$bom_count = $this->select_single_rs("$this->BOM"," COUNT(*) as cnt ", "WHERE material_master_id='".$material_id."'");

		$vendor_count = $this->select_single_rs("$this->VENDOR_MATERIALS"," COUNT(*) as cnt ", "WHERE material_master_id='".$material_id."'");

		if($bom_count['cnt'] > 0 || $vendor_count['cnt'] > 0){
		    return false;
		}elseif($bom_count['cnt'] == 0 && $vendor_count['cnt'] == 0){
		    return true;
		}
	}
	
	function get_materials($cond="")
	{
		$materials=$this->select_result_set("$this->MATERIAL_MASTER AS mm
		LEFT JOIN $this->MATERIAL_CATEGORY_MASTER AS mcm ON mcm.id = mm.material_category_id
		LEFT JOIN $this->VENDOR_MATERIALS AS vmt ON mm.id = vmt.material_master_id
		LEFT JOIN $this->VENDOR_MASTER AS vm ON vmt.vendor_id = vm.id","","where mm.id > 0","mm.id, mm.material_name, mm.descr, mcm.category_name, vm.vendor_name");
       		return($materials);
	}
	
	function search_material()
	{
		$chkValue=$_POST['checkbox'];
		$dateForm='txtDate'.$chkValue;
		$dateTo='txtToDate'.$chkValue;
		$date_from=strtotime($_POST[$dateForm]);
		$date_to=strtotime($_POST[$dateTo]);
	
		if(isset($_REQUEST['material']) && $_REQUEST['material']!="")
		{
			$phrase=$_REQUEST['material'];
			$healthy=array("'");
			$yummy=array("''");
			$newphrase=str_replace($healthy,$yummy,$phrase);
			$where  .=" where mm.material_name LIKE CONVERT(_utf8 '%".$newphrase."%'  USING latin1)";
		}
		elseif(isset($_REQUEST['search_material_id']) && $_REQUEST['search_material_id']!="")
		{
			$phrase=$_REQUEST['search_material_id'];
			$healthy=array("'");
			$yummy=array("''");
			$newphrase=str_replace($healthy,$yummy,$phrase);
			$where  .=" where mm.id ='".$newphrase."'";
		}
		
		return($this->select_result_set("$this->MATERIAL_MASTER mm left join $this->MATERIAL_CATEGORY_MASTER mcm on mm.material_category_id=mcm.id"," order by mm.material_name asc ","$where"," mm.id as mmid,mm.descr,mm.strength_unit,mm.mat_strength,mm.material_name,mcm.id as mcmid,mcm.category_name",""));
	}
	
	//++++++++++++++++++++++++++++++++    SEARCH VENDOR MATERIAL ++++++++++++++/
	function search_material_vendor()
	{
		$x=0;
		$where="where 1=1 ";
		if($_SERVER['REQUEST_METHOD']=="POST")
		{			
			if(isset($_POST['vendor_idval']) && $_POST['vendor_idval']!='')
			{
			   $where .=" AND vm.vendor_id ='".$_POST['vendor_idval']."'  " ;
			   $x=1;
			}
			if(isset($_POST['material_idval']) && $_POST['material_idval']!="")
			{
			   $where .="AND vm.material_master_id = '".$_POST['material_idval']."'  " ;
			    $x=1;
			}
			if(isset($_POST['from_date']) && $_POST['from_date']!="" && isset($_POST['to_date']) && $_POST['to_date']!="")
			{
			  $dateForm=$_POST['from_date'];
			  $dateTo=$_POST['to_date'];
			  $date_to=$this->generate_date($dateTo);
			  $date_from=$this->generate_date($dateForm);
			 $where .="AND vpm.price_from >= '".$date_from."' AND vpm.price_to <='".$date_to."' " ;
			  $x=1;
			}
		}
		if($x==1)
		{
			return($this->select_result_set("$this->VENDOR_MATERIALS as vm left join  $this->MATERIAL_MASTER as mm on mm.id=vm.material_master_id left join $this->VENDOR_MASTER as vmm on vmm.id=vm.vendor_id left join $this->VENDORE_PRICING_MASTER as vpm on vpm.vendor_material_id=vm.id"," order by mm.material_name asc ","$where","distinct(vm.id) as vmid,mm.id as mmid,mm.descr,vm.strength_size,mm.material_name,vmm.id as vmmid,vmm.vendor_name",""));
		}
		else
		{
			return 0;
		}
			
	}
	
	
	//+++++++++++++++++++++++++++++++++    END++++++++++++++++++++++++++++/
function material_ingradient()
{
		

	$this->deleteRec("$this->MATERIAL_INGREDIENT","material_id",$_POST['mat_v_id']);
	$fieldname="material_id,ingredient_id,state,strength,modified_by,modified_on,spec,reference";

	for($i=1;!empty($_POST['ingradient_id'.$i]);$i++)
	{
			$value="'".$_POST['mat_v_id']."','".$_POST['ingradient_id'.$i]."','".$_POST['ingredient_state'.$i]."','".addslashes($_POST['ingredient_strength'.$i])."','".time()."','".$_SESSION["loginname"]."','".addslashes($_POST['assay_specs'.$i])."','".addslashes($_POST['assay_reference'.$i])."'";
		$this->insertRec("$this->MATERIAL_INGREDIENT",$fieldname,$value);
	}
	
}
//++++++++++++++++++++++++++++++++++++++            EDIT INTO VENDOR MATERIAL INFORMATION TABLE ++++++++++/

	function edit_values($vendor_id)
	{
					
		/*************UPDATE RECORDS IN VENDOR_MATERIAL TABLE**********************************/
		$image_path=$this->select_single_rs("$this->VENDOR_MATERIALS",$field_name="*",$where="where id='$vendor_id'");
	
		/*******************IMAGE EDIT SECTION**************************/
		$filename = $_FILES['image_or_pdf_file']['name'];
		$size     = $_FILES['image_or_pdf_file']['size'];
		$tmpname  = $_FILES['image_or_pdf_file']['tmp_name'];
		
		
		if(!empty($filename))
		{
			list($width,$height)= getimagesize($tmpname);
			$ext = strtolower(end(explode('.', $filename)));
			
			if($ext=='pdf')
			{
				$file_type='P';
			}
			else
			{
				$file_type='I';
			}

			if ($ext!= 'jpg' && $ext!= 'jpeg' && $ext!= 'gif' && $ext!= 'png' && $ext!= 'pdf') 
			{
				return 0;
				die();
			} 
			else
			{
				if($size >= 2111111)
				{
					return 6;
					die();
					
				}
			}
			$filename1="material".time().$i.".".$ext;
			
			if($file_type=='P')
				$dest="../uploads/files/vendor_material_pdf/$filename1";
			else
				$dest="../uploads/images/material/$filename1";
			
			if(!move_uploaded_file($tmpname,$dest))
			{
				return 2;
				die();
			}
			else
			{
				/*************Unlink previous file******************/
				/** DELETING  OLD FILES IS COMMENTED BECAUSE IF IT IS USED IN ANY SORT 
                                    OF REPORT IN QC/BATCH/PO THEN THIS WILL CREATE PROBLEM OF DATA LOSS
                                    Commented On - 2012 - March - 21
                                 **/
				/*if($file_type=='P')
				unlink("../uploads/files/vendor_material_pdf/".$image_path['image_or_pdf_file']);
				else
				unlink("../uploads/images/material/".$image_path['image_or_pdf_file']);*/

				/*************Unlink previous file******************/
				chmod("$dest",0777);
			}
		}
		else 
		{
			$filename1 = $image_path['image_or_pdf_file'];
			$file_type = $image_path['file_type'];
		}
		
		
				
		$fieldname="id,material_master_id,vendor_id,supplier_description,supplier_description1,strength_size,item_no,image_path,pdf_path,from_when_id,formula_no,material_unit_id,manufacturer_id,same_as_vendor_name,manufacturer_item,same_as_vendor_item,fix_costBasis,fix_costBasis_unit,qc_material_or_not,image_or_pdf_file,file_type,ing_per_txt1,ing_per_txt2";
	
		$value="'".$image_path['id']."','".$_POST['mat_id']."','".$_POST["vendor_mat"]."','".addslashes($_POST['sdescription1'])."','".addslashes($_POST['describe_supplier'])."','".$_POST['strength1']."','".$_POST['itemNo1']."','".$filename1."','".$filename1_pdf."','".$_POST['formwhen1']."','".$_POST['fNo1']."','".$_POST['strength_unit']."','".addslashes($_POST['manufacturer'])."','".$_POST['is_same_vendor']."','".addslashes($_POST['manufacturer_item'])."','".$_POST['is_same_vendor_item']."','".$_POST['matCostBasis']."','".$_POST['fix_unit']."','".$_POST['qc_mat']."','".$filename1."','".$file_type."','".$image_path['ing_per_txt1']."','".$image_path['ing_per_txt2']."'";
	
	        
	        //print_r($image_path);
		
		//echo $fieldname."<br/>";
		//echo $value."<br/>";
		
	       // exit(0);
		$this->deleteRec_updated("$this->VENDOR_MATERIALS","where id='$vendor_id'");
		$this->insert_materials_sypplier("$this->VENDOR_MATERIALS",$fieldname,$value);
		$query = "UPDATE ".$this->VENDORE_PRICING_MASTER." SET unit_amount='".$_POST['matCostBasis']."',cost_basis='".$_POST['fix_unit']."',min_unit='".$_POST['fix_unit']."',max_unit='".$_POST['fix_unit']."' where vendor_material_id='".$vendor_id."'";
		$this->query($query);
		//*****************************   MATERIAL INGRADIENT SECTION ******************************
		
		
		/***********************   INSERT DATA INTO CONSUMPTION TABLE*****************/
		$tbl_consumption="$this->CONSUMPTION_RATE";
		$fieldname="material_id,vendor_material_id,min_inv_qty,consumption_rate,lead_time,lead_time_basis,consumption_unit,mininv_unit";
		
		$arr_conp=$this->select_result_set($tbl_consumption,"","where vendor_material_id='".$_POST['mat_v_id']."' ");
		
		
		$value="'".$_POST['material_edit']."','".$vendor_id."','".$_POST['txtMininv']."','".addslashes($_POST['txtConsumption'])."','".$_POST['txtConsumption_time']."','".$_POST['leadConp']."','".$_POST['consumption_unit']."','".$_POST['mininv_unit']."'";
	
		if($arr_conp)
		{
			$sql="update $tbl_consumption set min_inv_qty='".$_POST['txtMininv']."',consumption_rate='".$_POST['txtConsumption']."',lead_time='".$_POST['txtConsumption_time']."',lead_time_basis='".$_POST['leadConp']."',consumption_unit='".$_POST['consumption_unit']."',mininv_unit='".$_POST['mininv_unit']."' where vendor_material_id='".$_POST['mat_v_id']."'";
			
			$this->query($sql);
		}
		else
		{
			$this->insert_materials_sypplier($tbl_consumption,$fieldname,$value);
		}
		/**************************  END   ***************/
		return 1;			
	}

	function edit_pricing()
	{
					$ven_check=$_REQUEST['mat_v_id'];
					$this->deleteRec_updated("$this->VENDORE_PRICING_MASTER","where vendor_material_id='".$ven_check."'"); 
	
					$j=0;
					while(isset($_POST['minQty_edit'.$j]) && !empty($_POST['minQty_edit'.$j]))
					{
						$min_qty=str_replace(",", "", $_REQUEST['minQty_edit'.$j]);
						$max_qty=str_replace(",", "", $_REQUEST['maxQty_edit'.$j]);
						//$from_date=explode("-",$_POST['cost_from_edit'.$j]);
						$from_date=$this->generate_date($_POST['cost_from_edit'.$j]);
						
						
						//strtotime($from_date[1]."-".$from_date[0]."-".$from_date[2]);
						//$to_date=explode("-",$_POST['cost_to_edit'.$j]);
						//$to_date=strtotime($to_date[1]."-".$to_date[0]."-".$to_date[2]);
						$to_date=$this->generate_date($_POST['cost_to_edit'.$j]);
						//print_r($_POST);
						$fieldname_price="vendor_material_id,min_qty,max_qty,min_unit,max_unit,lead_time,lead_time_basis,unit_amount,cost_basis,cost,price_from,price_to";
						$value_price="'".$ven_check."','".$min_qty."','".$max_qty."','".addslashes($_POST['min_unit_edit'.$j])."','".addslashes($_POST['max_unit_edit'.$j])."','".$_POST['lTime_edit'.$j]."','".$_POST['lTimeBasis_edit'.$j]."','".$_POST['unit_amount_edit'.$j]."','".$_POST['costBasis_edit'.$j]."','".$_POST['cost_edit'.$j]."','".$from_date."','".$to_date."'";
						
						$this->insert_materials_sypplier("$this->VENDORE_PRICING_MASTER",$fieldname_price,$value_price);
						$j++;
				   }
				   $i=1;
				   while(isset($_POST['minQty'.$i]) && !empty($_POST['minQty'.$i]))
					{
						$min_qty=str_replace(",", "", $_REQUEST['minQty'.$i]);
						$max_qty=str_replace(",", "", $_REQUEST['maxQty'.$i]);
						/*$from_date=explode("-",$_POST['from'.$i]);
						$from_date=strtotime($from_date[1]."-".$from_date[0]."-".$from_date[2]);
						$to_date=explode("-",$_POST['to'.$i]);
						$to_date=strtotime($to_date[1]."-".$to_date[0]."-".$to_date[2]);*/
						$from_date=$this->generate_date($_POST['from'.$i]);
						
					
						$to_date=$this->generate_date($_POST['to'.$i]);
						$fieldname_price="vendor_material_id,min_qty,max_qty,min_unit,max_unit,lead_time,lead_time_basis,unit_amount,cost_basis,cost,price_from,price_to";
						$value_price="'".$ven_check."','".$min_qty."','".$max_qty."','".addslashes($_POST['min_unit'.$i])."','".addslashes($_POST['max_unit'.$i])."','".$_POST['lTime'.$i]."','".$_POST['lTimeBasis'.$i]."','".$_POST['unit_amount'.$i]."','".$_POST['costBasis'.$i]."','".$_POST['cost'.$i]."','".$from_date."','".$to_date."'";
						
						$this->insert_materials_sypplier("$this->VENDORE_PRICING_MASTER",$fieldname_price,$value_price);
						$i++;
				   }
				   header("location: new_material_supplier.php?mat_v_id=".$_REQUEST['mat_v_id']."&err=1&mat_id=".$_REQUEST['mat_id']."&ven_id=".$_REQUEST['ven_id']."&page_action=vendor&color=B1&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page=".$_REQUEST['page']);
	}
	
	function delete_image()
	{
		$vendor_id=$_REQUEST['mat_v_id'];
		$image_path=$this->select_single_rs("$this->VENDOR_MATERIALS",$field_name="*",$where="where id='$vendor_id'");
		$image_path=$image_path['image_or_pdf_file'];


		/** DELETING  OLD FILES IS COMMENTED BECAUSE IF IT IS USED IN ANY SORT 
		  OF REPORT IN QC/BATCH/PO THEN THIS WILL CREATE PROBLEM OF DATA LOSS
		  Commented On - 2012 - March - 21
		**/
		//unlink("../uploads/images/material/$image_path"); 


		$sql="update $this->VENDOR_MATERIALS set image_or_pdf_file='' where id=".$vendor_id;
		$this->query($sql);
	}
	//++++++++++++++++++++++++++++++++++++++    END OF VENDOR MATERIAL PRICING MASTER TABLE    ++++++++++++++++++++/
	
	//++++++++++++++++++++++++++   ADD BACK LABEL PDF IN BACK LABEL TABLE+++++++++++++++/
	function add_back_label()
	{
		$mat_id=$_REQUEST['mat_id'];
		$filename = $_FILES['pdf_path']['name'];
		$size     = $_FILES['pdf_path']['size'];
		$tmpname  = $_FILES['pdf_path']['tmp_name'];

		if(!empty($filename))
		{
			$ext = strtolower(end(explode('.', $filename)));
			if($ext=="pdf" || $ext=="gif" || $ext=="jpeg" || $ext=="jpg")
			{
				$filename1="material".time().".".$ext;
				$dest="../uploads/files/back_label/$filename1";
	
				if(!move_uploaded_file($tmpname,$dest))
				{
					$this->generate_error(17);
					header("location: detail_material.php?err=17&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);	
				}
				else
				{
					chmod("$dest",0777);  
					$fieldname="material_id,pdf_path,date,modified_by,descr,revision_no";
					$value="'".$mat_id."','".$filename1."','".time()."','admin','".$_POST['descr']."','".$_POST['revision_no']."'";
					$this->insert_materials_sypplier("$this->BACK_LABEL",$fieldname,$value);
					header("location: detail_material.php?err=19&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);      
				}
			}
			else
			{
				header("location: detail_material.php?err=18&page_action=material&color=A4&mat_id=".$_REQUEST['mat_id']);
			}
		}
		else 
		{
			$filename1 = '';
		}
	}

	function active_pdf_label()
	{
		$sql="update $this->BACK_LABEL set status='0' where material_id='".$_REQUEST['mat_id']."'";
		$this->query($sql);

		$label_id=$_POST['label_id'];
		$sql="update $this->BACK_LABEL set status='1' where id='".$label_id."'";
		$this->query($sql);
	}
//+++++++++++++++++++++++  END OF BACK LABEL PDF+++++++++++++++++++++/
	function get_property($table)
	 {
		return($this->select_result_set($table));
	 }
	 
	 function get_all_record()
	 {
		$all_records=$this->select_result_set("$this->VENDOR_MATERIALS as vm left join  $this->MATERIAL_MASTER as mm on mm.id=vm.material_master_id left join $this->VENDOR_MASTER as vmm on vmm.id=vm.vendor_id"," order by mm.material_name asc ","where vendor_id='".$_REQUEST['vendor_id']."'","distinct(vm.id) as vmid,mm.id as mmid,mm.descr,vm.strength_size,mm.material_name,vmm.id as vmmid,vmm.vendor_name,vm.material_unit_id,vm.qc_material_or_not","");
		
		return($all_records);
	 }
	 
	 function getPricing()
	 {
		$vendor_pricing=$this->select_result_set("$this->VENDORE_PRICING_MASTER");
		$pricing=array();
		if(!empty($vendor_pricing))
		{
		foreach($vendor_pricing as $value)
		{	
			$pricing[$value[vendor_material_id]][]=$value;
		}
		}
		if(!empty($pricing)) return $pricing;
	 }
				

//++++++++++++++++++++++++++++  NEW MATERIAL SUPPLIER ENTRY++++++++++++++++++++++++++++++/
	function material_suplier_new()
	{
	 //print_r($_POST);
			if($_POST['mode']=="add")
			{
				$i=1;
				$j=1;
				$k=1;
			 
				while(!empty($_REQUEST['material'.$i]))
				{
					$filename = $_FILES['boxlabel'.$i]['name'];
					$size     = $_FILES['boxlabel'.$i]['size'];
					$tmpname  = $_FILES['boxlabel'.$i]['tmp_name'];
					if(!empty($filename))
					{
						list($width,$height)= getimagesize($tmpname);
						$ext = strtolower(end(explode('.', $filename)));
						
						if ($ext!= 'jpg' && $ext!= 'jpeg' && $ext!= 'gif' && $ext!= 'png') {
						return "err0";
						die();
						} 
						else
						{
						}
						$filename1="material".time().$i.".".$ext;
						
						$dest="../uploads/images/material/$filename1";
						
						if(!move_uploaded_file($tmpname,$dest))
						{
						return "err2";
						die();
						}else
						{
							chmod("$dest",0777);          
						}
						
					}
					else 
					{
					$filename1 = '0';
					}
					
						$fieldname="vendor_id,material_master_id,material_unit_id,supplier_description,supplier_description1,strength_size,item_no,shape_id,color_id,coating_id,flavor_id,image_path,odor_id,from_when_id,formula_no,manufacturer_id,same_as_vendor_name,manufacturer_item,same_as_vendor_item,fix_costBasis,fix_costBasis_unit,qc_material_or_not";
$value="'".$_REQUEST['vendor_id']."','".$_POST['material1']."','".$_POST['strength_unit']."','".addslashes($_POST['sdescription1'])."','".addslashes($_POST['describe_supplier'])."','".addslashes($_POST['strength1'])."','".$_POST['itemNo1']."','".$_POST['shape1']."','".$_POST['color1']."','".$_POST['coating1']."','".$_POST['flavor1']."','".$filename1."','".$_POST['odor1']."','".$_POST['formwhen1']."','".$_POST['fNo1']."','".addslashes($_POST['manufacturer'])."','".$_POST['is_same_vendor']."','".addslashes($_POST['manufacturer_item'])."','".$_POST['is_same_vendor_item']."','".$_POST['matCostBasis']."','".$_POST['fix_unit']."','".$_POST['qc_mat']."'";
						
					$last_entry=$this->insert_materials_sypplier("$this->VENDOR_MATERIALS",$fieldname,$value);

if($_POST['material_copy_vendore']!="none")
{
	$vendor_data=explode(",",$_POST['material_copy_vendore']); // Returning the Material Id  at[0] and Vendor Id at [1]
	
	/* Inserting the Test Results Data into the table by Abhishek*/
	
	$table_name="$this->TEST_MATERIAL";
	$field_name="test_id,test_category_id,material_id,spec,reference,order_no,modified_by,modified_on,vendor_id";
	$where="where material_id='".$_POST['material1']."' and vendor_id='".$vendor_data[1]."'";
	$old_tests = $this->select_result_set($table_name,"",$where,$field_name);
	
	foreach($old_tests as $test){
	    $fieldname="test_id,test_category_id,material_id,spec,reference,order_no,modified_by,modified_on, vendor_id";
	    $value = "'".$test['test_id']."','".$test['test_category_id']."','".$test['material_id']."','".$test['spec']."','".$test['reference']."','".$test['order_no']."','".$test['modified_by']."','".$test['modified_on']."','".$_REQUEST['vendor_id']."'";
	    $this->insert_materials_sypplier("$this->TEST_MATERIAL",$fieldname,$value);
	}
	
	/* End Of Test Result */

	/* Inserting the Material Ingridient Data into the table by Abhishek*/


	$table_name="material_ingredient"; 
	$field_name="id,material_id,ingredient_id,spec,reference,state,strength,modified_by,modified_on";
	$where="where material_id=".$vendor_data[0];
	$order_by="";
	$old_materials= $this->select_result_set($table_name,"",$where,$field_name);
	
	foreach($old_materials as $material){
	    $field_name="material_id,ingredient_id,spec,reference,state,strength,modified_by,modified_on";
	    $value = "'".$last_entry."','".$material['ingredient_id']."','".$material['spec']."','".$material['reference']."','".$material['state']."','".$material['strength']."','".time()."','0'";
	    $this->insertRec($table_name,$field_name,$value);
	}
	
	/* End Of Material Ingridient */
}



					
					/***********************   INSERT DATA INTO CONSUMPTION TABLE*****************/
					$tbl_consumption="$this->CONSUMPTION_RATE";
					$fieldname="material_id,vendor_material_id,min_inv_qty,consumption_rate,lead_time,lead_time_basis,consumption_unit,mininv_unit";
					
					$value="'".$_POST['material1']."','".$last_entry."','".$_POST['txtMininv']."','".addslashes($_POST['txtConsumption'])."','".$_POST['txtConsumption_time']."','".$_POST['leadConp']."','".$_POST['consumption_unit']."','".$_POST['mininv_unit']."'";
					$this->insert_materials_sypplier($tbl_consumption,$fieldname,$value);
					/**************************  END   ***************/	
					
						
	//*************************************************     Box Label PDF Upload
					/* while(!empty($_FILES['pdf'.$k]['name']))
					  {
							$filename = $_FILES['pdf'.$k]['name'];
							$size     = $_FILES['pdf'.$k]['size'];
							$tmpname  = $_FILES['pdf'.$k]['tmp_name'];
							//echo $_POST['txtImg'];
							if(!empty($filename))
							{
								//list($width,$height)= getimagesize($tmpname);
								$ext = strtolower(end(explode('.', $filename)));
								
								if ($ext!= 'pdf') {
								$GLOBALS['err_msg']="File extension does not supported.";
								main();
								exit();
								} 
								else
								{
								}
								$filename1="material".time().$k.".".$ext;
								
								$dest="../uploads/files/back_label/$filename1";
								
								if(!move_uploaded_file($tmpname,$dest))
								{
								$GLOBALS['err_msg']="Cannot copy image to the destination.";
								main();
								 die();
								}else
								{
									chmod("$dest",0777);          
								}
								
							}
							else 
							{
							$filename1 = '0';
							}
							 $fieldname="vendor_material_id,pdf_path,date";
							 $value="'".$last_entry."','".$filename1."','".time()."'";
							 $this->insert_materials_sypplier("$this->BACK_LABEL",$fieldname,$value);
						$k++;
					  }*/
					  //*************************************************   End  Box Label PDF Upload
						
					$i++;
				}
			}
			
			//********************************  activate and deactivate operation ********************
			if($_POST['radActive']=='0')
			{
							/*$sql_all_update="update $this->VENDOR_MATERIALS set active_deactive_state='0' where material_master_id='".$_POST['material1']."'";
							$sql_all_update=$this->query($sql_all_update);
							$sql_all_update="update $this->VENDOR_MATERIALS set active_deactive_state='1',active_deactive_date='".time()."' where id='".$last_entry."'";
							$sql_all_update=$this->query($sql_all_update);
			}elseif(isset($_POST['radActive']) && $_POST['radActive'] > '0'){
							$sql_all_update="update $this->VENDOR_MATERIALS set active_deactive_state='0' where material_master_id='".$_POST['material1']."'";
							$sql_all_update=$this->query($sql_all_update);
							$sql_all_update="update $this->VENDOR_MATERIALS set active_deactive_state='1',active_deactive_date='".time()."' where id='".$_POST['radActive']."'";
							$sql_all_update=$this->query($sql_all_update);*/
			}
			
			/* $edit_fieldname="material_id,spec,reference,test_id,test_category_id";
			 $fieldname="material_id,ingredient_id,state,strength,modified_on,modified_by,spec,reference";
			   for($i=1;!empty($_POST['ingradient_id'.$i]);$i++)
			   {
				echo $value="'".$last_entry."','".$_POST['ingradient_id'.$i]."','".$_POST['ingredient_state'.$i]."','".$_POST['ingredient_strength'.$i]."','".time()."','1','".$_POST['assay_specs'.$i]."','".$_POST['assay_reference'.$i]."'";
				$this->insertRec("$this->MATERIAL_INGREDIENT",$fieldname,$value);
				if(!empty($_POST['assay_specs'.$i])){
					 $value="'".$last_entry."','".$_POST['assay_specs'.$i]."','".$_POST['assay_reference'.$i]."','50','1'";
					$this->insertRec("$this->TEST_MATERIAL",$edit_fieldname,$value);
				}
			   }
				$table="$this->TEST_MATERIAL";
				$edit_fieldname="material_id,test_id,test_category_id,spec,reference,modified_by,modified_on";
				for($i=1;$_POST['test_name'.$i]>0;$i++)
				{
					 if(!empty($_POST['test_name'.$i]) && !empty($_POST['testCategory'.$i]))
					 {
						 $edit_value="'".$last_entry."','".$_POST['test_name'.$i]."','".$_POST['testCategory'.$i]."','".addslashes($_POST['spec'.$i])."','".addslashes($_POST['reference'.$i])."','0','time()'";
						 $this->insertRec($table,$edit_fieldname,$edit_value);
					 }
				}*/
			//***********************************   end  ***********************
			return($last_entry);
	}
//++++++++++++++++++++++++++++  END OF NEW MATERIAL SUPPLIER ENTRY++++++++++++++++++++++++++++/

//***********************************    MATERIAL CATEGORY SECTION  ***************
	function edit_category($option=null)
	{
	  $cat_id=$_POST['cat_id'];
	  $cat_name=$_POST['txtCategory'];
	  
	  $exp=explode(",",$_POST['parent_id']);
	  $table="$this->MATERIAL_CATEGORY_MASTER";
	  $fields="category_name,descr,parent_id,category_type,modified_on,modified_by";
	  $values="'".$cat_name."','".addslashes($_POST['txtDESC'])."','".$exp[0]."','".$exp[1]."','".time()."','1'";
	  $cond_val=$cat_id;
	  $field_name="id";
	   $fields=explode(",",$fields);
	   $values=explode(",",$values);
	 
	  $this->updateRec($table,$fields,$values,$cond_val,$field_name);
	if($option=="item")
	   header("location: item_category_edit.php?err=1&cat_id=".$cat_id);
	else
	   header("location: material_category_edit.php?err=1&cat_id=".$cat_id);
	  //main();
	}
function edit_sub_category()
	{
	  $cat_id=$_POST['cat_id'];
	  $cat_name=$_POST['txtCategory'];
	  $table="$this->MATERIAL_CATEGORY_MASTER";
	  $fields="category_name,descr,parent_id,category_type,modified_on,modified_by";
	  $values="'".$cat_name."','".addslashes($_POST['txtDESC'])."','".$_POST['parent_category']."','".$_POST['radCatType']."','".time()."','1'";
	  $cond_val=$cat_id;
	  $field_name="id";
	   $fields=explode(",",$fields);
	   $values=explode(",",$values);
	 
	  $this->updateRec($table,$fields,$values,$cond_val,$field_name);
	  main();
	}

	function add_category()
	{
	  $exp=explode(",",$_POST['parent_id']);
		
	  $table="$this->MATERIAL_CATEGORY_MASTER";
	  $fields="category_name,descr,parent_id,category_for,category_type,modified_on,modified_by";
	 $values="'".addslashes($_POST['txtName'])."','".addslashes($_POST['txtDescr'])."','".$exp[0]."','m','".$exp[1]."','".time()."','1'";
	  $last_id=$this->insertRec($table,$fields,$values);
	  header("location: material_category_edit.php?cat_id=".$last_id);
	}
	
function add_sub_category()
	{
	   $table="$this->MATERIAL_CATEGORY_MASTER";
	  $fields="category_name,parent_id,descr,category_for,category_type,modified_on,modified_by";
	  $values="'".addslashes($_POST['txtSubName'])."','".$_POST['parent_category']."','".addslashes($_POST['txtDescr'])."','m','".$_POST['subCatType']."','".time()."','1'";
	  $this->insertRec($table,$fields,$values);
	  header("location: material_category.php?page_action=admin&color=T1&sub_color=T11&cat_id=1");
	}
	
	function add_category_item()
	{
	  $exp=explode(",",$_POST['parent_id']);
			
	  $table="$this->MATERIAL_CATEGORY_MASTER";
	  $fields="category_name,descr,parent_id,category_for,category_type,modified_on,modified_by";
	 $values="'".addslashes($_POST['txtName'])."','".addslashes($_POST['txtDescr'])."','".$exp[0]."','i','".$exp[1]."','".time()."','1'";
	  $last_id=$this->insertRec($table,$fields,$values);
	  //header("location: material_category_edit.php?cat_id=".$last_id);
	  header("location: item_category.php");
		
	}
	
	function add_sub_category_item()
	{
	  $table="$this->MATERIAL_CATEGORY_MASTER";
	  $fields="category_name,parent_id,descr,category_for,modified_on,modified_by";
	  $values="'".addslashes($_POST['txtName'])."','".$_POST['parent_category']."','".addslashes($_POST['txtDescr'])."','i','".time()."','1'";
	  $this->insertRec($table,$fields,$values);
	  header("location: sub_item_category.php?page_action=admin&color=T1&sub_color=T11");
		
	}
//********************************   END MATERIAL CATEGORY EDIT SECTION******************

//********************************  MATERIAL TEST SPECIFICATION  ***********************
	function get_material_test_array($mat_id)
	{
		$table_name="$this->MATERIAL_MASTER mm,$this->TEST_TYPE_MASTER ttm,$this->TEST_MASTER tm,$this->TEST_MATERIAL tmat";
		$field_name="tm.id as tmid,tm.test_name,ttm.id as ttmid,ttm.name,tmat.spec,tmat.reference";
		$where="where tm.test_type_id=ttm.id and tmat.material_id=mm.id and tmat.test_id=tm.id and mm.id=".$mat_id;
		$order_by="order by tmat.material_id";
		return($this->select_result_set($table_name,"",$where,$field_name));
	}

//*********************************   END OF TEST SPECIFICATION
//***************************************   Location Room Portion  
	function insert_room_data($table,$fieldname)
	{
	    $value="'".$_POST['txtNo']."'";
		$last_id=$this->insertRec($table,$fieldname,$value);
		header("location: detail_room_rack.php?id=$last_id&table_name=$table&category=".$_POST['selCategory']."&fieldname=".$fieldname."&page_action=material&color=A7&sub_color=A71");
	}
	
	function mod_Rec($table,$fieldname)
	{	
	    $value[]="'".$_POST['txtNo']."'";
		$field[]=$fieldname;
		$this->modRec($table,$field,$value," where id=".$_REQUEST['id']);
	
		header("location: detail_room_rack.php?id=".$_REQUEST['id']."&table_name=$table&category=".$_POST['selCategory']."&fieldname=".$fieldname."&page_action=material&color=A7&sub_color=A71");
	}
	
	function insert_room_link($table)
	{
		
		$count=$this->select_num_rows($table,""," where room_id='".$_POST['location_room']."' and rack_id='".$_POST['racks']."' and shelf_id='".$_POST['shelf']."' and slot_id='".$_POST['slot']."'","*");
	   $sql="update $this->LOCATION_ROOM set room_category_id='2' where id='".$_POST['location_room']."'";
			$this->query($sql);
		if($count > 0){
			header("location: add_location_room_link.php?err=Same record already exist.");
		}else{
			
			$fieldname="room_id,rack_id,shelf_id,slot_id";
			$value="'".$_POST['location_room']."','".$_POST['racks']."','".$_POST['shelf']."','".$_POST['slot']."'";
			$last_id=$this->insertRec($table,$fieldname,$value);
			$sql="update $this->LOCATION_ROOM set room_category_id='2' where id='".$_POST['location_room']."'";
			$this->query($sql);
			header("location: add_location_room_link.php?id=$last_id&page_action=material&color=A7&sub_color=A71");
		}
	}
	function edit_room_link()
	{
		    $fieldname=explode(",","room_id,rack_id,shelf_id,slot_id");

	        $value=explode("`","'".$_POST['location_room']."'`'".$_POST['racks']."'`'".$_POST['shelf']."'`'".$_POST['slot']."'");
			$where="where id='".$_REQUEST['id']."'";
			$mod_val=$this->modRec("$this->ROOM_RACK_SHELF_SLOT",$fieldname,$value , $where);
			header("location: add_location_room_link.php?id=".$_REQUEST['id']."&page_action=material&color=A7&sub_color=A71");
	}


//************  End of location room portion
	function savematerial_reference($mode)
	{
			
			if($mode=="add")
			{
				$field_name="name";
				$value="'".$_POST['txtName']."'";
				if(!empty($_POST['txtName'])){
					$last_id=$this->insertRec("$this->REFERANCE_MASTER",$field_name,$value);
					return $last_id;
				}
			}elseif($mode=="update"){
				$field_name="name";
				$value="'".$_POST['txtName']."'";
				if(!empty($_POST['txtName'])){
					$sql="update $this->REFERANCE_MASTER set name='".$_POST['txtName']."' where id='".$_REQUEST['mat_id']."'";
					$this->query($sql);
				}
			}elseif($mode=="delete"){
				$this->deleteRec("$this->REFERANCE_MASTER","id",$_REQUEST['mat_id']);
					
			}
	}
	
	function save_material_per_ingradient($v_mat_id)
	{
		$table =$this->VENDOR_MATERIALS;
		$fieldname=explode(",","ing_per_txt1,ing_per_txt2");
	    $value=explode("`","'".$_POST['txtActive1']."'`'".$_POST['txtActive2']."'");
		$where="where id='".$v_mat_id."'";
		$this->modRec($table,$fieldname,$value,$where);
	}
	
	function get_new_cat_array($org_cat_arr)
	{
		global $data_arr;
		$data_arr=$org_cat_arr;
		foreach($org_cat_arr as $key=>$value)
		{
			if($value['parent_id'] > 0){
				$newstr =$this->createCatStr($value['id']);
				$org_cat_arr[$key]['new_cat_name'] = $newstr;
				
			}
			else{
				$org_cat_arr[$key]['new_cat_name'] = $value['category_name'];
			}
		}
		return $org_cat_arr;
		
	}
	
	function createCatStr($parent_id)
	{
		global $data_arr;
		if($data_arr[$parent_id]['parent_id'] >0){
			 return $this->createCatStr($data_arr[$parent_id]['parent_id']).'->'.$data_arr[$parent_id]['category_name'];
			}
			else{
				return $data_arr[$parent_id]['category_name'];
			}
	
	}
}
?>
