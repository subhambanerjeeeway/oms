<script language="javascript">
function get_unit(val,to_name)
{ldelim}
	{foreach from=$costbasis item=cost}
		if({$cost.id}==val)
			document.getElementById(to_name).value=document.getElementById(to_name).value+" "+"{$cost.name}";
	{/foreach}

//alert(to_name);
{rdelim}
function set_date_not(date_field,click_val,img)
{ldelim}
	if(document.getElementById(click_val).checked==true)
	{ldelim}
		document.getElementById(date_field).value="Not Specified";
		document.getElementById(date_field).readOnly=true;
		document.getElementById(img).style.display="none";
	{rdelim}
	if(document.getElementById(click_val).checked==false)
	{ldelim}
		document.getElementById(date_field).value="";
		document.getElementById(date_field).readOnly=false;
		document.getElementById(img).style.display="inline";
	{rdelim}

{rdelim}
function submitPage(doc_type)
{ldelim}
	if(doc_type=='Shipping')
	{ldelim}
        
                if(document.getElementById("del_shippingticket") != null)
                {ldelim}
                    if(document.getElementById("del_shippingticket").checked==false)
                    {ldelim}
                            if(document.getElementById("shippingticket").value.search(/\S/)==-1)
                            {ldelim}
                                    alert("Please upload the shipping docs");
                                    document.getElementById("shippingticket").focus();
                                    return false;	
                            {rdelim}
                            return true;
                    {rdelim}
                {rdelim}
                else
                 {ldelim}
                       
                       if(document.getElementById("shippingticket").value.search(/\S/)!=-1)
                            {ldelim}
                                    return true;	
                            {rdelim}
                    
                    return false;
                 {rdelim}
	{rdelim}
	if(doc_type=='Packing')
	{ldelim}
        if(document.getElementById("del_packingslip") != null)
                {ldelim}
		if(document.getElementById("del_packingslip").checked==false)
		{ldelim}
			if(document.getElementById("packingslip").value.search(/\S/)==-1)
			{ldelim}
				alert("Please upload the packing slip");
				document.getElementById("packingslip").focus();
				return false;	
			{rdelim}
			return true;
		{rdelim}
                {rdelim}
                else
                 {ldelim}
                 
                       if(document.getElementById("packingslip").value.search(/\S/)!=-1)
                            {ldelim}
                                    return true;	
                            {rdelim}
                    return false;
                 {rdelim}
	{rdelim}
	if(doc_type=='box_label')
	{ldelim}
        if(document.getElementById("del_boxlabel") != null)
                {ldelim}
		if(document.getElementById("del_boxlabel").checked==false)
		{ldelim}
			if(document.getElementById("boxlabel").value.search(/\S/)==-1)
			{ldelim}
				alert("Please upload the box label");
				document.getElementById("boxlabel").focus();
				return false;	
			{rdelim}
			return true;
		{rdelim}
                {rdelim}
                else
                 {ldelim}
                 
                      if(document.getElementById("boxlabel").value.search(/\S/)!=-1)
                            {ldelim}
                                    return true;	
                            {rdelim}
                    return false;
                 {rdelim}
	{rdelim}
	if(doc_type=='msds')
	{ldelim}
        if(document.getElementById("del_msds") != null)
                {ldelim}
		if(document.getElementById("del_msds").checked==false)
		{ldelim}
			if(document.getElementById("msds").value.search(/\S/)==-1)
			{ldelim}
				alert("Please upload the MSDS Doc");
				document.getElementById("msds").focus();
				return false;	
			{rdelim}
			return true;
		{rdelim}
                {rdelim}
                else
                 {ldelim}
                 
                        if(document.getElementById("msds").value.search(/\S/)!=-1)
                            {ldelim}
                                    return true;	
                            {rdelim}
                    return false;
                 {rdelim}
	{rdelim}
	if(doc_type=='coa')
	{ldelim}
        if(document.getElementById("del_coa") != null)
                {ldelim}
		if(document.getElementById("del_coa").checked==false)
		{ldelim}
			if(document.getElementById("coa").value.search(/\S/)==-1)
			{ldelim}
				alert("Please upload the coa Doc");
				document.getElementById("coa").focus();
				return false;	
			{rdelim}
			return true;
		{rdelim}
                {rdelim}
                else
                 {ldelim}
                 
                         if(document.getElementById("coa").value.search(/\S/)!=-1)
                            {ldelim}
                                    return true;	
                            {rdelim}
                    return false;
                 {rdelim}
	{rdelim}
{rdelim}
</script>

<form name="frmbasicinfo" action="" method="post" enctype="multipart/form-data">
<input type="hidden" name="mode" id="mode" value="{$mode}" />
<input type="hidden" name="po_id" id="po_id" value="{$basicInfo.po_id}" />
<input type="hidden" name="delivery_id" value="{if $delivery_id}{$delivery_id}{else}{$smarty.request.delivery_id}{/if}" />
<input type="hidden" name="material_id" value="{if $material_id}{$material_id}{else}{$smarty.request.material_id}{/if}" />
<input type="hidden" name="vendor_id" value="{if $basicInfo.vendor_id}{$basicInfo.vendor_id}{else}{$smarty.request.vendor_id}{/if}" />
<input type="hidden" name="query_str" value="{$query_string}" />
<input type="hidden" name="permission" id="permission" value="0">
<input type="hidden" name="check_qc" id="check_qc" value="{$check_qc_required}">
<input type="hidden" name="prev_remaining_qty" id="prev_remaining_qty" value="{$prev_remaining.remaining_qty}">
<input type="hidden" name="qc_status" id="qc_status" value="{$basicInfo.qc_status}" />
<table width="100%" border="0" cellspacing="2" cellpadding="2">
		
         
		<tr>
		<td colspan="3" align="center">The fields marked as <span class="style1">*</span> are required </td>
		</tr>
</table>
<fieldset><legend><strong>General Information</strong></legend>
<table width="100%" border="0" cellspacing="2" cellpadding="2">
		{if $message}
			<tr>
				<td colspan="3" align="center"><span class="style1"> {$message}{if $error }<br>{$error}{/if}</span></td>
			</tr>
		{/if}
		<tr>
		<td width="16%" align="left" class="txtBlackbold_normal">Material Code #:</td>
		<td width="23%">{$material_code}</td>
  		</tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal">Material Id :  </td> 
            <td colspan="3">{$basicInfo.mmid}</td>    
          </tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal">Material Name :  </td> 
            <td colspan="3">{$basicInfo.material_name}</td>    
          </tr>
		  <tr>
            <td width="16%" class="txtBlackbold_normal">Receiving Report Generated on:  </td> 
            <td width="23%"><input name="date_received" type="hidden" class="textarea_text" id="date_received" value="{include file='date.tpl' date=$basicInfo.date_received}"  />{include file='date.tpl' date=$basicInfo.date_received}</td>    
            <td width="61%" class="txtBlackbold_normal">W&L Item Nos :<input type="hidden" name="wlitem_no" value="{if $basicInfo.item_id}{$basicInfo.item_id}{else}{$basicInfo.wl_item_no}{/if}" id="wlitem_no"  class="textarea_text"/>   
		{if $basicInfo.item_id}
			{$basicInfo.item_id}
		{else}
			{$basicInfo.wl_item_no}
		{/if}
		{* if $basicInfo.material_receive_status_id ge "3" && $basicInfo.qc_status lt 6 *}
                {if $basicInfo.material_receive_status_id ge "3"}
			<br><br><input type="button" name="btnPermission" value="Request Edit Permission" onclick="javascript: set_permission();">
		{/if}
		{if $basicInfo.material_receive_status_id ge "1"}
			&nbsp;&nbsp;<a href="{$smarty.server.REQUEST_URI}&print=Print" target="_BLANK">  <font color="red">Print</font></a>
		{/if}
	     </td>
          </tr>
          
          <tr>
            <td class="txtBlackbold_normal">Material Supplied As : </td>
			<td colspan="3" align="left"><!--<select name="form_when_received_id" id="form_when_received_id">
			<option value="Bulk">Bulk</option>
			<option value="casks">casks</option>
			<option value="Partially Labeled">Partially Labeled</option>
			<option value="Prepackaged">Prepackaged</option>
			<option value="Needs">Needs</option>
			<option value="Finished">Finished</option>
			</select>-->{include file="dropdown.tpl" var=$form_of_material  field="from_name" name="form_when_received_id1" index=$basicInfo.from_when_id extra="disabled"}<input type="hidden" name="form_when_received_id" id="form_when_received_id" value="{$basicInfo.from_when_id}" />
			
		   </td>
          </tr>
	<tr>
		<td class="txtBlackbold_normal">Delivery Date : </td>
		<td colspan="3" align="left">
			<input type="hidden" name="txtDeliver_Rec_by" id="txtDeliver_Rec_by" value="{if $basicInfo.receive_by}{$basicInfo.receive_by}{else}{$basicInfo.receive_by}{$basicInfo.received_by_id}{/if}" />
			{include file='date.tpl' date=$delivery_date.receive_date}&nbsp;<strong>Delivery ID: <a  {if $delivery_date.freematerial} href="../purchaseorder/info_free_delivery_receiver.php?last_id={$delivery_date.id}" {else} href="../purchaseorder/info_delivery_receiver.php?last_id={$delivery_date.id}" {/if} target="_blank">&nbsp;{$delivery_date.id}</a></strong>
		</td>
	</tr> 
	<tr>
            <td class="txtBlackbold_normal">Description : </td>
			<td colspan="3" align="left"><input name="descr" type="text" class="textarea_text" id="descr" value="{if $basicInfo.supplier_description}{$basicInfo.supplier_description}{else}{$basicInfo.descr}{/if}" size="80" readonly="" /> </td>
		   </tr>
		   <tr>
			<td width="16%" class="txtBlackbold_normal">Supplier: </td>
			<td  align="left">{$basicInfo.vendor_name}&nbsp;&nbsp;&nbsp;<span class="txtBlackbold_normal">Manufacturer<input type="hidden" name="manf_name" value="{$basicInfo.manf_id}"></span>:
				{if $basicInfo.same_as_vendor_name eq "1"}{$basicInfo.vendor_name}{else}{$basicInfo.manf_id}{/if} </td>
					
		    </tr>
		    <tr>
			<td width="16%" class="txtBlackbold_normal">Supplier Designation: </td>
			<td  align="left">{if $basicInfo.item_no}{$basicInfo.item_no}{else}{$basicInfo.supplier_item_number}{/if}
			<input type="hidden" name="supplier_item_no" value="{if $basicInfo.item_no}{$basicInfo.item_no}{else}{$basicInfo.supplier_item_number}{/if}">
			
				</td>
					
		    </tr>
		    <tr>
		    	<td class="txtBlackbold_normal" align="left" width="16%">Formula No: </td>
			<td align="left">
			<input type="text" name="txtFormulaNo" id="txtFormulaNo"  value="{$basicInfo.formula_no}" /></td>
		    
		    </tr>
		    
		   <tr>
           
			<td width="20%" class="txtBlackbold_normal">Product conforms to description:<span class="style1">*</span> </td>
			<td width="47%" align="left">
		    <input type="radio" name="conforms" id="conforms_y" value="Y" {if $basicInfo.Product_conforms eq "Y"}checked{/if} />Yes
		     &nbsp;&nbsp;<input type="radio" id="conforms_n" name="conforms" value="N" {if $basicInfo.Product_conforms eq "N"}checked{/if} />No  </td>
		     
         
		  <tr>
		  
					<td  class="txtBlackbold_normal">Certificate of Analysis/Compliance Conforms: </td>
					<td  align="left" valign="middle"><input type="radio" id="rad_ana_button" name="rad_ana_button" value="Yes" {if $basicInfo.add_certificate eq "Yes"}checked="checked"{/if}/>Yes&nbsp;<input type="radio" id="rad_ana_button" name="rad_ana_button" value="No" {if $basicInfo.add_certificate eq "No"}checked="checked"{/if} />No&nbsp;<input type="radio" id,mr.qty_received="rad_ana_button" name="rad_ana_button" value="N/A" {if $basicInfo.add_certificate eq "N/A"}checked="checked"{/if}/>N/A</td>
					
		    
   			</td>
		  </tr>
		  <tr>
			<td  class="txtBlackbold_normal">Specific Gravity: </td>
			<td  align="left" valign="middle"><input type="text" name="specific_gravity" id="specific_gravity"  value="{if $basicInfo.specific_gravity}{$basicInfo.specific_gravity}{else}1{/if}" /></td>
		  </tr>
		  <tr>
			<td  class="txtBlackbold_normal">Conversion Factor: </td>
			<td  align="left" valign="middle">
			  <input type="text" name="conversion_factor" id="conversion_factor"  value="{if $basicInfo.conversion_factor}{$basicInfo.conversion_factor}{else}0{/if}" />
			</td>
		  </tr>
</table>
</fieldset>
<fieldset><legend><strong>Date & Lot Information</strong></legend>
<table >
			<tr>
			
					
					<td  class="txtBlackbold_normal">Date Mfg:			   
					  <input type="text" name="mfgDate" id="mfgDate" size="15" onblur="ValidateForm_date('mfgDate');" {if $basicInfo.mfg_date_not_specified ne "Y"} value="{if $basicInfo.date_of_mfg}{include file='date.tpl' date=$basicInfo.date_of_mfg}{else}{$mfg_date}{/if}"{else}readonly{/if} onClick="" /><a href="#" onClick="showCalendar('mfgDate','img_to3');" ><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to3" alt="Click Here to Pick up the date" onmouseover="showCalendar('mfgDate','img_to3');" /></a><input type="checkbox" id="chkDateOfMfg" name="chkDateOfMfg" {if $basicInfo.mfg_date_not_specified eq "Y"}checked{/if} value="Y" onclick="javascript: set_date_not('mfgDate','chkDateOfMfg','img_to3');">Not Specified</td> 
			</tr>		  
			<tr>
			
					<td  class="txtBlackbold_normal">Bulk Expiration Date:			   
					  <input type="text" name="mfgBulkExp" id="mfgBulkExp" size="15" {if $basicInfo.bulk_date_not_specified ne "Y"} value="{include file='date.tpl' date=$basicInfo.bulk_expiration_date}"{else}readonly{/if} onClick="" onblur="ValidateForm_date('mfgBulkExp');" /><a href="#" onClick="showCalendar('mfgBulkExp','img_to1');" onmouseover="showCalendar('mfgBulkExp','img_to1');" ><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to1" alt="Click Here to Pick up the date" /></a><input type="checkbox" name="chkDateOfMfg1" value="Y" id="chkDateOfMfg1" {if $basicInfo.bulk_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('mfgBulkExp','chkDateOfMfg1','img_to1');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal">Repackage By Date:			   
					  <input type="text" name="repackage_date" id="repackage_date" size="15" {if $basicInfo.repackage_date_not_specified ne "Y"} value="{$basicInfo.repackage_date}"{else}readonly{/if} onClick="" />
                                          <a href="#" onClick="showCalendar('repackage_date','img_to123');" onmouseover="showCalendar('repackage_date','img_to123');" >
                                          <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to123" alt="Click Here to Pick up the date" /></a>
                                          <input type="checkbox" name="repackage_date1" value="Y" id="repackage_date1" {if $basicInfo.repackage_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('repackage_date','repackage_date1','img_to123');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal">Retest Date:			   
					  <input type="text" name="retest_date" id="retest_date" size="15" {if $basicInfo.retest_date_not_specified ne "Y"} value="{$basicInfo.retest_date}"{else}readonly{/if}  onClick="" />
                                        <a href="#" onClick="showCalendar('retest_date','img_to122');" >
                                        <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to122" alt="Click Here to Pick up the date" onmouseover="showCalendar('retest_date','img_to122');"/></a>
                                        <input type="checkbox" name="retest1" value="Y" id="retest1" {if $basicInfo.retest_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('retest_date','retest1','img_to122');">Not Specified</td>  
		  </tr>	  
			<tr>		   
					<td  class="txtBlackbold_normal">Exp Date:			   
						 <input type="text" name="exp_date"  id="exp_date" size="15" onblur="ValidateForm_date('exp_date');" {if $basicInfo.exp_date_not_specified ne "Y"}value="{if $basicInfo.exp_date}{include file='date.tpl' date=$basicInfo.exp_date}{else}12-31-2020{/if}"{else}readonly{/if} onClick=""/><a href="#" onClick="showCalendar('exp_date','img_to2');" onmouseover="showCalendar('exp_date','img_to2');" ><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to2" alt="Click Here to Pick up the date"  /></a><input type="checkbox" id="chkDateOfMfg2" name="chkDateOfMfg2" value="Y" {if $basicInfo.exp_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('exp_date','chkDateOfMfg2','img_to2');">Not Specified
					</td>       
		  </tr>
		  
		  <tr>
		  <td align="left" class="txtBlackbold_normal">Lot#<span class="txtBlackbold_normal"></span>
		  <input type="text" name="lotno" id="lotno" value="{$basicInfo.lotno}" class="textarea_,mr.qty_receivedtext" size="25"/>
		</td></tr>
		  
		  
		  
			  
		  </table>
<!--  kunal -->
</fieldset>
<table width="100%" >        
	  <tr>
          	<td colspan="3">
			{assign var=totBox value=0}
			{assign var=totDamagedBox value=0}
			{foreach from=$from_delivery_box item=dbc}
			{if $dbc.delivery_id eq $delivery_id && $dbc.material_id eq $material_id}
				{assign var=totBox value=$totBox+$dbc.number_of_boxes}
				{assign var=totDamagedBox value=$totDamagedBox+$dbc.damaged_box_no}
			{else}
			{/if}
			{/foreach}
			<fieldset><legend><strong>Material Box Information</strong></legend>
			<table width="100%" style="border:1px solid #000;">
			<tr bgcolor="#CCff99">
				<td colspan="10" align="left">GOOD BOXES</td>
			</tr>
                         <tr bgcolor="#CCCCCC">
				<td></td>
				<td>Total Boxes(A)</td>
				<td>No. Pkgs/Box(B)</td>
				<td>Total Pkgs(C=AXB)</td>
				<td>Qty/Pkg(D)</td>
				<td>Total Qty(E=CXD)</td>
				<td>Weight/pkg(F)</td>
				<td>Total weight(G=CXF)</td>
				<td>No. Pkg rejected(H)</td>
				<td>Reason(I)</td>
			</tr>
			<tr>
				<td>FULL</td>
				<td><input type="text" name="totGoodBox" id="totGoodBox" value="{if $box_all_info}{$box_all_info[0][2]}{else}{$totBox}{/if}" size="10" readonly="readonly">
                <input type="hidden" name="totGoodBox12" id="totGoodBox12" value="{if $box_all_info}{$box_all_info[0][2]}{else}{$totBox}{/if}" size="10" readonly="readonly">
                
                </td>
				<td><input type="text" name="txtPkgs" id="txtPkgs" value="{if $box_all_info}{$box_all_info[0][3]}{else}1{/if}" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtGoodPkgs','totGoodBox','good_full');"></td>
				<td>
					
					<input type="text" name="txtGoodPkgs" id="txtGoodPkgs" value="{if $box_all_info}{$box_all_info[0][4]}{else}{$totBox}{/if}" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs" id="txtqtyPkgs" value="{if $box_all_info}{$box_all_info[0][5]}{/if}" size="9" onKeyup="calculate_total_good_qty(this.value);"></td>
				<td><input type="text" name="totGoodQty" id="totGoodQty" value="{if $box_all_info}{$box_all_info[0][6]}{/if}" readonly> {$basicInfo.cbm_name}</td>
				<td><input type="text" name="totGoodQtyweight" id="totGoodQtyweight" value="{if $box_all_info}{$box_all_info[0][13]}{else}0{/if}" onkeyup="get_weight('');"  size="10">{include file="dropdown_unit.tpl" name="good_full_weight" id="good_full_weight" class="" field="name"   var=$costbasis index=$box_all_info[0][7] extra="onchange='get_weight(this.value);'" filter="Weight"}</td>
				<td><input type="text" name="txtGoodWeight" id="txtGoodWeight" value="{if $box_all_info}{$box_all_info[0][8]}{/if}" readonly></td>
				<td><input type="text" name="good_rejected" id="good_rejected" value="{if $box_all_info}{$box_all_info[0][9]}{/if}" size="9" onKeyup="calculate_rejected_val(this.value,'txtGoodPkgs','good_rejected','txtqtyPkgs','good_full');"></td>
				<td><input type="text" name="goodRemark" id="goodRemark" value="{if $box_all_info}{$box_all_info[0][10]}{/if}"></td>
			</tr>
			
			
			
			<tr>
				<td>PARTIAL</td>
				<td><input type="text" name="totGoodBox1" id="totGoodBox1" value="{if $box_all_info}{$box_all_info[1][2]}{else}0{/if}" size="10" onkeyup="javascript: partial_receive(this.value,'totGoodBox','txtPkgs','txtGoodPkgs');"></td>
				<td><input type="text" name="txtPkgs1" id="txtPkgs1" value="{if $box_all_info}{$box_all_info[1][3]}{else}1{/if}" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtGoodPkgs1','totGoodBox1','good_partial');"></td>
				<td>
				<input type="text" name="txtGoodPkgs1" id="txtGoodPkgs1" value="{if $box_all_info}{$box_all_info[1][4]}{else}0{/if}" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs1" id="txtqtyPkgs1" value="{if $box_all_info}{$box_all_info[1][5]}{else}0{/if}" size="9" onKeyup="calculate_total_good_qty1(this.value);"></td>
				<td><input type="text" name="totGoodQty1" id="totGoodQty1" value="{if $box_all_info}{$box_all_info[1][6]}{else}0{/if}" readonly> {$basicInfo.cbm_name}</td>
				<td><input type="text" name="totGoodQtyweight1" id="totGoodQtyweight1" value="{if $box_all_info}{$box_all_info[1][13]}{else}0{/if}" onkeyup="get_weight1('');" size="10">{include file="dropdown_unit.tpl" name="good_full_weight1" id="good_full_weight1" class="" field="name"   var=$costbasis index=$box_all_info[1][7] extra="onchange='get_weight1(this.value);'" filter="Weight"}</td>
				<td><input type="text" name="txtGoodWeight1" id="txtGoodWeight1" value="{if $box_all_info}{$box_all_info[1][8]}{else}0{/if}" readonly></td>
				<td><input type="text" name="good_rejected1" id="good_rejected1" value="{if $box_all_info}{$box_all_info[1][9]}{else}0{/if}" size="9" onKeyup="calculate_rejected_val(this.value,'txtGoodPkgs1','good_rejected1','txtqtyPkgs1');"></td>
				<td><input type="text" name="goodRemark1" id="goodRemark1" value="{if $box_all_info}{$box_all_info[1][10]}{else}0{/if}"></td>
			</tr>
			</table><br>
			<table width="100%" style="border:1px solid #000;">
			<tr bgcolor="#ccff99" >
				<td colspan="10">DAMAGED BOXES</td>
			</tr>
                         <tr bgcolor="#CCCCCC">
				<td></td>
				<td>Total Boxes(A)</td>
				<td>No. Pkgs/Box(B)</td>
				<td>Total Pkgs(C=AXB)</td>
				<td>Qty/Pkg(D)</td>
				<td>Total Qty(E=CXD)</td>
				<td>Weight/pkg(F)</td>
				<td>Total weight(G=CXF)</td>
				<td>No. Pkg rejected(H)</td>
				<td>Reason(I)</td>
			</tr>
			<tr>
				<td>FULL</td>
				<td><input type="text" name="totDamagedBox" id="totDamagedBox" value="{if $box_all_info}{$box_all_info[2][2]}{else}{$totDamagedBox}{/if}" readonly="readonly" size="10">
                <input type="hidden" name="totDamagedBox12" id="totDamagedBox12" value="{if $box_all_info}{$box_all_info[2][2]}{else}{$totDamagedBox}{/if}" readonly="readonly" size="10">
                </td>
				<td><input type="text" name="txtDamagedPkgs" id="txtDamagedPkgs" value="{if $box_all_info}{$box_all_info[2][3]}{else}1{/if}" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtDMPkgs','totDamagedBox','damage_full');"></td>
				<td>
					
					<input type="text" name="txtDMPkgs" id="txtDMPkgs" value="{if $box_all_info}{$box_all_info[2][4]}{else}{$totDamagedBox}{/if}" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs_damaged" id="txtqtyPkgs_damaged" value="{if $box_all_info}{$box_all_info[2][5]}{else}0{/if}" size="9" onKeyup="calculate_total_damaged_qty(this.value);"></td>
				<td><input type="text" name="totDamagedQty" id="totDamagedQty" value="{if $box_all_info}{$box_all_info[2][6]}{else}0{/if}" readonly> {$basicInfo.cbm_name}</td>
				<td><input type="text" name="totDamagedQtyweight" id="totDamagedQtyweight" value="{if $box_all_info}{$box_all_info[2][13]}{else}0{/if}" onkeyup="get_weight_damaged('');"  size="10">{include file="dropdown_unit.tpl" name="damaged_full_weight" id="damaged_full_weight" class="" field="name"   var=$costbasis index=$box_all_info[2][7] extra="onchange='get_weight_damaged(this.value);'" filter="Weight"}</td>
				<td><input type="text" name="txtDamagedWeight" id="txtDamagedWeight" value="{if $box_all_info}{$box_all_info[2][8]}{else}0{/if}" readonly></td>
				<td><input type="text" name="damaged_rejected" id="damaged_rejected" value="{if $box_all_info}{$box_all_info[2][9]}{else}0{/if}" size="9" onKeyup="calculate_rejected_val(this.value,'txtDamagedPkgs','damaged_rejected','txtqtyPkgs_damaged');"></td>
				<td><input type="text" name="damagedRemark" id="damagedRemark" value="{if $box_all_info}{$box_all_info[2][10]}{else}0{/if}"></td>
			</tr>
			<tr>
				<td>PARTIAL</td>
				<td><input type="text" name="totDamagedBox1" id="totDamagedBox1" value="{if $box_all_info}{$box_all_info[3][2]}{else}0{/if}" size="10" onkeyup="javascript: partial_receive(this.value,'totDamagedBox','txtDamagedPkgs','txtDMPkgs','damage_partial');"></td>
				<td><input type="text" name="txtDamagedPkgs1" id="txtDamagedPkgs1" value="{if $box_all_info}{$box_all_info[3][3]}{else}1{/if}" size="6" onKeyup="calculate_no_of_pkges(this.value,'txtDMPkgs1','totDamagedBox1');"></td>
				<td>
					
					<input type="text" name="txtDMPkgs1" id="txtDMPkgs1" value="{if $box_all_info}{$box_all_info[3][4]}{else}0{/if}" size="9" readonly></td>
				<td><input type="text" name="txtqtyPkgs_damaged1" id="txtqtyPkgs_damaged1" value="{if $box_all_info}{$box_all_info[3][5]}{else}0{/if}" size="9" onKeyup="calculate_total_damaged_qty1(this.value);"></td>
				<td><input type="text" name="totDamagedQty1" id="totDamagedQty1" value="{if $box_all_info}{$box_all_info[3][6]}{else}0{/if}" readonly> {$basicInfo.cbm_name}</td>
				<td><input type="text" name="totDamagedQtyweight1" id="totDamagedQtyweight1" value="{if $box_all_info}{$box_all_info[3][13]}{else}0{/if}" onkeyup="get_weight_damaged1('');" size="10" >{include file="dropdown_unit.tpl" name="damaged_full_weight1" id="damaged_full_weight1" class="" field="name"   var=$costbasis index=$box_all_info[3][7] extra="onchange='get_weight_damaged1(this.value);'" filter="Weight"}</td>
				<td><input type="text" name="txtDamagedWeight1" id="txtDamagedWeight1" value="{if $box_all_info}{$box_all_info[3][8]}{else}0{/if}" readonly></td>
				<td><input type="text" name="damaged_rejected1" id="damaged_rejected1" value="{if $box_all_info}{$box_all_info[3][9]}{else}0{/if}" size="9" onKeyup="calculate_rejected_val(this.value,'txtDamagedPkgs1','damaged_rejected1','txtqtyPkgs_damaged1');"></td>
				<td><input type="text" name="damagedRemark1" id="damagedRemark1" value="{if $box_all_info}{$box_all_info[3][10]}{else}0{/if}"></td>
			</tr>
			</table>
			<br>
			<table width="100%" style="border:1px solid #000;">
			
                         <tr bgcolor="#CCff99">
				<td>{if !$material_receive_id && $left_over_qty gt 0}Left over qty{else}Qty Ordered{/if}</td>
				<td>Qty Received</td>
				<td>Qty Rejected</td>
				<td>Qty Accepted</td>
				<td>Qty Remaining</td>
				{if $smarty.get.material_receive_id}<td>PO Complete?</td>{/if}
			</tr>
			<tr>
				<td><input type="text" name="txtTotal_po_qty" id="txtTotal_po_qty" value="{if !$material_receive_id && $prev_remaining.remaining_qty gt 0}{$prev_remaining.remaining_qty}{else}{$basicInfo.qty_ordered|string_format:"%d"}{/if}" readonly>{$basicInfo.cbm_name}</td>
				<td><input type="text" name="txtTotalRecQty" id="txtTotalRecQty" value="{$basicInfo.qty_received}" readonly>{$basicInfo.cbm_name}</td>
				<td><input type="text" name="txtTotalRegQty" id="txtTotalRegQty" value="{$basicInfo.qty_rejected}" readonly>{$basicInfo.cbm_name}</td>
				<td><input type="text" name="txtQtyAcc" id="txtQtyAcc" value="{$basicInfo.qty_accepted}" readonly>{$basicInfo.cbm_name}</td>
				<td><input type="text" name="remain_qty" id="remain_qty" value="{$basicInfo.remaining_qty}" readonly>{$basicInfo.cbm_name}</td>
				{if $smarty.get.material_receive_id}
				<td>
				<!--<input type="checkbox" name="confPO" id="confPO" value="{$smarty.get.material_receive_id}" onClick="javascript: set_po_complete({$basicInfo.po_id});" >Yes-->
				{if $basicInfo.po_status_id eq "7"}
					PO has been completed.
				{else}
					{if $basicInfo.po_id}
				<a href="{$smarty.config.purchase_order}/po_edit.php?po_id={$basicInfo.po_id}&vendor_id={if $basicInfo.vendor_id}{$basicInfo.vendor_id}{else}{$smarty.request.vendor_id}{/if}">Click here to complete PO</a>{/if}
				<!--<input type="button" name="btnComplete" value="Yes" onClick="javascript: set_po_complete12('{$basicInfo.po_id}');">-->
				{/if}
				</td>
				{/if}
			</tr>
			{if $smarty.get.material_receive_id}
			<tr>
				<td colspan="6" align="center">
				{if $smarty.request.mail eq "send"}
					Notification has sent to vendor.
				{else}
				<a href="material_receive.php?material_receive_id={$smarty.get.material_receive_id}&material_id={$smarty.get.material_id}&delivery_id={$smarty.get.delivery_id}&page_action=mr&color=Z2&mode=send_mail&vendor_id={if $basicInfo.vendor_id}{$basicInfo.vendor_id}{else}{$smarty.request.vendor_id}{/if}">Notify Vendor About Rejected</a>		
				{/if}
				</td>			
			
			</tr>
			{/if}
			</table>
			<br>
			<fieldset>
				<legend><strong>Receiving History</strong></legend>
				<table width="100%" style="border:1px solid #000;">
					<tr bgcolor="#CCff99">
						<td>PO Qty</td>
						<td>Mat Code</td>
						<td>Qty Received</td>
						<td>Qty Accepted</td>
						<td>Qty Rejected</td>
						<td>Qty Remaining</td>
					</tr>
					{if $prev_receiving_array}
					{foreach from=$prev_receiving_array item=prev_receiving}
					<tr>
						<td>{$prev_receiving.qty_ordered} {$basicInfo.cbm_name}</td>
						<td>{$prev_receiving.material_code}</td>
						<td>{$prev_receiving.qty_received} {$basicInfo.cbm_name}</td>
						<td>{$prev_receiving.qty_accepted} {$basicInfo.cbm_name}</td>
						<td>{if $prev_receiving.qty_rejected eq ''}0{else}{$prev_receiving.qty_rejected}{/if} {$basicInfo.cbm_name}</td>
						<td>{$prev_receiving.remaining_qty} {$basicInfo.cbm_name}</td>
					</tr>
					{/foreach}
					{else}
					<tr>
						<td colspan="6">No Record Found</td>
					</tr>
					{/if}
				</table>
			</fieldset>
			<br>
			<table width="80%" style="border:1px solid #000;">
			
                         <tr bgcolor="#CCff99">
				<td colspan="7">Sampling</td>
				
			</tr>
			<tr>
				<td><strong>Visual Exam</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td><input type="text" name="vsamplepack" id="vsamplepack" value="{$sample_info_vb.Pkgs_to_Sample}" size="5"></td>
				<td> Sampled amt./Pkgs</td>
				<td><input type="text" name="vsample" id="vsample" value="{$sample_info_vb.Samples_Pkgs}" onKeyup="calculate_sample_exam(this.value,'vsamplepack','vtotsample','visual_sample_unit');" size="5">{include file="dropdown_unit.tpl" name="visual_sample_unit" id="visual_sample_unit" class="" field="name" index=$sample_info_vb.sample_unit   var=$costbasis extra="onchange='get_unit(this.value,\"vtotsample\");'"}</td>
				<td> Total Samples</td>
				<td><input type="text" name="vtotsample" id="vtotsample" value="{if $sample_info_vb}{$sample_info_vb.Total_Samples}{/if}" size="5"></td>
			</tr>
			<tr>
				<td><strong>Lab</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td><input type="text" name="lsamplepack" id="lsamplepack" value="{if $sample_info_lab}{$sample_info_lab.Pkgs_to_Sample}{/if}" size="5"></td>
				<td> Sampled amt./Pkgs</td>
				<td><input type="text" name="lsample" id="lsample" value="{if $sample_info_lab}{$sample_info_lab.Samples_Pkgs}{/if}" onKeyup="calculate_sample_exam(this.value,'lsamplepack','ltotsample','lab_sample_unit');" size="5">{include file="dropdown_unit.tpl" name="lab_sample_unit" id="lab_sample_unit" class="" field="name"   var=$costbasis index=$sample_info_lab.sample_unit extra="onchange='get_unit(this.value,\"ltotsample\");'"}</td>
				<td> Total Samples</td>
				<td><input type="text" name="ltotsample" id="ltotsample" value="{if $sample_info_lab}{$sample_info_lab.Total_Samples}{/if}" size="5"></td>
			</tr>
			</table>
			
		</td></tr>
</table>
	<table width="100%">
          <tr>
            <td colspan="3">
            
		 
<!--<fieldset><legend><strong>Room location to store</strong></legend>
		 <table width="100%">
		 	<tr bgcolor="#CCCCCC">
				<td width="20%">Room No</td><td width="20%">Rack No</td><td width="20%">Section Of Rack</td><td width="20%">Row Of Section</td><td width="20%">Column Of Row</td>
			</tr>
			<tr>
					<td class="txtBlackbold_normal"  align="left" valign="top">					
						{include file="dropdown.tpl" var=$location_room  field="number" name="location_room" index=$basicInfo.room_id extra="onchange='get_ajax_result(this.value,0,0);'"}
					</td>
			
					<td class="txtBlackbold_normal" align="left" valign="top">
						<div id="room1">
						<select name="rack" id="rack" onchange="get_ajax_result('{$basicInfo.room_id}',this.value,0);">
								  {foreach from=$rack item=getRack}
									   {if $getRack.raid eq $basicInfo.rack_id}
											<option value="{$getRack.raid}" selected="selected">{$getRack.rack_no}</option>
									   {else}
											<option value="{$getRack.raid}">{$getRack.rack_no}</option>
									   {/if}
								  {/foreach}
						</select>
							
						</div>
					</td>
			
					<td class="txtBlackbold_normal" align="left" valign="top">
						<div id="room2">
						
						<select name="shelf" id="shelf" onchange="get_ajax_result('{$basicInfo.room_id}','{$rack_id}',this.value,0);">
								  {foreach from=$shelf item=getRack}
									   {if $getRack.raid eq $basicInfo.shelf_id}
											<option value="{$getRack.raid}" selected="selected">{$getRack.shelf_no}</option>
										{else}
											<option value="{$getRack.raid}">{$getRack.shelf_no}</option>
										{/if}
									{/foreach}
							</select>
						
						</div>
					</td>
		
					<td class="txtBlackbold_normal" align="left" valign="top">
					     					  
						<div id="room3" >
							
							<select name="slot" id="slot">
								  {foreach from=$slot item=getslot}
								  	
									   {if $getslot.raid eq $basicInfo.slot_id}
									   		
											<option value="{$getslot.raid}" selected="selected">{$getslot.slot_no}</option>
										{else}
											<option value="{$getslot.raid}">{$getslot.slot_no}</option>
										{/if}
								  {/foreach}
						</select>
							
						</div>
					</td>
					<td class="txtBlackbold_normal" align="left" valign="top">
					     						  
						<div id="room4">
							
							<select name="slot_column[]" id="slot_column[]" multiple="multiple" size="5">
								  {foreach from=$section_column item=getslot}
									<option value="{$getslot.id}" {if $getslot.sel eq "y"} selected="selected"{/if}>{$getslot.column_number}</option>
								  {/foreach}
						    </select>
							
						</div>
					</td>
			 
			 </tr></table>
		 
		 </fieldset>-->
		 {if $smarty.request.material_receive_id}
		 <fieldset><legend><strong>Shipping Docs</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal">Select Image:</td>
					<td valign="middle">
						{if $basicInfo.shipping_ticket_image ne ""}
							<a href="../uploads/images/material_received/shipping_ticket/{$basicInfo.shipping_ticket_image}" target="_blank" style="text-decoration:none;">
							<img src="{if $basicInfo.shipping_ticket_image && $basicInfo.shipping_ticket_image ne "1"}
                                                            {if $basicInfo.shipping_ticket_image|strpos:"pdf" > 0 }
                                                            ../uploads/images/file_pdf.png
                                                            {else}
                                                            ../uploads/images/material_received/shipping_ticket/{$basicInfo.shipping_ticket_image}
                                                            {/if}
                                                        {else}../uploads/images/no_image.jpg{/if}"  width="100" height="100" title="Click here to view the document" border="0"/></a>&nbsp;
						{else}
                                                <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                                {/if}
						<input type="file" name="shippingticket" id="shippingticket"  class="textarea_text" value="{if $basicInfo.shipping_ticket_image}{$basicInfo.shipping_ticket_image}{/if}"/>
						&nbsp;&nbsp;<input type="submit" value="Save Shipping Docs"  name="shipp_doc" id="shipp_doc" onclick="javascript: return submitPage('Shipping');"/>&nbsp;&nbsp;
                                                {if $basicInfo.shipping_ticket_image && $basicInfo.shipping_ticket_image ne "1"}
							<input type="checkbox" name="del_shippingticket" id="del_shippingticket"  value="Y" onchange="javascript: return submitPageDelete('shipp_doc');"/>&nbsp;Delete this image
						{/if}
						<br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
			</table>
		 </fieldset>
		 <fieldset><legend><strong>Packing Slip</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal">
						Select Image:
					</td>
					<td>
						{if $basicInfo.packing_slip_image  ne ""}
							<a href="../uploads/images/material_received/packing_slip/{$basicInfo.packing_slip_image}" target="_blank" style="text-decoration:none;"><img src="
                                                        {if $basicInfo.packing_slip_image && $basicInfo.packing_slip_image ne "1"}
                                                            {if $basicInfo.packing_slip_image|strpos:"pdf" > 0 }
                                                            ../uploads/images/file_pdf.png
                                                            {else}
                                                            ../uploads/images/material_received/packing_slip/{$basicInfo.packing_slip_image}
                                                            {/if}
                                                        {else}../uploads/images/no_image.jpg{/if}"   width="100" height="100"  title="Click here to view the document"  border="0"/></a>&nbsp;
						
                                                {else}
                                                    <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                                {/if}
						<input type="file" name="packingslip" id="packingslip"   class="textarea_text"  value="{if $basicInfo.packing_slip_image}{$basicInfo.packing_slip_image}{/if}">
						&nbsp;&nbsp;<input type="submit" value="Save Packing Slip"  name="pack_doc" id="pack_doc" onclick="javascript: return submitPage('Packing');"/>&nbsp;&nbsp;
						{if $basicInfo.packing_slip_image && $basicInfo.packing_slip_image ne "1"}
						<input type="checkbox" name="del_packingslip" id="del_packingslip"  value="Y" onchange="javascript: return submitPageDelete('pack_doc');"/>&nbsp;Delete this image{/if}
                                                <br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
				<tr>
					<td class="txtBlackbold_normal">
						Reference No:
					</td>
					<td>
						<input type="text" name="packing_slip_referenceno"   value="{$basicInfo.packing_slip_reference_no}" class="textarea_text"/>
					</td>
				</tr>
			</table>
		</fieldset>
		<fieldset><legend><strong>Box Label</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal">Select Image:</td>
					<td>
					{if $basicInfo.box_label_image ne ""}
						<a href="../uploads/images/material_received/box_label/{$basicInfo.box_label_image}" target="_blank" style="text-decoration:none;">
						<img src="{if $basicInfo.box_label_image && $basicInfo.box_label_image ne "1"}
                                                    {if $basicInfo.box_label_image|strpos:"pdf" > 0}
                                                    ../uploads/images/file_pdf.png
                                                    {else}
                                                    ../uploads/images/material_received/box_label/{$basicInfo.box_label_image}
                                                    {/if}
                                                {else}../uploads/images/no_image.jpg{/if}"   width="100" height="100" title="Click here to view the document"   border="0"/>
						</a>
					{else}
                                        <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                        {/if}
					<input type="file" name="boxlabel" id="boxlabel"  class="textarea_text" value="{if $basicInfo.box_label_image}{$basicInfo.box_label_image}{/if}"/>
					&nbsp;&nbsp;<input type="submit" value="Save Box Label"  name="box_label" id="box_label" onclick="javascript: return submitPage('box_label');"/>&nbsp;&nbsp;
					{if $basicInfo.box_label_image && $basicInfo.box_label_image ne "1"}
						<input type="checkbox" name="del_boxlabel" id="del_boxlabel"  value="Y" onchange="javascript: return submitPageDelete('box_label');"/>&nbsp;Delete this image
					{/if}
                                        <br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
			</table>
		</fieldset>
		<!-- start code block for MSDS (Material Safety Data Sheet) -->		
		<fieldset><legend><strong>MSDS (Material Safety Data Sheet)</strong></legend>
		<table width="100%">
			 <tr>
				<td class="txtBlackbold_normal">Select Image:</td>
				<td>	
				{if $basicInfo.msds ne ""}
					<a href="../uploads/images/material_received/msds/{$basicInfo.msds}" target="_blank" style="text-decoration:none;">
					<img src="{if $basicInfo.msds && $basicInfo.msds ne "1"}
                                           {if $basicInfo.msds|strpos:"pdf" > 0}
                                            ../uploads/images/file_pdf.png
                                           {else}
                                           ../uploads/images/material_received/msds/{$basicInfo.msds}
                                           {/if}
                                        {else}../uploads/images/no_image.jpg{/if}"   width="100" height="100"  title="Click here to view the document" border="0"/>
					</a>
                                {else}
                                <img src="../uploads/images/no_image.jpg"   width="100" height="100"   border="0"/>
				{/if}
					<input type="file" name="msds" id="msds"  class="textarea_text" value="{if $basicInfo.msds}{$basicInfo.msds}{/if}"/>
				&nbsp;&nbsp;<input type="submit" value="Save MSDS Doc"  name="msds_label" id="msds_label" onclick="javascript: return submitPage('msds');"/>&nbsp;&nbsp;
				{if $basicInfo.msds && $basicInfo.msds ne "1"}
					<input type="checkbox" name="del_msds" id="del_msds"  value="Y" onchange="javascript: return submitPageDelete('msds_label');" />&nbsp;Delete MSDS
				{/if}
                                <br>Upload only PDF,JPEG,GIF,JPG files
				</td>
			 </tr>
		</table>
		</fieldset>
		<!-- end code block for MSDS (Material Safety Data Sheet) -->			
		<fieldset><legend><strong>COA</strong></legend>
			<table width="100%" >
				<tr>
					<td class="txtBlackbold_normal"> Select Image:</td>
					<td>
					{if $basicInfo.coa_image ne ""}
					<a href="../uploads/images/material_received/coa/{$basicInfo.coa_image}" target="_blank">
					<img src="{if $basicInfo.coa_image && $basicInfo.coa_image ne 1}
                                            {if $basicInfo.coa_image|strpos:"pdf" > 0}
                                             ../uploads/images/file_pdf.png
                                            {else}
                                            ../uploads/images/material_received/coa/{$basicInfo.coa_image}
                                            {/if}
                                        {else}
                                        ../uploads/images/no_image.jpg
                                        {/if}"   width="100" height="100" title="Click here to view the document"   border="0"/></a>&nbsp;<input type="hidden" name="if_img" id="if_img" value="1" />
                                        {else}
                                        <img src="../uploads/images/no_image.jpg"   width="100" height="100"    border="0"/>
                                        <input type="hidden" name="if_img" id="if_img" value="0" />
                                        {/if}<br />
					<input type="file" name="coa" id="coa"  class="textarea_text" value=""/>
					&nbsp;&nbsp;<input type="submit" value="Save COA Doc"  name="coa_doc" id="coa_doc" onclick="javascript: return submitPage('coa');"/>&nbsp;&nbsp;
					{if $basicInfo.coa_image && $basicInfo.coa_image ne "1"}
						<input type="checkbox" name="del_coa" id="del_coa"  value="Y" onchange="javascript: return submitPageDelete('coa_doc');" />&nbsp;Delete this image
					{/if}
					<br>Upload only PDF,JPEG,GIF,JPG files
					</td>
				</tr>
				<tr>
					<td class="txtBlackbold_normal"> Date COA Received: </td>
					<td> <input type="text" name="coa_Date" id="coa_Date" size="10"  value="{include file='date.tpl' date=$basicInfo.coa_date}" onBlur="ValidateForm_date('coa_Date');"/>
					<a href="#" onClick="showCalendar('coa_Date','img_to11');" onmouseover="showCalendar('coa_Date','img_to11');"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14" height="14" border="0" id="img_to11" alt="Click Here to Pick up the date" /></a><br /></td>
				</tr>
			</table>
		</fieldset>
		{/if}
		<table width="100%">
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table>
		 {include file="general/general_notes.tpl"}
	<table width="100%">
          <tr>
            <td colspan="2" align="center">
            {if $smarty.request.color eq "A21"}
            	<input type="button" name="Back" value="Back" onclick="javascript: location.href='received_material.php?page_action=material&color=A21'" />
            {else}
            	{if $basicInfo.po_id}
            	<input type="button" name="Back" value="Back" onclick="javascript: location.href='shipments.php?{$query_string}'" />
            	{else}
            		<input type="button" name="Back" value="Back" onclick="javascript: location.href='free_shipments.php?{$query_string}'" />
            	{/if}
            {/if}
{if $basicInfo.material_receive_status_id}{if $basicInfo.material_receive_status_id lt "3"}&nbsp;<input type="submit" value="Save"  name="submit" onclick="return chk_validation();"/>&nbsp;{if $smarty.request.material_receive_id}<input type="submit" value="Receive"  name="Receive" onclick="return final_receive();"/>{/if}{/if}{else}&nbsp;<input type="submit" value="Save"  name="submit" onclick="return chk_validation();"/>&nbsp;{if $smarty.request.material_receive_id}<input type="submit" value="Receive"  name="Receive" onclick="return final_receive();"/>{/if}{/if}

{if $basicInfo.material_receive_status_id ge "3"}
<div id="permission_button" style="display: none;">
<input type="submit" value="Save"  name="submit" onclick="return chk_validation();"/>
</div>
{/if}
</td>
          </tr>
          </table>
		 
</form>
		<div id="search_material"></div>
		<div id="search_vendor"></div>
{*$basicInfo.material_receive_status_id*}
{if $basicInfo.material_receive_status_id ge "3"}		
<script language="javascript">

disable_all();
function disable_all()
{ldelim}
//alert(document.frmbasicinfo.elements);
for(i=0;i<document.frmbasicinfo.elements.length;i++)
{ldelim}
	if(document.frmbasicinfo.elements[i].type!="button" && document.frmbasicinfo.elements[i].type!="submit" && document.frmbasicinfo.elements[i].type!="fieldset")
	document.frmbasicinfo.elements[i].disabled = true;
{rdelim}
{rdelim}
function set_permission()
{ldelim}
	for(i=0;i<document.frmbasicinfo.elements.length;i++)
	{ldelim}
		if(document.frmbasicinfo.elements[i].type!="button" && document.frmbasicinfo.elements[i].type!="submit")
			document.frmbasicinfo.elements[i].disabled = false;
	{rdelim}
	document.getElementById("permission").value="1";
	document.getElementById("permission_button").style.display="inline";
{rdelim}
function submitPageDelete(doc_type)
{ldelim}
	document.getElementById(doc_type).click();
{rdelim}
</script>		
{/if}