<?php
class shipment extends common_class_function
{
	var  $po_no="";
	var  $po_date=0;
	var  $po_id=0;  
	var  $ship_array=array();
	var  $ship_materials=array(); 
	var  $ship_all_array=array();
	var  $ship_damage_array=array();
	var  $ship_good_array=array();
	var  $status=array("Open"=>1,"Sent"=>2,"Partially Received"=>3,"Received"=>4,"Cancelled"=>5,"Closed"=>6);
	var  $qc_status=array("Open"=>1,"Sent"=>2,"Partially Received"=>3,"Received"=>4,"Cancelled"=>5,"Closed"=>6);
	
	
	function shipment() 
	{
		$this->ship_all_array=$this->all_ship_po();
	}

	function get_damaged_ships()
	{
		$ship_damage=$this->all_ship_po();
	
		$ship_damage_new=array();
		if($ship_damage)
		{
			foreach($ship_damage as  $key=>$value)
			{
				if(!empty($value['damaged_box_no']) && $value['damaged_box_no']>"0")
				{
					$ship_damage_new[$value['drid']]['damaged']="y";
				}
				else
				{
					$ship_damage_new[$value['drid']]['damaged']="n";
					
				}
			}
		}
		$key=0;
		if($ship_damage)
		{
			foreach($ship_damage as  $value)
			{
				if($ship_damage_new[$value['drid']]['damaged']=="y") 	$this->ship_damage_array[$key++]=$value;
			}
		}
		return($this->ship_damage_array);
	}
	
	function get_good_ships()
	{
		$ship_damage=$this->all_ship_po();
	
		$ship_damage_new=array();
		if($ship_damage)
		{
			foreach($ship_damage as  $key=>$value)
			{
				
				if(!empty($value['number_of_boxes']) && $value['number_of_boxes']>0)
				{
					
					$ship_damage_new[$value['drid']]['damaged']="n";
				}else{
					$ship_damage_new[$value['drid']]['damaged']="y";
					
				}
			}
		}
		$key=0;
		if($ship_damage)
		{	
			foreach($ship_damage as  $value)
			{
				
				if($ship_damage_new[$value['drid']]['damaged']!="y") 	
				$this->ship_good_array[$key++]=$value;
				
			}
		}
		return($this->ship_good_array);
	}

	function pending_shipments()
	{
		$po_order=$this->select_result_set("$this->PURCHASE_ORDER",""," where po_status_id='2'","*");
		if($po_order)
		{
			foreach($po_order as $value)
			{
				$if_present=$this->select_num_rows("$this->PO_DELIVERY_RECEIVER ",""," where po_id=".$value['id'],"*");
				
				
				if($if_present==0 || $value['is_short']=='1')
				{
					return($this->select_result_set("$this->PURCHASE_ORDER AS po, $this->PO_MATERIALS AS pm, $this->MATERIAL_MASTER AS mm"," order by po.id desc"," where pm.po_id = po.id AND mm.id = pm.material_id AND po.po_status_id='2' And (po.delivery_receive_id='0' OR po.is_short='1')","distinct  po.po_number as ponumber,po.id as poid,po.po_status_id as postatus, mm.material_name as mmname,mm.id as mmid,po.is_short"));
				}
			
			} 
		}
	}
	function received_materials()
	{
	
		return($this->select_result_set("$this->PO_DELIVERY_RECEIVER AS pdr,$this->PURCHASE_ORDER AS po, $this->DELIVERY_RECEIVER AS dr , $this->DELIVERY_BOX_CONDITION AS dbc, $this->MATERIAL_RECEIVE as mr, $this->PO_MATERIALS AS pm, $this->MATERIAL_MASTER AS mm ","order by pdr.id desc"," where pdr.id  = dr.id AND dr.id = dbc.delivery_id AND pm.po_id = pdr.po_id AND pdr.po_id  = po.id AND mm.id = dr.material_id AND dbc.material_id = dr.material_id AND  dbc.delivery_id=mr.delivery_receiver_id and mr.material_master_id=dbc.material_id and mr.material_receive_status_id = '3' AND mm.is_service_charges = 'N'","distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status"));
	}
	function all_ship_po()
	{
		$sql="and 1=1";
		if($_POST["mode"]=="search")
		{
			if(!empty($_POST["txtPO"]))
			{
				$txtPO=$this->escapeSingleQuatation($_POST["txtPO"]);
				$sql .=" and po.po_number='".$txtPO."'";
			}
			if(!empty($_POST["vendor"]))
			{
				$vendor=$this->escapeSingleQuatation($_POST["vendor"]);
				$sql .=" and vm.vendor_name like '%".$vendor."%'";
			}
			if(!empty($_POST["material"]))
			{
				$material=$this->escapeSingleQuatation($_POST["material"]);
				$sql .=" and mm.material_name like '%".$material."%'";
			}
			if(!empty($_POST["search_material_id"]))
			{
				$search_material_id=$this->escapeSingleQuatation($_POST["search_material_id"]);
				$sql .=" and mm.id='".$search_material_id."'";
			}
			if(!empty($_POST["search_mat_code"]))
			{
				$mat_code=$this->escapeSingleQuatation(trim($_POST["search_mat_code"]));
				$sql .=" and mr.material_code like '%".$mat_code."%'";
			}
		}
		if(isset($_GET['year']) && !empty($_GET['year'])){
		$yearDate=$_GET['year']."-01-01 00:00:01";
			$sql .= " and pdr.receive_date between ".strtotime($yearDate)." and ".strtotime(date('Y-m-d H:i:s'));
		}
		else{
			if(!$_POST)
			{
			$sql .= " and pdr.receive_date between ".strtotime(date('Y-01-01 00:00:01'))." and ".strtotime(date('Y-m-d H:i:s'));
			}
		}
		return($this->select_result_set("$this->PO_DELIVERY_RECEIVER AS pdr,$this->PURCHASE_ORDER AS po, $this->DELIVERY_RECEIVER AS dr ,$this->MATERIAL_RECEIVE as mr, $this->PO_MATERIALS AS pm, $this->MATERIAL_MASTER AS mm,$this->VENDOR_MASTER vm,$this->COSTBASIS_MASTER cbm ","order by pdr.id desc"," where pdr.id  = dr.id
		AND pm.po_id = pdr.po_id
		AND pdr.id=mr.delivery_receiver_id 
		AND pdr.po_id  = po.id
		AND pm.material_id = mm.id
		AND cbm.id=pm.cost_basis_id
		AND vm.id=po.vendor_id
		AND pdr.material_receive='Y'
		AND mm.id = dr.material_id 
		AND mm.is_service_charges = 'N' ".$sql,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,mr.material_code,po.vendor_id,po.order_date,vm.vendor_name,pm.qty_ordered,cbm.name,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty"));
	}

	function all_partial_ship_po()
	{
		$sql="and 1=1";
		if(!empty($_POST["txtPO"]))
		{
			$txtPO=$this->escapeSingleQuatation($_POST["txtPO"]);
			$sql .=" and po.po_number='".$txtPO."'";
		}
		if(!empty($_POST["vendor"]))
		{
			$vendor=$this->escapeSingleQuatation($_POST["vendor"]);
			$sql .=" and vm.vendor_name like '%".$vendor."%'";
		}
		if(!empty($_POST["material"]))
		{
			$material=$this->escapeSingleQuatation($_POST["material"]);
			$sql .=" and mm.material_name like '%".$material."%'";
		}
		if(!empty($_POST["search_material_id"]))
		{
			$search_material_id=$this->escapeSingleQuatation($_POST["search_material_id"]);
			$sql .=" and mm.id='".$search_material_id."'";
		}
		if(!empty($_POST["search_mat_code"]))
		{
			$mat_code=$this->escapeSingleQuatation(trim($_POST["search_mat_code"]));
			$sql .=" and mr.material_code='".$mat_code."'";
		}
	
		$total_data = $this->select_result_set("$this->PO_DELIVERY_RECEIVER AS pdr,$this->PURCHASE_ORDER AS po, $this->DELIVERY_RECEIVER AS dr ,$this->MATERIAL_RECEIVE as mr, $this->PO_MATERIALS AS pm, $this->MATERIAL_MASTER AS mm,$this->VENDOR_MASTER vm,$this->COSTBASIS_MASTER cbm ","order by pdr.id desc"," where pdr.id  = dr.id
		AND pm.po_id = pdr.po_id
		AND pdr.id=mr.delivery_receiver_id 
		AND pdr.po_id  = po.id
		AND pm.material_id = mm.id
		AND cbm.id=pm.cost_basis_id
		AND vm.id=po.vendor_id
		AND pdr.material_receive='Y'
		AND mm.id = dr.material_id 
		AND mm.is_service_charges = 'N' ".$sql,"distinct  po.po_number as ponumber,po.id as poid,mr.material_master_id as material_receive_mat_id, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,po.vendor_id,mr.material_code,po.vendor_id,po.order_date,vm.vendor_name,pm.qty_ordered,cbm.name,mr.qty_rejected,mr.qty_accepted,mr.qty_received,mr.inventory_qty");
		
		$partial_data = $this->partially_received_array($total_data);
		return($partial_data);
	}

	function partially_received_array($data)
	{
		if(!empty($data))
		{
			$new_data=array();
		
			foreach($data as  $key=>$value)
			{
				if($value['qty_ordered'] > $value['qty_received'])
				{
					$value['qty_remaining'] =($value['qty_ordered'] -$value['qty_received']);
					$new_data[] = $value;
				}
			}
		}
		return($new_data);
	}

	function all_pending_shipment()
	{
		$sql="and 1=1";
		if($_POST["mode"]=="search")
		{
			if(!empty($_POST["txtPO"]))
			{
				$txtPO=$this->escapeSingleQuatation($_POST["txtPO"]);
				$sql .=" and po.po_number='".$txtPO."'";
			}
			if(!empty($_POST["vendor"]))
			{
				$vendor=$this->escapeSingleQuatation($_POST["vendor"]);
				$sql .=" and vm.vendor_name like '%".$vendor."%'";
			}
			if(!empty($_POST["material"]))
			{
				$material=$this->escapeSingleQuatation($_POST["material"]);
				$sql .=" and mm.material_name like '%".$material."%'";
			}
			if(!empty($_POST["search_material_id"]))
			{
				$search_material_id=$this->escapeSingleQuatation($_POST["search_material_id"]);
				$sql .=" and mm.id='".$search_material_id."'";
			}
		}
		
		if(isset($_GET['year']) && !empty($_GET['year'])){
		$yearDate=$_GET['year']."-01-01 00:00:01";
			$sql .= " and pdr.receive_date between ".strtotime($yearDate)." and ".strtotime(date('Y-m-d H:i:s'));
		}
		else{
			if(!$_POST)
			{
			$sql .= " and pdr.receive_date between ".strtotime(date('Y-01-01 00:00:01'))." and ".strtotime(date('Y-m-d H:i:s'));
			}
		}

		return($this->select_result_set("$this->PO_DELIVERY_RECEIVER AS pdr,$this->PURCHASE_ORDER AS po, $this->DELIVERY_RECEIVER AS dr,$this->MATERIAL_MASTER AS mm ,$this->VENDOR_MASTER vm,$this->PO_MATERIALS pm,$this->COSTBASIS_MASTER cbm","order by pdr.id desc"," where pdr.id  = dr.id
		AND pdr.po_id  = po.id
		AND pm.po_id=po.id
		AND pm.material_id= dr.material_id
		AND po.vendor_id=vm.id
		AND cbm.id=pm.cost_basis_id
		AND pdr.material_receive='N'
		AND mm.id = dr.material_id 
		AND mm.is_service_charges = 'N' ".$sql,"distinct  po.po_number as ponumber,po.id as poid, pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,po.vendor_id,po.order_date,vm.vendor_name,pm.qty_ordered,cbm.name"));
	}

	function all_free_ship()
	{
		$str="";
		if(isset($_GET['year']) && !empty($_GET['year'])){
		$yearDate=$_GET['year']."-01-01 00:00:01";
			$str .= " and pdr.receive_date between ".strtotime($yearDate)." and ".strtotime(date('Y-m-d H:i:s'));
		}
		else{
			if(!$_POST)
			{
			$str .= " and pdr.receive_date between ".strtotime(date('Y-01-01 00:00:01'))." and ".strtotime(date('Y-m-d H:i:s'));
			}
		}
		if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["mode"]) && $_POST["mode"] == "search")
		{
			if(!empty($_POST["vendor_idval"]))
			{
				$str .=" and vm.id = '$_POST[vendor_idval]'";
			}
			if(!empty($_POST["material_idval"]))
			{
				$str .=" and mm.id = '$_POST[material_idval]'";
			}
			if(!empty($_POST["search_material_id"]))
			{
				$str .=" and mm.id = '$_POST[search_material_id]%'";
			}
			if(!empty($_POST["search_mat_code"]))
			{
				$str .=" and mr.material_code LIKE '%$_POST[search_mat_code]%'";
			}
			$_SESSION["search"] = $str;
			
		}
		if(isset($_SESSION["search"]))
		{
			$str = $_SESSION["search"];
		}
		return($this->select_result_set("$this->PO_DELIVERY_RECEIVER AS pdr, $this->DELIVERY_RECEIVER AS dr, $this->MATERIAL_RECEIVE as mr , $this->MATERIAL_MASTER AS mm,$this->VENDOR_MASTER vm ","order by pdr.id desc"," where pdr.id  = dr.id AND  pdr.id=mr.delivery_receiver_id  AND mr.material_master_id=mm.id AND mr.vendor_id=vm.id AND pdr.free_delivery='1' AND mm.is_service_charges = 'N' $str","distinct pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,mr.material_receive_status_id,mr.id as mmrid,mr.material_code,mr.qc_status,pdr.vendor_id,pdr.free_delivery_code,pdr.receive_date as pdrdate,dr.id AS drid,vm.vendor_name,pdr.free_delivery_code,pdr.vendor_id"));
	
	}

	function all_free_pending_ship()
	{
		$str="";
		if(isset($_GET['year']) && !empty($_GET['year'])){
		$yearDate=$_GET['year']."-01-01 00:00:01";
			$str .= " and pdr.receive_date between ".strtotime($yearDate)." and ".strtotime(date('Y-m-d H:i:s'));
		}
		else{
			if(!$_POST)
			{
			$str .= " and pdr.receive_date between ".strtotime(date('Y-01-01 00:00:01'))." and ".strtotime(date('Y-m-d H:i:s'));
			}
		}
		if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["mode"]) && $_POST["mode"] == "search")
		{
			if(!empty($_POST["vendor_idval"]))
			{
				$str .=" and vm.id = '$_POST[vendor_idval]'";
			}
			if(!empty($_POST["material_idval"]))
			{
				$str .=" and mm.id = '$_POST[material_idval]'";
			}
			if(!empty($_POST["search_material_id"]))
			{
				$str .=" and mm.id = '$_POST[search_material_id]%'";
			}
			
		}
		
		return($this->select_result_set("$this->PO_DELIVERY_RECEIVER AS pdr, $this->DELIVERY_RECEIVER AS dr,$this->MATERIAL_MASTER AS mm ,$this->VENDOR_MASTER vm","order by pdr.id desc"," where pdr.id  = dr.id AND pdr.vendor_id=vm.id AND pdr.material_receive='N' AND pdr.free_delivery='1' AND mm.id = dr.material_id AND mm.is_service_charges = 'N' $str","distinct pdr.po_id AS pdrid, mm.material_name as mmname,mm.id as mmid,pdr.receive_date as pdrdate,dr.id AS drid,vm.vendor_name,pdr.free_delivery_code,pdr.vendor_id"));
	}
}//*************************    END OF CLASS
