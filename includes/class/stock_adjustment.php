<?php
class stock_adjustment extends common_class_function
{  
	var $result_obj =  array();
	var $result_obj_cnt =  '';

	function stock_adjustment()
	{
	}
	
	function prodctionStockMaterial($mat_code='')
	{
		$str='';
		if(!empty($mat_code))
		$str =" AND mr.material_code = '".$mat_code."'";
				
		/*$data = $this->select_result_set("$this->MATERIAL_RECEIVE as mr left join $this->PURCHASE_ORDER as po on mr.po_id=po.id left join $this->PO_MATERIALS pm on pm.po_id=po.id left join $this->COSTBASIS_MASTER cbm on cbm.id=pm.cost_basis_id join $this->VENDOR_MASTER AS vm on vm.id=mr.vendor_id,$this->PO_DELIVERY_RECEIVER AS pdr, $this->DELIVERY_RECEIVER AS dr ,$this->MATERIAL_MASTER AS mm, $this->QC_STATUS AS qst ","","where mr.material_master_id=mm.id  
						and pdr.id  = dr.id
						and pm.material_id=mm.id
						and pdr.id=mr.delivery_receiver_id 
						and mr.qc_status = qst.id
						and mr.qc_status = 6 ".$str,"distinct mr.material_code, mm.id as mmid,mm.material_name,mr.qty_accepted,cbm.name as unit_type, mr.inventory_qty as qty_in_stock, mr.in_production_qty, vm.id as vendor_id, vm.vendor_name");*/
		
		$data = $this->select_result_set("$this->MATERIAL_RECEIVE as mr
left join $this->PURCHASE_ORDER AS po ON mr.po_id=po.id
left join $this->PO_DELIVERY_RECEIVER AS pdr ON pdr.id=mr.delivery_receiver_id
left join $this->DELIVERY_RECEIVER AS dr ON dr.id=pdr.id 
left join $this->MATERIAL_MASTER AS mm ON mm.id=mr.material_master_id
left join $this->VENDOR_MASTER AS vm ON vm.id=mr.vendor_id
left join $this->QC_STATUS AS qst ON qst.id=mr.qc_status
left join $this->PO_MATERIALS AS pom ON pom.po_id = po.id
left join $this->VENDOR_MATERIALS AS vmm ON vmm.material_master_id = mr.material_master_id,$this->COSTBASIS_MASTER AS cbm","","where
vmm.vendor_id=mr.vendor_id AND ((cbm.id=pom.cost_basis_id and pom.material_id=mr.material_master_id) OR cbm.id=vmm.fix_costBasis_unit) AND mr.material_master_id=mm.id and mr.qc_status = 6 ".$str,"distinct mr.material_code, mm.id as mmid,mm.material_name,mr.qty_accepted,cbm.name as unit_type, mr.inventory_qty as qty_in_stock, mr.in_production_qty, vm.id as vendor_id, vm.vendor_name");

		$this->result_obj = $data;
	}
	
	function historyReason()
	{
		$this->result_obj = $this->select_result_set("$this->STOCK_HISTORY_REASON as shr ","","Where shr.is_active='Y'","*");
		//$this->result_obj = $data;
	}
	
	function insertStockHistory($mat_code, $mat_name, $vendor_id, $unit_type, $qty_accepted, $new_qty_in_stk, $status, $change,$reason,$batchcode,$reason_by, $comment )
	{
		$sql = "insert into stock_history_master (`stock_history_id`, `material_code`,`material_name`,`vendor_id`,`unit_type`,`last_qty_in_stock`,`new_qty_in_stock`,`change_status`,`change`,`reason_id`,`batch_code`,`reason_by`,`reason_date`,`comment`,`is_active`) 
		values(null,'$mat_code','$mat_name',$vendor_id, '$unit_type', '$qty_accepted', '$new_qty_in_stk','$status', '$change','$reason','$batchcode','$reason_by', ".time().", '$comment','Y' )";
		
		$this->query($sql);
	}
	function updateMaterialReceive($mat_code,$new_qty_in_stk)
	{
		$table = "$this->MATERIAL_RECEIVE";
		$fields = array("inventory_qty");
		$values = array($new_qty_in_stk);
		$cond_val = $mat_code;
		$field_name = "material_code";
		
		$this->updateRec($table,$fields,$values,$cond_val,$field_name);
	}
	
	function listStockHistory($mat_code="", $stock_history_id="", $material_name="", $vendor_name="", $material_id="", $batch_code="")
	{	//for search
		//$batch_code='R200641';
		$str='';
		if(!empty($batch_code))
			$str .=" AND shm.batch_code like '".mysql_escape_string($batch_code)."%'";
		if(!empty($mat_code))
			$str .=" AND shm.material_code like '".mysql_escape_string($mat_code)."%'";
		if(!empty($stock_history_id))
			$str .=" AND shm.stock_history_id = ".mysql_escape_string($stock_history_id)." ";
		if(!empty($material_id))
			$str .=" AND mr.material_master_id = '".mysql_escape_string($material_id)."'";
		if(!empty($material_name))
			$str .=" AND shm.material_name like '".mysql_escape_string($material_name)."%'";
		if(!empty($vendor_name))
			$str .=" AND vm.vendor_name like '".mysql_escape_string($vendor_name)."%'";

		if(empty($batch_code) && empty($mat_code) && empty($stock_history_id) && empty($material_id) && empty($vendor_name) ){
			$str .=" AND shm.reason_date >='1577836800'";
		}	
		
		//end for search
		$data = $this->select_result_set("$this->STOCK_HISTORY_MASTER as shm, $this->STOCK_HISTORY_REASON as shr, $this->VENDOR_MASTER as vm,$this->MATERIAL_RECEIVE mr"," ORDER BY shm.stock_history_id desc","where shm.reason_id=shr.reason_id and shm.vendor_id = vm.id and mr.material_code = shm.material_code and mr.vendor_id=shm.vendor_id and shm.is_active = 'Y'".$str,"shm.stock_history_id,mr.material_master_id as material_id,shm.material_code,shm.material_name,shm.vendor_id,vm.vendor_name,shm.unit_type, shm.last_qty_in_stock, shm.new_qty_in_stock, shm.change_status, shm.change, shm.reason_id, shr.reason, shm.batch_code, shm.reason_by, shm.reason_date, shm.comment");
		$this->result_obj = $data;
	}
	function listStockHistoryCount($mat_code="", $stock_history_id="", $material_name="", $vendor_name="", $material_id="", $batch_code="")
	{	//for search
		$str='';
		if(!empty($batch_code))
			$str .=" AND shm.batch_code like '".mysql_escape_string($batch_code)."%'";
		if(!empty($mat_code))
			$str .=" AND shm.material_code like '".mysql_escape_string($mat_code)."%'";
		if(!empty($stock_history_id))
			$str .=" AND shm.stock_history_id = ".mysql_escape_string($stock_history_id)." ";
		if(!empty($material_id))
			$str .=" AND mr.material_master_id = '".mysql_escape_string($material_id)."'";
		if(!empty($material_name))
			$str .=" AND shm.material_name like '".mysql_escape_string($material_name)."%'";
		if(!empty($vendor_name))
			$str .=" AND vm.vendor_name like '".mysql_escape_string($vendor_name)."%'";

			if(empty($batch_code) && empty($mat_code) && empty($stock_history_id) && empty($material_id) && empty($vendor_name) ){
				$str .=" AND shm.reason_date >='1577836800'";
			}		
		//end for search
		$data = $this->select_result_set("$this->STOCK_HISTORY_MASTER as shm, $this->STOCK_HISTORY_REASON as shr, $this->VENDOR_MASTER as vm,$this->MATERIAL_RECEIVE mr","","where shm.reason_id=shr.reason_id and shm.vendor_id = vm.id and mr.material_code = shm.material_code and mr.vendor_id=shm.vendor_id and shm.is_active = 'Y'".$str," COUNT(*) AS cnt ");
		$this->result_obj_cnt = $data[0]['cnt'];
	}
}