<?php
class material_receive extends common_class_function
{
	var  $po_no=null;
	var  $po_id=null;
	var  $material_id=null;
	var  $vendor_id=null;
	var  $delivery_id=null;
	var  $basicInfo=array();
	var  $material_code=null;
	var  $boxInfo=array();
	var  $material_receive_id=null;
	var  $upload_file_type=array("image/jpeg","application/pdf","image/jpg","image/png");
	var  $error=null;
	var  $slot=null;


	function material_receive($vendor_id=null,$material_id=null,$delivery_id=null,$material_receive_id=null,$mode="add",$slot_value=null,$free=null)
	{
		if($mode=="add")
		{
			$this->material_id=$material_id;
			$this->delivery_id=$delivery_id;
			$this->vendor_id=$vendor_id;
			$this->slot=$slot_value;
		}
		elseif($mode=="edit")
		{
			$this->material_id=$material_id;
			$this->delivery_id=$delivery_id;
			$this->material_receive_id=$material_receive_id;
			$this->vendor_id=$vendor_id;
			$this->slot=$slot_value;
		}
		elseif($mode=="notify-vendor")
		{
			$this->material_id=$material_id;
			$this->delivery_id=$delivery_id;
			$this->material_receive_id=$material_receive_id;
			$this->vendor_id=$vendor_id;
			$this->slot=$slot_value;
		}

		if($free=="free")
		{

			$this->basicInfo=$this->getBasicInfo_free($mode);
			$this->material_code=$this->get_free_materialcode($mode);

		}
		else
		{
			$this->basicInfo=$this->getBasicInfo($mode);
 			$this->material_code=$this->get_materialcode($mode);
		}
		$this->boxInfo=$this->get_box_info($mode);
	}

	function getBasicInfo($mode="add")
	{

		if($mode=="add")
		{
			$table_name="$this->PO_DELIVERY_RECEIVER AS pdr,$this->PURCHASE_ORDER AS po, $this->PO_MATERIALS as pm,$this->DELIVERY_RECEIVER AS dr,$this->MATERIAL_MASTER as mm,$this->VENDOR_MATERIALS as vm,$this->VENDOR_MASTER as vmst,$this->VENDOR_MASTER as manf,$this->COSTBASIS_MASTER as cbm";

			$field_name="po.po_number as ponumber,po.id as po_id,po.order_date as po_order_date,mm.material_name as material_name,mm.id as mmid,dr.modified_on as date_received, vmst.vendor_name ,vmst.id as vendor_id,vmst.vendor_name as manf_name,manf.id as manf_id,vm.formula_no,vm.item_no,pm.qty_ordered as qty_ordered,pdr.receive_by,pdr.receive_date,vm.supplier_description,vm.from_when_id,vm.same_as_vendor_name,vm.manufacturer_id as manf_id,po.vendor_id as we,pm.cost_basis_id,cbm.name as cbm_name";

			//  Today I remove "ims.item_number as itemnumber,   on 22-07-2008"
			//today I reomve "and (manf.id=vm.manufacturer_id or vm.manufacturer_id='0')" on 17-12-2008
			$where=" where
				pdr.id = dr.id
				and pdr.id='$this->delivery_id'
				and mm.id='$this->material_id'
				and vm.vendor_id='$this->vendor_id'
				and pdr.po_id=po.id
				and pm.po_id=po.id
				and pm.material_id=dr.material_id
				and mm.id=dr.material_id
				and vm.material_master_id=dr.material_id
				and vmst.id=po.vendor_id
				and pm.cost_basis_id = cbm.id
				group by mm.material_name ,dr.modified_on , vmst.vendor_name ,manf.vendor_name,vm.formula_no";
		}
		elseif($mode=="edit")
		{

			$table_name="$this->MATERIAL_RECEIVE as mr,$this->PURCHASE_ORDER as po,$this->MATERIAL_MASTER as mm , $this->VENDOR_MASTER as vm , $this->VENDOR_MASTER as manf,$this->COSTBASIS_MASTER as cbm,$this->PO_MATERIALS as pm";
			$field_name="po.po_number,po.order_date as po_order_date,po.po_status_id,mr.po_id,mr.material_code,mm.material_name as material_name,mm.id as mmid,mr.supplier_item_number,mm.id as material_id,mr.delivery_receiver_id,mr.date_received,mr.form_when_received_id as from_when_id,mr.descr,mr.Product_conforms,mr.manufacturer_id as manf_id,manf.vendor_name as manf_name,mr.vendor_id,vm.vendor_name,mr.qty_ordered,mr.qty_received,		mr.formula_no,mr.date_of_mfg,mr.wl_item_no,mr.exp_date,mr.lotno,mr.shipping_ticket_image,mr.packing_slip_image,mr.packing_slip_reference_no,mr.box_label_image,mr.msds,mr.coa_image,mr.modified_by,mr.modified_on,mr.wl_item_no,mr.coa_date,mr.room_id,mr.rack_id,mr.shelf_id,mr.slot_id,mr.received_by_id,mr.remaining_qty,mr.add_certificate,mr.bulk_expiration_date,mr.gross_weight,mr.receive_status,vm.id as vendor_id,mr.qty_rejected,mr.qty_accepted,mr.remaining_qty,mr.material_receive_status_id,mr.mfg_date_not_specified,mr.exp_date_not_specified,mr.bulk_date_not_specified,mr.repackage_date_not_specified,mr.retest_date_not_specified,mr.retest_date,mr.repackage_date,pm.cost_basis_id,cbm.name as cbm_name,mr.qc_status,mr.specific_gravity,mr.conversion_factor,mr.qc_status";

			$where=" where
				po.id= mr.po_id
				and mm.id=mr.material_master_id
				and vm.id=mr.vendor_id
				and vm.id=manf.id
				and pm.material_id=mr.material_master_id
				and pm.cost_basis_id = cbm.id
				and pm.po_id=po.id
				and mr.id='$this->material_receive_id'";
		}
		elseif($mode=="notify-vendor")
		{
			$table_name="$this->MATERIAL_RECEIVE as mr,$this->PURCHASE_ORDER as po,$this->MATERIAL_MASTER as mm , $this->VENDOR_MASTER as vm , $this->VENDOR_MASTER as manf";
			$field_name="po.po_number,po.order_date as po_order_date,mr.supplier_item_number,po.po_status_id,mr.po_id,mr.material_code,mm.material_name as material_name,mm.id as material_id,mr.delivery_receiver_id,mr.date_received,mr.form_when_received_id as from_when_id,mr.descr,mr.Product_conforms,mr.manufacturer_id as manf_id,manf.vendor_name as manf_name,mr.vendor_id,vm.vendor_name,mr.qty_ordered,mr.qty_received,		mr.formula_no,mr.date_of_mfg,mr.wl_item_no,mr.exp_date,mr.lotno,mr.shipping_ticket_image,mr.packing_slip_image,mr.packing_slip_reference_no,mr.box_label_image,mr.msds,mr.coa_image,mr.modified_by,mr.modified_on,mr.wl_item_no,mr.coa_date,mr.room_id,mr.rack_id,mr.shelf_id,mr.slot_id,mr.received_by_id,mr.remaining_qty,mr.add_certificate,mr.bulk_expiration_date,mr.gross_weight,mr.receive_status,vm.id as vendor_id,mr.qty_rejected,mr.qty_accepted,mr.remaining_qty,mr.specific_gravity,mr.conversion_factor,mr.qc_status";

			$where=" where
				po.id= mr.po_id
				and mm.id=mr.material_master_id
				and vm.id=mr.vendor_id
				and mr.id='$this->material_receive_id'";
		}
		return($this->select_single_rs($table_name,$field_name,$where));
	}

	function getBasicInfo_free($mode="add")
	{
		if($mode=="add")
		{
			$table_name="$this->PO_DELIVERY_RECEIVER AS pdr,$this->DELIVERY_RECEIVER AS dr,$this->MATERIAL_MASTER as mm,$this->VENDOR_MATERIALS as vm,$this->VENDOR_MASTER as vmst,$this->VENDOR_MASTER as manf";
			$field_name="pdr.free_delivery_code as ponumber,mm.material_name as material_name,mm.id as mmid,dr.modified_on as date_received, vmst.vendor_name ,vmst.id as vendor_id,vmst.vendor_name as manf_name,manf.id as manf_id,vm.formula_no,vm.item_no,pdr.receive_by,pdr.receive_date,vm.supplier_description,vm.from_when_id,vm.same_as_vendor_name,vm.manufacturer_id as manf_id,pdr.vendor_id as we";

			//  Today I remove "ims.item_number as itemnumber,   on 22-07-2008"
			//today I reomve "and (manf.id=vm.manufacturer_id or vm.manufacturer_id='0')" on 17-12-2008
			$where=" where
				pdr.id = dr.id
				and pdr.id='$this->delivery_id'
				and mm.id='$this->material_id'
				and vm.vendor_id='$this->vendor_id'
				and mm.id=dr.material_id
				and vm.material_master_id=dr.material_id
				and vmst.id=pdr.vendor_id
				group by mm.material_name ,dr.modified_on , vmst.vendor_name ,manf.vendor_name,vm.formula_no";
		}
		elseif($mode=="edit")
		{
			$table_name="$this->MATERIAL_RECEIVE as mr,$this->MATERIAL_MASTER as mm , $this->VENDOR_MASTER as vm , $this->VENDOR_MASTER as manf,$this->VENDOR_MATERIALS AS vmm,$this->COSTBASIS_MASTER AS cbm";
			$field_name="mr.material_code,mm.material_name as material_name,mm.id as mmid,mr.supplier_item_number,mm.id as material_id,mr.delivery_receiver_id,mr.date_received,mr.form_when_received_id as from_when_id,mr.descr,mr.Product_conforms,mr.manufacturer_id as manf_id,manf.vendor_name as manf_name,mr.vendor_id,vm.vendor_name,mr.qty_ordered,mr.qty_received,		mr.formula_no,mr.date_of_mfg,mr.wl_item_no,mr.exp_date,mr.lotno,mr.shipping_ticket_image,mr.packing_slip_image,mr.packing_slip_reference_no,mr.box_label_image,mr.msds,mr.coa_image,mr.modified_by,mr.modified_on,mr.wl_item_no,mr.coa_date,mr.room_id,mr.rack_id,mr.shelf_id,mr.slot_id,mr.received_by_id,mr.remaining_qty,mr.add_certificate,mr.bulk_expiration_date,mr.gross_weight,mr.receive_status,vm.id as vendor_id,mr.qty_rejected,mr.qty_accepted,mr.remaining_qty,mr.material_receive_status_id,mr.mfg_date_not_specified,mr.exp_date_not_specified,mr.bulk_date_not_specified,mr.repackage_date_not_specified,mr.retest_date_not_specified,mr.retest_date,mr.repackage_date,mr.specific_gravity,mr.conversion_factor,mr.qc_status,cbm.id as cost_basis_id,cbm.name as cbm_name";

			$where=" where
				mm.id=mr.material_master_id
				and vm.id=mr.vendor_id
				and vmm.vendor_id=mr.vendor_id
				and vmm.material_master_id = mr.material_master_id
				and cbm.id=vmm.fix_costBasis_unit
				and mr.id='$this->material_receive_id' and mr.po_id='0'";
		}
		elseif($mode=="notify-vendor")
		{
			$table_name="$this->MATERIAL_RECEIVE as mr,$this->PURCHASE_ORDER as po,$this->MATERIAL_MASTER as mm , $this->VENDOR_MASTER as vm , $this->VENDOR_MASTER as manf,$this->VENDOR_MATERIALS AS vmm,$this->COSTBASIS_MASTER AS cbm";
			$field_name="po.po_number,mr.supplier_item_number,po.po_status_id,mr.po_id,mr.material_code,mm.material_name as material_name,mm.id as material_id,mr.delivery_receiver_id,mr.date_received,mr.form_when_received_id as from_when_id,mr.descr,mr.Product_conforms,mr.manufacturer_id as manf_id,manf.vendor_name as manf_name,mr.vendor_id,vm.vendor_name,mr.qty_ordered,mr.qty_received,		mr.formula_no,mr.date_of_mfg,mr.wl_item_no,mr.exp_date,mr.lotno,mr.shipping_ticket_image,mr.packing_slip_image,mr.packing_slip_reference_no,mr.box_label_image,mr.coa_image,mr.modified_by,mr.modified_on,mr.wl_item_no,mr.coa_date,mr.room_id,mr.rack_id,mr.shelf_id,mr.slot_id,mr.received_by_id,mr.remaining_qty,mr.add_certificate,mr.bulk_expiration_date,mr.gross_weight,mr.receive_status,vm.id as vendor_id,mr.qty_rejected,mr.qty_accepted,mr.remaining_qty,mr.mfg_date_not_specified,mr.exp_date_not_specified,mr.bulk_date_not_specified,mr.specific_gravity,mr.conversion_factor,mr.qc_status,cbm.id as cost_basis_id,cbm.name as cbm_name";
			$where=" where
				po.id= mr.po_id
				and mm.id=mr.material_master_id
				and vm.id=mr.vendor_id
				and vmm.vendor_id=mr.vendor_id
				and vmm.material_master_id = mr.material_master_id
				and cbm.id=vmm.fix_costBasis_unit
				and mr.id='$this->material_receive_id'";
		}
		return($this->select_single_rs($table_name,$field_name,$where));
	}
	function get_box_info($mode="add")
	{
		if($mode=="edit")
		{
			return($this->select_result_set("$this->MATERIAL_RECEIVE_QTY as mrq"," ","where material_receive_id='$this->material_receive_id'","*",""));
		}
	}


	function get_materialcode($mode="add")
	{
		$this->po_no=$this->basicInfo['ponumber'];
		$this->po_id=$this->basicInfo['po_id'];

		if($mode=="add")
		{
			$code=$this->select_single_rs("$this->MATERIAL_RECEIVE","max(material_code) as material_code","where po_id='$this->po_id'");

			if(empty($code['material_code']))
			{
				return($this->po_no."A");
			}
			else
			{
				return($this->po_no.chr(ord($code['material_code'][strlen($code['material_code'])-1])+1));
			}
		}
		elseif($mode=="edit")
		{
			return($this->basicInfo['material_code']);
		}
	}
	function get_free_materialcode($mode="add")
	{

		$this->po_no=$this->basicInfo['ponumber'];

		if($mode=="add")
		{
			$code=$this->select_single_rs("$this->MATERIAL_RECEIVE","max(material_code) as material_code","where delivery_receiver_id='$this->delivery_id'");

			if(empty($code['material_code']))
			{
				return($this->po_no);
			}
			else
			{
				return($this->po_no);
			}
		}
		elseif($mode=="edit")
		{
			return($this->basicInfo['material_code']);
		}
	}


	function saveReceipt($mode="add")
	{
		global $project_dir;
		global $_POST;

		$material_received_dir=$project_dir."/uploads/images/material_received";

		$total_qty=$this->select_result_set("$this->MATERIAL_RECEIVE","","WHERE po_id = '$this->po_id'","sum(qty_received) as qty");

		foreach($total_qty as $total_quantity)
		{
			$val_qty=$total_quantity['qty'];
		}
		$val_qty=$val_qty+$_POST['txtTotalRecQty'];

		if($val_qty < $this->basicInfo['qty_ordered'])
		{
		   $fields=array("is_short");
		   $values=array("'1'");
		   $where=" where id='$this->po_id'";
		   $this->modRec("$this->PURCHASE_ORDER",$fields,$values,$where);
		}
		else
		{
		   $fields=array("is_short");
		   $values=array("'0'");
		   $where=" where id='$this->po_id'";
		   $this->modRec("$this->PURCHASE_ORDER",$fields,$values,$where);
		}

		/****************************Update The Previous remain_qty in the database*****************/
		if($_POST['prev_remaining_qty'])
		{
		   $fields=array("remaining_qty");
		   $values=array("'0'");
		   $where=" where po_id='".$_REQUEST['po_id']."'
			    AND material_master_id='".$_REQUEST['material_id']."'
			    AND id<>'".$_REQUEST['material_receive_id']."'";
		   $this->modRec("$this->MATERIAL_RECEIVE",$fields,$values,$where);

		   $remain_qty=$_REQUEST['prev_remaining_qty']-$_REQUEST['txtQtyAcc'];

		   if($remain_qty<0)
		   $remain_qty=0;
		}
		else
		{
			$remain_qty=$_REQUEST['remain_qty'];
		}
		/*******************************************************************************************/

		if($_POST["permission"]==1)
		{
			$status_id=$_SESSION["present_receive_status"];
			$table="$this->MATERIAL_RECEIVE";
			//$fieldname="material_code,material_master_id,po_id,date_received,form_when_received_id,descr,Product_conforms,manufacturer_id,vendor_id,qty_ordered,qty_rejected,qty_accepted,qty_received,inventory_qty,formula_no,specific_gravity,conversion_factor,date_of_mfg,wl_item_no,exp_date,bulk_expiration_date,lotno,add_certificate,qc_status,room_id,rack_id,shelf_id,slot_id,slot_column,modified_by,modified_on,received_by_id,remaining_qty,material_receive_status_id,supplier_item_number,mfg_date_not_specified,exp_date_not_specified,bulk_date_not_specified,repackage_date_not_specified,retest_date_not_specified,retest_date,repackage_date";

			//$values="'".$this->material_code."','".$this->material_id."','".$this->po_id."','".$this->generate_date($_POST['date_received'])."','".$_POST['form_when_received_id']."','".addslashes($_POST['descr'])."','".$_POST['conforms']."','".$_POST['manf_name']."','".$this->basicInfo['vendor_id']."','".$this->basicInfo['qty_ordered']."','".$_POST['txtTotalRegQty']."','".$_POST['txtQtyAcc']."','".$_POST['txtTotalRecQty']."','".$_POST['txtQtyAcc']."','".$_POST['txtFormulaNo']."','".$_POST['specific_gravity']."','".$_POST['conversion_factor']."','".$this->generate_date($_POST['mfgDate'])."','".$_POST['wlitem_no']."','".$this->generate_date($_POST['exp_date'])."','".$this->generate_date($_POST['mfgBulkExp'])."','".$_POST['lotno']."','".$_POST['rad_ana_button']."','1','".$_POST['location_room']."','".$_POST['rack']."','".$_POST['shelf']."','".$_POST['slot']."','".$this->slot."','0','".time()."','".$_POST['txtDeliver_Rec_by']."','".$remain_qty."','".$status_id."','".$_POST['supplier_item_no']."','".$_POST['chkDateOfMfg']."','".$_POST['chkDateOfMfg2']."','".$_POST['chkDateOfMfg1']."','".$_POST['repackage_date1']."','".$_POST['retest1']."','".$_POST['retest_date']."','".$_POST['repackage_date']."'";

			$fieldname="material_code,material_master_id,po_id,date_received,form_when_received_id,descr,Product_conforms,manufacturer_id,vendor_id,qty_ordered,qty_rejected,qty_accepted,qty_received,formula_no,specific_gravity,conversion_factor,date_of_mfg,wl_item_no,exp_date,bulk_expiration_date,lotno,add_certificate,qc_status,room_id,rack_id,shelf_id,slot_id,slot_column,modified_by,modified_on,received_by_id,remaining_qty,material_receive_status_id,supplier_item_number,mfg_date_not_specified,exp_date_not_specified,bulk_date_not_specified,repackage_date_not_specified,retest_date_not_specified,retest_date,repackage_date";

			$values="'".$this->material_code."','".$this->material_id."','".$this->po_id."','".$this->generate_date($_POST['date_received'])."','".$_POST['form_when_received_id']."','".addslashes($_POST['descr'])."','".$_POST['conforms']."','".$_POST['manf_name']."','".$this->basicInfo['vendor_id']."','".$this->basicInfo['qty_ordered']."','".$_POST['txtTotalRegQty']."','".$_POST['txtTotalRecQty']."','".$_POST['txtQtyAcc']."','".$_POST['txtFormulaNo']."','".$_POST['specific_gravity']."','".$_POST['conversion_factor']."','".$this->generate_date($_POST['mfgDate'])."','".$_POST['wlitem_no']."','".$this->generate_date($_POST['exp_date'])."','".$this->generate_date($_POST['mfgBulkExp'])."','".$_POST['lotno']."','".$_POST['rad_ana_button']."','1','".$_POST['location_room']."','".$_POST['rack']."','".$_POST['shelf']."','".$_POST['slot']."','".$this->slot."','0','".time()."','".$_POST['txtDeliver_Rec_by']."','".$remain_qty."','".$status_id."','".$_POST['supplier_item_no']."','".$_POST['chkDateOfMfg']."','".$_POST['chkDateOfMfg2']."','".$_POST['chkDateOfMfg1']."','".$_POST['repackage_date1']."','".$_POST['retest1']."','".$_POST['retest_date']."','".$_POST['repackage_date']."'";


		}
		else
		{
			$table="$this->MATERIAL_RECEIVE";
			$fieldname="material_code,material_master_id,delivery_receiver_id,po_id,date_received,form_when_received_id,descr,Product_conforms,manufacturer_id,vendor_id,qty_ordered,qty_rejected,qty_accepted,qty_received,inventory_qty,formula_no,specific_gravity,conversion_factor,date_of_mfg,wl_item_no,exp_date,bulk_expiration_date,lotno,add_certificate,qc_status,room_id,rack_id,shelf_id,slot_id,slot_column,modified_by,modified_on,received_by_id,remaining_qty,material_receive_status_id,supplier_item_number,mfg_date_not_specified,exp_date_not_specified,bulk_date_not_specified,repackage_date_not_specified,retest_date_not_specified,retest_date,repackage_date";

		   	$values="'".$this->material_code."','".$this->material_id."','".$this->delivery_id."','".$this->po_id."','".$this->generate_date($_POST['date_received'])."','".$_POST['form_when_received_id']."','".addslashes($_POST['descr'])."','".$_POST['conforms']."','".$_POST['manf_name']."','".$this->basicInfo['vendor_id']."','".$this->basicInfo['qty_ordered']."','".$_POST['txtTotalRegQty']."','".$_POST['txtQtyAcc']."','".$_POST['txtTotalRecQty']."','".$_POST['txtQtyAcc']."','".$_POST['txtFormulaNo']."','".$_POST['specific_gravity']."','".$_POST['conversion_factor']."','".$this->generate_date($_POST['mfgDate'])."','".$_POST['wlitem_no']."','".$this->generate_date($_POST['exp_date'])."','".$this->generate_date($_POST['mfgBulkExp'])."','".$_POST['lotno']."','".$_POST['rad_ana_button']."','1','".$_POST['location_room']."','".$_POST['rack']."','".$_POST['shelf']."','".$_POST['slot']."','".$this->slot."','0','".time()."','".$_POST['txtDeliver_Rec_by']."','".$remain_qty."','2','".$_POST['supplier_item_no']."','".$_POST['chkDateOfMfg']."','".$_POST['chkDateOfMfg2']."','".$_POST['chkDateOfMfg1']."','".$_POST['repackage_date1']."','".$_POST['retest1']."','".$_POST['retest_date']."','".$_POST['repackage_date']."'";
		}
		if($mode=="add")
		{
			/***To prevent duplicate delivery id in material receive table ********/
			$table_name="$this->MATERIAL_RECEIVE as mr";
			$field_name=array("mr.delivery_receiver_id");
			$field_value=array("$this->delivery_id");
			$deliveryExist=$this->checkRecordExist($table_name,$field_name,$field_value);
			/***To prevent duplicate delivery id in material receive table ********/

			if($deliveryExist==0)
			{
				$this->material_receive_id=$this->insertRec($table,$fieldname,$values);

				$fields=array("material_receive");
				$values=array("'Y'");
				$where=" where id='".$this->delivery_id."'";
				$this->modRec("$this->PO_DELIVERY_RECEIVER",$fields,$values,$where);
				$this->saveBoxQty($mode);
			}
		}
		elseif($mode=="edit")
		{
			if($_POST["permission"]==1)
			{
				$status_id=$_SESSION["present_receive_status"];
				//$values="'".$this->material_code."'`'".$this->material_id."'`'".$this->po_id."'`'".$this->generate_date($_POST['date_received'])."'`'".$_POST['form_when_received_id']."'`'".addslashes($_POST['descr'])."'`'".$_POST['conforms']."'`'".$_POST['manf_name']."'`'".$this->basicInfo['vendor_id']."'`'".$this->basicInfo['qty_ordered']."'`'".$_POST['txtTotalRegQty']."'`'".$_POST['txtQtyAcc']."'`'".$_POST['txtTotalRecQty']."'`'".$_POST['txtQtyAcc']."'`'".$_POST['txtFormulaNo']."'`'".$_POST['specific_gravity']."'`'".$_POST['conversion_factor']."'`'".$this->generate_date($_POST['mfgDate'])."'`'".$_POST['wlitem_no']."'`'".$this->generate_date($_POST['exp_date'])."'`'".$this->generate_date($_POST['mfgBulkExp'])."'`'".$_POST['lotno']."'`'".$_POST['rad_ana_button']."'`'".$_POST['qc_status']."'`'".$_POST['location_room']."'`'".$_POST['rack']."'`'".$_POST['shelf']."'`'".$_POST['slot']."'`'".$this->slot."'`'0'`'".time()."'`'".$_POST['txtDeliver_Rec_by']."'`'".$remain_qty."'`'".$status_id."'`'".$_POST['supplier_item_no']."'`'".$_POST['chkDateOfMfg']."'`'".$_POST['chkDateOfMfg2']."'`'".$_POST['chkDateOfMfg1']."'`'".$_POST['repackage_date1']."'`'".$_POST['retest1']."'`'".$_POST['retest_date']."'`'".$_POST['repackage_date']."'";

				$values="'".$this->material_code."'`'".$this->material_id."'`'".$this->po_id."'`'".$this->generate_date($_POST['date_received'])."'`'".$_POST['form_when_received_id']."'`'".addslashes($_POST['descr'])."'`'".$_POST['conforms']."'`'".$_POST['manf_name']."'`'".$this->basicInfo['vendor_id']."'`'".$this->basicInfo['qty_ordered']."'`'".$_POST['txtTotalRegQty']."'`'".$_POST['txtTotalRecQty']."'`'".$_POST['txtQtyAcc']."'`'".$_POST['txtFormulaNo']."'`'".$_POST['specific_gravity']."'`'".$_POST['conversion_factor']."'`'".$this->generate_date($_POST['mfgDate'])."'`'".$_POST['wlitem_no']."'`'".$this->generate_date($_POST['exp_date'])."'`'".$this->generate_date($_POST['mfgBulkExp'])."'`'".$_POST['lotno']."'`'".$_POST['rad_ana_button']."'`'".$_POST['qc_status']."'`'".$_POST['location_room']."'`'".$_POST['rack']."'`'".$_POST['shelf']."'`'".$_POST['slot']."'`'".$this->slot."'`'0'`'".time()."'`'".$_POST['txtDeliver_Rec_by']."'`'".$remain_qty."'`'".$status_id."'`'".$_POST['supplier_item_no']."'`'".$_POST['chkDateOfMfg']."'`'".$_POST['chkDateOfMfg2']."'`'".$_POST['chkDateOfMfg1']."'`'".$_POST['repackage_date1']."'`'".$_POST['retest1']."'`'".$_POST['retest_date']."'`'".$_POST['repackage_date']."'";

			}
			else
			{
				$status_id="2";
				$values="'".$this->material_code."'`'".$this->material_id."'`'".$this->delivery_id."'`'".$this->po_id."'`'".$this->generate_date($_POST['date_received'])."'`'".$_POST['form_when_received_id']."'`'".addslashes($_POST['descr'])."'`'".$_POST['conforms']."'`'".$_POST['manf_name']."'`'".$this->basicInfo['vendor_id']."'`'".$this->basicInfo['qty_ordered']."'`'".$_POST['txtTotalRegQty']."'`'".$_POST['txtQtyAcc']."'`'".$_POST['txtTotalRecQty']."'`'".$_POST['txtQtyAcc']."'`'".$_POST['txtFormulaNo']."'`'".$_POST['specific_gravity']."'`'".$_POST['conversion_factor']."'`'".$this->generate_date($_POST['mfgDate'])."'`'".$_POST['wlitem_no']."'`'".$this->generate_date($_POST['exp_date'])."'`'".$this->generate_date($_POST['mfgBulkExp'])."'`'".$_POST['lotno']."'`'".$_POST['rad_ana_button']."'`'".$_POST['qc_status']."'`'".$_POST['location_room']."'`'".$_POST['rack']."'`'".$_POST['shelf']."'`'".$_POST['slot']."'`'".$this->slot."'`'0'`'".time()."'`'".$_POST['txtDeliver_Rec_by']."'`'".$remain_qty."'`'".$status_id."'`'".$_POST['supplier_item_no']."'`'".$_POST['chkDateOfMfg']."'`'".$_POST['chkDateOfMfg2']."'`'".$_POST['chkDateOfMfg1']."'`'".$_POST['repackage_date1']."'`'".$_POST['retest1']."'`'".$_POST['retest_date']."'`'".$_POST['repackage_date']."'";
			}

			$edit_fieldname=explode(",",$fieldname);
	        	$edit_value=explode("`",$values);
			$where="where id='$this->material_receive_id'";
			$mod_val=$this->modRec($table,$edit_fieldname,$edit_value,$where);
			$this->saveBoxQty($mode);
			$this->saveCaskInfo($mode);
		}

		$upload_dir=$material_received_dir."/shipping_ticket";
		$field_name='shippingticket';
		$file_name='shippingticket'.$this->material_receive_id;
		$type=array("1" => "image/jpeg", "2" => "image/png", "3" => "image/jpg", "4" => "image/gif","5" => "application/pdf");

		$shippingticket_file_name=$this->upload_file($field_name,$upload_dir,$type,$file_name);

		if($shippingticket_file_name != 1)
		{
			if(!empty($shippingticket_file_name))
			{
				$upload_fields=explode(",","shipping_ticket_image");
				$upload_values=explode(",","'".$shippingticket_file_name."'");
				$where="where id='$this->material_receive_id'";
				$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
			}
		}
		if(isset($_POST['del_shippingticket']))
		{
			$upload_fields=explode(",","shipping_ticket_image");
			$upload_values=explode(",","'1'");
			$where="where id='$this->material_receive_id'";
			$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
		}

		$upload_dir=$material_received_dir."/packing_slip";
		$field_name='packingslip';
		$file_name='packingslip'.$this->material_receive_id;
		$packingslip_file_name=$this->upload_file($field_name,$upload_dir,$type,$file_name);

		if($packingslip_file_name != 1)
		{
			if(!empty($packingslip_file_name))
			{
				$upload_fields=explode(",","packing_slip_image,packing_slip_reference_no");
				$upload_values=explode(",","'".$packingslip_file_name."','".$_POST['packing_slip_referenceno']."'");
				$where="where id='$this->material_receive_id'";
				$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
			}
		}

		if(!empty($_POST['packing_slip_referenceno']))
		{
			$upload_fields=explode(",","packing_slip_reference_no");
			$upload_values=explode(",","'".$_POST['packing_slip_referenceno']."'");
			$where="where id='$this->material_receive_id'";
			$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
		}

		if(isset($_POST['del_packingslip']))
		{
			$upload_fields=explode(",","packing_slip_image,packing_slip_reference_no");
			$upload_values=explode(",","'1','".$_POST['packing_slip_referenceno']."'");
			$where="where id='$this->material_receive_id'";
			$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
		}

		$upload_dir=$material_received_dir."/box_label";
		$field_name='boxlabel';
		$file_name='boxlabel'.$this->material_receive_id;
		$boxlabel_file_name=$this->upload_file($field_name,$upload_dir,$type,$file_name);

		if($boxlabel_file_name != 1)
		{
			if(!empty($boxlabel_file_name))
			{
				$upload_fields=explode(",","box_label_image");
				$upload_values=explode(",","'".$boxlabel_file_name."'");
				$where="where id='$this->material_receive_id'";
				$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
			}
		}

		if(isset($_POST['del_boxlabel']))
		{
			$upload_fields=explode(",","box_label_image");
			$upload_values=explode(",","'1'");
			$where="where id='$this->material_receive_id'";
			$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
		}

	/*  start code block for msds upload   */

	$upload_dir=$material_received_dir."/msds";
	$field_name='msds';
	$file_name='msds'.$this->material_receive_id;
		$msds_file_name=$this->upload_file($field_name,$upload_dir,$type,$file_name);
		if($msds_file_name != 1)
		{
			if(!empty($msds_file_name))
			{
				$upload_fields=explode(",","msds");
				$upload_values=explode(",","'".$msds_file_name."'");
				$where="where id='$this->material_receive_id'";
				$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
			}
		}

		if(isset($_POST['del_msds']))
		{
			$upload_fields=explode(",","msds");
			$upload_values=explode(",","'1'");
			$where="where id='$this->material_receive_id'";
			$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
		}

		/*  end code block for msds upload   */

		$upload_dir=$material_received_dir."/coa";
		$field_name='coa';
		$file_name='coa'.$this->material_receive_id;
		$coa_file_name=$this->upload_file($field_name,$upload_dir,$type,$file_name);
		if($coa_file_name != 1)
		{

			if(!empty($coa_file_name))
			{

				$date=$this->generate_date($_POST['coa_Date']);
				if(!$date)
					$date=" ";
				$sql="update $this->MATERIAL_RECEIVE set coa_image='".$coa_file_name."',coa_date='".$this->generate_date($_POST['coa_Date'])."' where id=".$this->material_receive_id;
				$this->query($sql);


			}

		}

		if(!empty($_POST['coa_Date']))
		{
			$sql="update $this->MATERIAL_RECEIVE set coa_date='".$this->generate_date($_POST['coa_Date'])."' where id=".$this->material_receive_id;
			$this->query($sql);
		}

		if(isset($_POST['del_coa']))
		{
			$date=$this->generate_date($_POST['coa_Date']);
			$upload_values=explode(",","'1','".$_POST['coa_Date']."'");
			$upload_fields=explode(",","coa_image,coa_date");
			$where="where id='$this->material_receive_id'";
			$mod_upload_val=$this->modRec($table,$upload_fields,$upload_values,$where);
		}
		return($this->material_receive_id);
	}
	function saveCaskInfo($mode)
	{

		$table="$this->MATERIAL_RECEIVE_CASK";
		$fieldname="material_receive_id,delivery_box_cond_id,material_id,no_of_casks,cask_number,cask_cond,cask_qty,date";

		if($mode=="add")
		{
			for($num=0;$num<$_POST['txtBox_row_count'];$num++)
			{
				$dbc_id=$_POST['box_cond_id'.$num];
				for($num1=1;$num1<=$_POST['txtCask'.$dbc_id];$num1++)
				{
					$num2=$dbc_id.$num1;
					$values="'".$this->material_receive_id."','".$dbc_id."','".$this->material_id."','".$_POST['txtCask'.$dbc_id]."','".$_POST['cask_name'.$num2]."','".$_POST['Cask_cond'.$num2]."','".$_POST['txtQty'.$num2]."','".time()."'";
					if(!empty($_POST['txtCask'.$dbc_id]))
						$this->insertRec($table,$fieldname,$values);
				}
			}
		}
		if($mode=="edit")
		{
			$edit_fieldname=explode(",","cask_cond,cask_qty");
			$table="$this->MATERIAL_RECEIVE_CASK";

			for($num=0;$num<$_POST['txtBox_row_count'];$num++)
			{
				$dbc_id=$_POST['box_cond_id'.$num];
				for($num1=1;$num1<=$_POST['txtCask'.$dbc_id];$num1++)
				{
					$num2=$dbc_id.$num1;
					$values=array("'".$_POST['Cask_cond'.$num2]."'","'".$_POST['txtQty'.$num2]."'");
					$where="where id='".$_POST['cask_row_no'.$num2]."'";
					if(!empty($_POST['cask_row_no'.$num2]))
					{

						$this->modRec($table,$edit_fieldname,$values,$where);
					}
					else
					{
						$values="'".$this->material_receive_id."','".$dbc_id."','".$this->material_id."','".$_POST['txtCask'.$dbc_id]."','".$_POST['cask_name'.$num2]."','".$_POST['Cask_cond'.$num2]."','".$_POST['txtQty'.$num2]."','".time()."'";

						if(!empty($_POST['txtCask'.$dbc_id]))
						$this->insertRec($table,$fieldname,$values);
					}
				}
			}
		}
	}
	function uploadFile($field_name,$upload_dir)
	{
		global $_FILES;
		$file_name_without_extn=$this->material_code;

		if(!empty($_FILES[$field_name]['name']))
		{
			$ext = strtolower(end(explode('.', $_FILES[$field_name]['name'])));
			$file_name=$file_name_without_extn.".".$ext;
			if($this->upload_file($field_name,$upload_dir,$this->upload_file_type,$file_name)==false)
			{
				return "";
			}
			else
			{
				return $file_name;
			}
		}
	}

	function saveBoxQty($mode="add")
	{
		if($mode=="edit")
		{
			$this->deleteRec("$this->MATERIAL_RECEIVE_QTY","material_receive_id",$this->material_receive_id);
			$this->deleteRec("$this->MATERIAL_RECEIVE_SAMPLE","material_receive_id",$this->material_receive_id);
		}

		$table="$this->MATERIAL_RECEIVE_QTY";
		$fieldname="material_receive_id,total_box,no_pkgs_per_box,total_pkgs,qty_per_pkgs,total_qty,weight_unit,weight_per_pkgs,total_weight,rej_pkgs,reason,good_or_damage,full_or_partial";

		 $values1="'".$this->material_receive_id."','".$_POST['totGoodBox']."','".$_POST['txtPkgs']."','".$_POST['txtGoodPkgs']."','".$_POST['txtqtyPkgs']."','".$_POST['totGoodQty']."','".$_POST['totGoodQtyweight']."','".$_POST['good_full_weight']."','".$_POST['txtGoodWeight']."','".$_POST['good_rejected']."','".$_POST['goodRemark']."','g','f'";

		 $values2="'".$this->material_receive_id."','".$_POST['totGoodBox1']."','".$_POST['txtPkgs1']."','".$_POST['txtGoodPkgs1']."','".$_POST['txtqtyPkgs1']."','".$_POST['totGoodQty1']."','".$_POST['totGoodQtyweight1']."','".$_POST['good_full_weight1']."','".$_POST['txtGoodWeight1']."','".$_POST['good_rejected1']."','".$_POST['goodRemark1']."','g','p'";

		 $values3="'".$this->material_receive_id."','".$_POST['totDamagedBox']."','".$_POST['txtDamagedPkgs']."','".$_POST['txtDMPkgs']."','".$_POST['txtqtyPkgs_damaged']."','".$_POST['totDamagedQty']."','".$_POST['totDamagedQtyweight']."','".$_POST['damaged_full_weight']."','".$_POST['txtDamagedWeight']."','".$_POST['damaged_rejected']."','".$_POST['damagedRemark']."','d','f'";

		$values4="'".$this->material_receive_id."','".$_POST['totDamagedBox1']."','".$_POST['txtDamagedPkgs1']."','".$_POST['txtDMPkgs1']."','".$_POST['txtqtyPkgs_damaged1']."','".$_POST['totDamagedQty1']."','".$_POST['totDamagedQtyweight1']."','".$_POST['damaged_full_weight1']."','".$_POST['txtDamagedWeight1']."','".$_POST['damaged_rejected1']."','".$_POST['damagedRemark1']."','d','p'";

		$insert_id=$this->insertRec($table,$fieldname,$values1);
		$insert_id=$this->insertRec($table,$fieldname,$values2);
		$insert_id=$this->insertRec($table,$fieldname,$values3);
		$insert_id=$this->insertRec($table,$fieldname,$values4);

		$fieldname="material_receive_id,Pkgs_to_Sample,Samples_Pkgs,sample_unit,Total_Samples,lab_visual";
		$values1="'".$this->material_receive_id."','".$_POST['vsamplepack']."','".$_POST['vsample']."','".$_POST['visual_sample_unit']."','".$_POST['vtotsample']."','v'";

		$values2="'".$this->material_receive_id."','".$_POST['lsamplepack']."','".$_POST['lsample']."','".$_POST['lab_sample_unit']."','".$_POST['ltotsample']."','l'";
		$insert_id=$this->insertRec("$this->MATERIAL_RECEIVE_SAMPLE",$fieldname,$values1);
		$insert_id=$this->insertRec("$this->MATERIAL_RECEIVE_SAMPLE",$fieldname,$values2);

	}
}
