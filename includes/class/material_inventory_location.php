<?php

class material_inventory_location extends common_class_function
{ 

	public  $mat_id=0;  
	public  $status=array("Received"=>1,"cenceled"=>2);
	public  $err;

	function save_rooms($mode)
	{
		if($mode=="add")
		{
			$prevRoomArray=$this->select_single_rs($this->INVENTORY_ROOM,$field_name="*",$where="ORDER BY id DESC");
			$alphabetArray=$this->getAlphabet();

			$key_id=array_search($prevRoomArray['room_name'],$alphabetArray);
			$next_alphabet=$alphabetArray[($key_id+1)];

			$fieldname="room_name,rack_count,modified_on,is_active,modified_by";
			$value="'".$next_alphabet."','0',".time().",'1','".mysql_real_escape_string($_SESSION['loginname'])."'";
			$this->room_id=$this->insertRec("$this->INVENTORY_ROOM",$fieldname,$value);
			

			return ($this->room_id);
		}
		elseif($mode=="delete")
		{
			$this->room_id=$this->deleteRec($this->INVENTORY_ROOM,"id",$_REQUEST['id']);//delete the room
			$this->rack_id=$this->deleteRec($this->INVENTORY_RACK,"roomid",$_REQUEST['id']);//delete the rack
			$this->section_id=$this->deleteRec($this->INVENTORY_SECTION,"roomid",$_REQUEST['id']);//delete the section
			$this->row_id=$this->deleteRec($this->INVENTORY_ROW,"roomid",$_REQUEST['id']);//delete the row
			$this->col_id=$this->deleteRec($this->INVENTORY_COLUMN,"roomid",$_REQUEST['id']);//delete the row
			$this->cell_id=$this->deleteRec($this->INVENTORY_CELL,"roomid",$_REQUEST['id']);//delete the cell
			return($this->room_id);
		}
	}
	function save_racks($mode)
	{
		
		if($mode=="add")
		{
			
			/***********************Update the Rack No In Rooms Table*****************/
			$fields[0]="rack_count";
			$values[0]="rack_count+1";
			$field_name="id";
			$cond_val=$_REQUEST['roomid'];

			$this->updateRec($this->INVENTORY_ROOM,$fields,$values,$cond_val,$field_name);
			/***********************Update the Rack No In Rooms Table*****************/
			
			/***********************Insert Into Racks Table*****************/
			$prevRackArray=$this->select_single_rs($this->INVENTORY_RACK,$field_name="*",$where="WHERE roomid='".$_REQUEST['roomid']."' ORDER BY id DESC");

			$fieldname="roomid,rack_number,rack_name,row_count,modified_by,modified_on,is_active";
			$value="'".mysql_real_escape_string($_REQUEST['roomid'])."','".($prevRackArray['rack_number']+1)."','".mysql_real_escape_string($_REQUEST['rack_name'])."',0,'".mysql_real_escape_string($_SESSION['loginname'])."',".time().",'1'";

			$this->rack_id=$this->insertRec("$this->INVENTORY_RACK",$fieldname,$value);
			$this->generate_error(3);
			/***********************Insert Into Racks Table*****************/
			
			return($this->rack_id);
		}
		elseif($mode=="delete")
		{
			/***********************Update the Rack No In Rooms Table*****************/
				$fields[0]="rack_count";
				$values[0]="rack_count-1";
				$field_name="id";
				$cond_val=$_REQUEST['roomid'];

				$this->updateRec($this->INVENTORY_ROOM,$fields,$values,$cond_val,$field_name);
			/***********************Update the Rack No In Rooms Table*****************/

			$this->rack_id=$this->deleteRec($this->INVENTORY_RACK,"id",$_REQUEST['id']);//delete the rack
			
			$this->row_id=$this->deleteRec($this->INVENTORY_ROW,"rackid",$_REQUEST['id']);//delete the row
			$this->col_id=$this->deleteRec($this->INVENTORY_COLUMN,"rackid",$_REQUEST['id']);//delete the column
			$this->cell_id=$this->deleteRec($this->INVENTORY_CELL,"rackid",$_REQUEST['id']);//delete the cell
			return($this->rack_id);
		}
	}
	function save_sections($mode)
	{
		if($mode=="add")
		{
			
			/***********************Update the Section No In Rack Table*****************/
			$fields[0]="section_count";
			$values[0]="section_count+1";
			$field_name="id";
			$cond_val=$_REQUEST['rackid'];

			$this->updateRec($this->INVENTORY_RACK,$fields,$values,$cond_val,$field_name);
			/***********************Update the Section No In Rack Table*****************/
			
			/***********************Insert Into Section Table*****************/
			$prevSectionArray=$this->select_single_rs($this->INVENTORY_SECTION,$field_name="*",$where="WHERE roomid='".$_REQUEST['roomid']."' AND rackid='".$_REQUEST['rackid']."' ORDER BY id DESC");
			$alphabetArray=$this->getAlphabet();
			$key_id=array_search($prevSectionArray['section_name'],$alphabetArray);
			$next_alphabet=$alphabetArray[($key_id+1)];

			$fieldname="roomid,rackid,section_name,row_no_count,modified_by,modified_on,is_active";
			$value="'".$_REQUEST['roomid']."','".$_REQUEST['rackid']."','".$next_alphabet."',0,'".mysql_real_escape_string($_SESSION['loginname'])."',".time().",'1'";

			$this->section_id=$this->insertRec("$this->INVENTORY_SECTION",$fieldname,$value);
			$this->generate_error(3);
			/***********************Insert Into Section Table*****************/
			return($this->section_id);
		}
		elseif($mode=="delete")
		{
			/***********************Update the Rack No In Rack Table*****************/
				$fields[0]="section_count";
				$values[0]="section_count-1";
				$field_name="id";
				$cond_val=$_REQUEST['rackid'];

				$this->updateRec($this->INVENTORY_RACK,$fields,$values,$cond_val,$field_name);
			/***********************Update the Rack No In Rack Table*****************/

			$this->section_id=$this->deleteRec($this->INVENTORY_SECTION,"id",$_REQUEST['id']);//delete the section
			$this->row_id=$this->deleteRec($this->INVENTORY_ROW,"sectionid",$_REQUEST['id']);//delete the row
			$this->col_id=$this->deleteRec($this->INVENTORY_COLUMN,"sectionid",$_REQUEST['id']);//delete the column
			$this->cell_id=$this->deleteRec($this->INVENTORY_CELL,"sectionid",$_REQUEST['id']);//delete the cell
			return($this->section_id);
		}
	}
	function save_rows($mode)
	{
		if($mode=="add")
		{
			/***********************Update the Row No In sections Table*****************/
			$fields[0]="row_count";
			$values[0]="row_count+1";
			$field_name="id";
			$cond_val=$_REQUEST['rackid'];

			$this->updateRec($this->INVENTORY_RACK,$fields,$values,$cond_val,$field_name);
			/***********************Update the Row No In sections Table*****************/
			
			/***********************Insert Into Section Table*****************/
			$prevRowArray=$this->select_single_rs($this->INVENTORY_ROW,$field_name="*",$where="WHERE roomid='".$_REQUEST['roomid']."' AND rackid='".$_REQUEST['rackid']."' ORDER BY id DESC");
			
			$alphabetArray=$this->getAlphabet();
			$next_alphabet=$alphabetArray[($prevRowArray['row_number']+1)];
			
			$fieldname="roomid,rackid,row_number,row_name,column_count,modified_by,modified_on,is_active";
			$value="'".$_REQUEST['roomid']."','".$_REQUEST['rackid']."','".($prevRowArray['row_number']+1)."','".$next_alphabet."',0,'".mysql_real_escape_string($_SESSION['loginname'])."',".time().",'1'";

			$this->row_id=$this->insertRec("$this->INVENTORY_ROW",$fieldname,$value);
			$this->generate_error(3);
			/***********************Insert Into Section Table*****************/
			return($this->row_id);
		
		}
		elseif($mode=="delete")
		{
			/***********************Update the Row No In sections Table*****************/
				$fields[0]="row_count";
				$values[0]="row_count-1";
				$field_name="id";
				$cond_val=$_REQUEST['rackid'];

				$this->updateRec($this->INVENTORY_RACK,$fields,$values,$cond_val,$field_name);
			/***********************Update the Row No In sections Table*****************/
			
			$this->row_id=$this->deleteRec($this->INVENTORY_ROW,"id",$_REQUEST['id']);//delete the row
			$this->col_id=$this->deleteRec($this->INVENTORY_COLUMN,"rowid",$_REQUEST['id']);//delete the row
			$this->cell_id=$this->deleteRec($this->INVENTORY_CELL,"rowid",$_REQUEST['id']);//delete the cell
			
			return($this->row_id);
		}
	}
	function save_cols($mode)
	{
		if($mode=="add")
		{
			/***********************Update the col no In Row Table*****************/
			$fields[0]="column_count";
			$values[0]="column_count+1";
			$field_name="id";
			$cond_val=$_REQUEST['rowid'];

			$this->updateRec($this->INVENTORY_ROW,$fields,$values,$cond_val,$field_name);
			/***********************Update the col no In Row Table*****************/
			
			/***********************Insert Into Column Table*****************/
			$prevColArray=$this->select_single_rs($this->INVENTORY_COLUMN,$field_name="*",$where=" WHERE roomid='".$_REQUEST['roomid']."' AND rackid='".$_REQUEST['rackid']."'  AND rowid='".$_REQUEST['rowid']."' ORDER BY id DESC");

			$alphabetArray = $this->getAlphabet();
			$key_id = array_search($prevColArray['column_name'],$alphabetArray);
			$next_alphabet = $alphabetArray[($key_id+1)];

			$fieldname="roomid,rackid,rowid,column_number,modified_by,modified_on,is_active,column_name";
			$value="'".$_REQUEST['roomid']."','".$_REQUEST['rackid']."','".$_REQUEST['rowid']."','".($prevColArray['column_number']+1)."','".mysql_real_escape_string($_SESSION['loginname'])."',".time().",'1','$next_alphabet'";

			$this->col_id=$this->insertRec("$this->INVENTORY_COLUMN",$fieldname,$value);
			$this->generate_error(3);
			/***********************Insert Into Column Table*****************/

			/***********************Update the Column Table*****************/
			$loc_id_num=$this->getLocIdentifiNo($this->col_id);
			$fields[0]="loc_id_num";
			$values[0]="'".$loc_id_num."'";
			$field_name="id";
			$cond_val=$this->col_id;

			$this->updateRec($this->INVENTORY_COLUMN,$fields,$values,$cond_val,$field_name);		
			/***********************Update the Column Table*****************/
			return($this->col_id);
			
		}
		elseif($mode=="delete")
		{
			/***********************Update the col no In Row Table*****************/
				$fields[0]="column_count";
				$values[0]="column_count-1";
				$field_name="id";
				$cond_val=$_REQUEST['rowid'];

				$this->updateRec($this->INVENTORY_ROW,$fields,$values,$cond_val,$field_name);
			/***********************Update the col no In Row Table*****************/
			$this->col_id=$this->deleteRec($this->INVENTORY_COLUMN,"id",$_REQUEST['id']);//delete the column
			$this->cell_id=$this->deleteRec($this->INVENTORY_CELL,"columnid",$_REQUEST['id']);//delete the cell
			
			return($this->col_id);
		}
	}
	function save_cells($mode)
	{
		if($mode=="add")
		{
			/***********************Update the col no In Row Table*****************/
			$fields[0]="cell_count";
			$values[0]="cell_count+1";
			$field_name="id";
			$cond_val=$_REQUEST['colid'];

			$this->updateRec($this->INVENTORY_COLUMN,$fields,$values,$cond_val,$field_name);
			/***********************Update the col no In Row Table*****************/
			
			/***********************Insert Into Cell Table*****************/
			$prevCellArray=$this->select_single_rs($this->INVENTORY_CELL,$field_name="*",$where=" WHERE roomid='".$_REQUEST['roomid']."' AND rackid='".$_REQUEST['rackid']."' AND rowid='".$_REQUEST['rowid']."' AND columnid='".$_REQUEST['colid']."' ORDER BY id DESC");


			$alphabetArray=$this->getAlphabet();
			$key_id=array_search($prevCellArray['cell_name'],$alphabetArray);
			$next_alphabet=$alphabetArray[($key_id+1)];

			$fieldname="roomid,rackid,rowid,columnid,cell_name,modified_by,modified_on,is_active";
			$value="'".$_REQUEST['roomid']."','".$_REQUEST['rackid']."','".$_REQUEST['rowid']."','".$_REQUEST['colid']."','".$next_alphabet."','".mysql_real_escape_string($_SESSION['loginname'])."',".time().",'1'";

			$this->cell_id=$this->insertRec("$this->INVENTORY_CELL",$fieldname,$value);
			$this->generate_error(3);
			/***********************Insert Into Cell Table*****************/

			/***********************Update the Column Table*****************/
			$loc_id_num=$this->getLocIdentifiNo($this->cell_id);
			$fields[0]="loc_id_num";
			$values[0]="'".$loc_id_num."'";
			$field_name="id";
			$cond_val=$this->cell_id;

			$this->updateRec($this->INVENTORY_CELL,$fields,$values,$cond_val,$field_name);		
			/***********************Update the Column Table*****************/
			return($this->cell_id);
			
		}
		elseif($mode=="delete")
		{
			/***********************Update the cell no In col Table*****************/
				$fields[0]="cell_count";
				$values[0]="cell_count-1";
				$field_name="id";
				$cond_val=$_REQUEST['colid'];

				$this->updateRec($this->INVENTORY_COLUMN,$fields,$values,$cond_val,$field_name);
			/***********************Update the cell no In col Table*****************/

			$this->cell_id=$this->deleteRec($this->INVENTORY_CELL,"id",$_REQUEST['id']);//delete the cell
			
			return($this->cell_id);
		}
	}
	function getLocIdentifiNo($cellid)
	{
		$CellRow=$this->select_single_rs($this->INVENTORY_CELL,$field_name="*",$where="WHERE id='".$cellid."'");

		$columnRow=$this->select_single_rs($this->INVENTORY_COLUMN,$field_name="*",$where="WHERE id='".$CellRow['columnid']."'");

		$roomRow=$this->select_single_rs($this->INVENTORY_ROOM,$field_name="*",$where="WHERE id='".$columnRow['roomid']."'");

		$rackRow=$this->select_single_rs($this->INVENTORY_RACK,$field_name="*",$where="WHERE id='".$columnRow['rackid']."'");

		/*$sectionRow=$this->select_single_rs($this->INVENTORY_SECTION,$field_name="*",$where="WHERE id='".$columnRow['sectionid']."'");*/

		$rowRow=$this->select_single_rs($this->INVENTORY_ROW,$field_name="*",$where="WHERE id='".$columnRow['rowid']."'");
		//return $roomRow['room_name'].$rackRow['rack_number']."-".$rowRow['row_number'].$columnRow['column_name']."-".$CellRow['cell_name'];
		/* March 6th 2013 - Client request for removing the cells as its very confusing to them */
		//return $roomRow['room_name'].$rackRow['rack_name']."-".$rowRow['row_number'].$columnRow['column_name
		return $roomRow['room_name'].$rackRow['rack_name']."-".$rowRow['row_name'];
		
		
	}
	function material_assign($mode)
	{
		if($mode=="assign_location" || $mode="edit_location")
		{
			/***********************Update the Column Table*****************/
	
			/**************Clear the location with same material code************/
			
			$prev_inventory_cell = $this->select_result_set("$this->INVENTORY_CELL","","WHERE is_active=1 AND material_code LIKE '%".$_REQUEST['material_code']."%' ORDER BY loc_id_num","*");

			$fields1[0]="qcid";
			$values1[0]="''";
	
			$fields1[1]="is_available";
			$values1[1]="'Y'";
	
			

			$field_name1="id";
			foreach($prev_inventory_cell as $cond_val1)
			{
			  $material_codes=explode(",",$cond_val1['material_code']);
			  $new_material_codes=array();
			  foreach($material_codes as $material_code)
			  {
				if($material_code != $_REQUEST['material_code'])
				{
				$new_material_codes[]= $material_code;
				}
			  }
			  
			  $fields1[2]="material_code";
			  $values1[2]="'".implode(",",$new_material_codes)."'";
			  $this->updateRec($this->INVENTORY_CELL,$fields1,$values1,$cond_val1['id'],$field_name1);
			}

			/**************Clear the location with same material code************/
			foreach($_REQUEST['cid'] as $cond_val)
			{
				$fields[0]="is_available";
				$values[0]="'Y'";
				
				
				$inventory_cell = $this->select_result_set("$this->INVENTORY_CELL","","WHERE id='".$cond_val."'","*");
				
				$material_codes=explode(",",$inventory_cell[0]['material_code']);
				$material_codes[]=$_REQUEST['material_code'];
				
				$material_codes = array_filter($material_codes, 'strlen' ); //removes all empty,null values
				
				$fields[1]="material_code";
				$values[1]="'".implode(",",$material_codes)."'";
				
				if(!empty($_REQUEST['qcid']))
				{
					$fields[2]="qcid";
					$values[2]="'".$_REQUEST['qcid']."'";
				}
				else
				{
					$inventory_cell = $this->select_result_set("$this->INVENTORY_CELL","","WHERE id='".$cond_val."'","*");
					$fields[2]="qcid";
					$values[2]="'".$inventory_cell[0]['qcid']."'";
				}
				
				$field_name="id";
				$this->updateRec($this->INVENTORY_CELL,$fields,$values,$cond_val,$field_name);	
			}		
			/***********************Update the Column Table*****************/
			return true;
		}
	}
	function material_un_assign_assign($mode)
	{
		/*$fields[0]="qcid";
		$values[0]="''";

		$fields[1]="is_available";
		$values[1]="'Y'";

		$fields[2]="material_code";
		$values[2]="''";

		$field_name="id";
		foreach($_REQUEST['cid'] as $cond_val)
		{
		$this->updateRec($this->INVENTORY_CELL,$fields,$values,$cond_val,$field_name);
		}*/
		
		
		/**************Clear the location with same material code************/
		 $prev_inventory_cell = $this->select_result_set("$this->INVENTORY_CELL","","WHERE is_active=1 AND material_code LIKE '%".$_REQUEST['material_code']."%' ORDER BY loc_id_num","*");

		$fields1[0]="qcid";
		$values1[0]="''";

		$fields1[1]="is_available";
		$values1[1]="'Y'";
		
		$field_name1="id";
		foreach($prev_inventory_cell as $cond_val1)
		{
		  $material_codes=explode(",",$cond_val1['material_code']);
		  $new_material_codes=array();
		  foreach($material_codes as $material_code)
		  {
			if($material_code != $_REQUEST['material_code'])
			{
			$new_material_codes[]= $material_code;
			}
		  }
		  
		  $fields1[2]="material_code";
		  $values1[2]="'".implode(",",$new_material_codes)."'";
		  $this->updateRec($this->INVENTORY_CELL,$fields1,$values1,$cond_val1['id'],$field_name1);
		}
	        /**************Clear the location with same material code************/
		return true;
	}
	function getAlphabet()
	{
		$i=1;
		foreach(range('A', 'Z') as $letter) 
		{
  			$letterArray[$i]=$letter;
			$i++;
		}
		return $letterArray;
	}

	function getIdFromAlphabet($alphabet){
		$key_id = 0;
		$key_id = array_search($alphabet, $this->getAlphabet());
		return $key_id;
	}

	function existingRack($rack = 0, $room_id){
		$table_name = "$this->INVENTORY_RACK";
		$where = " WHERE rack_number ='".$rack."' AND roomid = '".$room_id."'";
		$rack_count = $this->select_num_rows($table_name,"",$where,"*");
		return $rack_count;
	}
      
	function getRackId($roomid, $rack){
		$rackid = $this->select_single_rs("$this->INVENTORY_RACK","id"," WHERE roomid='$roomid' AND rack_number='$rack'");
		return $rackid['id'];
	}

	function existingRow($row = 0, $rackid = 0, $roomid = 0){
		$table_name = "$this->INVENTORY_ROW";
		$where = " WHERE row_number='" . $row . "' AND rackid ='" . $rackid . "' AND roomid = '" . $roomid . "'";
		$row_count = $this->select_num_rows($table_name,"",$where,"*");
		return $row_count;
	}
	
	function getRowId($row, $rackid, $roomid){
		$rowid = $this->select_single_rs("$this->INVENTORY_ROW","id"," WHERE roomid='$roomid' AND rackid='$rackid' AND row_number='$row'");
		return $rowid['id'];
	}

	function existingColumn($column, $rowid, $rackid, $roomid){
		$colid = $this->select_single_rs("$this->INVENTORY_COLUMN","id"," WHERE roomid='$roomid' AND rackid='$rackid' AND rowid='$rowid' AND column_name='$column'");
		return $colid['id'];
	}

	function getColId($column, $rowid, $rackid, $roomid){
		$colid = $this->select_single_rs("$this->INVENTORY_COLUMN","id"," WHERE roomid='$roomid' AND rackid='$rackid' AND rowid='$rowid' AND column_name='$column'");
		return $colid['id'];
	}

	function existingCell($cell, $colid, $rowid, $rackid, $roomid){
		$cellid = $this->select_single_rs("$this->INVENTORY_CELL","id"," WHERE roomid='$roomid' AND rackid='$rackid' AND rowid='$rowid' AND columnid='$colid' AND cell_name='$cell'");
		return $cellid['id'];
	}
}
?>
