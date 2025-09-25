<?php
class inventory extends common_class_function{


	var  $sample_info=array();
	
	function inventory($mode="main")
	{
		if($mode=="main")
		{

			$sample_info=$this->getBasicInfo($mode);
		}
		elseif($mode=="search")
		{
			//$this->last_insert_id=$last_id;
			$this->sample_info=$this->getBasicInfo($mode);
		}
			
	}
	
	function getBasicInfo($mode="main")
	{
		
		if($mode=="main")
		{
			
			$table="$this->MATERIAL_RECEIVE as mr,$this->MATERIAL_MASTER as mm,$this->VENDOR_MASTER as vm,$this->PURCHASE_ORDER as po,$this->PO_MATERIALS as pms,$this->COSTBASIS_MASTER as cbm,$this->VENDOR_MATERIALS as vms";
			$where=" where mr.material_master_id=mm.id and mr.vendor_id=vm.id and po.id=mr.po_id and po.id=pms.po_id and mm.id=pms.material_id and cbm.id=pms.cost_basis_id and vms.material_master_id=mm.id and vms.vendor_id=vm.id";
			$field_name="mm.material_name as mmname,vm.vendor_name as vmname,mr.qty_received as mrqty,mr.material_code,mr.po_id,pms.qty_ordered,cbm.name,mr.id as mrid,vm.id as vmid,mm.id as mmid,vms.id as vmsid";
			return($this->select_result_set($table,"",$where,$field_name));
			
		}
		elseif($mode=="search")
		{
			
				$table="$this->MATERIAL_RECEIVE as mr,$this->MATERIAL_MASTER as mm,$this->VENDOR_MASTER as vm,$this->PURCHASE_ORDER as po,$this->PO_MATERIALS as pms,$this->COSTBASIS_MASTER as cbm,$this->VENDOR_MATERIALS as vms";
				$where=" where mr.material_master_id=mm.id and mr.vendor_id=vm.id and mr.qc_status='".$_POST['action_id']."' and po.id=mr.po_id and po.id=pms.po_id and mm.id=pms.material_id and cbm.id=pms.cost_basis_id and vms.material_master_id=mm.id and vms.vendor_id=vm.id";
				$field_name="mm.material_name as mmname,vm.vendor_name as vmname,mr.qty_received as mrqty,mr.material_code,po.id,pms.qty_ordered,cbm.name,mr.id as mrid,vm.id as vmid,mm.id as mmid,vms.id as vmsid";
				return($this->select_result_set($table,"",$where,$field_name));
			
		
		}
		//return($this->select_single_rs($table_name,$field_name,$where));
	}
	
	
	

}
