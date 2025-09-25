<?
	error_reporting(2039);
	ob_start();
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	$db=new common_class_function();

/*   ***********************    GET VALUES FROM QUERY STRING ********************    **/
	$string=$_POST['str'];
	//$table_name=$_POST['table_name'];
	//$field_name=$_POST['field_name'];
	$field_val=$_POST['field_val']."%";
	$text_field_name=$_POST['text_field_name'];
	$div_name=$_POST['div_name'];
    $text_area_div=$_POST['text_area_div'];
/*   *************************/

  if($_REQUEST['action_type']=="material_qc_all")
  {
	if($string!='')
	{

		$table_name="material_master";
		$field_name=" mmname ";
		$sql_state="select mmid,mmname
				from
				(SELECT DISTINCT mm.id AS mmid, mm.material_name AS mmname
				FROM material_master mm
				JOIN material_receive mr ON mm.id = mr.material_master_id
				AND mr.qc_status <2
				AND mr.material_receive_status_id >=3
				union
				SELECT DISTINCT mm.id AS mmid, mm.material_name AS mmname
				FROM material_master mm
				JOIN qc_basic_master vm ON mm.id = vm.product_id) as tbl 
				where ".$field_name." 
				like '%".$field_val."' 
				order by mmname asc";
		
		$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
		$num_value=mysql_num_rows($val_rs);
		if($num_value > 0)
		{
		?>
		<table class="table_specified_search">
		<? 
			while($result=mysql_fetch_array($val_rs))
			{
				$phrase=$result['mmname'];
				$healthy=array("\"","'");
				$yummy=array("","");
				$newphrase=str_replace($healthy,$yummy,$phrase);
			?>
			<tr>
				<td>
					<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function_for_qc(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_qc_all\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo $result['mmname'];?></a>
				</td>
			</tr>
			<? 
			}
		?>
		</table>
		<?
		}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

  if($_REQUEST['action_type']=="material_qc"){
	if($string!=''){
			$table_name="material_master mm, qc_basic_master vm";
			$field_name=" mm.id=vm.product_id and mm.material_name ";
			$sql_state="select distinct mm.id as mmid,mm.material_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result['mmname'];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result['mmname'];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="material_pending_qc")
  {
	if($string!='')
	{
		$table_name="material_master mm, material_receive mr";
		$field_name=" mm.id=mr.material_master_id and mr.qc_status < 2 and mr.material_receive_status_id >=3 and mm.material_name";
		$sql_state="select distinct mm.id as mmid,mm.material_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";

		$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
		$num_value=mysql_num_rows($val_rs);
		if($num_value > 0)
		{
		?>
		<table class="table_specified_search">
		<? 
			while($result=mysql_fetch_array($val_rs))
			{
				$phrase=$result['mmname'];
				$healthy=array("\"","'");
				$yummy=array("","");
				$newphrase=str_replace($healthy,$yummy,$phrase);
			?>
			<tr>
				<td>
					<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" ><? echo $result['mmname'];?></a>
				</td>
			</tr>
			<? 
			}
		?>
			</table>
		<?
		}
	}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

 if($_REQUEST['action_type']=="vendor_qc"){
	if($string!=''){
			$table_name="vendor_master mm, qc_basic_master vm";
			$field_name=" mm.id=vm.supplier_id and mm.vendor_name ";
			$sql_state="select distinct mm.id as mmid,mm.vendor_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
			?>
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$result['mmname']?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'vendor_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');getMaterials();" class="blue44" >
				
					<? echo $result['mmname'];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
			<?
			}else{
				echo 0;
			}
		}
	$str = ob_get_clean();
	echo $str."^2^".$div_name;
}


 if($_REQUEST['action_type']=="only_material"){
	if($string!=''){
			$table_name="material_master mm";
			$field_name=" mm.material_name ";
			$sql_state="select distinct mm.id as mmid,mm.material_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result['mmname'];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result['mmname'];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
if($_REQUEST['action_type']=="only_vendor"){
	if($string!=''){
			$table_name="$db->VENDOR_MASTER mm";
			$field_name=" mm.vendor_name ";
			$sql_state="select distinct mm.id as mmid,mm.vendor_name as mmname from ".$table_name." where ".$field_name." like '%".$field_val."%' order by ".$field_name." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result['mmname'];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['mmid'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['mmid']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$field_name?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'material_supplier\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result['mmname'];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}

if($_REQUEST['action_type']=="different_table"){
	if($string!=''){
			$table_name=$_REQUEST['table_name'];
			$field_name =" id";
			$field_name .=",".$_REQUEST['field_name'];
			$fetch_field=$_REQUEST['field_name'];
			$sql_state="select distinct ".$field_name." from ".$table_name." where ".$fetch_field." like '%".$field_val."' order by ".$_REQUEST['field_name']." asc";
			$val_rs=$db->query($sql_state)or die("Error in line 1330 of ajax".mysql_error());
			$num_value=mysql_num_rows($val_rs);
			$action_type=$_REQUEST['action_type'];
			if($num_value > 0)
			{
				
			?>
			
			<table class="table_specified_search">
			<? 
				while($result=mysql_fetch_array($val_rs))
				{
					$phrase=$result[$fetch_field];
					$healthy=array("\"","'");
					$yummy=array("","");
					$newphrase=str_replace($healthy,$yummy,$phrase);
				
				?>
				<tr><td>
				
				<a href="#" size="4" multiple="multiple" onclick="add_new('<? echo $result['id'];?>','<?=$newphrase?>','<?=$text_field_name?>','specified_search_function(\'<?=$result['id']?>\',\'<?=$div_name?>\',\'<?=$table_name?>\',\'<?=$fetch_field?>\',this.value,\'<?=$text_field_name?>\',\'<?=$text_area_div?>\',\'<?=$action_type?>\')','<?=$text_area_div?>');no_div('<?=$div_name?>');" class="blue44" >
				
					<? echo $result[$fetch_field];?>
					</a>
					</td></tr>
				<? 
				}
			?>
				</table>
		
			<?
			}
		}
	$str = ob_get_clean();
	echo $str."^1^".$div_name;
}
?>
