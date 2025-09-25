<?
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";

	$db=new common_class_function();

	if($_POST[topic]=='search_like_gmail')
	{
	$string=$_POST['str'];
	$type=$_POST['str'];
	if($string!=''){
	if(preg_match("/,/i", "$string")) 
	{
	 $c   = str_word_count($string);
	 $a   = str_word_count($string, 1);
	$val=$a[$c-1];
	 //select_cond("vendor_master",$cond_val,$cond_field)
	 $sql_state="select * from vendor_master where vendor_name like '$val%'";
	 $val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
	 $num_value=mysql_num_rows($val_rs);
	 if($num_value > 0)
	 {
	?>
	<select name="sel_director" multiple="multiple" onchange="add_new(this.value,this.options[this.selectedIndex].text,'vendor',' search_like_gmail(this.value)','txtArea');add_value();getMaterials();" class="blue44" >
	<? 
	while($result=mysql_fetch_array($val_rs))
	{?>
	<a href="#" style="cursor: hand;"><option value="<?=$result['id']?>"><? echo $result['vendor_name'];?></option></a>
	<!--<tr onmouseover="scbg(this, 1);" onmouseout="scbg(this, 0);">
	<td class="blue14">
	 <a onclick="add_new('<?=$result['first_name']." ".$result['last_name']?>'); no_div();" style="cursor: hand;"><? echo $result['first_name']." ".$result['last_name'],"<br>";?></a></td></tr>-->
	<? }
	
	
	?>
	
	</select>
	
	<?
	
	}
	}else{/// End of maching string
	$sql_state="select * from vendor_master where vendor_name like '$string%'";
	 $val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
	 $num_value=mysql_num_rows($val_rs);
	 if($num_value > 0)
	 {
	?>
<select name="sel_director" multiple="multiple" onchange="add_new(this.value,this.options[this.selectedIndex].text,'vendor',' search_like_gmail(this.value)','txtArea');add_value();getMaterials();" class="blue44" >
	
	
	<? 
	while($result=mysql_fetch_array($val_rs))
	{?>
	<a href="#" style="cursor: hand;"><option value="<?=$result['id']?>"><? echo $result['vendor_name'];?></option></a>
	<!--<tr onmouseover="scbg(this, 1);" onmouseout="scbg(this, 0);">
	<td class="blue14">
	 <a onclick="add_new('<?=$result['first_name']." ".$result['last_name']?>'); no_div();" style="cursor: hand;"><? echo $result['first_name']." ".$result['last_name'],"<br>";?></a></td></tr>-->
	<? }
	
	
	?>
	
	</select>
	
	
	<? }
	}
	}  
	$str = ob_get_clean();
	echo $str."^15";
	}


?>
