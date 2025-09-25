{assign var="time" value=$smarty.now|date_format:'%I:%M %p'}
{include file="js/calendar_time_js.tpl"}
{include file="js/insertRow_js.tpl"}
{include file="js/specified_dropdownseach.js"}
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
	{ldelim}
		if(tableindex==1){ldelim}
			switch(i)
			{ldelim}
			case 3:
					c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$approve_state return="yes"}
					break;
			{rdelim}	
		{rdelim}	
		if(tableindex==2){ldelim}
			switch(i)
			{ldelim}
			case 3:
					c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$approve_state return="yes"}
					break;
			{rdelim}	
		{rdelim}
		if(tableindex==3){ldelim}
			switch(i)
			{ldelim}
			case 3:
					c1.innerHTML={include file="dropdown.tpl" name="'+cols[tableindex][i]+(obj.rows.length-1)+'" id="'+cols[tableindex][i]+(obj.rows.length-1)+'" class="" field="name"  var=$approve_state return="yes"}
					break;
			{rdelim}	
		{rdelim}
		
	{rdelim}
	function set_investigation(row_no)
	{ldelim}
	document.getElementById("devInvestigation"+row_no).value="{$smarty.session.logged_in_user_name}";
	document.getElementById("devDate"+row_no).value="{$smarty.now|date_format}"+" "+document.getElementById("current_time").value;
	//document.getElementById("devTime"+row_no).value=document.getElementById("current_time").value;
	{rdelim}
	
	function box2set_investigation(row_no)
	{ldelim}
	document.getElementById("box2devInvestigation"+row_no).value="{$smarty.session.logged_in_user_name}";
	document.getElementById("box2devDate"+row_no).value="{$smarty.now|date_format}"+" "+document.getElementById("current_time").value;
	//document.getElementById("devTime"+row_no).value=document.getElementById("current_time").value;
	{rdelim}
	
	function box3set_investigation(row_no)
	{ldelim}
	document.getElementById("box3devInvestigation"+row_no).value="{$smarty.session.logged_in_user_name}";
	document.getElementById("box3devDate"+row_no).value="{$smarty.now|date_format}"+" "+document.getElementById("current_time").value;
	//document.getElementById("devTime"+row_no).value=document.getElementById("current_time").value;
	{rdelim}
	
	function set_approve(row_no)
	{ldelim}
         //alert(row_no);
	document.getElementById("devApproveBy"+row_no).value="{$smarty.session.logged_in_user_name}";
	document.getElementById("devApproveOn"+row_no).value="{$smarty.now|date_format}"+" "+document.getElementById("current_time").value;
	
	{rdelim}
	
	function box2set_approve(row_no)
	{ldelim}
         //alert(row_no);
	document.getElementById("box2devApproveBy"+row_no).value="{$smarty.session.logged_in_user_name}";
	document.getElementById("box2devApproveOn"+row_no).value="{$smarty.now|date_format}"+" "+document.getElementById("current_time").value;
	
	{rdelim}
	
	function box3set_approve(row_no)
	{ldelim}
         //alert(row_no);
	document.getElementById("box3devApproveBy"+row_no).value="{$smarty.session.logged_in_user_name}";
	document.getElementById("box3devApproveOn"+row_no).value="{$smarty.now|date_format}"+" "+document.getElementById("current_time").value;
	
	{rdelim}
</script>
{literal}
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
			document.getElementById(text_box).readOnly='';  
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
	document.getElementById("mode_print").value='Y';
	document.QC_check.submit();
}
</script>
{/literal}







<form name="QC_check" action="#" method="post"  enctype="multipart/form-data" />
<input type="hidden" name="mode" id="mode" value="" />
<input type="hidden" name="mode_print" id="mode_print" value="" />
<input type="hidden" name="last_id" value="{$last_id}" />
<input type="hidden" name="code" value="{$code}" />
<input type="hidden" name="vendor" value="{if $vendor_info.vendor_name}{$vendor_info.vmid}{else}{$basic_info.vmid}{/if}" />
<input type="hidden" name="qc_status" id="qc_status" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden"  name="current_date" id="current_date" value="" />
<input type="hidden"  name="current_time" id="current_time" value="" />
<script language="javascript">
 get_Time();
</script>
{assign var=present_sample value=$present_sample}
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
    <td align="center" class="leftHead">Present Status Of This QC {$smarty.request.last_id} is "{if $qc_status_info.qc_status}{$qc_status_info.qc_status}{else}Open{/if}"
     	
	&nbsp;&nbsp;&nbsp;<a href="{$smarty.server.REQUEST_URI}&mode_print=Y" target="_BLANK"> <font color="red"> Print </font></a>
     
    </td>
  </tr>
  {assign var=basic_info value=$basic_info}
   <tr>
     <td align="left"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
       <tr>
         <td><span class="txtBlackbold_normal">Quality Control Category: 
           <label>
           		{if $basic_info.qc_category}
                <input type="hidden" name="qc_category" value="{$basic_info.qc_category}" >
                {$basic_info.qc_category}
                
                {else}
                {foreach from=$mat_category item=mat_cat100}
                     
                     {if $mat_cat100.id eq $material_category_id}
                     	<input type="hidden" name="qc_category" value="{$mat_cat100.category_name}" >{$mat_cat100.category_name}
                     {/if}
                     
                {/foreach}
                
                {/if}
           <!--<select name="qc_category">
             <option value="0" selected="selected">Choose Any</option>
			 {if $basic_info.qc_category}
			   <option value="{$basic_info.qc_category}" selected="selected">{$basic_info.qc_category}</option>
			 {/if}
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
	
	{if $present_sample eq "show"}
		{assign var=check value="checked"}
		{assign var=div_show value="block"}
		{assign var=mode value="edit"}
		{assign var=vendor_id value=$basic_info.vmid}
	{else}
		{assign var=check value=""}
		{assign var=div_show value="none"}
		{assign var=mode value="add"}
		{assign var=vendor_info value=$vendor_info}
		{assign var=vendor_id value=$vendor_info.vmid}
	{/if}
      <tr>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Material Name : <span class="leftHead" style="font-size:12px; padding-left:0;">{$basic_info.material_name}</span>&nbsp;
          <input type="hidden" name="mat_name" value="{$basic_info.mmid}" />&nbsp;&nbsp;<a href = "javascript:void(0)" onclick = "document.getElementById('light').style.display='block';document.getElementById('fade').style.display='block'" style="font-weight:normal; font-size:11px;">Show items</a></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Material Id  : <span class="leftHead" style="font-size:12px; padding-left:0;"><a href="{$smarty.config.material}/detail_material.php?page_action=material&color=A4&mat_id={$basic_info.mmid}">{$basic_info.mmid}</a></span>&nbsp;
	  <input type="hidden" name="matIdForImage" value="{$basic_info.mmid}" />
          <input type="hidden" name="pro_code" value="{$basic_info.wl_item_no}" />&nbsp;</td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Delivery Date : <span class="leftHead" style="font-size:12px; padding-left:0;">{include file="date.tpl" date=$basic_info.date_delivery}</span>
          <input type="hidden" name="rec_date" value="{$basic_info.date_received}" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal" colspan="2"> Material Code : <span class="leftHead" style="font-size:12px; padding-left:0;">
        
        <a href="{if $basic_info.po_id eq "0"}free_material_receive.php?material_receive_id={$basic_info.mrid}&material_id={$basic_info.mmid}&delivery_id={$basic_info.delivery_receiver_id}{else}material_receive.php?material_receive_id={$basic_info.mrid}&material_id={$basic_info.mmid}&delivery_id={$basic_info.delivery_receiver_id}{/if}" target="_blank">{$basic_info.material_code}</a>
        
          <input type="hidden" name="mat_code" value="{$basic_info.material_code}" /></span></td>
      </tr>
      <tr>
        <td colspan="2" align="left" valign="middle" class="txtBlackbold_normal">supplier : <span class="leftHead" style="font-size:12px; padding-left:0;">{if $vendor_info.vendor_name}<a href="{$smarty.config.vendor}/vendor_detail.php?page_action=vendor&id={$vendor_info.vmid}">{$vendor_info.vendor_name}</a>{else}<a href="{$smarty.config.vendor}/vendor_detail.php?page_action=vendor&id={$basic_info.vmid}">{$basic_info.vendor_name}</a>{/if}</span><input type="hidden" name="vendor_id" value="{if $vendor_info.vendor_name}{$vendor_info.vmid}{else}{$basic_info.vmid}{/if}" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Lot No.: {$basic_info.lotno}<input type="hidden" name="lot_no" value="{$basic_info.lotno}" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> Date COA Received : 
         <span class="leftHead" style="font-size:12px; padding-left:0;">
	 {if $basic_info.coa_image ne ''}
	 	<a href="../uploads/images/material_received/coa/{$basic_info.coa_image}">
		{include file="date.tpl" date=$basic_info.coa_date}
		</a>
	 {else}
		{include file="date.tpl" date=$basic_info.coa_date}
	 {/if}
	</span>
	<input type="hidden" name="coa_date" value="{$basic_info.coa_date}" /></td>
        <td align="left" valign="middle" class="txtBlackbold_normal"> 
          <span class="leftHead" style="font-size:12px; padding-left:0;"></span>
          <input type="hidden" name="exp_date" value="{$basic_info.exp_date}" /></td>
      </tr>
	  
      <tr>
        <td colspan="5"><table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td class="txtBlackbold_normal">
	              <table border="0" cellspacing="0" cellpadding="0">
	                <tr>
	                  <td class="txtBlackbold_normal">References:
 {assign var=count_ref value=0}
	                  {foreach from=$material_reference_info item=material_reference}
	                  	{if $count_ref gt 0}
	                  		,
	                  	{/if}
	                  	{if $material_reference.name}
	                  		{$material_reference.text}->{$material_reference.name}
	                    {/if}
	                  	{assign var=count_ref value=1}
	                  {/foreach} 

</td>
	                  <td></td>
	                  <td style="padding-left:10px;">
	                  
	                  </td>
	                </tr>
			<tr>
	                  <td class="txtBlackbold_normal" colspan="3">
Date Mfg: {if $basic_info.mfg_date_not_specified eq "Y"}Not Specified{else}{include file="date.tpl" date=$basic_info.date_of_mfg}{/if}&nbsp;&nbsp;&nbsp;Exp Date:{if $basic_info.exp_date_not_specified eq "Y"}Not Specified{else}{include file="date.tpl" date=$basic_info.exp_date}{/if}&nbsp;&nbsp;&nbsp; 
	                  Bulk Expiration Date:
	                 {if $basic_info.bulk_date_not_specified eq "Y"}Not Specified{else}{if $basic_info.bulk_expiration_date eq ""}Not Specified{else}{include file="date.tpl" date=$basic_info.bulk_expiration_date}{/if}{/if}<br>
	                  Repackage By  Date:{if $basic_info.repackage_date_not_specified eq "Y"}Not Specified{else}{if $basic_info.repackage_date eq ""}Not Specified{else}{$basic_info.repackage_date}{/if}{/if}<br>
			Retest  Date:{if $basic_info.retest_date_not_specified eq "Y"}Not Specified{else}{if $basic_info.retest_date eq ""}Not Specified{else}{include file="date.tpl" date=$basic_info.retest_date}{/if}{/if}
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
	    {assign var=count value=1}
	    {foreach from=$sample_info item=samples}
            <tr>
              <td width="42%" align="left" valign="middle" class="txtBlackbold_normal">
		{if $samples.lab_visual eq "v"}
			Visual Samples
		{elseif $samples.lab_visual eq "l"}
			Lab Samples
		{/if}
		<input type="hidden" name="material_receive_sample_id{$count}" value="{$samples.id}">
		<input type="hidden" name="pkgs_to_sample{$count}" value="{$samples.Pkgs_to_Sample}">
		<input type="hidden" name="samples_pkgs{$count}" value="{$samples.Samples_Pkgs}">
	      </td>
	      <td width="2%">:</td>
	      <td width="56%"  align="left" valign="middle">
			<input type="hidden" name="total_samples{$count}" value="{$samples.Total_Samples}">
			<input type="hidden" name="exam_type{$count}" value="{if $samples.lab_visual eq 'v'}v{else}l{/if}">
				{$samples.Total_Samples}
			
	      </td>	 
            </tr>
		{assign var=count value=$count+1}
            {/foreach}
	 	
        </table>
	<table cellspacing="2" cellpadding="2" class="bodLogin" width="99%">
		<tr>
			<td><u>Test Type</u></td>
			<td><u>Resample Amount</u></td>
			<td><u>Performed By</u></td>
		</tr>
		 <tr>
		<td>
<input type="hidden" name="sample_by" id="sample_by" value="{$basic_info.perform_by}">

<input type="hidden" name="sample_on" id="sample_on" value="{$basic_info.perform_on}">

		<input type="radio" name="radRegular" value="Regular" onclick="javascript: set_name_date_sample('perform_by_on');" {if $basic_info.sample_test_type eq "Regular"} checked {/if}>Regular<input type="radio" name="radRegular" value="Retest" onclick="javascript: set_name_date_sample('perform_by_on');" {if $basic_info.sample_test_type eq "Retest"} checked {/if}>Retest</td><td><input type="text" name="txtResample" onkeyup="javascript: set_name_date_sample('perform_by_on');" size="6" value="{$basic_info.resample_amt}">{include file="dropdown_unit.tpl" name="lab_sample_unit" id="lab_sample_unit" class="" field="name"   var=$costbasis index=$basic_info.resample_unit}</td><td id="perform_by_on">{$basic_info.perform_by} on {$basic_info.perform_on}</td>
	</tr> 	
	</table>
	</td>
	<td width="41%"><b>Material Image</b><br>
	<input type="hidden" name="matImage" id="matImage" value="{$qc_materialImage}" />
	{assign var="not_avail_img" value=$qc_materialImage}
<img src="{if $qc_materialImage ne "1" && $qc_materialImage ne ""}{if file_exists("../uploads/images/material/$not_avail_img")}../uploads/images/material/{$qc_materialImage}{else}../uploads/images/no_image.jpg{/if}{else}../uploads/images/no_image.jpg{/if}" height="120" width="120"></td>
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
					<td width="20%" align="left" valign="middle"><strong>Amount</strong>&nbsp;per <input type="text" name="txtActive1" size="4" value="{$basic_info.ing_active_txt1}">&nbsp;<input type="text" name="txtActive2" size="6" value="{$basic_info.ing_active_txt2}">&nbsp;</td>
					<td width="20%" align="left" valign="middle"><strong>Strength</strong></td>
					<td width="20%" align="left" valign="middle"><strong>Label/COA/Other</strong></td>
					<td width="20%" align="left" valign="middle"><strong>Performed By</strong></td>
				</tr>
			</table></td>
		</tr>
		{assign var=active value=0}
		{assign var=dietary value=0}
		{assign var=inactive value=0}
		{assign var=ingr_id_val value=0}

		{foreach from=$ingredient_info item=ingredient_info1}
			{if $ingredient_info1.imidm ne $ingr_id_val}
				{if $ingredient_info1.state eq "ACTIVE" || $ingredient_info1.state eq "Active"}
				<tr>
					<td align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
					  	{if $active eq 0}
						<tr style="background-color:#dfdfdf;">
							<td align="left" class="textbox_text_delimited"><strong>Active</strong></td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
							<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing_active" id="all_chk_ing_active" onclick="javascript: set_all_chk_active();" value="Y" {if $ingredient_info1.not_specified eq "Y"}checked{/if}>Not specified</td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
						</tr>
					 	{/if}
						<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">{$ingredient_info1.item}
								<input type="hidden" name="ingredent_state_active{$active}" value="Active" />
								<input type="hidden" name="ingredent_item_active{$active}" value="{$ingredient_info1.item}" />
								<input type="hidden" name="mat_ingr_id{$active}" id="mat_ingr_id{$active}" value="{$ingredient_info1.miid}" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">{$ingredient_info1.strength}
								<input type="hidden" name="ingredent_str_active{$active}" value="{$ingredient_info1.strength}" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								{if $ingredient_info1.coa eq "Acc"}
									<input name="radiobutton_active{$active}" id="radiobutton_active1{$active}" type="radio" value="Acc" checked="checked" onclick="javascript: set_name_date_ing_active('{$active}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if}  />
									{else}
									<input name="radiobutton_active{$active}"   id="radiobutton_active1{$active}" type="radio" value="Acc" onclick="javascript: set_name_date_ing_active('{$active}');"  />
								{/if}
								Not specified
								{if $ingredient_info1.coa eq "Rej"}
									<input name="radiobutton_active{$active}" id="radiobutton_active2{$active}" type="radio" value="Rej",preform_by,perform_on checked="checked" onclick="javascript: set_name_date_ing_active('{$active}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if}  />
									{else}
									<input name="radiobutton_active{$active}" id="radiobutton_active2{$active}" type="radio" value="Rej" onclick="javascript: set_name_date_ing_active('{$active}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if} />
								{/if}
							Listed
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_active_{$active}">
								{if $ingredient_info1.preform_by}	
									{$ingredient_info1.preform_by} on {$ingredient_info1.perform_on}
								{/if}
							</td>
						</tr>
					</table><input type="hidden" name="total_active" id="total_active" value="{$active}" /><input type="hidden" name="txtIngPerformed_by_act{$active}" id="txtIngPerformed_by_act{$active}" value="{$ingredient_info1.preform_by}"><input type="hidden" name="txtIngPerformed_on_act{$active}" id="txtIngPerformed_on_act{$active}" value="{$ingredient_info1.perform_on}"></td>
			  	</tr>
				{assign var=active value=$active+1}
				{elseif $ingredient_info1.state eq "DIETARY" || $ingredient_info1.state eq "Dietary"}
				<tr>
					<td align="center" class="txtBlackbold_normal"><table width="100%" border="0" cellspacing="1" cellpadding="4">
					{if $dietary eq 0} 
						<tr style="background-color:#dfdfdf;">
							<td align="left" class="textbox_text_delimited"><strong>Dietary</strong></td><td width="20%" align="center" class="textbox_text_delimited"></td>
							<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing_dietary" id="all_chk_ing_dietary" onclick="javascript: set_all_chk_dietary();" value="Y" {if $ingredient_info1.not_specified eq "Y"}checked{/if}>Not specified</td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
						</tr>
						{/if}
						<tr>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								<input type="hidden" name="ingredent_state_dietary{$dietary}" value="Dietary" />
								{$ingredient_info1.item}
								<input type="hidden" name="ingredent_item_dietary{$dietary}" value="{$ingredient_info1.item}" />
								<input type="hidden" name="mat_ingr_id_dietary{$dietary}" id="mat_ingr_id_dietary{$dietary}" value="{$ingredient_info1.miid}" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								{$ingredient_info1.strength}
								<input type="hidden" name="ingredent_str_dietary{$dietary}" value="{$ingredient_info1.strength}" />
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
								{if $ingredient_info1.coa eq "Acc"}
								<input name="radiobutton_dietary{$dietary}" id="radiobutton_dietary1{$dietary}" type="radio" value="Acc" checked="checked"  onclick="javascript: set_name_date_ing_die('{$dietary}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if}  />
								{else}
								<input name="radiobutton_dietary{$dietary}" id="radiobutton_dietary1{$dietary}" type="radio"  value="Acc" onclick="javascript: set_name_date_ing_die('{$dietary}');" />
								{/if}
								Not specified
								{if $ingredient_info1.coa eq "Rej"}
								<input name="radiobutton_dietary{$dietary}" id="radiobutton_dietary2{$dietary}" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date_ing_die('{$dietary}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if} />
								{else}
								<input name="radiobutton_dietary{$dietary}" id="radiobutton_dietary2{$dietary}" type="radio" value="Rej" onclick="javascript: set_name_date_ing_die('{$dietary}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if} />
								{/if}
								Listed
							</td>
							<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_die{$dietary}">
							{if $ingredient_info1.preform_by}
								{$ingredient_info1.preform_by} on {$ingredient_info1.perform_on}
							{/if}
							</td>
						</tr>
					</table>
					<input type="hidden" name="txtIngPerformed_by_die{$dietary}" id="txtIngPerformed_by_die{$dietary}" value="{$ingredient_info1.preform_by}">
					<input type="hidden" name="txtIngPerformed_on_die{$dietary}" id="txtIngPerformed_on_die{$dietary}" value="{$ingredient_info1.perform_on}">
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
				{assign var=dietary value=$dietary+1}
			   	{elseif $ingredient_info1.state eq "INACTIVE" || $ingredient_info1.state eq "InActive" || $ingredient_info1.state eq "Inactive"}
			  	<tr>
					<td align="center" class="txtBlackbold_normal">
					<table width="100%" border="0" cellspacing="1" cellpadding="4">
					{if $inactive eq 0} 
					<tr style="background-color:#dfdfdf;">
							<td align="left" class="textbox_text_delimited"><strong>Inactive</strong></td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
							<td width="20%" align="center" class="textbox_text_delimited"><input type="checkbox" name="all_chk_ing" id="all_chk_ing" onclick="javascript: set_all_chk();" value="Y" {if $ingredient_info1.not_specified eq "Y"}checked{/if}>Not specified</td>
							<td width="20%" align="center" class="textbox_text_delimited"></td>
					</tr>
					{/if}
					<tr>
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
							<input type="hidden" name="ingredent_state_inactive{$inactive}" value="Inactive" />
							{$ingredient_info1.item}
							<input type="hidden" name="ingredent_item_inactive{$inactive}" value="{$ingredient_info1.item}" />
							<input type="hidden" name="mat_ingr_id_inactive{$inactive}" id="mat_ingr_id_inactive{$inactive}" value="{$ingredient_info1.miid}" />
						</td>
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
							{$ingredient_info1.strength}
							<input type="hidden" name="ingredent_str_inactive{$inactive}" value="{$ingredient_info1.strength}" />
						</td>
						
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);">
						
							{if $ingredient_info1.coa eq "Acc"}
							<input name="radiobutton_inactive{$inactive}" id="radiobutton_inactive1{$inactive}" type="radio" value="Acc" checked="checked"  onclick="javascript: set_name_date_ing('{$inactive}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if}  />
							{else}
							<input name="radiobutton_inactive{$inactive}" id="radiobutton_inactive1{$inactive}" type="radio"  value="Acc" onclick="javascript: set_name_date_ing('{$inactive}');" />
							{/if}
							Not specified
							
							{if $ingredient_info1.coa eq "Rej"}
							<input name="radiobutton_inactive{$inactive}" id="radiobutton_inactive2{$inactive}" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date_ing('{$inactive}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if} />
							{else}
							<input name="radiobutton_inactive{$inactive}" id="radiobutton_inactive2{$inactive}" type="radio" value="Rej" onclick="javascript: set_name_date_ing('{$inactive}');" {if $ingredient_info1.not_specified eq "Y"}readonly{/if} />
							{/if}
							Listed
						</td>
						<td width="20%" align="left" valign="middle" style="border: 1px solid rgb(238, 238, 238);" id="ing_{$inactive}">
						{if $ingredient_info1.preform_by}
							{$ingredient_info1.preform_by} on {$ingredient_info1.perform_on}
						{/if}
						</td>
					</tr>
					</table><input type="hidden" name="txtIngPerformed_by{$inactive}" id="txtIngPerformed_by{$inactive}" value="{$ingredient_info1.preform_by}"><input type="hidden" name="txtIngPerformed_on{$inactive}" id="txtIngPerformed_on{$inactive}" value="{$ingredient_info1.perform_on}">
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
				</tr>
				{assign var=inactive value=$inactive+1}
			   {/if}
			  {/if}
		{assign var=ingr_id_val value=$ingredient_info1.imidm}
	  {/foreach}
	  <input type="hidden" name="total_inactive" id="total_inactive" value="{$inactive}" />
	  <input type="hidden" name="total_dietary" id="total_dietary" value="{$dietary}" />
	</table></td>
    </tr>
</table></td>
  </tr>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  
  
   <tr>
     <td align="center">
	 {assign var=test_count value=0}
	 {assign var=test_id value=0}
	 {assign var=test_type_count value=0}
	 <table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
		<tr>
			<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="7">Tests</td>
		</tr>
	 	{foreach from=$test_info item=test_info}
	 	{if $test_type_name ne $test_info.ttmatname}
		<tr>
			<td colspan="8" align="left" style="padding-bottom:5px; padding-top:15px;">
			<strong>{$test_info.ttmatname}</strong>
			<input type="hidden" name="test_type{$test_type_count}" value="{$test_info.ttmatid}" />
			<input type="hidden" name="total_test_type" value="{$test_type_count}" /></td>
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
	 	{assign var=test_type_count value=$test_type_count+1}
	 	{/if}
		<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
				<td width="12%" align="left" valign="top" style="border: 1px solid rgb(238, 238, 238);"><input type="hidden" name="test_mat_id{$test_count}{$test_info.ttmatid}" id="test_mat_id{$test_count}{$test_info.ttmatid}" value="{$test_info.tmatid}" />{$test_info.testname}<input type="hidden" name="test_name{$test_count}{$test_info.ttmatid}" value="{$test_info.testname}" class="textarea_text"/></td>
				<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);">
				<textarea name="test_spec{$test_count}{$test_info.ttmatid}" id="test_spec{$test_count}{$test_info.ttmatid}" rows="{math equation="x/y" x=$test_info.spec|count_characters y=20 format="%.0f"}" cols="30">{$test_info.spec}</textarea>
				</td>
				<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><input type="text" name="test_ref{$test_count}{$test_info.ttmatid}" value="{$test_info.tmatref}" class="textarea_text" readonly /></td>
			<td width="15%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);">
			<div align="left">	
			{if $test_info.coa eq "Acc"}
				<input name="coaacc{$test_count}{$test_info.ttmatid}" id="coaacc1{$test_count}{$test_info.ttmatid}" type="radio" value="Acc" checked="checked" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{else}
				<input name="coaacc{$test_count}{$test_info.ttmatid}"  id="coaacc1{$test_count}{$test_info.ttmatid}" type="radio" value="Acc" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');"/>
			{/if}
			Acc		
			{if $test_info.coa eq "Rej"}
				<input name="coaacc{$test_count}{$test_info.ttmatid}" id="coaacc2{$test_count}{$test_info.ttmatid}" type="radio" value="Rej"  checked="checked" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{else}
				<input name="coaacc{$test_count}{$test_info.ttmatid}" id="coaacc2{$test_count}{$test_info.ttmatid}" type="radio" value="Rej" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{/if}
			Rej
			{if $test_info.coa eq "N/S"}
				<input name="coaacc{$test_count}{$test_info.ttmatid}" id="coaacc2{$test_count}{$test_info.ttmatid}" type="radio" value="N/S"  checked="checked" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{else}
				<input name="coaacc{$test_count}{$test_info.ttmatid}" id="coaacc2{$test_count}{$test_info.ttmatid}" type="radio" value="N/S" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{/if}
			N/S</div>
			</td>
			<td>&nbsp;</td>
			<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">
			<input name="ntdevv{$test_count}{$test_info.ttmatid}" type="text" id="ntdev{$test_count}{$test_info.ttmatid}" size="20" value="{$test_info.modiv}" onkeyup="set_name_date('{$test_count}{$test_info.ttmatid}');" />
			</div><input type="hidden" name="total_test" value="{$test_count}" /><input type="hidden" name="txtTestPerform_by{$test_count}{$test_info.ttmatid}" id="txtTestPerform_by{$test_count}{$test_info.ttmatid}" value="{$test_info.preform_by}"><input type="hidden" name="txtTestPerform_on{$test_count}{$test_info.ttmatid}" id="txtTestPerform_on{$test_count}{$test_info.ttmatid}" value="{$test_info.perform_on}"></td>
			<td width="17%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">	
			{if $test_info.normal_test eq "Acc"}
				<input name="nom{$test_count}{$test_info.ttmatid}" id="nom1{$test_count}{$test_info.ttmatid}" type="radio" value="Acc"  onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" checked="checked" />
			{else}
				<input name="nom{$test_count}{$test_info.ttmatid}" id="nom1{$test_count}{$test_info.ttmatid}" type="radio" value="Acc" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');"  />
			{/if}
				Acc		
			{if $test_info.normal_test eq "Rej"}
				<input name="nom{$test_count}{$test_info.ttmatid}" id="nom2{$test_count}{$test_info.ttmatid}" type="radio" value="Rej" checked="checked" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{else}
				<input name="nom{$test_count}{$test_info.ttmatid}" id="nom2{$test_count}{$test_info.ttmatid}" type="radio" value="Rej" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{/if}
			Rej
			{if $test_info.normal_test eq "na"}
				<input name="nom{$test_count}{$test_info.ttmatid}" id="nom3{$test_count}{$test_info.ttmatid}" type="radio" value="na" checked="checked" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{else}
				<input name="nom{$test_count}{$test_info.ttmatid}" id="nom3{$test_count}{$test_info.ttmatid}" type="radio" value="na" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" />
			{/if}
			N/A
			</div></td>
			<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);" id="perform_by{$test_count}{$test_info.ttmatid}">{if $test_info.preform_by}{$test_info.preform_by} on {$test_info.perform_on}{/if}</td>
		</tr>
	   	{assign var=test_count value=$test_count+1}
	   	{assign var=test_type_name value=$test_info.ttmatname}
	   	{assign var=test_id value=$test_info.testmatid}
       {/foreach}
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
				<td><input type="checkbox" name="chkReserve" value="Y" {if $qc_others_info.reserver_sample} checked{/if}>Reserve Sample Retained</td>
				<td>&nbsp;</td>
				
 			</tr>
			<tr>	
				
				<td>
					Lab Notebook No.<input type="text" name="txtLabNote" size="6" value="{$qc_others_info.note_book_number}"><br>
			</td>
 			</tr>
			<tr>	
				
				<td>
					Page Number : <input type="text" name="txtPageNumber" value="{$qc_others_info.page_number}" size="6">
				</td>
 			</tr>
{if $basic_info.qc_status ge 3}
			 <tr><td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><u>Sticker Printing Information</u></td>
    			  </tr>
			<tr>
				<td>
					<table>
						<tr>
							<td>No. of release sticker to be printed:</td>
							<td><input type="text" name="txtReleaseSticker" size="6" value="{$qc_others_info.release_sticker}">&nbsp;&nbsp;<a target="_blank" href="qc_sticker_print.php?qc_id={$smarty.get.last_id}&material_code={$basic_info.material_code}&type=Released" target="_blank">Print</a></td>
				
						</tr>
						<tr>
							<td>No. of rejected sticker to be printed:</td>
							<td><input type="text" name="txtRejectedSticker" size="6" value="{$qc_others_info.reject_sticker}">&nbsp;&nbsp;<a target="_blank" href="qc_sticker_print.php?qc_id={$smarty.get.last_id}&material_code={$basic_info.material_code}&type=Rejected" target="_blank">Print</a></td>
				
						</tr>
						<tr>
							<td>No. of quarantine sticker to be printed:</td>
							<td><input type="text" name="txtQCSticker" size="6" value="{$qc_others_info.qc_sticker}">&nbsp;&nbsp;<a target="_blank" href="qc_sticker_print.php?qc_id={$smarty.get.last_id}&material_code={$basic_info.material_code}&type=Quarantine" target="_blank">Print</a></td>
				
						</tr>
					</table>

				</td>
			</tr>
{/if}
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
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2">{if $basic_info.deviation_log}Deviation Log No # {$basic_info.deviation_log}{/if}<input type="hidden" name="txtDevLog" value="{if $basic_info.deviation_log}{$basic_info.deviation_log}{else}{$deviation_log}{/if}"></td>
    			  </tr>
			  <tr>
				<td>
					{assign var=count value=1}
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
						{if $qc_deviation_info}
							{foreach from=$qc_deviation_info item=deviation_info}
					<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="devDate{$count}" id="devDate{$count}" size="20" value="{$deviation_info.date}" onClick="showCalendar('devDate{$count}','button1')"></td>
							
							<td><textarea name="devEvents{$count}" id="devEvents{$count}" cols="10" onkeyup="javascript: set_investigation({$count});">{$deviation_info.record_of_events}</textarea></td>
							<td><input type="text" name="devInvestigation{$count}" id="devInvestigation{$count}" size="10" readonly value="{$deviation_info.investigation_by}"></td>
							<td>
							{include file="dropdown.tpl" name="devApprove$count" id="devApprove$count" class="" field="name" var=$approve_state index=$deviation_info.approve extra="onchange='set_approve($count)'"}
							</td>
							<td><input type="text" name="devApproveBy{$count}" id="devApproveBy{$count}" size="10" readonly value="{$deviation_info.approved_by}"></td>
							<td><input type="text" name="devApproveOn{$count}" id="devApproveOn{$count}" size="10" readonly value="{$deviation_info.approved_on}"></td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onclick="insertRow(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},1)" title="Delete This Row" /></td>
						</tr>	
						        {assign var=count value=$count+1} 
							{/foreach}


						{/if}
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="devDate{$count}" id="devDate{$count}" size="20" value="" onClick="showCalendar('devDate{$count}','button1')"></td>
							<td><textarea name="devEvents{$count}" id="devEvents{$count}" cols="10" onkeyup="javascript: set_investigation({$count});"></textarea></td>
							<td><input type="text" name="devInvestigation{$count}" id="devInvestigation{$count}" size="10" readonly></td>
							<td>
							{include file="dropdown.tpl" name="devApprove$count" id="devApprove$count" class="" field="name" var=$approve_state}
							</td>
							<td><input type="text" name="devApproveBy{$count}" id="devApproveBy{$count}" size="10" readonly></td>
							<td><input type="text" name="devApproveOn{$count}" id="devApproveOn{$count}" size="10" readonly></td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onclick="insertRow(1);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},1)" title="Delete This Row" /></td>
						</tr>		
					</table>
				</td>
			</tr>
		 	<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><a href="deviation_report.php?qc_id={$smarty.request.last_id}&log_no={if $basic_info.deviation_log}{$basic_info.deviation_log}{else}{$deviation_log}{/if}">Generate Report</a></td>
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
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2">{if $basic_info.deviation_log1}Deviation Log No # {$basic_info.deviation_log1}{/if}<input type="hidden" name="txtDevLog1" value="{if $basic_info.deviation_log1}{$basic_info.deviation_log1}{else}{$deviation_log1}{/if}"></td>
    			  </tr>
			  <tr>
				<td>
					{assign var=count value=1}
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
						{if $qc_deviation_info2}
							{foreach from=$qc_deviation_info2 item=deviation_info}
					<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box2devDate{$count}" id="box2devDate{$count}" size="20" value="{$deviation_info.date}" onClick="showCalendar('box2devDate{$count}','button1')"></td>
							
							<td><textarea name="box2devEvents{$count}" id="box2devEvents{$count}" cols="10" onkeyup="javascript: box2set_investigation({$count});">{$deviation_info.record_of_events}</textarea></td>
							<td><input type="text" name="box2devInvestigation{$count}" id="box2devInvestigation{$count}" size="10" readonly value="{$deviation_info.investigation_by}"></td>
							<td>
							{include file="dropdown.tpl" name="box2devApprove$count" id="box2devApprove$count" class="" field="name" var=$approve_state index=$deviation_info.approve extra="onchange='box2set_approve($count)'"}
							</td>
							<td><input type="text" name="box2devApproveBy{$count}" id="box2devApproveBy{$count}" size="10" readonly value="{$deviation_info.approved_by}"></td>
							<td><input type="text" name="box2devApproveOn{$count}" id="box2devApproveOn{$count}" size="10" readonly value="{$deviation_info.approved_on}"></td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onclick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
						</tr>	
						        {assign var=count value=$count+1} 
							{/foreach}


						{/if}
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box2devDate{$count}" id="box2devDate{$count}" size="20" value="" onClick="showCalendar('box2devDate{$count}','button1')"></td>
							<td><textarea name="box2devEvents{$count}" id="box2devEvents{$count}" cols="10" onkeyup="javascript: box2set_investigation({$count});"></textarea></td>
							<td><input type="text" name="box2devInvestigation{$count}" id="box2devInvestigation{$count}" size="10" readonly></td>
							<td>
							{include file="dropdown.tpl" name="box2devApprove$count" id="box2devApprove$count" class="" field="name" var=$approve_state}
							</td>
							<td><input type="text" name="box2devApproveBy{$count}" id="box2devApproveBy{$count}" size="10" readonly></td>
							<td><input type="text" name="box2devApproveOn{$count}" id="box2devApproveOn{$count}" size="10" readonly></td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onclick="insertRow(2);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},2)" title="Delete This Row" /></td>
						</tr>		
					</table>
				</td>
			</tr>
		 	<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><a href="deviation_report.php?qc_id={$smarty.request.last_id}&log_no={if $basic_info.deviation_log1}{$basic_info.deviation_log1}{else}{$deviation_log1}{/if}">Generate Report</a></td>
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
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2">{if $basic_info.deviation_log2}Deviation Log No # {$basic_info.deviation_log2}{/if}<input type="hidden" name="txtDevLog2" value="{if $basic_info.deviation_log2}{$basic_info.deviation_log2}{else}{$deviation_log2}{/if}"></td>
    			  </tr>
			  <tr>
				<td>
					{assign var=count value=1}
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
						{if $qc_deviation_info3}
							{foreach from=$qc_deviation_info3 item=deviation_info}
					<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box3devDate{$count}" id="box3devDate{$count}" size="20" value="{$deviation_info.date}" onClick="showCalendar('box3devDate{$count}','button1')"></td>
							
							<td><textarea name="box3devEvents{$count}" id="box3devEvents{$count}" cols="10" onkeyup="javascript: box3set_investigation({$count});">{$deviation_info.record_of_events}</textarea></td>
							<td><input type="text" name="box3devInvestigation{$count}" id="box3devInvestigation{$count}" size="10" readonly value="{$deviation_info.investigation_by}"></td>
							<td>
							{include file="dropdown.tpl" name="box3devApprove$count" id="box3devApprove$count" class="" field="name" var=$approve_state index=$deviation_info.approve extra="onchange='box3set_approve($count)'"}
							</td>
							<td><input type="text" name="box3devApproveBy{$count}" id="box3devApproveBy{$count}" size="10" readonly value="{$deviation_info.approved_by}"></td>
							<td><input type="text" name="box3devApproveOn{$count}" id="box3devApproveOn{$count}" size="10" readonly value="{$deviation_info.approved_on}"></td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onclick="insertRow(3);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},3)" title="Delete This Row" /></td>
						</tr>	
						        {assign var=count value=$count+1} 
							{/foreach}


						{/if}
						<tr onclick="checkRow(this.rowIndex);">
							<td><input type="text" name="box3devDate{$count}" id="box3devDate{$count}" size="20" value="" onClick="showCalendar('box3devDate{$count}','button1')"></td>
							<td><textarea name="box3devEvents{$count}" id="box3devEvents{$count}" cols="10" onkeyup="javascript: box3set_investigation({$count});"></textarea></td>
							<td><input type="text" name="box3devInvestigation{$count}" id="box3devInvestigation{$count}" size="10" readonly></td>
							<td>
							{include file="dropdown.tpl" name="box3devApprove$count" id="box3devApprove$count" class="" field="name" var=$approve_state}
							</td>
							<td><input type="text" name="box3devApproveBy{$count}" id="box3devApproveBy{$count}" size="10" readonly></td>
							<td><input type="text" name="box3devApproveOn{$count}" id="box3devApproveOn{$count}" size="10" readonly></td>
							<td><img src="{$smarty.config.image_path}/plus.gif" border="0" id="insert{$count}" onclick="insertRow(3);" title="Add Another Row"  /></td><td><img src="{$smarty.config.image_path}/minus.gif" border="0" id="delete_second{$count}" onclick="deleteRow_onclick_image({$count},3)" title="Delete This Row" /></td>
						</tr>		
					</table>
				</td>
			</tr>
		 	<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2"><a href="deviation_report.php?qc_id={$smarty.request.last_id}&log_no={if $basic_info.deviation_log2}{$basic_info.deviation_log2}{else}{$deviation_log2}{/if}">Generate Report</a></td>
    			  </tr>  			  
<!-- end of Code block QC Deveation Box3-->
   			  
		</table>
		{if $qc_notes}
		<br>
		<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab1">
		<tr>
			<td class="textbox_text_delimited" style="background-color:#dfdfdf; border:none;">QC Notes</td>
			
		</tr>
		{foreach from=$qc_notes item=rs}
		<tr>
			<td>{$rs.notes}</td>
			
		</tr>
		{/foreach}						
		</table>
		{/if}		
		



</td>
  </tr>
   <tr>
    <td align="center"><!--<textarea name="qcMainDev" cols="100" >{$basic_info.deviation}</textarea>--></td>
  </tr>
  <tr>
     <td align="center">&nbsp;</td>
   </tr>
   <tr>
    <td align="center" class="leftHead">Present Status Of This QC {$smarty.request.last_id} is "{if $qc_status_info.qc_status}{$qc_status_info.qc_status}{else}Open{/if}"</td>
  </tr>
<tr>
    <td align="center" class="leftHead"><input type="hidden" name="txtTestPerform_by" id="txtTestPerform_by" value="{$smarty.session.myName}"> <input type="hidden" name="txtTestPerform_on" id="txtTestPerform_on" value="{$smarty.now|date_format}">
</td>
  </tr>
  <tr>
  	<td align="left" valign="top">
		 {include file="general/general_notes.tpl"}
	</td>
  </tr>
<tr><td style="padding-top:5px"></td></tr>
<tr><td align="left" valign="top">
{if isset($basic_info.qc_status)}
{if $basic_info.qc_status ne 5 && $basic_info.qc_status eq 4}
<input type="submit" name="submit" value="Submit" onclick="javascript: add_qc('{$mode}','3');" />
{/if}
{if $basic_info.qc_status ne 5 && $basic_info.qc_status eq 4}
<input type="submit" name="svsmt" value="Save & submit later"  onclick="javascript: add_qc('{$mode}','4');" />
{/if}
{if $basic_info.qc_status eq 3}
<input type="submit" name="cancel" value="Reject"   onclick="javascript: add_qc('{$mode}','5');" />
{/if}
{if $basic_info.qc_status eq 3}
<input type="submit" name="accept" value="Accept"   onclick="javascript: add_qc('{$mode}','6');" />
{/if}
{else}
<!--<input type="submit" name="submit" value="Submit" onclick="javascript: add_qc('{$mode}','3');" />-->
<input type="submit" name="svsmt" value="Save & submit later"  onclick="javascript: add_qc('{$mode}','4');" />
{/if}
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
	{if $material_item}
	{foreach from=$material_item item=material_item1}
	<tr>
		<td align="left" valign="middle">{$material_item1.item}</td><td align="left" valign="middle">{$material_item1.item_number}</td>
	</tr>
	{/foreach}
	{else}
	<tr>
		<td align="center" colspan="2">No Item Information is present for this material</td> 
	</tr>
	{/if}
</table>
</div>
<div id="fade" class="black_overlay"></div> 
<div style="text-align: left;"><input type="button" onclick="javascript:history.go(-1);" value="Go Back" /></div>