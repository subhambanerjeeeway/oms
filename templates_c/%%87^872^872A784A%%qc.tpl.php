<?php /* Smarty version 2.6.18, created on 2016-06-06 16:05:13
         compiled from shipments/qc.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'shipments/qc.tpl', 1, false),array('modifier', 'count_characters', 'shipments/qc.tpl', 864, false),array('function', 'math', 'shipments/qc.tpl', 864, false),)), $this); ?>
<?php $this->assign('time', ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%I:%M %p') : smarty_modifier_date_format($_tmp, '%I:%M %p'))); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_time_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/specified_dropdownseach.js", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script language="javascript">

var tableid=new Array();
	tableid[1]="tab1";
	tableid[2]="tab2";
	tableid[3]="tab3";
	
	var cols=new Array();
	
	cols[1]=new Array();
	cols[1][0]='devDate';
	cols[1][1]='devEvents';
	cols[1][2]='devInvestigation';
	cols[1][3]='devApprove';
	cols[1][4]='devApproveBy';
	cols[1][5]='devApproveOn';
	cols[1][6]='insert';
	cols[1][7]='delete_second';
	
	cols[2]=new Array();
	cols[2][0]='box2devDate';
	cols[2][1]='box2devEvents';
	cols[2][2]='box2devInvestigation';
	cols[2][3]='box2devApprove';
	cols[2][4]='box2devApproveBy';
	cols[2][5]='box2devApproveOn';
	cols[2][6]='insert';
	cols[2][7]='delete_second';
	
	cols[3]=new Array();
	cols[3][0]='box3devDate';
	cols[3][1]='box3devEvents';
	cols[3][2]='box3devInvestigation';
	cols[3][3]='box3devApprove';
	cols[3][4]='box3devApproveBy';
	cols[3][5]='box3devApproveOn';
	cols[3][6]='insert';
	cols[3][7]='delete_second';
	
						
 	var type=new Array();
	
	type[1]=new Array();
	type[1][0]='text';
	type[1][1]='textarea';
	type[1][2]='text';
	type[1][3]='dropdown';
	type[1][4]='text';
	type[1][5]='text';
	type[1][6]='image_action_insert';
	type[1][7]='image_action_delete';
	
	type[2]=new Array();
	type[2][0]='text';
	type[2][1]='textarea';
	type[2][2]='text';
	type[2][3]='dropdown';
	type[2][4]='text';
	type[2][5]='text';
	type[2][6]='image_action_insert';
	type[2][7]='image_action_delete';
	
	type[3]=new Array();
	type[3][0]='text';
	type[3][1]='textarea';
	type[3][2]='text';
	type[3][3]='dropdown';
	type[3][4]='text';
	type[3][5]='text';
	type[3][6]='image_action_insert';
	type[3][7]='image_action_delete';
	
	var extra=new Array();
	
	var extra=new Array();
	extra[1]=new Array();
	extra[1][0]='size="20" onClick="showCalendar(obj.rows.length-1,\'button1\')"';
	extra[1][1]='cols="10" onkeyup="javascript: set_investigation(obj.rows.length-1);"';
	extra[1][2]='readonly size="10"';
	
	extra[1][3]='onkeyup="javascript: set_approve(obj.rows.length-1);"';
	extra[1][4]='readonly size="10"';
	extra[1][5]='readonly size="10"';
	extra[1][6]='readonly size="10"';
	
	extra[2]=new Array();
	extra[2][0]='size="20" onClick="showCalendar(obj.rows.length-1,\'button1\')"';
	extra[2][1]='cols="10" onkeyup="javascript: box2set_investigation(obj.rows.length-1);"';
	extra[2][2]='readonly size="10"';
	
	extra[2][3]='onkeyup="javascript: box2set_approve(obj.rows.length-1);"';
	extra[2][4]='readonly size="10"';
	extra[2][5]='readonly size="10"';
	extra[2][6]='readonly size="10"';
	
	extra[3]=new Array();
	extra[3][0]='size="20" onClick="showCalendar(obj.rows.length-1,\'button1\')"';
	extra[3][1]='cols="10" onkeyup="javascript: box3set_investigation(obj.rows.length-1);"';
	extra[3][2]='readonly size="10"';
	
	extra[3][3]='onkeyup="javascript: box3set_approve(obj.rows.length-1);"';
	extra[3][4]='readonly size="10"';
	extra[3][5]='readonly size="10"';
	extra[3][6]='readonly size="10"';
	
	
        function checkVar(i,c1,tableindex)
	{
		if(tableindex==1){
			switch(i)
			{
			case 3:
					c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					break;
			}	
		}	
		if(tableindex==2){
			switch(i)
			{
			case 3:
					c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					break;
			}	
		}
		if(tableindex==3){
			switch(i)
			{
			case 3:
					c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
					break;
			}	
		}
		
	}
	function set_investigation(row_no)
	{
	document.getElementById("devInvestigation"+row_no).value="<?php echo $_SESSION['logged_in_user_name']; ?>
";
	document.getElementById("devDate"+row_no).value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"+" "+document.getElementById("current_time").value;
	//document.getElementById("devTime"+row_no).value=document.getElementById("current_time").value;
	}
	
	function box2set_investigation(row_no)
	{
	document.getElementById("box2devInvestigation"+row_no).value="<?php echo $_SESSION['logged_in_user_name']; ?>
";
	document.getElementById("box2devDate"+row_no).value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"+" "+document.getElementById("current_time").value;
	//document.getElementById("devTime"+row_no).value=document.getElementById("current_time").value;
	}
	
	function box3set_investigation(row_no)
	{
	document.getElementById("box3devInvestigation"+row_no).value="<?php echo $_SESSION['logged_in_user_name']; ?>
";
	document.getElementById("box3devDate"+row_no).value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"+" "+document.getElementById("current_time").value;
	//document.getElementById("devTime"+row_no).value=document.getElementById("current_time").value;
	}
	
	function set_approve(row_no)
	{
         //alert(row_no);
	document.getElementById("devApproveBy"+row_no).value="<?php echo $_SESSION['logged_in_user_name']; ?>
";
	document.getElementById("devApproveOn"+row_no).value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"+" "+document.getElementById("current_time").value;
	
	}
	
	function box2set_approve(row_no)
	{
         //alert(row_no);
	document.getElementById("box2devApproveBy"+row_no).value="<?php echo $_SESSION['logged_in_user_name']; ?>
";
	document.getElementById("box2devApproveOn"+row_no).value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"+" "+document.getElementById("current_time").value;
	
	}
	
	function box3set_approve(row_no)
	{
         //alert(row_no);
	document.getElementById("box3devApproveBy"+row_no).value="<?php echo $_SESSION['logged_in_user_name']; ?>
";
	document.getElementById("box3devApproveOn"+row_no).value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
"+" "+document.getElementById("current_time").value;
	
	}
</script>
<?php echo '
<style> 
		.black_overlay{
			display: none;
			position: absolute;
			top: 0%;
			left: 0%;
			width: 100%;
			height: 2000;
			background-color: black;
			z-index:1001;
			-moz-opacity: 0.8;
			opacity:.80;
			filter: alpha(opacity=80);
		}
		.white_content {
			display: none;
			position: absolute;
			top: 25%;
			left: 25%;
			width: 50%;
			height: 50%;
			padding: 16px;
			border: 16px solid #b3ccf2;
			text-align:right;
			background-color: white;
			z-index:1002;
			overflow: auto;
			
		}
	</style> 
<script language="javascript">
function get_Time() {

       var dTime = new Date();

        var hours = dTime.getHours();

        var minute = dTime.getMinutes();

        var period = "AM";

        if (hours > 12) {

           period = "PM";

       }

      else {

          period = "AM";

       }

       hours = ((hours > 12) ? hours - 12 : hours);

      tm=hours + ":" + minute + " " + period;
     document.getElementById("current_time").value=tm;
			//alert(tm);
	
	setTimeout("get_Time()",2);

   }
 
function set_name_date(id)
{
	document.getElementById("txtTestPerform_on"+id).value=document.getElementById("txtTestPerform_on").value;
	document.getElementById("txtTestPerform_by"+id).value=document.getElementById("txtTestPerform_by").value;
	document.getElementById("perform_by"+id).innerHTML=document.getElementById("txtTestPerform_by").value+" on "+document.getElementById("txtTestPerform_on").value;
}
function active_div(id,count)
{
  if(document.getElementById("sample_no_chk"+count).checked==true)
  {
    document.getElementById("sample"+id).style.display="block";
	 document.getElementById("sample2"+id).style.display="block";
  }else{
     document.getElementById("sample"+id).style.display="none";
	 document.getElementById("sample2"+id).style.display="none";
  }
}
function active_textbox(radio,text_box)
{
	  if(document.getElementById(radio).checked==true) 
	  {
			document.getElementById(text_box).readOnly=\'\';  
	  }
}
function set_name_date_sample(id)
{
	document.getElementById("sample_on").value=document.getElementById("txtTestPerform_on").value;
	document.getElementById("sample_by").value=document.getElementById("txtTestPerform_by").value;
	document.getElementById(id).innerHTML=document.getElementById("txtTestPerform_by").value+" on "+document.getElementById("txtTestPerform_on").value;

}
function inactive_textbox(radio,text_box)
{
	  
	  if(document.getElementById(radio).checked==true) 
	  {
			document.getElementById(text_box).value=""; 
			document.getElementById(text_box).readOnly=true;  
	  }


}
function add_qc(mode,qc_status)
{
	//alert(mode);
	document.getElementById("mode").value=mode;
	document.getElementById("qc_status").value=qc_status;
	document.QC_check.submit();
}
function set_name_date_ing_die(count)
{
	
	document.getElementById("txtIngPerformed_on_die"+count).value=document.getElementById("txtTestPerform_on").value;document.getElementById("txtIngPerformed_by_die"+count).value=document.getElementById("txtTestPerform_by").value;document.getElementById("ing_die"+count).innerHTML=document.getElementById("txtTestPerform_by").value+" on "+document.getElementById("txtTestPerform_on").value;

}
function set_name_date_ing(count)
{
	
	document.getElementById("txtIngPerformed_on"+count).value=document.getElementById("txtTestPerform_on").value;
	document.getElementById("txtIngPerformed_by"+count).value=document.getElementById("txtTestPerform_by").value;
	document.getElementById("ing_"+count).innerHTML=document.getElementById("txtTestPerform_by").value+" on "+document.getElementById("txtTestPerform_on").value;

}
function set_name_date_ing_active(count){

document.getElementById("txtIngPerformed_by_act"+count).value=document.getElementById("txtTestPerform_by").value;
document.getElementById("txtIngPerformed_on_act"+count).value=document.getElementById("txtTestPerform_on").value;
document.getElementById("ing_active_"+count).innerHTML=document.getElementById("txtTestPerform_by").value+" on "+document.getElementById("txtTestPerform_on").value;

}
function set_all_chk()
{
  count=document.getElementById("total_inactive").value;
  //alert(count);
  if(document.getElementById("all_chk_ing").checked==true)
	{
		for(i=0;i<count;i++)
		{
			document.getElementById("radiobutton_inactive1"+i).checked=true;
			document.getElementById("radiobutton_inactive1"+i).readOnly=true;
			document.getElementById("radiobutton_inactive2"+i).readOnly=true;
		}
	
	}
       if(document.getElementById("all_chk_ing").checked==false){
			
		 for(i=0;i<count;i++)
		 {
			document.getElementById("radiobutton_inactive1"+i).readOnly=false;
			document.getElementById("radiobutton_inactive2"+i).readOnly=false;
			document.getElementById("radiobutton_inactive1"+i).checked=false;
		}
              }
  
}
function set_all_chk_dietary()
{
  count=document.getElementById("total_dietary").value;
  	if(document.getElementById("all_chk_ing_dietary").checked==true)
	{
		for(i=0;i<count;i++)
		{
			document.getElementById("radiobutton_dietary1"+i).checked=true;
			document.getElementById("radiobutton_dietary1"+i).readOnly=true;
			document.getElementById("radiobutton_dietary2"+i).readOnly=true;
		}
	
	}
       if(document.getElementById("all_chk_ing_dietary").checked==false)
	{
			
		 for(i=0;i<count;i++)
		 {
			document.getElementById("radiobutton_dietary1"+i).readOnly=false;
			document.getElementById("radiobutton_dietary2"+i).readOnly=false;
			document.getElementById("radiobutton_dietary1"+i).checked=false;
		}
        }
}
function set_all_chk_active()
{
	count=document.getElementById("total_active").value;
  	//alert(count);
  	if(document.getElementById("all_chk_ing_active").checked==true)
	{
		for(i=0;i<=100;i++)
		{
			if(document.getElementById("radiobutton_active1"+i)){
			document.getElementById("radiobutton_active1"+i).checked=true;
			document.getElementById("radiobutton_active1"+i).readOnly=true;
			document.getElementById("radiobutton_active2"+i).readOnly=true;
			}
		}
	
	}
       if(document.getElementById("all_chk_ing_active").checked==false){
			
		 for(i=0;i<=100;i++)
		 {
			if(document.getElementById("radiobutton_active1"+i)){
			document.getElementById("radiobutton_active1"+i).readOnly=false;
			document.getElementById("radiobutton_active2"+i).readOnly=false;
			document.getElementById("radiobutton_active1"+i).checked=false;
			}
		}
              }


}
function print_this_page()
{
	document.getElementById("mode_print").value=\'Y\';
	document.QC_check.submit();
}
</script>
'; ?>








<form name="QC_check" action="#" method="post"  enctype="multipart/form-data" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="mode_print" id="mode_print" value="" />
<input type="hidden" name="last_id" value="<?php echo $this->_tpl_vars['last_id']; ?>
" />
<input type="hidden" name="code" value="<?php echo $this->_tpl_vars['code']; ?>
" />
<input type="hidden" name="vendor" value="<?php if ($this->_tpl_vars['vendor_info']['vendor_name']): ?><?php echo $this->_tpl_vars['vendor_info']['vmid']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basic_info']['vmid']; ?>
<?php endif; ?>" />
<input type="hidden" name="qc_status" id="qc_status" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden"  name="current_date" id="current_date" value="" />
<input type="hidden"  name="current_time" id="current_time" value="" />
<script language="javascript">
 get_Time();
</script>
<?php $this->assign('present_sample', $this->_tpl_vars['present_sample']); ?>
<div style="text-align: left;margin-left:10px;"><input type="button" onclick="javascript:history.go(-1);" value="Go Back" /></div>
<table width="99%" border="0" cellspacing="0" cellpadding="0" align="center">
<tr>
    <td align="center" >&nbsp;</td>
  </tr>
  <tr>
    <td align="center" class="txtBlackbold" style="font-family:Arial, Helvetica, sans-serif;"><strong>Weeks &amp; Leo Company, Inc.</strong></td>
  </tr>
   <tr>
    <td align="center" class="txtBlackbold_normal" height="30">Quality Control  Analysis</td>
  </tr>
   <tr>
    <td align="center" class="leftHead">Present Status Of This QC <?php echo $_REQUEST['last_id']; ?>
 is "<?php if ($this->_tpl_vars['qc_status_info']['qc_status']): ?><?php echo $this->_tpl_vars['qc_status_info']['qc_status']; ?>
<?php else: ?>Open<?php endif; ?>"
     	
	&nbsp;&nbsp;&nbsp;<a href="<?php echo $_SERVER['REQUEST_URI']; ?>
&mode_print=Y" target="_BLANK"> <font color="red"> Print </font></a>
     
    </td>
  </tr>
  <?php $this->assign('basic_info', $this->_tpl_vars['basic_info']); ?>
   <tr>
     <td align="left"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
       <tr>
         <td><span class="txtBlackbold_normal">Quality Control Category: 
           <label>
           		<?php if ($this->_tpl_vars['basic_info']['qc_category']): ?>
                <input type="hidden" name="qc_category" value="<?php echo $this->_tpl_vars['basic_info']['qc_category']; ?>
" >
                <?php echo $this->_tpl_vars['basic_info']['qc_category']; ?>

                
                <?php else: ?>
                <?php $_from = $this->_tpl_vars['mat_category']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['mat_cat100']):
?>
                     
                     <?php if ($this->_tpl_vars['mat_cat100']['id'] == $this->_tpl_vars['material_category_id']): ?>
                     	<input type="hidden" name="qc_category" value="<?php echo $this->_tpl_vars['mat_cat100']['category_name']; ?>
" ><?php echo $this->_tpl_vars['mat_cat100']['category_name']; ?>

                     <?php endif; ?>
                     
                <?php endforeach; endif; unset($_from); ?>
                
                <?php endif; ?>
           <!--<select name="qc_category">
             <option value="0" selected="selected">Choose Any</option>
			 <?php if ($this->_tpl_vars['basic_info']['qc_category']): ?>
			   <option value="<?php echo $this->_tpl_vars['basic_info']['qc_category']; ?>
" selected="selected"><?php echo $this->_tpl_vars['basic_info']['qc_category']; ?>
</option>
			 <?php endif; ?>
             <option value="Drug Solid Oral Dosage Form">Drug Solid Oral Dosage Form</option>
             <option value="Labeled/Relabeled Drug Product">Labeled/Relabeled Drug Product</option>
             <option value="Personal Care Product">Personal Care Product</option>
             <option value="Raw Material">Raw Material</option>
			 <option value="others">Others</option>
           </select>-->
           </label>
         </span></td>
       </tr>
     </table></td>
   </tr>
   <tr>
     <td align="center">&nbsp;</td>
   </tr>
  <tr>
    <td align="center"><table width="100%" border="0" cellspacing="0" cellpadding="0">
	
	<?php if ($this->_tpl_vars['present_sample'] == 'show'): ?>
		<?php $this->assign('check', 'checked'); ?>
		<?php $this->assign('div_show', 'block'); ?>
		<?php $this->assign('mode', 'edit'); ?>
		<?php $this->assign('vendor_id', $this->_tpl_vars['basic_info']['vmid']); ?>
	<?php else: ?>
		<?php $this->assign('check', ""); ?>
		<?php $this->assign('div_show', 'none'); ?>
		<?php $this->assign('mode', 'add'); ?>
		<?php $this->assign('vendor_info', $this->_tpl_vars['vendor_info']); ?>
		<?php $this->assign('vendor_id', $this->_tpl_vars['vendor_info']['vmid']); ?>
	<?php endif; ?>
      <tr>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Material Name : <span class="leftHead" style="font-size:12px; padding-left:0;"><?php echo $this->_tpl_vars['basic_info']['material_name']; ?>
</span>&nbsp;
          <input type="hidden" name="mat_name" value="<?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
" />&nbsp;&nbsp;<a href = "javascript:void(0)" onclick = "document.getElementById('light').style.display='block';document.getElementById('fade').style.display='block'" style="font-weight:normal; font-size:11px;">Show items</a></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Material Id  : <span class="leftHead" style="font-size:12px; padding-left:0;"><a href="<?php echo $this->_config[0]['vars']['material']; ?>
/detail_material.php?page_action=material&color=A4&mat_id=<?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
"><?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
</a></span>&nbsp;
	  <input type="hidden" name="matIdForImage" value="<?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
" />
          <input type="hidden" name="pro_code" value="<?php echo $this->_tpl_vars['basic_info']['wl_item_no']; ?>
" />&nbsp;</td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Delivery Date : <span class="leftHead" style="font-size:12px; padding-left:0;"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['date_delivery'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></span>
          <input type="hidden" name="rec_date" value="<?php echo $this->_tpl_vars['basic_info']['date_received']; ?>
" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal" colspan="2"> Material Code : <span class="leftHead" style="font-size:12px; padding-left:0;">
        
        <a href="<?php if ($this->_tpl_vars['basic_info']['po_id'] == '0'): ?>free_material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['basic_info']['mrid']; ?>
&material_id=<?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['basic_info']['delivery_receiver_id']; ?>
<?php else: ?>material_receive.php?material_receive_id=<?php echo $this->_tpl_vars['basic_info']['mrid']; ?>
&material_id=<?php echo $this->_tpl_vars['basic_info']['mmid']; ?>
&delivery_id=<?php echo $this->_tpl_vars['basic_info']['delivery_receiver_id']; ?>
<?php endif; ?>" target="_blank"><?php echo $this->_tpl_vars['basic_info']['material_code']; ?>
</a>
        
          <input type="hidden" name="mat_code" value="<?php echo $this->_tpl_vars['basic_info']['material_code']; ?>
" /></span></td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="middle" class="txtBlackbold_normal">supplier : <span class="leftHead" style="font-size:12px; padding-left:0;"><?php if ($this->_tpl_vars['vendor_info']['vendor_name']): ?><a href="<?php echo $this->_config[0]['vars']['vendor']; ?>
/vendor_detail.php?page_action=vendor&id=<?php echo $this->_tpl_vars['vendor_info']['vmid']; ?>
"><?php echo $this->_tpl_vars['vendor_info']['vendor_name']; ?>
</a><?php else: ?><a href="<?php echo $this->_config[0]['vars']['vendor']; ?>
/vendor_detail.php?page_action=vendor&id=<?php echo $this->_tpl_vars['basic_info']['vmid']; ?>
"><?php echo $this->_tpl_vars['basic_info']['vendor_name']; ?>
</a><?php endif; ?></span><input type="hidden" name="vendor_id" value="<?php if ($this->_tpl_vars['vendor_info']['vendor_name']): ?><?php echo $this->_tpl_vars['vendor_info']['vmid']; ?>
<?php else: ?><?php echo $this->_tpl_vars['basic_info']['vmid']; ?>
<?php endif; ?>" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Lot No.: <?php echo $this->_tpl_vars['basic_info']['lotno']; ?>
<input type="hidden" name="lot_no" value="<?php echo $this->_tpl_vars['basic_info']['lotno']; ?>
" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Date COA Received : 
         <span class="leftHead" style="font-size:12px; padding-left:0;">
	 <?php if ($this->_tpl_vars['basic_info']['coa_image'] != ''): ?>
	 	<a href="../uploads/images/material_received/coa/<?php echo $this->_tpl_vars['basic_info']['coa_image']; ?>
">
		<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['coa_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
		</a>
	 <?php else: ?>
		<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['coa_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	 <?php endif; ?>
	</span>
	<input type="hidden" name="coa_date" value="<?php echo $this->_tpl_vars['basic_info']['coa_date']; ?>
" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> 
          <span class="leftHead" style="font-size:12px; padding-left:0;"></span>
          <input type="hidden" name="exp_date" value="<?php echo $this->_tpl_vars['basic_info']['exp_date']; ?>
" /></td>
      </tr>
	  
      <tr>
        <td colspan="5"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td class="txtBlackbold_normal">
	              <table border="0" cellspacing="0" cellpadding="0">
	                <tr>
	                  <td class="txtBlackbold_normal">References:
 <?php $this->assign('count_ref', 0); ?>
	                  <?php $_from = $this->_tpl_vars['material_reference_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['material_reference']):
?>
	                  	<?php if ($this->_tpl_vars['count_ref'] > 0): ?>
	                  		,
	                  	<?php endif; ?>
	                  	<?php if ($this->_tpl_vars['material_reference']['name']): ?>
	                  		<?php echo $this->_tpl_vars['material_reference']['text']; ?>
-><?php echo $this->_tpl_vars['material_reference']['name']; ?>

	                    <?php endif; ?>
	                  	<?php $this->assign('count_ref', 1); ?>
	                  <?php endforeach; endif; unset($_from); ?> 

</td>
	                  <td></td>
	                  <td style="padding-left:10px;">
	                  
	                  </td>
	                </tr>
			<tr>
	                  <td class="txtBlackbold_normal" colspan="3">
Date Mfg: <?php if ($this->_tpl_vars['basic_info']['mfg_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['date_of_mfg'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;&nbsp;&nbsp;Exp Date:<?php if ($this->_tpl_vars['basic_info']['exp_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['exp_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?>&nbsp;&nbsp;&nbsp; 
	                  Bulk Expiration Date:
	                 <?php if ($this->_tpl_vars['basic_info']['bulk_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php if ($this->_tpl_vars['basic_info']['bulk_expiration_date'] == ""): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['bulk_expiration_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?><br>
	                  Repackage By  Date:<?php if ($this->_tpl_vars['basic_info']['repackage_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php if ($this->_tpl_vars['basic_info']['repackage_date'] == ""): ?>Not Specified<?php else: ?><?php echo $this->_tpl_vars['basic_info']['repackage_date']; ?>
<?php endif; ?><?php endif; ?><br>
			Retest  Date:<?php if ($this->_tpl_vars['basic_info']['retest_date_not_specified'] == 'Y'): ?>Not Specified<?php else: ?><?php if ($this->_tpl_vars['basic_info']['retest_date'] == ""): ?>Not Specified<?php else: ?><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "date.tpl", 'smarty_include_vars' => array('date' => $this->_tpl_vars['basic_info']['retest_date'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?><?php endif; ?><?php endif; ?>
	                  </td>
	                </tr>
	              </table>
              </td>
            </tr>
        </table></td>
      </tr>
      <tr>
        <td colspan="5" class="txtBlackbold_normal">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="4" class="txtBlackbold_normal"></td>
      </tr>
    </table></td>
  </tr>
  <tr><td>&nbsp;</td></tr>
   <tr>
    <td align="left">
	<table width="71%" border="0" align="center" cellpadding="0" cellspacing="0">
      <tr>
        <td width="59%" align="center" valign="top">
	<table width="100%" border="0" cellspacing="2" cellpadding="2" class="bodLogin">
	<tr>
		<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="3">Sampling Information</td>
	</tr>
	    <?php $this->assign('count', 1); ?>
	    <?php $_from = $this->_tpl_vars['sample_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['samples']):
?>
            <tr>
              <td width="42%" align="left" valign="middle" class="txtBlackbold_normal">
		<?php if ($this->_tpl_vars['samples']['lab_visual'] == 'v'): ?>
			Visual Samples
		<?php elseif ($this->_tpl_vars['samples']['lab_visual'] == 'l'): ?>
			Lab Samples
		<?php endif; ?>
		<input type="hidden" name="material_receive_sample_id<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['id']; ?>
">
		<input type="hidden" name="pkgs_to_sample<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['Pkgs_to_Sample']; ?>
">
		<input type="hidden" name="samples_pkgs<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['Samples_Pkgs']; ?>
">
	      </td>
	      <td width="2%">:</td>
	      <td width="56%"  align="left" valign="middle">
			<input type="hidden" name="total_samples<?php echo $this->_tpl_vars['count']; ?>
" value="<?php echo $this->_tpl_vars['samples']['Total_Samples']; ?>
">
			<input type="hidden" name="exam_type<?php echo $this->_tpl_vars['count']; ?>
" value="<?php if ($this->_tpl_vars['samples']['lab_visual'] == 'v'): ?>v<?php else: ?>l<?php endif; ?>">
				<?php echo $this->_tpl_vars['samples']['Total_Samples']; ?>

			
	      </td>	 
            </tr>
		<?php $this->assign('count', $this->_tpl_vars['count']+1); ?>
            <?php endforeach; endif; unset($_from); ?>
	 	
        </table>
	<table cellspacing="2" cellpadding="2" class="bodLogin" width="99%">
		<tr>
			<td><u>Test Type</u></td>
			<td><u>Resample Amount</u></td>
			<td><u>Performed By</u></td>
		</tr>
		 <tr>
		<td>
<input type="hidden" name="sample_by" id="sample_by" value="<?php echo $this->_tpl_vars['basic_info']['perform_by']; ?>
">

<input type="hidden" name="sample_on" id="sample_on" value="<?php echo $this->_tpl_vars['basic_info']['perform_on']; ?>
">

		<input type="radio" name="radRegular" value="Regular" onclick="javascript: set_name_date_sample('perform_by_on');" <?php if ($this->_tpl_vars['basic_info']['sample_test_type'] == 'Regular'): ?> checked <?php endif; ?>>Regular<input type="radio" name="radRegular" value="Retest" onclick="javascript: set_name_date_sample('perform_by_on');" <?php if ($this->_tpl_vars['basic_info']['sample_test_type'] == 'Retest'): ?> checked <?php endif; ?>>Retest</td><td><input type="text" name="txtResample" onkeyup="javascript: set_name_date_sample('perform_by_on');" size="6" value="<?php echo $this->_tpl_vars['basic_info']['resample_amt']; ?>
"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => 'lab_sample_unit','id' => 'lab_sample_unit','class' => "",'field' => 'name','var' => $this->_tpl_vars['costbasis'],'index' => $this->_tpl_vars['basic_info']['resample_unit'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td><td id="perform_by_on"><?php echo $this->_tpl_vars['basic_info']['perform_by']; ?>
 on <?php echo $this->_tpl_vars['basic_info']['perform_on']; ?>
</td>
	</tr> 	
	</table>
	</td>
	<td width="41%"><b>Material Image</b><br>
	<input type="hidden" name="matImage" id="matImage" value="<?php echo $this->_tpl_vars['qc_materialImage']; ?>
" />
	<?php $this->assign('not_avail_img', $this->_tpl_vars['qc_materialImage']); ?>
<img src="<?php if ($this->_tpl_vars['qc_materialImage'] != '1' && $this->_tpl_vars['qc_materialImage'] != ""): ?><?php if (file_exists ( "../uploads/images/material/".($this->_tpl_vars['not_avail_img']) )): ?>../uploads/images/material/<?php echo $this->_tpl_vars['qc_materialImage']; ?>
<?php else: ?>../uploads/images/no_image.jpg<?php endif; ?><?php else: ?>../uploads/images/no_image.jpg<?php endif; ?>" height="120" width="120"></td>
      </tr>
    </table>
	
	</td>

  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
    <td align="center">
	
	

	<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top">
	 
		<table width="100%" border="0" cellspacing="0" cellpadding="0" class="bodLogin">
		<tr>
			<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">Ingredients</td>
		</tr>
		<tr>
			<td colspan="2" align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
				<tr style="background-color:#dfdfdf;">	 
					<td width="20%" align="left" valign="middle"><strong>Amount</strong>&nbsp;per <input type="text" name="txtActive1" size="4" value="<?php echo $this->_tpl_vars['basic_info']['ing_active_txt1']; ?>
">&nbsp;<input type="text" name="txtActive2" size="6" value="<?php echo $this->_tpl_vars['basic_info']['ing_active_txt2']; ?>
">&nbsp;</td>
					<td width="20%" align="left" valign="middle"><strong>Strength</strong></td>
					<td width="20%" align="left" valign="middle"><strong>Label/COA/Other</strong></td>
					<td width="20%" align="left" valign="middle"><strong>Performed By</strong></td>
				</tr>
			</table></td>
		</tr>
		<?php $this->assign('active', 0); ?>
		<?php $this->assign('dietary', 0); ?>
		<?php $this->assign('inactive', 0); ?>
		<?php $this->assign('ingr_id_val', 0); ?>

		<?php $_from = $this->_tpl_vars['ingredient_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ingredient_info1']):
?>
			<?php if ($this->_tpl_vars['ingredient_info1']['imidm'] != $this->_tpl_vars['ingr_id_val']): ?>
				<?php if ($this->_tpl_vars['ingredient_info1']['state'] == 'ACTIVE' || $this->_tpl_vars['ingredient_info1']['state'] == 'Active'): ?>
				<tr>
					<td align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
					  	<?php if ($this->_tpl_vars['active'] == 0): ?>
						<tr style="background-color:#dfdfdf;">
							<td align="left" class="textbox_text_delimited"><strong>Active</strong></td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
							<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing_active" id="all_chk_ing_active" onclick="javascript: set_all_chk_active();" value="Y" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>checked<?php endif; ?>>Not specified</td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
						</tr>
					 	<?php endif; ?>
						<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>

								<input type="hidden" name="ingredent_state_active<?php echo $this->_tpl_vars['active']; ?>
" value="Active" />
								<input type="hidden" name="ingredent_item_active<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>
" />
								<input type="hidden" name="mat_ingr_id<?php echo $this->_tpl_vars['active']; ?>
" id="mat_ingr_id<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['miid']; ?>
" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);"><?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>

								<input type="hidden" name="ingredent_str_active<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>
" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Acc'): ?>
									<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
" id="radiobutton_active1<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Acc" checked="checked" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
									<?php else: ?>
									<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
"   id="radiobutton_active1<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Acc" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');"  />
								<?php endif; ?>
								Not specified
								<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Rej'): ?>
									<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
" id="radiobutton_active2<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Rej",preform_by,perform_on checked="checked" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
									<?php else: ?>
									<input name="radiobutton_active<?php echo $this->_tpl_vars['active']; ?>
" id="radiobutton_active2<?php echo $this->_tpl_vars['active']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date_ing_active('<?php echo $this->_tpl_vars['active']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
								<?php endif; ?>
							Listed
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_active_<?php echo $this->_tpl_vars['active']; ?>
">
								<?php if ($this->_tpl_vars['ingredient_info1']['preform_by']): ?>	
									<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>

								<?php endif; ?>
							</td>
						</tr>
					</table><input type="hidden" name="total_active" id="total_active" value="<?php echo $this->_tpl_vars['active']; ?>
" /><input type="hidden" name="txtIngPerformed_by_act<?php echo $this->_tpl_vars['active']; ?>
" id="txtIngPerformed_by_act<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
"><input type="hidden" name="txtIngPerformed_on_act<?php echo $this->_tpl_vars['active']; ?>
" id="txtIngPerformed_on_act<?php echo $this->_tpl_vars['active']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>
"></td>
			  	</tr>
				<?php $this->assign('active', $this->_tpl_vars['active']+1); ?>
				<?php elseif ($this->_tpl_vars['ingredient_info1']['state'] == 'DIETARY' || $this->_tpl_vars['ingredient_info1']['state'] == 'Dietary'): ?>
				<tr>
					<td align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
					<?php if ($this->_tpl_vars['dietary'] == 0): ?> 
						<tr style="background-color:#dfdfdf;">
							<td align="left" class="textbox_text_delimited"><strong>Dietary</strong></td><td width="20%" align="center" class="textbox_text_delimited"></td>
							<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing_dietary" id="all_chk_ing_dietary" onclick="javascript: set_all_chk_dietary();" value="Y" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>checked<?php endif; ?>>Not specified</td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
						</tr>
						<?php endif; ?>
						<tr>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								<input type="hidden" name="ingredent_state_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="Dietary" />
								<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>

								<input type="hidden" name="ingredent_item_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>
" />
								<input type="hidden" name="mat_ingr_id_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="mat_ingr_id_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['miid']; ?>
" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>

								<input type="hidden" name="ingredent_str_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>
" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Acc'): ?>
								<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary1<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio" value="Acc" checked="checked"  onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
								<?php else: ?>
								<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary1<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio"  value="Acc" onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" />
								<?php endif; ?>
								Not specified
								<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Rej'): ?>
								<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary2<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
								<?php else: ?>
								<input name="radiobutton_dietary<?php echo $this->_tpl_vars['dietary']; ?>
" id="radiobutton_dietary2<?php echo $this->_tpl_vars['dietary']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date_ing_die('<?php echo $this->_tpl_vars['dietary']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
								<?php endif; ?>
								Listed
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_die<?php echo $this->_tpl_vars['dietary']; ?>
">
							<?php if ($this->_tpl_vars['ingredient_info1']['preform_by']): ?>
								<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>

							<?php endif; ?>
							</td>
						</tr>
					</table>
					<input type="hidden" name="txtIngPerformed_by_die<?php echo $this->_tpl_vars['dietary']; ?>
" id="txtIngPerformed_by_die<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
">
					<input type="hidden" name="txtIngPerformed_on_die<?php echo $this->_tpl_vars['dietary']; ?>
" id="txtIngPerformed_on_die<?php echo $this->_tpl_vars['dietary']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>
">
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
				<?php $this->assign('dietary', $this->_tpl_vars['dietary']+1); ?>
			   	<?php elseif ($this->_tpl_vars['ingredient_info1']['state'] == 'INACTIVE' || $this->_tpl_vars['ingredient_info1']['state'] == 'InActive' || $this->_tpl_vars['ingredient_info1']['state'] == 'Inactive'): ?>
			  	<tr>
					<td align="center" class="txtBlackbold_normal">
					<table width="100%" border="0" cellspacing="1" cellpadding="4">
					<?php if ($this->_tpl_vars['inactive'] == 0): ?> 
					<tr style="background-color:#dfdfdf;">
							<td align="left" class="textbox_text_delimited"><strong>Inactive</strong></td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
							<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing" id="all_chk_ing" onclick="javascript: set_all_chk();" value="Y" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>checked<?php endif; ?>>Not specified</td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
					</tr>
					<?php endif; ?>
					<tr>
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
							<input type="hidden" name="ingredent_state_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="Inactive" />
							<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>

							<input type="hidden" name="ingredent_item_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['item']; ?>
" />
							<input type="hidden" name="mat_ingr_id_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="mat_ingr_id_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['miid']; ?>
" />
						</td>
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
							<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>

							<input type="hidden" name="ingredent_str_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['strength']; ?>
" />
						</td>
						
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
						
							<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Acc'): ?>
							<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive1<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio" value="Acc" checked="checked"  onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?>  />
							<?php else: ?>
							<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive1<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio"  value="Acc" onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" />
							<?php endif; ?>
							Not specified
							
							<?php if ($this->_tpl_vars['ingredient_info1']['coa'] == 'Rej'): ?>
							<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive2<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
							<?php else: ?>
							<input name="radiobutton_inactive<?php echo $this->_tpl_vars['inactive']; ?>
" id="radiobutton_inactive2<?php echo $this->_tpl_vars['inactive']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date_ing('<?php echo $this->_tpl_vars['inactive']; ?>
');" <?php if ($this->_tpl_vars['ingredient_info1']['not_specified'] == 'Y'): ?>readonly<?php endif; ?> />
							<?php endif; ?>
							Listed
						</td>
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_<?php echo $this->_tpl_vars['inactive']; ?>
">
						<?php if ($this->_tpl_vars['ingredient_info1']['preform_by']): ?>
							<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>

						<?php endif; ?>
						</td>
					</tr>
					</table><input type="hidden" name="txtIngPerformed_by<?php echo $this->_tpl_vars['inactive']; ?>
" id="txtIngPerformed_by<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['preform_by']; ?>
"><input type="hidden" name="txtIngPerformed_on<?php echo $this->_tpl_vars['inactive']; ?>
" id="txtIngPerformed_on<?php echo $this->_tpl_vars['inactive']; ?>
" value="<?php echo $this->_tpl_vars['ingredient_info1']['perform_on']; ?>
">
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
				<?php $this->assign('inactive', $this->_tpl_vars['inactive']+1); ?>
			   <?php endif; ?>
			  <?php endif; ?>
		<?php $this->assign('ingr_id_val', $this->_tpl_vars['ingredient_info1']['imidm']); ?>
	  <?php endforeach; endif; unset($_from); ?>
	  <input type="hidden" name="total_inactive" id="total_inactive" value="<?php echo $this->_tpl_vars['inactive']; ?>
" />
	  <input type="hidden" name="total_dietary" id="total_dietary" value="<?php echo $this->_tpl_vars['dietary']; ?>
" />
	</table></td>
    </tr>
</table></td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  
  
   <tr>
     <td align="center">
	 <?php $this->assign('test_count', 0); ?>
	 <?php $this->assign('test_id', 0); ?>
	 <?php $this->assign('test_type_count', 0); ?>
	 <table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
		<tr>
			<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="7">Tests</td>
		</tr>
	 	<?php $_from = $this->_tpl_vars['test_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['test_info']):
?>
	 	<?php if ($this->_tpl_vars['test_type_name'] != $this->_tpl_vars['test_info']['ttmatname']): ?>
		<tr>
			<td colspan="8" align="left" style="padding-bottom:5px; padding-top:15px;">
			<strong><?php echo $this->_tpl_vars['test_info']['ttmatname']; ?>
</strong>
			<input type="hidden" name="test_type<?php echo $this->_tpl_vars['test_type_count']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" />
			<input type="hidden" name="total_test_type" value="<?php echo $this->_tpl_vars['test_type_count']; ?>
" /></td>
		</tr>
		<tr>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Test Name </strong></div></td>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Specifications</strong></div></td>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Reference</strong></div></td>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>COA</strong></div></td>
			<td><!--<div><strong>Deviation</strong></div>--></td>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>W&L Results</strong></div></td>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>W&L</strong></div></td>
			<td align="left" valign="middle" class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;"><div><strong>Test Performed By</strong></div></td>
		</tr>
	 	<?php $this->assign('test_type_count', $this->_tpl_vars['test_type_count']+1); ?>
	 	<?php endif; ?>
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
				<td width="12%" align="left" valign="top" style="border: 1px solid rgb(238, 238, 238);"><input type="hidden" name="test_mat_id<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="test_mat_id<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['tmatid']; ?>
" /><?php echo $this->_tpl_vars['test_info']['testname']; ?>
<input type="hidden" name="test_name<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['testname']; ?>
" class="textarea_text"/></td>
				<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);">
				<textarea name="test_spec<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="test_spec<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" rows="<?php echo smarty_function_math(array('equation' => "x/y",'x' => ((is_array($_tmp=$this->_tpl_vars['test_info']['spec'])) ? $this->_run_mod_handler('count_characters', true, $_tmp) : smarty_modifier_count_characters($_tmp)),'y' => 20,'format' => "%.0f"), $this);?>
" cols="30"><?php echo $this->_tpl_vars['test_info']['spec']; ?>
</textarea>
				</td>
				<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><input type="text" name="test_ref<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['tmatref']; ?>
" class="textarea_text" readonly /></td>
			<td width="15%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);">
			<div align="left">	
			<?php if ($this->_tpl_vars['test_info']['coa'] == 'Acc'): ?>
				<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc" checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php else: ?>
				<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
"  id="coaacc1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');"/>
			<?php endif; ?>
			Acc		
			<?php if ($this->_tpl_vars['test_info']['coa'] == 'Rej'): ?>
				<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej"  checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php else: ?>
				<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php endif; ?>
			Rej
			<?php if ($this->_tpl_vars['test_info']['coa'] == "N/S"): ?>
				<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="N/S"  checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php else: ?>
				<input name="coaacc<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="coaacc2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="N/S" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php endif; ?>
			N/S</div>
			</td>
			<td>&nbsp;</td>
			<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">
			<input name="ntdevv<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="text" id="ntdev<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" size="20" value="<?php echo $this->_tpl_vars['test_info']['modiv']; ?>
" onkeyup="set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			</div><input type="hidden" name="total_test" value="<?php echo $this->_tpl_vars['test_count']; ?>
" /><input type="hidden" name="txtTestPerform_by<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="txtTestPerform_by<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['preform_by']; ?>
"><input type="hidden" name="txtTestPerform_on<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="txtTestPerform_on<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" value="<?php echo $this->_tpl_vars['test_info']['perform_on']; ?>
"></td>
			<td width="17%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">	
			<?php if ($this->_tpl_vars['test_info']['normal_test'] == 'Acc'): ?>
				<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc"  onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" checked="checked" />
			<?php else: ?>
				<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom1<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Acc" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');"  />
			<?php endif; ?>
				Acc		
			<?php if ($this->_tpl_vars['test_info']['normal_test'] == 'Rej'): ?>
				<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php else: ?>
				<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom2<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="Rej" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php endif; ?>
			Rej
			<?php if ($this->_tpl_vars['test_info']['normal_test'] == 'na'): ?>
				<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom3<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="na" checked="checked" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php else: ?>
				<input name="nom<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" id="nom3<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
" type="radio" value="na" onclick="javascript: set_name_date('<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
');" />
			<?php endif; ?>
			N/A
			</div></td>
			<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);" id="perform_by<?php echo $this->_tpl_vars['test_count']; ?>
<?php echo $this->_tpl_vars['test_info']['ttmatid']; ?>
"><?php if ($this->_tpl_vars['test_info']['preform_by']): ?><?php echo $this->_tpl_vars['test_info']['preform_by']; ?>
 on <?php echo $this->_tpl_vars['test_info']['perform_on']; ?>
<?php endif; ?></td>
		</tr>
	   	<?php $this->assign('test_count', $this->_tpl_vars['test_count']+1); ?>
	   	<?php $this->assign('test_type_name', $this->_tpl_vars['test_info']['ttmatname']); ?>
	   	<?php $this->assign('test_id', $this->_tpl_vars['test_info']['testmatid']); ?>
       <?php endforeach; endif; unset($_from); ?>
     </table></td>
   </tr>
   <tr>
     <td align="center">&nbsp;</td>
   </tr>
 <tr>
       <td align="left">
		<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			 <tr><td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">Others Information</td>
    			  </tr>
		 	<tr>	
				<td><input type="checkbox" name="chkReserve" value="Y" <?php if ($this->_tpl_vars['qc_others_info']['reserver_sample']): ?> checked<?php endif; ?>>Reserve Sample Retained</td>
				<td>&nbsp;</td>
				
 			</tr>
			<tr>	
				
				<td>
					Lab Notebook No.<input type="text" name="txtLabNote" size="6" value="<?php echo $this->_tpl_vars['qc_others_info']['note_book_number']; ?>
"><br>
			</td>
 			</tr>
			<tr>	
				
				<td>
					Page Number : <input type="text" name="txtPageNumber" value="<?php echo $this->_tpl_vars['qc_others_info']['page_number']; ?>
" size="6">
				</td>
 			</tr>
<?php if ($this->_tpl_vars['basic_info']['qc_status'] >= 3): ?>
			 <tr><td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><u>Sticker Printing Information</u></td>
    			  </tr>
			<tr>
				<td>
					<table>
						<tr>
							<td>No. of release sticker to be printed:</td>
							<td><input type="text" name="txtReleaseSticker" size="6" value="<?php echo $this->_tpl_vars['qc_others_info']['release_sticker']; ?>
">&nbsp;&nbsp;<a target="_blank" href="qc_sticker_print.php?qc_id=<?php echo $_GET['last_id']; ?>
&material_code=<?php echo $this->_tpl_vars['basic_info']['material_code']; ?>
&type=Released" target="_blank">Print</a></td>
				
						</tr>
						<tr>
							<td>No. of rejected sticker to be printed:</td>
							<td><input type="text" name="txtRejectedSticker" size="6" value="<?php echo $this->_tpl_vars['qc_others_info']['reject_sticker']; ?>
">&nbsp;&nbsp;<a target="_blank" href="qc_sticker_print.php?qc_id=<?php echo $_GET['last_id']; ?>
&material_code=<?php echo $this->_tpl_vars['basic_info']['material_code']; ?>
&type=Rejected" target="_blank">Print</a></td>
				
						</tr>
						<tr>
							<td>No. of quarantine sticker to be printed:</td>
							<td><input type="text" name="txtQCSticker" size="6" value="<?php echo $this->_tpl_vars['qc_others_info']['qc_sticker']; ?>
">&nbsp;&nbsp;<a target="_blank" href="qc_sticker_print.php?qc_id=<?php echo $_GET['last_id']; ?>
&material_code=<?php echo $this->_tpl_vars['basic_info']['material_code']; ?>
&type=Quarantine" target="_blank">Print</a></td>
				
						</tr>
					</table>

				</td>
			</tr>
<?php endif; ?>
		</table>

	</td>
   </tr>
<!-- Code block QC Deveation Box1-->

   <tr>
     <td align="center">&nbsp;</td>
   </tr>
   <tr>
    <td align="center" class="leftHeadSub">
    <table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			 <tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">QC Deviation Box1</td>
    			  </tr>
			   <tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><?php if ($this->_tpl_vars['basic_info']['deviation_log']): ?>Deviation Log No # <?php echo $this->_tpl_vars['basic_info']['deviation_log']; ?>
<?php endif; ?><input type="hidden" name="txtDevLog" value="<?php if ($this->_tpl_vars['basic_info']['deviation_log']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log']; ?>
<?php endif; ?>"></td>
    			  </tr>
			  <tr>
				<td>
					<?php $this->assign('count', 1); ?>
					<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab1">
						<tr>
							<td>Date</td>
							<td>Record of Events</td>
							<td>Investigation by</td>
							<td>Approve</td>
							<td>Approved By</td>
							<td>Approved On</td>
							<td></td>
							<td></td>
						</tr>
						<?php if ($this->_tpl_vars['qc_deviation_info']): ?>
							<?php $_from = $this->_tpl_vars['qc_deviation_info']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deviation_info']):
?>
					<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="devDate<?php echo $this->_tpl_vars['count']; ?>
" id="devDate<?php echo $this->_tpl_vars['count']; ?>
" size="20" value="<?php echo $this->_tpl_vars['deviation_info']['date']; ?>
" onClick="showCalendar('devDate<?php echo $this->_tpl_vars['count']; ?>
','button1')"></td>
							
							<td><textarea name="devEvents<?php echo $this->_tpl_vars['count']; ?>
" id="devEvents<?php echo $this->_tpl_vars['count']; ?>
" cols="10" onkeyup="javascript: set_investigation(<?php echo $this->_tpl_vars['count']; ?>
);"><?php echo $this->_tpl_vars['deviation_info']['record_of_events']; ?>
</textarea></td>
							<td><input type="text" name="devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" id="devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['investigation_by']; ?>
"></td>
							<td>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "devApprove".($this->_tpl_vars['count']),'id' => "devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'index' => $this->_tpl_vars['deviation_info']['approve'],'extra' => "onchange='set_approve(".($this->_tpl_vars['count']).")'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
							<td><input type="text" name="devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" id="devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['approved_by']; ?>
"></td>
							<td><input type="text" name="devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" id="devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['approved_on']; ?>
"></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onclick="insertRow(1);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,1)" title="Delete This Row" /></td>
						</tr>	
						        <?php $this->assign('count', $this->_tpl_vars['count']+1); ?> 
							<?php endforeach; endif; unset($_from); ?>


						<?php endif; ?>
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="devDate<?php echo $this->_tpl_vars['count']; ?>
" id="devDate<?php echo $this->_tpl_vars['count']; ?>
" size="20" value="" onClick="showCalendar('devDate<?php echo $this->_tpl_vars['count']; ?>
','button1')"></td>
							<td><textarea name="devEvents<?php echo $this->_tpl_vars['count']; ?>
" id="devEvents<?php echo $this->_tpl_vars['count']; ?>
" cols="10" onkeyup="javascript: set_investigation(<?php echo $this->_tpl_vars['count']; ?>
);"></textarea></td>
							<td><input type="text" name="devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" id="devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "devApprove".($this->_tpl_vars['count']),'id' => "devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
							<td><input type="text" name="devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" id="devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td><input type="text" name="devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" id="devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onclick="insertRow(1);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,1)" title="Delete This Row" /></td>
						</tr>		
					</table>
				</td>
			</tr>
		 	<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><a href="deviation_report.php?qc_id=<?php echo $_REQUEST['last_id']; ?>
&log_no=<?php if ($this->_tpl_vars['basic_info']['deviation_log']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log']; ?>
<?php endif; ?>">Generate Report</a></td>
    			  </tr>
    			  
<!-- Code block QC Deveation Box2-->  			  
    <tr>
     <td align="center">&nbsp;</td>
   </tr>
   <tr>
    <td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			 <tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">QC Deviation Box2</td>
    			  </tr>
			   <tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><?php if ($this->_tpl_vars['basic_info']['deviation_log1']): ?>Deviation Log No # <?php echo $this->_tpl_vars['basic_info']['deviation_log1']; ?>
<?php endif; ?><input type="hidden" name="txtDevLog1" value="<?php if ($this->_tpl_vars['basic_info']['deviation_log1']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log1']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log1']; ?>
<?php endif; ?>"></td>
    			  </tr>
			  <tr>
				<td>
					<?php $this->assign('count', 1); ?>
					<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab2">
						<tr>
							<td>Date</td>
							<td>Record of Events</td>
							<td>Investigation by</td>
							<td>Approve</td>
							<td>Approved By</td>
							<td>Approved On</td>
							<td></td>
							<td></td>
						</tr>
						<?php if ($this->_tpl_vars['qc_deviation_info2']): ?>
							<?php $_from = $this->_tpl_vars['qc_deviation_info2']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deviation_info']):
?>
					<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box2devDate<?php echo $this->_tpl_vars['count']; ?>
" id="box2devDate<?php echo $this->_tpl_vars['count']; ?>
" size="20" value="<?php echo $this->_tpl_vars['deviation_info']['date']; ?>
" onClick="showCalendar('box2devDate<?php echo $this->_tpl_vars['count']; ?>
','button1')"></td>
							
							<td><textarea name="box2devEvents<?php echo $this->_tpl_vars['count']; ?>
" id="box2devEvents<?php echo $this->_tpl_vars['count']; ?>
" cols="10" onkeyup="javascript: box2set_investigation(<?php echo $this->_tpl_vars['count']; ?>
);"><?php echo $this->_tpl_vars['deviation_info']['record_of_events']; ?>
</textarea></td>
							<td><input type="text" name="box2devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" id="box2devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['investigation_by']; ?>
"></td>
							<td>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "box2devApprove".($this->_tpl_vars['count']),'id' => "box2devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'index' => $this->_tpl_vars['deviation_info']['approve'],'extra' => "onchange='box2set_approve(".($this->_tpl_vars['count']).")'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
							<td><input type="text" name="box2devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" id="box2devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['approved_by']; ?>
"></td>
							<td><input type="text" name="box2devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" id="box2devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['approved_on']; ?>
"></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onclick="insertRow(2);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,2)" title="Delete This Row" /></td>
						</tr>	
						        <?php $this->assign('count', $this->_tpl_vars['count']+1); ?> 
							<?php endforeach; endif; unset($_from); ?>


						<?php endif; ?>
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box2devDate<?php echo $this->_tpl_vars['count']; ?>
" id="box2devDate<?php echo $this->_tpl_vars['count']; ?>
" size="20" value="" onClick="showCalendar('box2devDate<?php echo $this->_tpl_vars['count']; ?>
','button1')"></td>
							<td><textarea name="box2devEvents<?php echo $this->_tpl_vars['count']; ?>
" id="box2devEvents<?php echo $this->_tpl_vars['count']; ?>
" cols="10" onkeyup="javascript: box2set_investigation(<?php echo $this->_tpl_vars['count']; ?>
);"></textarea></td>
							<td><input type="text" name="box2devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" id="box2devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "box2devApprove".($this->_tpl_vars['count']),'id' => "box2devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
							<td><input type="text" name="box2devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" id="box2devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td><input type="text" name="box2devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" id="box2devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onclick="insertRow(2);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,2)" title="Delete This Row" /></td>
						</tr>		
					</table>
				</td>
			</tr>
		 	<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><a href="deviation_report.php?qc_id=<?php echo $_REQUEST['last_id']; ?>
&log_no=<?php if ($this->_tpl_vars['basic_info']['deviation_log1']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log1']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log1']; ?>
<?php endif; ?>">Generate Report</a></td>
    			  </tr>
    			  
<!-- Code block QC Deveation Box3-->

<tr>
     <td align="center">&nbsp;</td>
   </tr>
   <tr>
    <td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			 <tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">QC Deviation Box3</td>
    			  </tr>
			   <tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><?php if ($this->_tpl_vars['basic_info']['deviation_log2']): ?>Deviation Log No # <?php echo $this->_tpl_vars['basic_info']['deviation_log2']; ?>
<?php endif; ?><input type="hidden" name="txtDevLog2" value="<?php if ($this->_tpl_vars['basic_info']['deviation_log2']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log2']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log2']; ?>
<?php endif; ?>"></td>
    			  </tr>
			  <tr>
				<td>
					<?php $this->assign('count', 1); ?>
					<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab3">
						<tr>
							<td>Date</td>
							<td>Record of Events</td>
							<td>Investigation by</td>
							<td>Approve</td>
							<td>Approved By</td>
							<td>Approved On</td>
							<td></td>
							<td></td>
						</tr>
						<?php if ($this->_tpl_vars['qc_deviation_info3']): ?>
							<?php $_from = $this->_tpl_vars['qc_deviation_info3']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['deviation_info']):
?>
					<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box3devDate<?php echo $this->_tpl_vars['count']; ?>
" id="box3devDate<?php echo $this->_tpl_vars['count']; ?>
" size="20" value="<?php echo $this->_tpl_vars['deviation_info']['date']; ?>
" onClick="showCalendar('box3devDate<?php echo $this->_tpl_vars['count']; ?>
','button1')"></td>
							
							<td><textarea name="box3devEvents<?php echo $this->_tpl_vars['count']; ?>
" id="box3devEvents<?php echo $this->_tpl_vars['count']; ?>
" cols="10" onkeyup="javascript: box3set_investigation(<?php echo $this->_tpl_vars['count']; ?>
);"><?php echo $this->_tpl_vars['deviation_info']['record_of_events']; ?>
</textarea></td>
							<td><input type="text" name="box3devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" id="box3devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['investigation_by']; ?>
"></td>
							<td>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "box3devApprove".($this->_tpl_vars['count']),'id' => "box3devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'],'index' => $this->_tpl_vars['deviation_info']['approve'],'extra' => "onchange='box3set_approve(".($this->_tpl_vars['count']).")'")));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
							<td><input type="text" name="box3devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" id="box3devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['approved_by']; ?>
"></td>
							<td><input type="text" name="box3devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" id="box3devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly value="<?php echo $this->_tpl_vars['deviation_info']['approved_on']; ?>
"></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onclick="insertRow(3);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,3)" title="Delete This Row" /></td>
						</tr>	
						        <?php $this->assign('count', $this->_tpl_vars['count']+1); ?> 
							<?php endforeach; endif; unset($_from); ?>


						<?php endif; ?>
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box3devDate<?php echo $this->_tpl_vars['count']; ?>
" id="box3devDate<?php echo $this->_tpl_vars['count']; ?>
" size="20" value="" onClick="showCalendar('box3devDate<?php echo $this->_tpl_vars['count']; ?>
','button1')"></td>
							<td><textarea name="box3devEvents<?php echo $this->_tpl_vars['count']; ?>
" id="box3devEvents<?php echo $this->_tpl_vars['count']; ?>
" cols="10" onkeyup="javascript: box3set_investigation(<?php echo $this->_tpl_vars['count']; ?>
);"></textarea></td>
							<td><input type="text" name="box3devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" id="box3devInvestigation<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td>
							<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "box3devApprove".($this->_tpl_vars['count']),'id' => "box3devApprove".($this->_tpl_vars['count']),'class' => "",'field' => 'name','var' => $this->_tpl_vars['approve_state'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
							</td>
							<td><input type="text" name="box3devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" id="box3devApproveBy<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td><input type="text" name="box3devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" id="box3devApproveOn<?php echo $this->_tpl_vars['count']; ?>
" size="10" readonly></td>
							<td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/plus.gif" border="0" id="insert<?php echo $this->_tpl_vars['count']; ?>
" onclick="insertRow(3);" title="Add Another Row"  /></td><td><img src="<?php echo $this->_config[0]['vars']['image_path']; ?>
/minus.gif" border="0" id="delete_second<?php echo $this->_tpl_vars['count']; ?>
" onclick="deleteRow_onclick_image(<?php echo $this->_tpl_vars['count']; ?>
,3)" title="Delete This Row" /></td>
						</tr>		
					</table>
				</td>
			</tr>
		 	<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><a href="deviation_report.php?qc_id=<?php echo $_REQUEST['last_id']; ?>
&log_no=<?php if ($this->_tpl_vars['basic_info']['deviation_log2']): ?><?php echo $this->_tpl_vars['basic_info']['deviation_log2']; ?>
<?php else: ?><?php echo $this->_tpl_vars['deviation_log2']; ?>
<?php endif; ?>">Generate Report</a></td>
    			  </tr>  			  
<!-- end of Code block QC Deveation Box3-->
   			  
		</table>
		<?php if ($this->_tpl_vars['qc_notes']): ?>
		<br>
		<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab1">
		<tr>
			<td class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;">QC Notes</td>
			
		</tr>
		<?php $_from = $this->_tpl_vars['qc_notes']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['rs']):
?>
		<tr>
			<td><?php echo $this->_tpl_vars['rs']['notes']; ?>
</td>
			
		</tr>
		<?php endforeach; endif; unset($_from); ?>						
		</table>
		<?php endif; ?>		
		



</td>
  </tr>
   <tr>
    <td align="center"><!--<textarea name="qcMainDev" cols="100" ><?php echo $this->_tpl_vars['basic_info']['deviation']; ?>
</textarea>--></td>
  </tr>
  <tr>
     <td align="center">&nbsp;</td>
   </tr>
   <tr>
    <td align="center" class="leftHead">Present Status Of This QC <?php echo $_REQUEST['last_id']; ?>
 is "<?php if ($this->_tpl_vars['qc_status_info']['qc_status']): ?><?php echo $this->_tpl_vars['qc_status_info']['qc_status']; ?>
<?php else: ?>Open<?php endif; ?>"</td>
  </tr>
<tr>
    <td align="center" class="leftHead"><input type="hidden" name="txtTestPerform_by" id="txtTestPerform_by" value="<?php echo $_SESSION['myName']; ?>
"> <input type="hidden" name="txtTestPerform_on" id="txtTestPerform_on" value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp) : smarty_modifier_date_format($_tmp)); ?>
">
</td>
  </tr>
  <tr>
  	<td align="left" valign="top">
		 <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "general/general_notes.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
	</td>
  </tr>
<tr><td style="padding-top:5px"></td></tr>
<tr><td align="left" valign="top">
<?php if (isset ( $this->_tpl_vars['basic_info']['qc_status'] )): ?>
<?php if ($this->_tpl_vars['basic_info']['qc_status'] != 5 && $this->_tpl_vars['basic_info']['qc_status'] == 4): ?>
<input type="submit" name="submit" value="Submit" onclick="javascript: add_qc('<?php echo $this->_tpl_vars['mode']; ?>
','3');" />
<?php endif; ?>
<?php if ($this->_tpl_vars['basic_info']['qc_status'] != 5 && $this->_tpl_vars['basic_info']['qc_status'] == 4): ?>
<input type="submit" name="svsmt" value="Save & submit later"  onclick="javascript: add_qc('<?php echo $this->_tpl_vars['mode']; ?>
','4');" />
<?php endif; ?>
<?php if ($this->_tpl_vars['basic_info']['qc_status'] == 3): ?>
<input type="submit" name="cancel" value="Reject"   onclick="javascript: add_qc('<?php echo $this->_tpl_vars['mode']; ?>
','5');" />
<?php endif; ?>
<?php if ($this->_tpl_vars['basic_info']['qc_status'] == 3): ?>
<input type="submit" name="accept" value="Accept"   onclick="javascript: add_qc('<?php echo $this->_tpl_vars['mode']; ?>
','6');" />
<?php endif; ?>
<?php else: ?>
<!--<input type="submit" name="submit" value="Submit" onclick="javascript: add_qc('<?php echo $this->_tpl_vars['mode']; ?>
','3');" />-->
<input type="submit" name="svsmt" value="Save & submit later"  onclick="javascript: add_qc('<?php echo $this->_tpl_vars['mode']; ?>
','4');" />
<?php endif; ?>
</td></tr>
</table>
</form>

<div id="light" class="white_content">
<table width="100%">
	<tr>
		<td colspan="2" align="right"><a href = "javascript:void(0)" onclick = "document.getElementById('light').style.display='none';document.getElementById('fade').style.display='none'">X Close</a></td>
	</tr>
	<tr>
		<td align="center" colspan="2"><h4>This Material is associated with the Items listed below</h4></td> 
	</tr>
	<tr>
		<td width="28%" align="left" valign="middle" class="textbox_text_delimited">Item Name</td><td width="72%" align="left" valign="middle" class="textbox_text_delimited">Item Code</td>
	</tr>
	<?php if ($this->_tpl_vars['material_item']): ?>
	<?php $_from = $this->_tpl_vars['material_item']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['material_item1']):
?>
	<tr>
		<td align="left" valign="middle"><?php echo $this->_tpl_vars['material_item1']['item']; ?>
</td><td align="left" valign="middle"><?php echo $this->_tpl_vars['material_item1']['item_number']; ?>
</td>
	</tr>
	<?php endforeach; endif; unset($_from); ?>
	<?php else: ?>
	<tr>
		<td align="center" colspan="2">No Item Information is present for this material</td> 
	</tr>
	<?php endif; ?>
</table>
</div>
<div id="fade" class="black_overlay"></div> 
<div style="text-align: left;"><input type="button" onclick="javascript:history.go(-1);" value="Go Back" /></div>