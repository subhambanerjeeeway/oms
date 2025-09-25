<style type="text/css">
.main_table_1{
}
.main_table_1 td {
background-color:#ffdbb1; 
font-family:Geneva, Arial, Helvetica, sans-serif; 
font-size:8pt; 
font-weight:bold;
text-decoration:none;
}

.main_table_1 td a:link, .main_table_1 td a:visited {
background-color:#f0c188; 
font-family:Geneva, Arial, Helvetica, sans-serif; 
font-size:9pt; 
font-weight:bold;
text-decoration:none;
color:#000000;
}
.main_table_1 td a:hover {
background-color:#f0c188; 
font-family:Geneva, Arial, Helvetica, sans-serif; 
font-size:9pt; 
font-weight:bold;
text-decoration:none;
color:#ff6C00;
}

.main_table_1 .header {
background-color:#f0c188; 
font-family:Geneva, Arial, Helvetica, sans-serif; 
font-size:9pt; 
font-weight:bold;
color:#000000;
}

</style>
<script language="javascript">
   function edit_save(val,id)
   {
   	 document.getElementById("edit_sava").innerHTML="Save";
   	 document.getElementById("edit_save"+id).innerHTML="<input type='test' name='txtSpec"+id+"' value='"+val+"'>";
   	 document.getElementById("edit_save_button"+id).innerHTML="<input type='button' name='btnSave' value='Save' onclick='javascript: submit_form();'>";
   }
   function submit_form()
   {
   	document.getElementById("mode").value="edit";
   	document.frmForm.submit();
   	
   }
  function show_add()
  {
  	document.getElementById("add_div").style.display="inline";
  	document.getElementById("edit_div").style.display="none";
  	
  }
  function add_spec()
  {
  	
  	document.getElementById("mode").value="addrec";
   	document.frmForm.submit();
  	
  }
  function delete_rec(id)
  {
  	document.getElementById("rec_id").value=id;
  	document.getElementById("mode").value="delete";
   	document.frmForm.submit();
  	
  }
</script>
<?php	
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/test.php";
	require_once "../includes/class/pagination/Paginated.php";
    require_once "../includes/class/pagination/DoubleBarLayout.php";
    $itm=new test();
    
    if($_POST['mode']=="addrec")
    {
    	
    	add_save();
    	
    }elseif($_POST['mode']=="edit")
    {
    	edit_save();
    }elseif($_POST['mode']=="delete")
    {
    	delete_save();
    }else{
       main();
    }
    function main(){
    	global $itm;
		$table_name=$_REQUEST['table_name'];
		$id=$_REQUEST['id'];
		$test_spec=$itm->get_all_specification($table_name,$id);
		
		$page = $_GET['page'];

		if(!empty($_REQUEST['row_per_page']))
		{
		    $row_per_page=$_REQUEST['row_per_page'];
		}else{
		   $row_per_page=10;
		}
		
		$pagedResults = new Paginated($test_spec,$row_per_page, $page);
		$test_spec=$pagedResults->getResult();
		
		
		
		$pagedResults->setLayout(new DoubleBarLayout());
		
	
		//echo "<PRE>";
		//print_r($test_spec)
		?>

		<form name="frmForm" action="#" method="post" >
		<input type="hidden" name="mode" id="mode" value="">
		<input type="hidden" name="rec_id" id="rec_id" value="">
		<div id="edit_div" style="display: inline;">
		<table border="0" width="100%" cellpadding="3" cellspacing="1" class="main_table_1">
			<tr>
				<td align="center" colspan="3" class="header">
				<a href="#" onClick="javascript: show_add();">ADD</a></td>
			</tr>
			<tr>
				<td colspan="3" align="right" bgcolor="#00ffff"><?php echo $pagedResults->fetchPagedNavigation();?></td>
			</tr>
			<tr>
				<td class="header">Specification Name</td>
				<td id="edit_sava" class="header">Edit</td>
				<td class="header">Delete</td>
			</tr>
			
		<?php
		$count=1;
		if($test_spec){
		foreach($test_spec as $spec)
		{
			
		?>
			<input type="hidden" name="spec_id<?php echo $count;?>" value="<?php echo $spec[0];?>">
			<tr>
				<td id="edit_save<?php echo $spec[0];?>"><?php echo $spec[1];?></td>
				<td id="edit_save_button<?php echo $spec[0];?>"><a href="#" onClick="javascript: edit_save('<?php echo $spec[1];?>','<?php echo $spec[0];?>');"><img src='../templates/images/btn_admin_edit_color.gif' border="0"></a></td>
				<td><a href="#" onclick="javascript: delete_rec('<?php echo $spec[0];?>');"><img src='../templates/images/delete.jpeg' border="0"></a></td>
			</tr>
		<?php
		$count++;
		}
		}else{?>
			<tr>
				<td colspan="3" align="center" bgcolor="#00ffff"> You don't have any record to display.</td>
				
			</tr>
			
		<?php }
		?>	
		    <tr>
				<td colspan="3" align="right" bgcolor="#00ffff"><?php echo $pagedResults->fetchPagedNavigation();?></td>
				
			</tr>
		</table>
		</div>
		<div id="add_div" style="display: none;" align="center">
			<table class="main_table_1" width="100%">
				<tr>
					<td class="header" align="center"><u>Add Specification</u></td>
				</tr>
				<tr>
					<td align="center">Specification:<input type="text" name="txtName" id="txtName" value=""></td>
				</tr>
				<tr>
					<td align="center"><input type="button" name="btnADD" value="SAVE" onClick="javascript: add_spec();">&nbsp;<input type="button" name="btnClose" value="CLOSE" onClick="javascript: location.href='test_specification.php?id=<?php echo $_REQUEST['id'];?>&table_name=<?php echo $_REQUEST['table_name'];?>&page=<?php echo $_REQUEST['page'];?>';"></td>
				</tr>
			</table>
		</div>
		</form>
		
		<?php
    }
    function edit_save()
    {
    	global $itm;
		$sql="select * from ".$_REQUEST["table_name"];
		$rs=$itm->query($sql);
		$field_name=mysql_field_name($rs,1);
		
    	for($i=1;$i<=1000;$i++)
    	{
    		
    		$spec_id=$_POST["spec_id".$i];
    		$spec_name=$_POST["txtSpec".$spec_id];
    		if($spec_name){
	    		$sql="update ".$_REQUEST["table_name"]." set ".$field_name."='".$spec_name."' where id='".$spec_id."'";
	    		$itm->query($sql);
    		}
    		
    	}
    	header("location: test_specification.php?id=".$_REQUEST['id']."&table_name=".$_REQUEST['table_name']."&page=".$_REQUEST['page']);
    }
    function add_save()
    {
    	global $itm;
		$sql="select * from ".$_REQUEST["table_name"];
		$rs=$itm->query($sql);
		$field_name=mysql_field_name($rs,1);
		if($_REQUEST["table_name"]=="general_test_spec")
		{
			$sql="insert into ".$_REQUEST["table_name"]."(".$field_name.",test_id)values('".$_POST['txtName']."','".$_REQUEST['id']."') ";			
		}else{
    		$sql="insert into ".$_REQUEST["table_name"]."(".$field_name.")values('".$_POST['txtName']."') ";
		}
    	$itm->query($sql);
    	header("location: test_specification.php?id=".$_REQUEST['id']."&table_name=".$_REQUEST['table_name']."&page=".$_REQUEST['page']);

    }
    function delete_save()
    {
    	global $itm;
    	echo $sql="delete from ".$_REQUEST["table_name"]." where id='".$_POST['rec_id']."'";
    	
    	$itm->query($sql);
    	header("location: test_specification.php?id=".$_REQUEST['id']."&table_name=".$_REQUEST['table_name']."&page=".$_REQUEST['page']);
    	
    }
?>