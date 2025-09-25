<?
		error_reporting(2039);
		ob_start();
		include "../includes/libs.inc.php";
		include "../includes/db_mysql.php";
		include "../includes/class/common_class_function.php";
		$db=new common_class_function();
		
         if($_POST[topic]=='get_result')
		{
		    if($_POST['category']=="room")
			{
				$table="$db->LOCATION_ROOM";
				$fieldname="number";
				$room="Room";
			}elseif($_POST['category']=="racks")
			{
				$table="$db->RACK";
				$fieldname="rack_no";
				$room="Racks";
			}elseif($_POST['category']=="shelf")
			{
				$table="$db->SHELF";
				$fieldname="shelf_no";
				$room="Shelf";
			}elseif($_POST['category']=="slot")
			{
				$table="$db->SLOT";
				$fieldname="slot_no";
				$room="Slot";
			}
			//echo $fieldname;
			$all_id=$db->select_result_set($table," order by $fieldname");
			
		?>
							<table width="100%">
							<tr>
								<td  class="head" align="left">Listed  <?=$room?>  Numbers </td>
							</tr>
		
	<?
	    $i=1; 
		if(!empty($all_id)){
	    foreach($all_id as $result)
			{
	?>
					<tr>
							<td align="left" valign="top"><a href="detail_room_rack.php?id=<?=$result["id"]?>&table_name=<?=$table?>&category=<?=$_POST['category']?>&fieldname=<?=$fieldname?>"><?=$result[$fieldname]?></a></td>
					</tr>
			<?
			$i++;
			
			 }?>
			 <?
			 
			 }else{?>	
			 <tr>
				 <td colspan="3"> No Number Found
				 </td>
			 </tr>
			 <? }?>			
						  </table>
			
						 
				<? 
	 
		$str = ob_get_clean();
		  echo $str."^1"."^$room";
	}



 if($_POST[topic]=='get_selected_result')
		{
		    if($_POST['room']!=0 && $_POST['racks']==0 && $_POST['shelf']==0)
			{
				//echo $_POST['room'];
				$table="$db->ROOM_RACK_SHELF_SLOT rrss,$db->RACK ra";
				$fieldname="distinct ra.id as raid,ra.rack_no,rrss.id as rrssid";
				$room="Rack number";
				$sel_name="rack";
				$where=" where rrss.room_id='".$_POST['room']."' and rrss.rack_id=ra.id";
				$order_by="order by ra.rack_no";
				$value_field1="raid";
				$value_field2="rack_no";
				$div_no=2;
				$heading="Rack";
				$function="get_ajax_result('".$_POST['room']."',this.value,0);";
			}elseif($_POST['room']!=0 && $_POST['racks']!=0 && $_POST['shelf']==0)
			{
				$table="$db->ROOM_RACK_SHELF_SLOT rrss,$db->SHELF ra";
				$fieldname="distinct ra.id as raid,ra.shelf_no,rrss.id as rrssid";
				$room="Shelf number";
				$sel_name="shelf";
				$where=" where rrss.room_id='".$_POST['room']."' and rrss.rack_id='".$_POST['racks']."' and rrss.shelf_id=ra.id";
				$order_by="order by ra.shelf_no";
				$value_field1="raid";
				$value_field2="shelf_no";
				$heading="Shelf";
				$div_no=3;
				$function="get_ajax_result('".$_POST['room']."','".$_POST['racks']."',this.value);";
			}elseif($_POST['room']!=0 && $_POST['racks']!=0 && $_POST['shelf']!=0)
			{
				$table="$db->ROOM_RACK_SHELF_SLOT rrss,$db->SLOT ra";
				$fieldname="distinct ra.id as raid,ra.slot_no,rrss.id as rrssid";
				$room="Slot number";
				$sel_name="slot";
				$where=" where rrss.room_id='".$_POST['room']."' and rrss.rack_id='".$_POST['racks']."' and rrss.slot_id=ra.id and rrss.shelf_id='".$_POST['shelf']."'";
				$order_by="order by ra.slot_no";
				$value_field1="raid";
				$value_field2="slot_no";
				$heading="Slot";
				$div_no=4;
				//$function="get_ajax_result('".$_POST['room']."','".$_POST['racks']."',this.value);";
			}elseif($_POST['room']!=0 && $_POST['racks']!=0 && $_POST['shelf']!=0)
			{
				$table="$db->ROOM_RACK_SHELF_SLOT rrss,$db->SLOT ra";
				$fieldname="distinct ra.id as raid,ra.slot_no,rrss.id as rrssid";
				$room="Slot number";
				$sel_name="slot";
				$where=" where rrss.room_id='".$_POST['room']."' and rrss.rack_id='".$_POST['racks']."' and rrss.slot_id=ra.id and rrss.shelf_id='".$_POST['shelf']."'";
				$order_by="order by ra.slot_no";
				$value_field1="raid";
				$value_field2="slot_no";
				$heading="Slot";
				$div_no=4;
				//$function="get_ajax_result('".$_POST['room']."','".$_POST['racks']."',this.value);";
			}
			//echo $fieldname;
			$all_id=$db->select_result_set($table,$order_by,$where,$fieldname);
			
		?>
			
		
	<?
	    $i=1;
		$same_val="kunal123456789";
		if(!empty($all_id)){?>
			
			<select name="<?=$sel_name?>" id="<?=$sel_name?>" onchange="<?=$function?>">
			<option value="0"	>--Select--</option>	
		<?
	    foreach($all_id as $result)
			{
				
			  if($result[$value_field2]!=$same_val){
	         ?>
				<option value="<?=$result[$value_field1]?>"><?=$result[$value_field2]?></option>
			<?
			$same_val=$result[$value_field2];
			$i++;
			
			 }
			 
			 }?>
			 </select>		
			 <?
			 
			 }else{
			   echo "<span class='style1'>No $sel_name in this room Please Select Another room</span>";
			  }?>			
			
				 
				<?
	 
		$str = ob_get_clean();
		  echo $str."^$div_no";
	}


?>