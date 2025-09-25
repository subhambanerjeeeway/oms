<?php
    /*
     |	This file is used for importing the Location Room from a CSV file.
     |  Developed By : INDRANIL BASU.  Date : 2011 - Dec - 14
     |  Software License @ ewayCorp 2011.
     */

    ini_set("display_errors", 0);
    include "../includes/auth.php";
    include "../includes/libs.inc.php";
    include "../includes/db_mysql.php";
    include "../includes/class/common_class_function.php";
    include "../includes/class/material_inventory_location.php";

    $mt = new material_inventory_location();

    $file = fopen('inventory_room_location.csv', 'r');
    while(($line = fgetcsv($file,0,",")) !== FALSE) 
    {
      $locationCodes[] = $line;
    }

    for( $i = 1; $i < count($locationCodes); $i++)
    {
	  /*
           | SELECT * FROM `inventory_cell` WHERE loc_id_num = 'A1-1A-A'
           */ 
	  $table_name = "$mt->INVENTORY_CELL";
	  $where = " WHERE loc_id_num='".$locationCodes[$i][0]."'";
	  $location_count = $mt->select_num_rows($table_name,"",$where,"*");
	  if($location_count == 0){
		$locationcode = str_split($locationCodes[$i][0]);
		$room   = $locationcode['0'];
		$rack   = $locationcode['1'];
		$row    = $locationcode['3'];
		$column = $locationcode['4'];
		$cell   = $locationcode['6'];

		$roomid = $mt->getIdFromAlphabet($room);
		$rackid = 0;
		$rowid  = 0;
		$colid  = 0;
		$cellid = 0;


		/*************************************************************
		|	INSERTING THE RACK INFORMATION OF A ROOM STARTS HERE
		*/
		if(!$mt->existingRack($rack, $roomid)){
		    /***********************Update the Rack No In Rooms Table*****************/
		    $fields[0]  = "rack_count";
		    $values[0]  = "rack_count+1";
		    $field_name = "id";
		    $cond_val   = $roomid;
		    $mt->updateRec($mt->INVENTORY_ROOM,$fields,$values,$cond_val,$field_name);
		    /***********************Update the Rack No In Rooms Table*****************/
		    /***********************Insert Into Racks Table*****************/
		    $fieldname="roomid,rack_number,row_count,modified_by,modified_on,is_active";
		    $value="'".mysql_real_escape_string($roomid)."','".($rack)."',0,'".mysql_real_escape_string('admin')."',".time().",'1'";
		    $rackid = $mt->insertRec("$mt->INVENTORY_RACK",$fieldname,$value);
		    echo "<br>".$locationCodes[$i][0]." : Rack Added : $rack<br>";
		} else {
		    $rackid = $mt->getRackId($roomid, $rack);
		}
		/*
		|	INSERTING THE RACK INFORMATION OF A ROOM ENDS HERE
		***************************************************************/






		/**************************************************************
		|	INSERTING THE ROW INFORMATION OF A RACK STARTS HERE
		*/
		if(!$mt->existingRow($row, $rackid, $roomid)){
		    
		    /***********************Update the Row No In sections Table*****************/
		    $fields[0]  = "row_count";
		    $values[0]  = "row_count+1";
		    $field_name = "id";
		    $cond_val   = $rackid;

		    $mt->updateRec("$mt->INVENTORY_RACK",$fields,$values,$cond_val,$field_name);
		    /***********************Update the Row No In sections Table*****************/
		    $fieldname = "roomid,rackid,row_number,column_count,modified_by,modified_on,is_active";
		    $value = "'".$roomid."','".$rackid."','".$row."',0,'".mysql_real_escape_string('admin')."',".time().",'1'";
		    $rowid = $mt->insertRec("$mt->INVENTORY_ROW",$fieldname,$value);
		    echo "<br>".$locationCodes[$i][0]." : ROW Added : $row<br>";
		} else {
		    $rowid = $mt->getRowId($row, $rackid, $roomid);
		}
		/*
		|	INSERTING THE ROW INFORMATION OF A RACK ENDS HERE
		***************************************************************/




		/**************************************************************
		|	INSERTING THE COLUMN INFORMATION OF A ROW STARTS HERE
		*/
		if(!$mt->existingColumn($column, $rowid, $rackid, $roomid)){
		    $fields[0]  = "column_count";
		    $values[0]  = "column_count+1";
		    $field_name = "id";
		    $cond_val   = $rowid;
		    $mt->updateRec($mt->INVENTORY_ROW,$fields,$values,$cond_val,$field_name);

		    $column_number = $mt->getIdFromAlphabet($column);
		    $fieldname="roomid,rackid,rowid,column_number,modified_by,modified_on,is_active,column_name";
		    $value="'".$roomid."','".$rackid."','".$rowid."','".$column_number."','".mysql_real_escape_string('admin')."',".time().",'1','$column'";
		    $colid = $mt->insertRec("$mt->INVENTORY_COLUMN", $fieldname, $value);
		    echo "<br>".$locationCodes[$i][0]." : Column Added : $column<br>";
		} else {
		    $colid = $mt->getColId($column, $rowid, $rackid, $roomid);
		}
		/*
		|	INSERTING THE ROW INFORMATION OF A ROW ENDS HERE
		***************************************************************/




		/**************************************************************
		|	INSERTING THE CELL INFORMATION OF A COLUMN STARTS HERE
		*/
		if(!$mt->existingCell($cell, $colid, $rowid, $rackid, $roomid)){
		    $fields[0]  = "cell_count";
		    $values[0]  = "cell_count+1";
		    $field_name = "id";
		    $cond_val   = $colid;
		    $mt->updateRec($mt->INVENTORY_COLUMN,$fields,$values,$cond_val,$field_name);

		    $fieldname = "roomid,rackid,rowid,columnid,cell_name,modified_by,modified_on,is_active";
		    $value="'".$roomid."','".$rackid."','".$rowid."','".$colid."','".$cell."','".mysql_real_escape_string('admin')."',".time().",'1'";
		    $cellid = $mt->insertRec("$mt->INVENTORY_CELL",$fieldname,$value);

		    $loc_id_num = $mt->getLocIdentifiNo($cellid);
		    $fields[0]  = "loc_id_num";
		    $values[0]  = "'".$loc_id_num."'";
		    $field_name = "id";
		    $cond_val   = $cellid;
		    $mt->updateRec($mt->INVENTORY_CELL,$fields,$values,$cond_val,$field_name);
		    echo "<br>".$locationCodes[$i][0]." : Cell Added : $cell<br>";
		}
		/*
		|	INSERTING THE CELL INFORMATION OF A COLUMN ENDS HERE
		***************************************************************/
	  }
    }
    fclose($file);
?>