<title>Print {$title}</title>
<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
<table width="100%" border="0" cellspacing="2" cellpadding="2">
	<tr>
		<td colspan="3" align="left"><b> Material Receive </b> </td>
	</tr>
</table>
<fieldset><legend><strong>General Information</strong></legend>
<table width="100%" border="0" cellspacing="2" cellpadding="2">
		<tr>
		<td width="16%" align="left" class="txtBlackbold_normal"><b>Material Code #:</b></td>
		<td width="23%">{$material_code}</td>
  		</tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal"><b>Material Id :  </b></td> 
            <td colspan="3">{$basicInfo.mmid}</td>    
          </tr>
          <tr>
            <td width="16%" class="txtBlackbold_normal"><b>Material Name :  </b></td> 
            <td colspan="3">{$basicInfo.material_name}</td>    
          </tr>
		  <tr>
            <td width="16%" class="txtBlackbold_normal"><b>Delivery Received Date:  </b></td> 
            <td width="23%"><input name="date_received" type="hidden" class="textarea_text" id="date_received" value="{include file='date.tpl' date=$basicInfo.date_received}"  />{include file='date.tpl' date=$basicInfo.date_received}</td>    
            <td width="61%" class="txtBlackbold_normal"><b>W&L Item Nos :</b><input type="hidden" name="wlitem_no" value="{if $basicInfo.item_id}{$basicInfo.item_id}{else}{$basicInfo.wl_item_no}{/if}" id="wlitem_no"  class="textarea_text"/>
	   {if $basicInfo.item_id}{$basicInfo.item_id}{else}{$basicInfo.wl_item_no}{/if}

	    </td>
          </tr>
          
          <tr>
            <td class="txtBlackbold_normal" ><b>Material Supplied As :</b></td>
			<td colspan="3" align="left">{include file="dropdown.tpl" var=$form_of_material  field="from_name" name="form_when_received_id1" index=$basicInfo.from_when_id }<input type="hidden" name="form_when_received_id" id="form_when_received_id" value="{$basicInfo.from_when_id}" />
			
		   </td>
          </tr>
		   <tr>
            <td class="txtBlackbold_normal"><b>Delivery Date : </b></td>
			<td colspan="3" align="left">
				<input type="hidden" name="txtDeliver_Rec_by" id="txtDeliver_Rec_by" value="{if $basicInfo.receive_by}{$basicInfo.receive_by}{else}{$basicInfo.receive_by}{$basicInfo.received_by_id}{/if}" />
				{include file='date.tpl' date=$delivery_date.receive_date}&nbsp;<strong>Delivery ID: {$delivery_date.id}</strong>
			</td>
		   </tr>
		  
		     <tr>
            <td class="txtBlackbold_normal"><b>Description : </b></td>
			{if $basicInfo.supplier_description}{$basicInfo.supplier_description}{else}{$basicInfo.descr}{/if}</td>
		   </tr>
		   <tr>
					<td width="16%" class="txtBlackbold_normal"><b>Supplier: </b></td>
					<td  align="left">{$basicInfo.vendor_name}&nbsp;&nbsp;&nbsp;<span class="txtBlackbold_normal">Manufacturer<input type="hidden" name="manf_name" value="{$basicInfo.manf_id}"></span>:
					 {if $basicInfo.same_as_vendor_name eq "1"}{$basicInfo.vendor_name}{else}{$basicInfo.manf_id}{/if} </td>
					
		    </tr>
		    <tr>
					<td width="16%" class="txtBlackbold_normal"><b>Supplier Designation: </b></td>
					<td  align="left">{if $basicInfo.item_no}{$basicInfo.item_no}{else}{$basicInfo.supplier_item_number}{/if}
					<input type="hidden" name="supplier_item_no" value="{if $basicInfo.item_no}{$basicInfo.item_no}{else}{$basicInfo.supplier_item_number}{/if}">
					
					 </td>
					
		    </tr>
		    <tr>
		    <td class="txtBlackbold_normal" align="left" width="16%"><b>Formula No: </b></td>
					<td align="left">
					{$basicInfo.formula_no}</td>
		    
		    </tr>
		    
		   <tr>
           
			<td width="20%" class="txtBlackbold_normal"><b>Product conforms to description:</b><span class="style1">*</span> </td>
			<td width="47%" align="left">
		   {if $basicInfo.Product_conforms eq "Y"}Yes{/if}
		   {if $basicInfo.Product_conforms eq "N"}No{/if} </td>
		     
         
		  <tr>
		  
					<td  class="txtBlackbold_normal"><b>Certificate of Analysis/Compliance Conforms: </b></td>
					<td  align="left" valign="middle">{$basicInfo.add_certificate}</td>
					
		    
   			</td>
		  </tr>
		   <tr>
			<td  class="txtBlackbold_normal">Specific Gravity: </td>
			<td  align="left" valign="middle">{if $basicInfo.specific_gravity}{$basicInfo.specific_gravity}{else}1{/if}</td>
		  </tr>
		  <tr>
			<td  class="txtBlackbold_normal">Conversion Factor: </td>
			<td  align="left" valign="middle">{if $basicInfo.conversion_factor}{$basicInfo.conversion_factor}{else}0{/if}</td>
		  </tr>
</table>
</fieldset>
<fieldset><legend><strong>Date & Lot Information</strong></legend>
<table >
			<tr>
			
					
					<td  class="txtBlackbold_normal"><b>Date Mfg:	</b>		   
					  {if $basicInfo.mfg_date_not_specified ne "Y"}{if $basicInfo.date_of_mfg}{include file='date.tpl' date=$basicInfo.date_of_mfg}{else}{$mfg_date}{/if}{else}{/if}<input type="checkbox" id="chkDateOfMfg" name="chkDateOfMfg" {if $basicInfo.mfg_date_not_specified eq "Y"}checked{/if} value="Y" onclick="javascript: set_date_not('mfgDate','chkDateOfMfg','img_to3');">Not Specified</td> 
			</tr>		  
			<tr>
			
					<td  class="txtBlackbold_normal"><b>Bulk Expiration Date:</b>			   
					  {if $basicInfo.bulk_date_not_specified ne "Y"}{include file='date.tpl' date=$basicInfo.bulk_expiration_date}{else}{/if}<input type="checkbox" name="chkDateOfMfg1" value="Y" id="chkDateOfMfg1" {if $basicInfo.bulk_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('mfgBulkExp','chkDateOfMfg1','img_to1');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal"><b>Repackage By Date:</b>			   
					  {if $basicInfo.repackage_date_not_specified ne "Y"} {include file='date.tpl' date=$basicInfo.repackage_date}{else}{/if}<input type="checkbox" name="repackage_date1" value="Y" id="repackage_date1" {if $basicInfo.repackage_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('repackage_date','repackage_date1','img_to123');">Not Specified</td>  
				
		  </tr>	
		<tr>
			
					<td  class="txtBlackbold_normal"><b>Retest Date:</b>			   
					  {if $basicInfo.retest_date_not_specified ne "Y"} {$basicInfo.retest_date}{else}{/if}

<input type="checkbox" name="retest1" value="Y" id="retest1" {if $basicInfo.retest_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('retest_date','retest1','img_to122');">Not Specified</td>  
		  </tr>	  
			<tr>		   
					<td  class="txtBlackbold_normal"><b>Exp Date:</b>			   
						  {if $basicInfo.exp_date_not_specified ne "Y"}{if $basicInfo.exp_date}{include file='date.tpl' date=$basicInfo.exp_date}{else}12-31-2020{/if}{else}readonly{/if}<input type="checkbox" id="chkDateOfMfg2" name="chkDateOfMfg2" value="Y" {if $basicInfo.exp_date_not_specified eq "Y"}checked{/if} onclick="javascript: set_date_not('exp_date','chkDateOfMfg2','img_to2');">Not Specified
					</td>       
		  </tr>
		  
		  <tr>
		  <td align="left" class="txtBlackbold_normal"><b>Lot#</b><span class="txtBlackbold_normal"></span>
		  {$basicInfo.lotno}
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
				<td>{if $box_all_info}{$box_all_info[0][2]}{else}{$totBox}{/if}
                <input type="hidden" name="totGoodBox12" id="totGoodBox12" value="{if $box_all_info}{$box_all_info[0][2]}{else}{$totBox}{/if}" size="10" readonly="readonly">
                
                </td>
				<td>{if $box_all_info}{$box_all_info[0][3]}{else}1{/if}</td>
				<td>{if $box_all_info}{$box_all_info[0][4]}{else}{$totBox}{/if}</td>
				<td>{if $box_all_info}{$box_all_info[0][5]}{/if}</td>
				<td>{if $box_all_info}{$box_all_info[0][6]}{/if}</td>
				<td>{if $box_all_info}{$box_all_info[0][13]}{else}0{/if}
				{include file="dropdown_unit.tpl" name="good_full_weight" id="good_full_weight" class="" field="name"   var=$costbasis index=$box_all_info[0][7] extra="onchange='get_weight(this.value);'"}</td>
				<td>{if $box_all_info}{$box_all_info[0][8]}{/if}</td>
				<td>{if $box_all_info}{$box_all_info[0][9]}{/if}</td>
				<td>{if $box_all_info}{$box_all_info[0][10]}{/if}</td>
			</tr>
			
			
			
			<tr>
				<td>PARTIAL</td>
				<td>{if $box_all_info}{$box_all_info[1][2]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[1][3]}{else}1{/if}</td>
				<td>
				{if $box_all_info}{$box_all_info[1][4]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[1][5]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[1][6]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[1][13]}{else}0{/if}{include file="dropdown_unit.tpl" name="good_full_weight1" id="good_full_weight1" class="" field="name"   var=$costbasis index=$box_all_info[1][7] extra="onchange='get_weight1(this.value);'"}</td>
				<td>{if $box_all_info}{$box_all_info[1][8]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[1][9]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[1][10]}{else}0{/if}</td>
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
				<td>{if $box_all_info}{$box_all_info[2][2]}{else}{$totDamagedBox}{/if}
                <input type="hidden" name="totDamagedBox12" id="totDamagedBox12" value="{if $box_all_info}{$box_all_info[2][2]}{else}{$totDamagedBox}{/if}" readonly="readonly" size="10">
                </td>
				<td>{if $box_all_info}{$box_all_info[2][3]}{else}1{/if}</td>
				<td>
					
					{if $box_all_info}{$box_all_info[2][4]}{else}{$totDamagedBox}{/if}</td>
				<td>{if $box_all_info}{$box_all_info[2][5]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[2][6]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[2][13]}{else}0{/if}{include file="dropdown_unit.tpl" name="damaged_full_weight" id="damaged_full_weight" class="" field="name"   var=$costbasis index=$box_all_info[2][7] extra="onchange='get_weight_damaged(this.value);'"}</td>
				<td>{if $box_all_info}{$box_all_info[2][8]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[2][9]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[2][10]}{else}0{/if}</td>
			</tr>
			<tr>
				<td>PARTIAL</td>
				<td>{if $box_all_info}{$box_all_info[3][2]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[3][3]}{else}1{/if}</td>
				<td>
					
					{if $box_all_info}{$box_all_info[3][4]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[3][5]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[3][6]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[3][13]}{else}0{/if}{include file="dropdown_unit.tpl" name="damaged_full_weight1" id="damaged_full_weight1" class="" field="name"   var=$costbasis index=$box_all_info[3][7] extra="onchange='get_weight_damaged1(this.value);'"}</td>
				<td>{if $box_all_info}{$box_all_info[3][8]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[3][9]}{else}0{/if}</td>
				<td>{if $box_all_info}{$box_all_info[3][10]}{else}0{/if}</td>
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
				<td>{if !$material_receive_id && $left_over_qty gt 0}{$left_over_qty}{else}{$basicInfo.qty_ordered|string_format:"%d"}{/if} {$basicInfo.cbm_name}</td>
				<td>{$basicInfo.qty_received} {$basicInfo.cbm_name}</td>
				<td>{$basicInfo.qty_rejected} {$basicInfo.cbm_name}</td>
				<td>{$basicInfo.qty_accepted} {$basicInfo.cbm_name}</td>
				<td>{$basicInfo.remaining_qty} {$basicInfo.cbm_name}</td>
				{if $smarty.get.material_receive_id}
				<td>
				<!--<input type="checkbox" name="confPO" id="confPO" value="{$smarty.get.material_receive_id}" onClick="javascript: set_po_complete({$basicInfo.po_id});" >Yes-->
				{if $basicInfo.po_status_id eq "7"}
					PO has been completed.
				{else}
					{if $basicInfo.po_id}
				        PO not completed
				        {/if}
				<!--<input type="button" name="btnComplete" value="Yes" onClick="javascript: set_po_complete12('{$basicInfo.po_id}');">-->
				{/if}
				</td>
				{/if}
			</tr>
			
			</table>
			<br>
			<table width="80%" style="border:1px solid #000;">
			
                         <tr bgcolor="#CCff99">
				<td colspan="7">Sampling</td>
				
			</tr>
			<tr>
				<td><strong>Visual Exam</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td>{$sample_info_vb.Pkgs_to_Sample}</td>
				<td> Sampled amt./Pkgs</td>
				<td>{$sample_info_vb.Samples_Pkgs}{include file="dropdown_unit.tpl" name="visual_sample_unit" id="visual_sample_unit" class="" field="name" index=$sample_info_vb.sample_unit   var=$costbasis extra="onchange='get_unit(this.value,\"vtotsample\");'"}</td>
				<td> Total Samples</td>
				<td>{if $sample_info_vb}{$sample_info_vb.Total_Samples}{/if}</td>
			</tr>
			<tr>
				<td><strong>Lab</strong></td>
				<td>No. of Pkgs to Sample</td>
				<td>{if $sample_info_lab}{$sample_info_lab.Pkgs_to_Sample}{/if}</td>
				<td> Sampled amt./Pkgs</td>
				<td>{if $sample_info_lab}{$sample_info_lab.Samples_Pkgs}{/if}{include file="dropdown_unit.tpl" name="lab_sample_unit" id="lab_sample_unit" class="" field="name"   var=$costbasis index=$sample_info_lab.sample_unit extra="onchange='get_unit(this.value,\"ltotsample\");'"}</td>
				<td> Total Samples</td>
				<td>{if $sample_info_lab}{$sample_info_lab.Total_Samples}{/if}</td>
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
				<table width="100%">
					<tr>
						<td class="txtBlackbold_normal">Image:</td>
						<td >
							{$basicInfo.shipping_ticket_image}
							
							
							<br>
						</td>
					</tr>
				</table>
			</fieldset>
		 	<fieldset><legend><strong>Packing Slip</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>
							{$basicInfo.packing_slip_image}
														
							<br>
						</td>
					</tr>
					<tr>
						<td class="txtBlackbold_normal">Reference No:</td>
						<td>
							{$basicInfo.packing_slip_reference_no}
						</td>
					</tr>
				</table>
			</fieldset>
			<fieldset><legend><strong>Box Label</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>
						{$basicInfo.box_label_image}
						
						
						<br>
						</td>
					</tr>
				</table>
			</fieldset>
			<!-- start code block for MSDS (Material Safety Data Sheet) -->		
			<fieldset><legend><strong>MSDS (Material Safety Data Sheet)</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>	
							{$basicInfo.msds}
							
							
							<br>
						</td>
					</tr>
				</table>
			</fieldset>
			<!-- end code block for MSDS (Material Safety Data Sheet) -->			
			<fieldset><legend><strong>COA</strong></legend>
				<table width="100%" >
					<tr>
						<td class="txtBlackbold_normal"> Image:</td>
						<td>
							{$basicInfo.coa_image}
							
							<br />
							
						<br>
						</td>
					</tr>
					<tr>
						<td class="txtBlackbold_normal"> Date COA Received: </td>
						<td> {include file='date.tpl' date=$basicInfo.coa_date}<br /></td>
					</tr>
				</table>
			</fieldset>
		{/if}
		<table width="100%">
			<tr>
				<td>&nbsp;</td>
			</tr>
		</table>
		 {include file="general/general_notes.tpl" mode="print"}
		<table width="100%">
          <tr>
            <td colspan="2" align="center">
            
		
</td>
          </tr>
          </table>
<script language="javascript">
window.print();
</script>		 
