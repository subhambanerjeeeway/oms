<?
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/purchase_order.php";
	$db=new common_class_function();

/*   ***********************    GET VALUES FROM QUERY STRING ********************    **/
	$string=$_POST['str'];
	$table_name=$_POST['table_name'];
	$field_name=$_POST['field_name'];
	$field_val="%".$_POST['field_val']."%";
	$text_field_name=$_POST['text_field_name'];
	$div_name=$_POST['div_name'];
	$text_area_div=$_POST['text_area_div'];
/*   *************************                                                */

	//if($string!=''){
 //select_cond("vendor_master",$cond_val,$cond_field)
			$sql_state="select * from ".$table_name." where ".$field_name." like '".$field_val."' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			
			$all_rec="select * from ".$table_name." order by ".$field_name." asc";
			$all_rec_fetch=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			
			$num_value=@mysql_num_rows($val_rs);
			if($num_value > 0)
			{
			?>
				<table class="table_specified_search">
				<? 
				while($result=mysql_fetch_array($val_rs))
				{?>
					
                    <tr><td>
                    <a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result[id];?>','<? echo $result[$field_name];?>','<?=$text_field_name?>','common_search_function(this.value,\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo $result[$field_name];?></a>
                    </td></tr>
				<? 
				}
			?>
				</table>
			<?
			}else{?>
			
			<table class="table_specified_search">
				<? 
				while($result=mysql_fetch_array($all_rec_fetch))
				{?>
					<tr><td>
                    <a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result[id];?>','<? echo $result[$field_name];?>','<?=$text_field_name?>','common_search_function(this.value,\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo $result[$field_name];?></a>
                    </td></tr>
				<? 
				}
			?>
				</table>
			
			<? }//*********************  END OF IF ELSE
	$str = ob_get_clean();
	echo $str."^100^".$div_name;
?>