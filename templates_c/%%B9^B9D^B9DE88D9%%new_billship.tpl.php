<?php /* Smarty version 2.6.18, created on 2016-07-05 08:48:51
         compiled from billshipaddress/new_billship.tpl */ ?>
<?php ob_start(); ?>
<?php echo '

  <script src="/templates/js/jquery-latest.js"></script>

  <script type="text/javascript" src="/templates/js/jquery.validate.js"></script>
<style type="text/css">
* { font-family: Verdana; font-size: 96%; }
label { width: 10em; float: left; }
label.error { float: none; color: red; padding-left: .5em; vertical-align: top; }
p { clear: both; }
.submit { margin-left: 12em; }
em { font-weight: bold; padding-right: 1em; vertical-align: top; }
</style>
  <script>
  $(document).ready(function(){
    $("#frmBillship").validate();
  });
  </script>
'; ?>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/calendar_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/dropdown_search_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<?php echo '
<script language="javascript">
function new_billship()
{
   window.location.href="new_billship.php";
}
/*function search_mode()
{
   document.frmPoreport.mode.value="search";
}*/
function view_all()
{
	window.location.href="bill_ship_address.php";
}
/*function hide_div(str)
{
    document.getElementById(str).style.display="none"; 
}

function show_div(str)
{
document.getElementById(str).style.display="block";
}*/
function save_record(str)
{
   if(str==0)
   {
	   document.getElementById("mode").value="save";
	  // document.frmBillship.submit();
   }else{
       document.getElementById("mode").value="edit";
	  // document.frmBillship.submit();
   }
}
function delete_record()
{
        var where_to= confirm("Do you really want to delete??");
        if (where_to== true)
 		{
                document.getElementById("mode").value="delete";
	    		document.frmBillship.submit();
	    }
}
</script>
'; ?>



<form class="cmxform" name="frmBillship" id="frmBillship" action="#?<?php if ($this->_tpl_vars['window_type'] == 1): ?>window_type=1<?php endif; ?>" method="post">
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="id" id="id" value="<?php echo $this->_tpl_vars['id']; ?>
">
<?php if ($this->_tpl_vars['window_type'] == 1): ?>
	<input type="hidden" name="window_type" id="window_type" value="<?php echo $this->_tpl_vars['window_type']; ?>
" />
<?php endif; ?>

<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td>
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  <tr style="display:none;">
    <td width="98%" align="center" ><?php echo $this->_tpl_vars['title']; ?>
</td>
    <td width="2%">&nbsp;</td>
  </tr>
  <?php if ($this->_tpl_vars['window_type'] != 1): ?>
   <tr>
    <td width="98%" align="left" >
    <table width="15%" border="0" cellspacing="0" cellpadding="0" class="msgBGNew posLeft">
          <tr>
            <td align="center" valign="middle">
              <div id="addBtn"><input type="button" value="  NEW  " name="btnNew" onClick="javascript: new_billship();" />&nbsp;<input type="button" name="btnView" id="" value=" VIEW ALL " onClick="view_all();"></div>
            </td>
          </tr>
        </table>
        </td>
    <td width="2%">&nbsp;</td>
  </tr>
 <?php endif; ?>
</table>
</td></tr></table>


<table width="100%" border="0" cellspacing="0" cellpadding="0">
      
      <tr>
        <td align="center"  style="padding-top:15px" width="100%">
          <table width="98%" border="0" cellspacing="0" cellpadding="3" align="center" style="margin:0px 0 0 10px;" class="bodLogin">
		<!--<tr><td class="td_head" align="right">Company Name</td><td>:</td><td class="td_sub"  align="left"><?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => 'company_id','id' => 'company_id','class' => "",'field' => 'company_name','var' => $this->_tpl_vars['company_info'],'index' => $this->_tpl_vars['all_detail']['company_info_id'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?></td></tr>-->
              <tr><td>&nbsp;</td></tr>
              <tr><td width="113" align="right">Contact Name</td>
              <td width="8">:</td>
              <td align="left" class="td_sub"><em>*</em><input type="text" name="txtName" id="txtName" value="<?php echo $this->_tpl_vars['all_detail']['contact_name']; ?>
" class="required"></td></tr>
              <tr><td align="right">Contact Phone</td><td>:</td><td align="left"><em>*</em><input type="text" name="txtPhone" id="txtPhone" value="<?php echo $this->_tpl_vars['all_detail']['contact_phone']; ?>
" class="required"></td></tr>
              <tr><td align="right">Company Name</td><td>:</td><td align="left"><em>*</em><input type="text" name="company_name" id="company_name" value="<?php echo $this->_tpl_vars['all_detail']['company_name']; ?>
" class="required"></td></tr>
			  <tr><td align="right">Address</td><td>:</td><td  align="left"><em>*</em><input type="text" name="txtAddr" id="txtAddr" value="<?php echo $this->_tpl_vars['all_detail']['address']; ?>
" class="required"></td></tr>
              <tr><td align="right">City </td><td>:</td><td align="left"><em>*</em><input type="text" name="txtCity" id="txtCity" value="<?php echo $this->_tpl_vars['all_detail']['city']; ?>
" class="required"></td></tr>
              <tr><td align="right">State </td><td>:</td><td align="left"><em>*</em><input type="text" name="txtState" id="txtState" value="<?php echo $this->_tpl_vars['all_detail']['state']; ?>
" class="required"></td></tr>
              <tr><td align="right">Zip </td><td>:</td><td align="left"><em>*</em><input type="text" name="txtZip" id="txtZip" value="<?php echo $this->_tpl_vars['all_detail']['zip']; ?>
" class="required"></td></tr>
			  <tr><td align="right">&nbsp; </td> 
              <td></td>
              <td align="left" valign="top">
              <table width="18%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td align="left" valign="top"><input type="button" name="btnBack" id="btnBack" value=" Back " onClick="javascript: location.href='bill_ship_address.php';"></td>
                <td align="left" valign="top"><input type="submit" name="btnSave" id="btnSave" value=" Save " onClick="javascript: save_record(<?php echo $this->_tpl_vars['id']; ?>
);"></td>
                <?php if ($this->_tpl_vars['window_type'] != 1): ?><td  align="left"><?php if ($this->_tpl_vars['id'] != ""): ?><input type="button" name="btnDelete" value="Delete" onClick="javascript: delete_record();"><?php endif; ?></td><?php endif; ?>
              </tr>
            </table>

               
              </td>
              
              
              
              
              </tr>
			  <tr>
			    <td align="right">&nbsp;</td>
			    <td></td>
			    <td align="left" valign="top">&nbsp;</td>
		    </tr>
          </table>
        </td>
      </tr>
  </table>

</form>
 
  <?php $this->_smarty_vars['capture']['billshipaddress'] = ob_get_contents(); ob_end_clean(); ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dialog.tpl", 'smarty_include_vars' => array('content' => $this->_smarty_vars['capture']['billshipaddress'],'title' => $this->_tpl_vars['dialog_title'])));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
