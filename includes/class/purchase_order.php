<?php
class purchase_order extends common_class_function{

	var  $po_no="";
	var  $po_date=0;
	var  $po_id=0;
	var  $po_array=array();
	var  $po_materials=array();
	var  $status=array("Open"=>1,"Sent"=>2,"Partially Received"=>3,"Received"=>4,"Cancelled"=>5,"Closed"=>6);
	var  $delivery_receiver_upload_file_type=array("jpg","jpeg","gif","png");
	var  $vendor_id="";

	function purchase_order($id=0)
	{
		if($id==0)
		{
			$this->po_date=time();
			$this->po_no=$this->gernextpo();
		}
		else
		{
			$this->po_id=$id;
			$this->po_array=$this->get_current_po_details();
			$this->po_no=$this->po_array['po_number'];
			$this->po_date=$this->po_array['order_date'];
			$this->po_materials=$this->get_current_po_materials();
		}
		$this->vendor_id=$_REQUEST["vendor_id"];
	}

	function get_current_po_details()
	{
		return($this->select_single_rs(
			"purchase_order as po LEFT JOIN vendor_master as vm on po.vendor_id=vm.id LEFT JOIN po_status as pos on pos.id=po.po_status_id LEFT JOIN ware_house_address as shipto ON shipto.id=po.ship_to_id LEFT JOIN ware_house_address as billto ON billto.id=po.bill_to_id LEFT JOIN fob_master as fob on po.fob_id=fob.id LEFT JOIN shipment_method as shp on po.shipvia_id=shp.id",
			"po.*,pos.name as status,vm.vendor_name,vm.email as vendor_email,vm.alternate_contact_email,vm.rep_contact_email,vm.po_email_option1,vm.po_email_option2,shp.method as ship_method,fob.name as fob_name,shipto.contact_name as shipto_name ,shipto.city as shipcity,shipto.state as shipstate,shipto.zip as shipzip,shipto.address as shipto_address,billto.contact_name as billto_name ,billto.address as billto_address,billto.city as billcity,billto.state as billstate,billto.zip as billzip,vm.address vmaddr,vm.city vmcity,vm.state vmstate,vm.zip vmzip,po.otherShip,po.otherShip_option,po.shipAcc,po.expected_shiping_date,po.vendor_designation,po.confirm_by,po.invoice_shipping_cost,po.UPS_Freight",
			"where po.id='$this->po_id'"
		));

	}
	
	// function get_current_po_details()
	// {
	// 	return($this->select_single_rs("$this->WARE_HOUSE_ADDRESS as shipto,$this->WARE_HOUSE_ADDRESS as billto,$this->FOB_MASTER as fob,$this->SHIPMENT_METHOD as shp,$this->PURCHASE_ORDER as po left join $this->VENDOR_MASTER as vm on po.vendor_id=vm.id left join $this->PO_STATUS as pos on pos.id=po.po_status_id","po.*,pos.name as status,vm.vendor_name,vm.email as vendor_email,vm.alternate_contact_email,vm.rep_contact_email,vm.po_email_option1,vm.po_email_option2,shp.method as ship_method,fob.name as fob_name,shipto.contact_name as shipto_name ,shipto.city as shipcity,shipto.state as shipstate,shipto.zip as shipzip,shipto.address as shipto_address,billto.contact_name as billto_name ,billto.address as billto_address,billto.city as billcity,billto.state as billstate,billto.zip as billzip,vm.address vmaddr,vm.city vmcity,vm.state vmstate,vm.zip vmzip,po.otherShip,po.otherShip_option,po.shipAcc,po.expected_shiping_date,po.vendor_designation,po.confirm_by,po.invoice_shipping_cost,po.UPS_Freight"," where shipto.id=po.ship_to_id and billto.id=po.bill_to_id and po.fob_id=fob.id and po.shipvia_id=shp.id and po.id='$this->po_id'"));

	// }

	function get_current_po_materials()
	{
		$materials_with_code=array();
		$materials_without_code=$this->select_result_set("$this->PURCHASE_ORDER AS po,$this->COSTBASIS_MASTER as ut,$this->MATERIAL_MASTER mm, $this->PO_MATERIALS_TEMP pm
LEFT JOIN $this->PO_MATERIAL_RECEIVE AS pmr ON pm.material_id = pmr.material_id AND pm.po_id = pmr.po_id","order by pm.po_id,pm.id"," where po.id='$this->po_id' AND pm.material_id = mm.id and pm.cost_basis_id=ut.id
AND po.id = pm.po_id","po.id,po.po_number,pm.cost_basis_id,ut.name as unit_name,pm.price,pm.unit_types_id, pm.qty_ordered, pm.price,pm.id as pmid, pm.extension,pm.extension_new,pm.vendor_price, mm.material_name,pm.unit_amount, ifnull(pmr.material_code,'') as material_code,ifnull(pmr.material_code,'') as r_material_code, pm.material_id,pm.item_no,pm.mat_desc");

		//print_r($materials_without_code);
		if($materials_without_code){
			foreach($materials_without_code as $key=>$value)
			{
				$materials_with_code[$key]=$materials_without_code[$key];
				if($value['material_code']=="")
				{
					$materials_with_code[$key]['material_code']=($key==0?$this->gernext_materialcode():$this->gernext_materialcode($materials_with_code[$key-1]['material_code']));
				}
			}
		}

		return($materials_with_code);
	}

	function gernext_materialcode($code="")
	{
		if($code=="")
		{
			return($this->po_no."A");
		}
		else
		{
			return($this->po_no.chr(ord($code[5])+1));
		}
	}

	function gernextpo()
	{
		$maxpo = $this->select_max_rs("$this->PURCHASE_ORDER", "po_number");
		/*******  AS PER CLIENT REQUIREMENT PO NUMBER WILL START FROM 10001 ON 01-05-2010***/
		$date=date("y");
		if($maxpo!='0')
		{
			$po_suffix=(string)((int)(substr((string)$maxpo,2,4))+1);
			$po_suffix_new=(string)((int)(substr((string)$maxpo,0,2)));
			if($po_suffix_new < $date)
			{
				$po_suffix="0001";
			}
			else
			{
				//$po_suffix=(strlen($po_suffix)==1?"00".$po_suffix:(strlen($po_suffix)==2?"0".$po_suffix:$po_suffix));
				//New code to change it to 4 digit
				if(strlen($po_suffix) == 1){
				    $po_suffix = '000'.$po_suffix;
				}elseif(strlen($po_suffix) == 2){
				    $po_suffix = '00'.$po_suffix;
				}elseif(strlen($po_suffix) == 3){
				    $po_suffix = '0'.$po_suffix;
				}
			}

		}
		else{
			   $po_suffix="0001";
		}
		return($this->po_no=$date.$po_suffix);
	}

	function savepo_materials($mode="add")
	{
		//print("<pre>");
		//print_r($_POST);
		//echo($this->po_id);die();

		if($mode="edit")
		{
			$this->deleteRec("$this->PO_MATERIALS_TEMP","po_id",$this->po_id);
			$this->deleteRec("$this->PO_MATERIALS","po_id",$this->po_id);
		}
		if($mode="saveandsend")
		{
			$this->deleteRec("$this->PO_MATERIALS_TEMP","po_id",$this->po_id);
			$this->deleteRec("$this->PO_MATERIALS","po_id",$this->po_id);
		}

		for($i=1;$i<$_POST['maxrow'];$i++)
		{
			if($_POST['material'.$i]!=0)
			{
			$fieldname="po_id,material_id,mat_desc,product_id,qty_ordered,unit_amount,cost_basis_id,price,extension,modified_by,modified_on,item_no";
			if($_POST['mode']=="edit" || $_POST['mode']=="saveandsend")
			{
		   			if($_POST['unit'.$i]){
						 $value="'".$this->po_id."','".$_POST['material'.$i]."','".addslashes($_POST['mat_des'.$i])."','".$_POST['itemno'.$i]."','".$_POST['qty'.$i]."','".$_POST['unit_amount'.$i]."','".$_POST['unit'.$i]."','".$_POST['price'.$i]."','".$_POST['extension'.$i]."','".$_SESSION["logged_in_user_name"]."','".time()."','".$_POST['itemno'.$i]."'";
					}
					else{
						$value="'".$this->po_id."','".$_POST['material'.$i]."','".addslashes($_POST['mat_des'.$i])."','".$_POST['itemno'.$i]."','".$_POST['qty'.$i]."','".$_POST['unit_amount'.$i]."','".$_POST['unit_edit'.$i]."','".$_POST['price'.$i]."','".$_POST['extension'.$i]."','".$_SESSION["logged_in_user_name"]."','".time()."','".$_POST['itemno'.$i]."'";
					}

			}else{
			  $value="'".$this->po_id."','".$_POST['material'.$i]."','".$_POST['mat_des'.$i]."','".$_POST['itemno'.$i]."','".$_POST['qty'.$i]."','".$_POST['unit_amount'.$i]."','".$_POST['unit_edit'.$i]."','".$_POST['price'.$i]."','".$_POST['extension'.$i]."','".$_SESSION["logged_in_user_name"]."','".time()."','".$_POST['itemno'.$i]."'";
			}
		        $po_materials_id=$this->insertRec("$this->PO_MATERIALS_TEMP",$fieldname,$value);

			}
		}

		//die();
	}
	function savepo_status()
	{
		$fieldname="po_status_id,po_id,modified_on,modified_by";
	    $value="'".$this->status[Open]."','".$this->po_id."','".time()."','".$_POST['modified_by']."'";
		$po_status_mapping_id=$this->insertRec("$this->PO_STATUS_MAPPING",$fieldname,$value);
	}

	function savepo($mode="add")
	{
		if($mode=="add")
		{

			$fieldname="po_number,order_date,vendor_id,UPS_Freight,shipASAP,ship_by_date,shipvia_id,otherShip,otherShip_option,shipAcc,fob_id,ship_to_id,bill_to_id,modified_on,modified_by";
	        $value="'".$_POST['po_number']."','".$this->po_date."','".$_POST['vendor_idval']."','".$_POST['otherUPS']."','".$_POST['shipASAP']."','".$this->generate_date($_POST['ship_by_date'])."','".$_POST['shipvia_id']."','".$_POST['otherShip']."','".$_POST['option_ship']."','".$_POST['shipacc']."','".$_POST['fob_id']."','".$_POST['ship_to_id']."','".$_POST['bill_to_id']."','".time()."','".$_SESSION["logged_in_user_name"]."'";
			$this->po_id=$this->insertRec("$this->PURCHASE_ORDER",$fieldname,$value);
			$str=$_SESSION["logged_in_user_name"]." has created this PO on ".date('m-d-Y',time())."<br>Please acknowledge this PO by clicking on the RED BOX above.<br>Please send MSDS, Certificate of Analysis and Certificate of Compliance if applicable.<br>Please contact me if there are any problems or changes to the shipping date.<br>All product with an expiration date must have <u>9+ months</u> shelf life remaining to be accepted.<br> ".$_POST["generalNote"];
			$fieldname="notes,section_page,note_for_id,posted_on,posted_by";
		    $value="'".$str."','po_edit.php','".$this->po_id."','".time()."',''";

			$this->insertRec("$this->GENERAL_NOTES",$fieldname,$value);
			$this->savepo_materials();
			return($this->po_id);

			//$this->savepo_status();

		}
		elseif($mode=="edit")
		{
			$fieldname=explode(",","po_number,order_date,vendor_id,UPS_Freight,shipASAP,ship_by_date,shipvia_id,otherShip,otherShip_option,shipAcc,fob_id,ship_to_id,bill_to_id,modified_on,modified_by");

		/* Fix by abhishek - for also accepting commas in the value of forms */
		//$value=explode(",","'".$this->po_no."','".$this->po_date."','".$_POST['vendor_idval']."','".$_POST['otherUPS']."','".$_POST['shipASAP']."','".$this->generate_date($_POST['ship_by_date'])."','".$_POST['shipvia_id']."','".$_POST['otherShip']."','".$_POST['option_ship']."','".$_POST['shipacc']."','".$_POST['fob_id']."','".$_POST['ship_to_id']."','".$_POST['bill_to_id']."','".time()."','".$_SESSION["logged_in_user_name"]."'");
		$value=explode("::","'".$this->po_no."'::'".$this->po_date."'::'".$_POST['vendor_idval']."'::'".$_POST['otherUPS']."'::'".$_POST['shipASAP']."'::'".$this->generate_date($_POST['ship_by_date'])."'::'".$_POST['shipvia_id']."'::'".$_POST['otherShip']."'::'".$_POST['option_ship']."'::'".$_POST['shipacc']."'::'".$_POST['fob_id']."'::'".$_POST['ship_to_id']."'::'".$_POST['bill_to_id']."'::'".time()."'::'".$_SESSION["logged_in_user_name"]."'");

			$where="where id='$this->po_id'";
			$mod_val=$this->modRec("$this->PURCHASE_ORDER",$fieldname,$value , $where);
			$this->savepo_materials($mode);
			return($this->po_id);
		}
		elseif($mode=="saveandsend")
		{

			if($_POST['ship_by_date'] ==""){
				$ship_by_date = $_POST['ship_by_date'];
			}
			else{
				$ship_by_date = $this->generate_date($_POST['ship_by_date']);
			}
			$fieldname=explode(",","po_number,order_date,vendor_id,UPS_Freight,shipASAP,ship_by_date,shipvia_id,otherShip,otherShip_option,shipAcc,fob_id,ship_to_id,bill_to_id,modified_on,modified_by");

		 /* Fix by abhishek - for also accepting commas in the value of forms */
	        //$value=explode(",","'".$this->po_no."','".$this->po_date."','".$_POST['vendor_idval']."','".$_POST['otherUPS']."','".$_POST['shipASAP']."','".$ship_by_date."','".$_POST['shipvia_id']."','".$_POST['otherShip']."','".$_POST['option_ship']."','".$_POST['shipacc']."','".$_POST['fob_id']."','".$_POST['ship_to_id']."','".$_POST['bill_to_id']."','".time()."','".$_SESSION["logged_in_user_name"]."'");

		$value=explode("::","'".$this->po_no."'::'".$this->po_date."'::'".$_POST['vendor_idval']."'::'".$_POST['otherUPS']."'::'".$_POST['shipASAP']."'::'".$ship_by_date."'::'".$_POST['shipvia_id']."'::'".$_POST['otherShip']."'::'".$_POST['option_ship']."'::'".$_POST['shipacc']."'::'".$_POST['fob_id']."'::'".$_POST['ship_to_id']."'::'".$_POST['bill_to_id']."'::'".time()."'::'".$_SESSION["logged_in_user_name"]."'");

			$where="where id='$this->po_id'";
			$mod_val=$this->modRec("$this->PURCHASE_ORDER",$fieldname,$value , $where);

			$this->savepo_materials($mode);
			return($this->po_id);
		}
	}

	/**********************************search parchaseorder function*****************/
	function search_po($status=0)
	{
		//print_r($_SESSION);

			$where="where 1=1 ";

			if($_SERVER['REQUEST_METHOD']=="POST")
			{
				$chkValue=$_POST['checkbox'];
				$dateForm='txtDate'.$chkValue;
				$dateTo='txtToDate'.$chkValue;
				$date_from=$this->generate_date($_POST[$dateForm]);
				$date_to=$this->generate_date($_POST[$dateTo]);

				if(isset($_POST['txtPo']) && $_POST['txtPo']!="")
				{
				$txtPo=$this->escapeSingleQuatation($_POST['txtPo']);
				$where .=" AND po.po_number =  '".$txtPo."'  " ;
				}
				if(isset($_POST['vendor']) && $_POST['vendor']!="")
				{
					$vendor=$this->escapeSingleQuatation($_POST['vendor']);
					$where .=" AND vms.vendor_name LIKE  '%".$vendor."%'  " ;
				}
				if(isset($_POST['material']) && $_POST['material']!="")
				{
					$material=$this->escapeSingleQuatation($_POST['material']);
					$where .=" AND mm.material_name LIKE  '".$material."%'  " ;
				}
				if(isset($_POST['designation']) && $_POST['designation']!="")
				{
					$designation=$this->escapeSingleQuatation($_POST['designation']);
					$where .=" AND vms1.supplier_description1 LIKE  '%".$designation."%'  " ;
				}
				if(isset($_POST['search_material_id']) && $_POST['search_material_id']!="")
				{
					$search_material_id=$this->escapeSingleQuatation($_POST['search_material_id']);
					$where .=" AND mm.id ='".$search_material_id."'" ;
				}
				/*if($chkValue==$this->status[Received])
				{
				$where .=" AND pms.received_on >= '".$date_from."'  AND pms.received_on <=   '".$date_to."'";
				}else{*/
				if(!empty($chkValue))
				{
				$where .=" AND po.po_status_id='".$chkValue."'";
				}
				//}

			}
			if($status > 0)
			{
				$where .=" AND po.po_status_id='".$status."'";
			}
			$where .=" and vms.id=po.vendor_id and mm.id=pm.material_id";
			$where .=" GROUP  BY po.id,pms.received_on,pms.status, po.po_number , po.order_date,  po.vendor_id";

		/*return($this->select_result_set("$this->PURCHASE_ORDER AS po
LEFT JOIN $this->PO_MATERIAL_RECEIVE AS pms ON pms.po_id = po.id left join $this->PO_MATERIALS pmst on po.id=pmst.po_id  left join $this->PO_MATERIALS_TEMP pm on po.id=pm.po_id left join $this->PO_STATUS AS pos on pos.id = po.po_status_id left join $this->VENDOR_MASTER as vms on vms.id=po.vendor_id left join $this->MATERIAL_MASTER mm on mm.id=pm.material_id LEFT JOIN $this->VENDOR_MATERIALS AS vms1 ON (vms1.vendor_id = vms.id and mm.id = vms1.material_master_id)"," order by po.order_date desc ",$where," po.id,pms.received_on,pms.status, po.po_number, sum( pm.extension ) as spe,pm.extension , po.order_date, po.modified_on,po.po_send_date as send_date, po.vendor_id, pos.name,pos.id as po_status_id,vms.vendor_name,vms.id as vmsid,po.po_complete_date"));*/

		//New Query Optimised by Abhishek on 05-10-2012
		/*return($this->select_result_set("$this->PURCHASE_ORDER AS po
LEFT JOIN $this->PO_MATERIAL_RECEIVE AS pms ON pms.po_id = po.id left join $this->PO_MATERIALS_TEMP pm on po.id=pm.po_id left join $this->PO_STATUS AS pos on pos.id = po.po_status_id left join $this->VENDOR_MASTER as vms on vms.id=po.vendor_id left join $this->MATERIAL_MASTER mm on mm.id=pm.material_id LEFT JOIN $this->VENDOR_MATERIALS AS vms1 ON (vms1.vendor_id = vms.id and mm.id = vms1.material_master_id)"," order by po.order_date desc",$where," po.id,pms.received_on,pms.status, po.po_number, sum( pm.extension ) as spe,pm.extension , po.order_date, po.modified_on,po.po_send_date as send_date, po.vendor_id, pos.name,pos.id as po_status_id,vms.vendor_name,vms.id as vmsid,po.po_complete_date"));*/

return($this->select_result_set("$this->PURCHASE_ORDER AS po
LEFT JOIN $this->PO_MATERIAL_RECEIVE AS pms ON pms.po_id = po.id left join $this->PO_MATERIALS_TEMP pm on po.id=pm.po_id left join $this->PO_STATUS AS pos on pos.id = po.po_status_id left join $this->VENDOR_MASTER as vms on vms.id=po.vendor_id left join $this->MATERIAL_MASTER mm on mm.id=pm.material_id LEFT JOIN $this->VENDOR_MATERIALS AS vms1 ON (vms1.vendor_id = vms.id and mm.id = vms1.material_master_id)"," order by po.order_date desc",$where," po.id,pms.received_on,pms.status, po.po_number, sum( pm.extension ) as spe,pm.extension , po.order_date, po.modified_on,po.po_send_date as send_date, po.vendor_id, pos.name,pos.id as po_status_id,vms.vendor_name,vms.id as vmsid,po.po_complete_date"));



	}


		/**********************************search parchaseorder function*****************/

	function save_materials_received()
	{
		$fieldname="po_id,material_id,material_code,received_on,received_by,status";
		$rec_id=$_POST['rec_id'];
		$matCode='txtMatcode'.$rec_id;
		$value="'".$this->po_id."','".$rec_id."','".$_POST[$matCode]."','".time()."','0','R'";
		$insert_val=$this->insertRec("$this->PO_MATERIAL_RECEIVE",$fieldname,$value);
	}

	//################################   DELIVERY RECEIVER    OPERATION
	    function save_delivery_receiver()
		{
			$val=time();
			//echo $_POST['count'];


			$date_val=$this->generate_date($_POST['delivery_date']);
			$array=$_POST['selPo'];
			$fieldname="po_id,vendor_id,shipping_comp,tracking_no,shipping_charge,receive_date,receive_by,material_receive";
			$value="'".$array."','".$_POST['txtSupplier_name']."','".$_POST['ship_comp']."','".$_POST['txtTicketno']."','".$_POST['txtCharge']."','".$date_val."','".$_POST['txtRecby']."','N'";

			$delivery_receiver_id=$this->insertRec("$this->PO_DELIVERY_RECEIVER",$fieldname,$value);

			//  ##########  Insert Data Into Delivery_Receiver Table ##############

			$fieldname="id,no_of_delivered,delivery_method,modified_by,modified_on,material_id";


			if($_POST["radPal"]=="p")
			{
				$value="'".$delivery_receiver_id."','".$_POST['txtNo']."','".$_POST['radPal']."','".$_SESSION["is-login"]."','".$val."','".$_POST["material_id"]."'";

			}elseif($_POST["radPal"]=="b")
			{
				$value="'".$delivery_receiver_id."','".$_POST['txtNoB']."','".$_POST['radPal']."','".$_SESSION["is-login"]."','".$val."','".$_POST["material_id"]."'";

			}

			$this->insertRec("$this->DELIVERY_RECEIVER",$fieldname,$value);


			for($j=1;$j<=100;$j++)
			{







		    $fieldname="delivery_id,material_id,number_of_boxes,damaged_box_no,pallet_box_no,pallet_cond,pallet_note,box_note,image";

			if($_POST['radPal']=="p"){
			$filename = $_FILES['Image'.$j]['name'];
			$size     = $_FILES['Image'.$j]['size'];
			$tmpname  = $_FILES['Image'.$j]['tmp_name'];
			}
			if($_POST['radPal']=="b"){
			$filename = $_FILES['Image']['name'];
			$size     = $_FILES['Image']['size'];
			$tmpname  = $_FILES['Image']['tmp_name'];
			}
			if(!empty($filename))
			{
				list($width,$height)= getimagesize($tmpname);
						$ext = strtolower(end(explode('.', $filename)));
				$filename1="box_cond".$j.time().".".$ext;
				$dest="../uploads/images/box_condition/$filename1";
				if(!move_uploaded_file($tmpname,$dest))
					{
					$GLOBALS['err_msg']="Cannot copy image to the destination.";
					main();
					die();
					}
					else
					{
						chmod("$dest",0777);
					}

			}
			if($_POST['radPal']=="p")
			{
				if(!empty($_POST["condition".$j])){
					$value="'".$delivery_receiver_id."','".$_POST["material_id"]."','".$_POST['noBox'.$j]."','".$_POST['damagedBox'.$j]."','".$_POST['paletText'.$j]."','".$_POST['condition'.$j]."','".addslashes($_POST['paletText'.$j])."','".addslashes($_POST['note'.$j])."','".$filename1."'";

					$delivery_box_condition_id=$this->insertRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value);
				}

			}

			if($_POST['radPal']=="b")
			{
				if(!empty($_POST["noBox"])){
						$value="'".$delivery_receiver_id."','".$_POST["material_id"]."','".$_POST['noBox']."','".$_POST['damagedBox']."','','','','".addslashes($_POST['note'])."','".$filename1."'";

						$delivery_box_condition_id=$this->insertRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value);
			              break;
				}
			}
                        $filename1="";




			}

			$fields=array("delivery_receive_id");
			$this->updateRec("$this->PURCHASE_ORDER",$fields,"1",$array,"id");
			//$this->modRec("$this->PURCHASE_ORDER",$fields,"1"," where id=".$_POST['selPo']);


			/*************************Update on 13/08/10***************************/
			if(!empty($_POST['po_material_id']))
			{
				$array1=$_POST['po_material_id'];
				$fields1=array("is_delivered");
				$this->updateRec("$this->PO_MATERIALS",$fields1,"1",$array1,"id");
			}
			/*************************Update on 13/08/10***************************/


			return($delivery_receiver_id);

		}
		function edit_delivery_receiver($free="")
		{

			$val=time();
			//$array=$_POST['selPo'];
			//print_r($_POST);
			$fieldname=array("tracking_no","shipping_charge");
			$value=array("'".$_POST['selTrack']."'","'".$_POST['selCOD']."'");
			$this->modRec("$this->PO_DELIVERY_RECEIVER",$fieldname,$value," where id='".$_REQUEST['last_id']."'");
			$delivery_receiver_id=$_REQUEST['last_id'];
			//  ##########  Insert Data Into Delivery_Receiver Table ##############3
			$fieldname=array("box_no","cond","note");
			$sql=$this->select_result_set("$this->DELIVERY_RECEIVER","","where id='".$delivery_receiver_id."'");
			foreach($sql as $box_cond)
			{

					$mat_id=$box_cond['material_id'];
					//$_POST['cond_id'.$k]
					for($r=1;$r<=$_POST['txtTotalrow'];$r++)
					{
						$k=$mat_id.$r;
						$j=$k;
						$previous_val=$_POST['cond_id'.$k];
						$k=$previous_val.$r;
						if(!empty($_POST['box_no'.$k])){
							$value=array("'".$_POST['box_no'.$k]."'","'".$_POST['box'.$k]."'","'".addslashes($_POST['note'.$k])."'");
							$delivery_box_condition_id=$this->modRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value," where id='".$_POST['cond_id'.$j]."'");
						}
					  }
			}
			if($free==1)
			header("location:info_free_delivery_receiver.php?".$_SERVER['QUERY_STRING']);
			else
			header("location:info_delivery_receiver.php?".$_SERVER['QUERY_STRING']);

		}
		/******* END OF DELIVERY RECEIVE WITH PO   */
/********************  DELIVERY RECIVE FOR FREE MATERIAL   ******/
function save_free_delivery_receiver()
		{
			$val=time();
			//echo $_POST['count'];


			$date_val=$this->generate_date($_POST['delivery_date']);
			$array=$_POST['selPo'];
			$fieldname="po_id,vendor_id,shipping_comp,tracking_no,shipping_charge,free_delivery_code,free_delivery,receive_date,receive_by,material_receive";
			$value="'0','".$_POST['vendor_drop']."','".$_POST['ship_comp']."','".$_POST['txtTicketno']."','".$_POST['txtCharge']."','".$_POST['txtFreeCode']."','1','".$date_val."','".$_POST['txtRecby']."','N'";

			$delivery_receiver_id=$this->insertRec("$this->PO_DELIVERY_RECEIVER",$fieldname,$value);

			//  ##########  Insert Data Into Delivery_Receiver Table ##############3
			$fieldname="id,no_of_delivered,delivery_method,modified_by,modified_on,material_id";


			if($_POST["radPal"]=="p")
			{
				$value="'".$delivery_receiver_id."','".$_POST['txtNo']."','".$_POST['radPal']."','".$_SESSION["is-login"]."','".$val."','".$_POST["material_id"]."'";

			}elseif($_POST["radPal"]=="b")
			{
				$value="'".$delivery_receiver_id."','".$_POST['txtNoB']."','".$_POST['radPal']."','".$_SESSION["is-login"]."','".$val."','".$_POST["material_id"]."'";

			}

			$this->insertRec("$this->DELIVERY_RECEIVER",$fieldname,$value);


			for($j=1;$j<=100;$j++)
			{







		    $fieldname="delivery_id,material_id,number_of_boxes,damaged_box_no,pallet_box_no,pallet_cond,pallet_note,box_note,image";

			if($_POST['radPal']=="p"){
			$filename = $_FILES['Image'.$j]['name'];
			$size     = $_FILES['Image'.$j]['size'];
			$tmpname  = $_FILES['Image'.$j]['tmp_name'];
			}
			if($_POST['radPal']=="b"){
			$filename = $_FILES['Image']['name'];
			$size     = $_FILES['Image']['size'];
			$tmpname  = $_FILES['Image']['tmp_name'];
			}
			if(!empty($filename))
			{
				list($width,$height)= getimagesize($tmpname);
						$ext = strtolower(end(explode('.', $filename)));
				$filename1="box_cond".$j.time().".".$ext;
				$dest="../uploads/images/box_condition/$filename1";
				if(!move_uploaded_file($tmpname,$dest))
					{
					$GLOBALS['err_msg']="Cannot copy image to the destination.";
					main();
					die();
					}
					else
					{
						chmod("$dest",0777);
					}

			}
			if($_POST['radPal']=="p")
			{
				if(!empty($_POST["condition".$j])){
					$value="'".$delivery_receiver_id."','".$_POST["material_id"]."','".$_POST['noBox'.$j]."','".$_POST['damagedBox'.$j]."','".$_POST['paletText'.$j]."','".$_POST['condition'.$j]."','".addslashes($_POST['paletText'.$j])."','".addslashes($_POST['note'.$j])."','".$filename1."'";

					$delivery_box_condition_id=$this->insertRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value);
				}

			}

			if($_POST['radPal']=="b")
			{
				if(!empty($_POST["noBox"])){
						$value="'".$delivery_receiver_id."','".$_POST["material_id"]."','".$_POST['noBox']."','".$_POST['damagedBox']."','','','','".addslashes($_POST['note'])."','".$filename1."'";

						$delivery_box_condition_id=$this->insertRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value);
			              break;
				}
			}
                        $filename1="";




			}

			$fields=array("delivery_receive_id");
			$this->updateRec("$this->PURCHASE_ORDER",$fields,"1",$array,"id");
			//$this->modRec("$this->PURCHASE_ORDER",$fields,"1"," where id=".$_POST['selPo']);

			return($delivery_receiver_id);

		}



/************************************************ END OF FREE DELIVERY RECEIVE  ***/



		function get_vendor_materials()
		{
			$vendor_materials=array();
			$po_status=$this->select_single_rs("$this->PURCHASE_ORDER","*"," where id='".$_REQUEST['po_id']."'");

			if($po_status['po_status_id']=="2")
			{
				$vendor_materials_array=$this->select_result_set("$this->VENDOR_MATERIALS AS vm, $this->MATERIAL_MASTER AS mm","order by mm.material_name asc","where vm.material_master_id = mm.id and vm.vendor_id='".$this->vendor_id."'","vm.id as vmid,vm.vendor_id, mm.id as mmid, mm.material_name,vm.active_deactive_state");
			}else{
				$vendor_materials_array=$this->select_result_set("$this->VENDOR_MATERIALS AS vm, $this->MATERIAL_MASTER AS mm","order by mm.material_name asc","where vm.material_master_id = mm.id and vm.active_deactive_state='1' and vm.vendor_id='".$this->vendor_id."'","vm.id as vmid,vm.vendor_id, mm.id as mmid, mm.material_name,vm.active_deactive_state");
			}
			if($vendor_materials_array){
				foreach($vendor_materials_array as $value)
				{
					$vendor_materials[$value['vendor_id']][]=array('id'=>$value['mmid'],'ven_mat_id'=>$value['vmid'],'material_name'=>$value['material_name'],'active_deactive_state'=>$value['active_deactive_state']);
				}

				return $vendor_materials;
			}else{
				return 0;
			}
		}

		function sendpo($mode="send")
		{
			if($mode=="send")
			{
				$mysql="update $this->PURCHASE_ORDER set po_status_id='".$this->status['Sent']."',po_send_date='".time()."' where id='$this->po_id'";
				@$this->query($mysql);

				$mysql="insert into $this->PO_MATERIALS select * from $this->PO_MATERIALS_TEMP where po_id='$this->po_id'";
				@$this->query($mysql);
			}
			if($mode=="saveandsend")
			{
				$mysql="update $this->PURCHASE_ORDER set po_status_id='".$this->status['Sent']."',po_send_date='".time()."' where id='$this->po_id'";
				@$this->query($mysql);

				$mysql="insert into $this->PO_MATERIALS select * from $this->PO_MATERIALS_TEMP where po_id='$this->po_id'";
				@$this->query($mysql);
			}
			//header("location: po_edit.php?po_id=".$this->po_id);
		}

		function cancelpo($mode="cancel")
		{
			if($mode=="cancel")
			{
				//$this-> deleteRec("$this->PO_MATERIALS","po_id",$this->po_id);
				$mysql="update $this->PURCHASE_ORDER set po_status_id='".$this->status['Cancelled']."' where id='$this->po_id'";
				@$this->query($mysql);
			}
		}




		function save_batch_delivery_receiver($week_leo_material_id)
		{
			$val=time();
			//echo $_POST['count'];


			/********************   GENERATE FREE MATERIAL CODE  *****/
			$maxpo = $this->select_max_rs("$this->PO_DELIVERY_RECEIVER", "free_delivery_code");

			$date=date("y");
			if($maxpo!='0')
			{
				$po_suffix=(string)((int)(substr((string)$maxpo,3,3))+1);
				$po_suffix_new=(string)((int)(substr((string)$maxpo,1,2)));

				if($po_suffix_new < $date)
					$po_suffix="001";
				else
					$po_suffix=(strlen($po_suffix)==1?"00".$po_suffix:(strlen($po_suffix)==2?"0".$po_suffix:$po_suffix));
			}
			else
			{
				$po_suffix="001";
			}

			$txtFreeCode = "M".$date.$po_suffix;
			/******************  END OF FREE MATERIAL CODE GENERATION    ********************/



			$date_val=$this->generate_date(date('m-d-Y'));
			$array=$_POST['selPo'];
			$fieldname="po_id,vendor_id,shipping_comp,tracking_no,shipping_charge,free_delivery_code,free_delivery,receive_date,receive_by,material_receive";

			$value="'0','176','','','','".$txtFreeCode."','1','".$date_val."','admin','N'";

			$delivery_receiver_id=$this->insertRec("$this->PO_DELIVERY_RECEIVER",$fieldname,$value);

			//  ##########  Insert Data Into Delivery_Receiver Table ##############3
			$fieldname="id,no_of_delivered,delivery_method,modified_by,modified_on,material_id";

			$value="'".$delivery_receiver_id."','1','b','".$_SESSION["is-login"]."','".$val."','".$week_leo_material_id."'";

			$this->insertRec("$this->DELIVERY_RECEIVER",$fieldname,$value);


			$fieldname="delivery_id,material_id,number_of_boxes,damaged_box_no,pallet_box_no,pallet_cond,pallet_note,box_note,image";

			$value = "'".$delivery_receiver_id."','".$week_leo_material_id."','1','0','','','','Received from batch',''";

			$delivery_box_condition_id = $this->insertRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value);


			echo $delivery_receiver_id;
			return($delivery_receiver_id);

		}




		function save_batch_delivery_receiver_finish_batch($week_leo_material_id,$batch_code="")
		{
			$val=time();
			//echo $_POST['count'];


			/********************   GENERATE FREE MATERIAL CODE  *****/
			$maxpo = $this->select_max_rs("$this->PO_DELIVERY_RECEIVER", "free_delivery_code");

			$date=date("y");
			if($maxpo!='0')
			{
				$po_suffix=(string)((int)(substr((string)$maxpo,3,3))+1);
				$po_suffix_new=(string)((int)(substr((string)$maxpo,1,2)));

				if($po_suffix_new < $date)
					$po_suffix="001";
				else
					$po_suffix=(strlen($po_suffix)==1?"00".$po_suffix:(strlen($po_suffix)==2?"0".$po_suffix:$po_suffix));
			}
			else
			{
				$po_suffix="001";
			}

			//$txtFreeCode = "M".$date.$po_suffix;
			$txtFreeCode = $batch_code;
			/******************  END OF FREE MATERIAL CODE GENERATION    ********************/



			$date_val=$this->generate_date(date('m-d-Y'));
			$array=$_POST['selPo'];
			$fieldname="po_id,vendor_id,shipping_comp,tracking_no,shipping_charge,free_delivery_code,free_delivery,receive_date,receive_by,material_receive";

			$value="'0','176','','00','','".$txtFreeCode."','1','".$date_val."','admin','Y'";

			$delivery_receiver_id=$this->insertRec("$this->PO_DELIVERY_RECEIVER",$fieldname,$value);

			//  ##########  Insert Data Into Delivery_Receiver Table ##############3
			$fieldname="id,no_of_delivered,delivery_method,modified_by,modified_on,material_id";

			$value="'".$delivery_receiver_id."','1','b','".$_SESSION["is-login"]."','".$val."','".$week_leo_material_id."'";

			$this->insertRec("$this->DELIVERY_RECEIVER",$fieldname,$value);


			$fieldname="delivery_id,material_id,number_of_boxes,damaged_box_no,pallet_box_no,pallet_cond,pallet_note,box_note,image";

			$value = "'".$delivery_receiver_id."','".$week_leo_material_id."','1','0','','','','Received from batch ".$batch_code."',''";

			$delivery_box_condition_id = $this->insertRec("$this->DELIVERY_BOX_CONDITION",$fieldname,$value);


			echo $delivery_receiver_id;
			return($delivery_receiver_id);

		}









}
