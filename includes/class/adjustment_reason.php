<?php
class adjustment_reason extends common_class_function
{  
	var $result_obj =  array();

	function adjustment_reason()
	{
	}
	
	
	function historyReasonList($id="")
	{
		$str = "Where 1=1";
		if($id != "")
		{
			$str .= " and shr.reason_id = ".mysql_escape_string($id)." ";
		}
		$data = $this->select_result_set("$this->STOCK_HISTORY_REASON as shr ","",$str,"*");
		$this->result_obj = $data;
	}
	
	function insertHistoryReason($reason,$status)
	{
		$sql = "insert into stock_history_reason (`reason_id`, `reason`,`is_active`) 
		values(null,'$reason','$status' )";
		
		$this->query($sql);
	}
	
	function editHistoryReason($editid,$editreason,$editstatus)
	{
		$sql = "UPDATE stock_history_reason
			SET reason='$editreason', is_active='$editstatus'
			WHERE reason_id=$editid";
		
		$this->query($sql);
	}
	
	function delHistoryReason($id)
	{
		$sql = "delete from stock_history_reason
			where reason_id = $id limit 1";
			
		$this->query($sql);
	}
}
