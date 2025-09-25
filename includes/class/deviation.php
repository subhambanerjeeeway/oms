<?php
class deviation extends common_class_function
{  
	var $result_obj = array();
	
	public function __construct()
	{
	}
	
	public function getAllDeviationList($whereclause="")
	{
		$table_name="$this->QC_DEVIATION_INFO as qdi,$this->QC_BASIC_INFO as qbm,$this->MATERIAL_RECEIVE as mr";
		$field_name=" qdi.id as id, qdi.deviation_log as deviation_log , qdi.qc_id as qc_id, qdi.date as date, qdi.record_of_events as record_of_events, qdi.investigation_by as investigation_by, qdi.approve as approve, qdi.approved_by as approved_by, qdi.approved_on as approved_on, qbm.material_code as material_code, mr.po_id as po_id, mr.id as mrid, mr.material_master_id as mmid, mr.delivery_receiver_id as delivery_receiver_id";
		
		$where="where qdi.qc_id = qbm.id and mr.material_code = qbm.material_code ".$whereclause;
		$result_set = $this->select_result_set($table_name,"",$where,$field_name);
		$this->result_obj = $result_set;
	}
}
