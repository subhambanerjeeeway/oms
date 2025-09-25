{include file="js/date_check_js.tpl"}
{include file="js/validation_js.tpl"}
{include file="js/ajax_dynamic_list_js.tpl"}
{include file="js/complaint_new_js.tpl"}
<form name="complaint_report" enctype="multipart/form-data" id="complaint_report" method="post" action="{$smarty.server.PHP_SELF}" onsubmit="javascript: return validateForm();">
<input type="hidden" name="mode" id="mode" value="{$mode}">
{if $data_set.data.0.status_id}
<input type="hidden" name="statusId" id="statusId" value="{$data_set.data.0.status_id}">
{/if}

<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th width="50%">A. Complaint Data</th>
          <th width="50%">B. Notification</th>
        </tr>
        <tr>
          <td><label>Complaint Number <span class="red">*</span>:</label>
            <input type="text" name="comp_num" id="comp_num" value="{$no}" readonly="true"/>
	    <input type="hidden" name="complaintId" id="complaintId" value="{$data_set.data.0.complaint_id}" readonly="true"/>
	  </td>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Management <span class="red">*</span>:</label>
			<select name="management_by" id="management_by" required="1" realname="Management">
			{foreach from=$all_user_list item=userInfo}
				<option value="{$userInfo.id}" {if $data_set.data.0.management_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
			{/foreach}
			</select>
		</td>
                <td><label>Date <span class="red">*</span>:</label>
		  <input name="management_date" value='{$data_set.data.0.management_date|date_format:"%m-%d-%Y"}' id="management_date" type="text" required="1" realname="Management Date"  onfocus="javascript:showCalendar('management_date','management_date');"/>&nbsp;<a href="#" onClick="showCalendar('management_date','management_date_button');" onmouseover="showCalendar('management_date','management_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="management_date_button" alt="Click Here to Pick up the date" /></a></td>
              </tr>
            </table></td>
        </tr>
        <tr class="alter">
          <td><label>Date Complaint Received <span class="red">*</span>:</label>
            <input type="text" name="received_date" value = '{$data_set.data.0.received_date|date_format:"%m-%d-%Y"}' id="received_date" required="1" realname="Date Complaint Received" onfocus="javascript:showCalendar('received_date','received_date');"/>&nbsp;<a href="#" onClick="showCalendar('received_date','received_date_button');" onmouseover="showCalendar('received_date','received_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="received_date_button" alt="Click Here to Pick up the date" /></a></td>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Quality Control <span class="red">*</span>:</label>
		<select name="qc_by" id="qc_by" required="1" realname="Quality Control">
		{foreach from=$all_user_list item=userInfo}
			<option value="{$userInfo.id}" {if $data_set.data.0.qc_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
		{/foreach}
		</select></td>
                <td><label>Date <span class="red">*</span>:</label>
                  <input type="text" name="qc_date" id="qc_date" required="1" value='{$data_set.data.0.qc_date|date_format:"%m-%d-%Y"}' realname="Quality Control Date"  onfocus="javascript:showCalendar('qc_date','qc_date');"/>&nbsp;<a href="#" onClick="showCalendar('qc_date','qc_date_button');" onmouseover="showCalendar('qc_date','qc_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="qc_date_button" alt="Click Here to Pick up the date" /></a></td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Complaint taken by <span class="red">*</span>:</label>
		<select name="taken_by" id="taken_by" required="1" realname="Complaint taken by">
		    {foreach from=$all_user_list item=userInfo}
			<option value="{$userInfo.id}" {if $data_set.data.0.taken_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
		    {/foreach}
		</select></td>
                <td>&nbsp;</td>
              </tr>
            </table></td>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Plant Supervisor <span class="red">*</span>:</label>
		  <select name="plaint_supervisor_by" id="plaint_supervisor_by" required="1" realname="Plant Supervisor">
			{foreach from=$all_user_list item=userInfo}
				<option value="{$userInfo.id}" {if $data_set.data.0.plaint_supervisor_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
			{/foreach}
		</select></td>
                <td><label>Date <span class="red">*</span>:</label>
                  <input type="text" name="plaint_supervisor_date" id="plaint_supervisor_date" value='{$data_set.data.0.plaint_supervisor_date|date_format:"%m-%d-%Y"}' required="1" realname="Plant Supervisor Date"  onfocus="javascript:showCalendar('plaint_supervisor_date','plaint_supervisor_date');"/>&nbsp;<a href="#" onClick="showCalendar('plaint_supervisor_date','plaint_supervisor_date_button');" onmouseover="showCalendar('plaint_supervisor_date','plaint_supervisor_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="plaint_supervisor_date_button" alt="Click Here to Pick up the date" /></a></td>
              </tr>
            </table></td>
        </tr>
        <tr class="alter">
          <td>&nbsp;</td>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Sales Rep <span class="red">*</span>:</label>
		  <select name="sales_rep_by" id="sales_rep_by" required="1" realname="Sales Rep">
			{foreach from=$all_user_list item=userInfo}
				<option value="{$userInfo.id}" {if $data_set.data.0.sales_rep_by eq $userInfo.id}selected{/if}>{$userInfo.loginname}</option>
			{/foreach}
		</select></td>
                <td><label>Date <span class="red">*</span>:</label>
                  <input type="text" name="sales_rep_date" value='{$data_set.data.0.sales_rep_date|date_format:"%m-%d-%Y"}' id="sales_rep_date" required="1" realname="Sales Rep Date" onfocus="javascript:showCalendar('sales_rep_date','sales_rep_date');"/>&nbsp;<a href="#" onClick="showCalendar('sales_rep_date','sales_rep_date_button');" onmouseover="showCalendar('sales_rep_date','sales_rep_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="sales_rep_date_button" alt="Click Here to Pick up the date" /></a></td>
              </tr>
            </table></td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th>C. Initial Reporter</th>
        </tr>
        <tr>
          <td><label>Complaint Source :</label>
            <input type="radio" name="complaint_source" value="W" {if $mode eq 'update' && $data_set.inireport.0.complaint_source eq 'W'}checked="true"{else}checked="true"{/if} />
            W&L Sales Rep
            <input type="radio" name="complaint_source" {if $data_set.inireport.0.complaint_source eq 'A'}checked="true"{/if} value="A" />
            Account
            <input type="radio" name="complaint_source" {if $data_set.inireport.0.complaint_source eq 'C'}checked="true"{/if} value="C" />
            Consumer
            <input type="radio" name="complaint_source" {if $data_set.inireport.0.complaint_source eq 'O'}checked="true"{/if} value="O" />
            Other(specify):
            <input type="text" name="source_other" value='{$data_set.inireport.0.source_other}' id="source_other" /></td>
        </tr>
        <tr class="alter">
          <td><label>Complaint Name <span class="red">*</span>:</label>
            <input type="text" id="complainant_name" value='{$data_set.inireport.0.complainant_name}' name="complainant_name" required="1" realname="Complaint Name"/></td>
        </tr>
        <tr>
          <td><label>Account Name <span class="red">*</span>:</label>
            <input type="text" id="account_name" name="account_name" value='{$data_set.inireport.0.account_name}' required="1" realname="Account Name"/></td>
        </tr>
        <tr class="alter">
          <td><label>Address <span class="red">*</span>:</label>
            <input type="text" id="initial_address" value='{$data_set.inireport.0.initial_address}' name="initial_address" required="1" realname="Address"/></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>City <span class="red">*</span>:</label>
                  <input type="text" id="initial_city" name="initial_city" required="1" value='{$data_set.inireport.0.initial_city}' realname="Initial City"/></td>
                <td><label>State <span class="red">*</span>:</label>
                  <input type="text" id="initial_state" name="initial_state" value='{$data_set.inireport.0.initial_state}' required="1" realname="Initial State"/></td>
                <td><label>Zip Code <span class="red">*</span>:</label>
                  <input type="text" id="initial_zip_code" value='{$data_set.inireport.0.initial_zip_code}' name="initial_zip_code" required="1" realname="Initial Zipcode"/></td>
              </tr>
            </table></td>
        </tr>
        <tr class="alter">
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Home Phone <span class="red">*</span>:</label>
                  <input type="text" id="initial_home_phone" name="initial_home_phone" value='{$data_set.inireport.0.initial_home_phone}' required="1" realname="Initial Home Phone"/></td>
                <td><label>Work Phone <span class="red">*</span>:</label>
                  <input type="text" id="initial_work_phone" value='{$data_set.inireport.0.initial_work_phone}' name="initial_work_phone" required="1" realname="Initial Work Phone"/></td>
                <td><label>Cell Phone <span class="red">*</span>:</label>
                  <input type="text" id="initial_cell_phone" name="initial_cell_phone" value='{$data_set.inireport.0.initial_cell_phone}' required="1" realname="Initial Cell Phone"/></td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td><label>Complaint made by :</label>
            <input type="radio" name="made_by" id="made_by" value="T" {if $mode eq 'update'}{if $data_set.inireport.0.made_by eq 'T'}checked="true"{/if}{else}checked="true"{/if} />
            Telephone
            <input type="radio" name="made_by" id="made_by" {if $data_set.inireport.0.made_by eq 'M'}checked="true"{/if} value="M" />
            Mail
            <input type="radio" name="made_by" id="made_by" {if $data_set.inireport.0.made_by eq 'E'}checked="true"{/if} value="E" />
            E-Mail
            <input type="radio" name="made_by" id="made_by" {if $data_set.inireport.0.made_by eq 'O'}checked="true"{/if} value="O" />
            Other(specify):
            <input type="text" name="made_other" id="made_other" value='{$data_set.inireport.0.made_other}' /></td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
		<tr>
			<th>D. Product Information</th>
		</tr>
		<tr>
			<td><label>Batch Code <span class="red">*</span>:</label>
			<input type="text" id="batch" name="batch" value="{$data_set.prodinfo.0.batch_code}" required="1" realname="Batch Code" onkeyup="javascript:ajax_showOptions(this,'getBatchInfo',event)" autocomplete="off" />
			<input type="hidden" id="batch_hidden" name="batch_ID" value="{$data_set.prodinfo.0.batch_id}"></td>
		</tr>
		<tr>
			<td align="center">
				<br><img src="/oms/templates/images/loadingAnimation.gif" id="loading" style="display:none"/><br>
				<div id="product_info">
				<table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-info">
					<tr>
						<td><label>Product Name <span class="red">*</span>:</label>
						<input type="text" id="product" name="product" class="product_name" value="{$data_set.prodinfo.0.name}" required="1" realname="Product Name" onkeyup="javascript:ajax_showOptions(this,'getProductInfo',event)"/>
						<input type="hidden" id="product_hidden" name="product_ID" value=""></td>
					</tr>
					<tr class="alter">
						<td><label>Product Class :</label>
						{include file="dropdown.tpl" var=$item_category field="category_name" name="category" id="category"}</td>
					</tr>
					<tr>
						<td><label>Item No <span class="red">*</span>:</label>
						<input type="text" id="item_no" value='{$data_set.prodinfo.0.item_no}' name="item_no" required="1" realname="Item No"/></td>
					</tr>
					<tr class="alter">
						<td><label>Quantity of Contents <span class="red">*</span>:</label>
						<input type="text" id="quantity_of_contents" value='{$data_set.prodinfo.0.quantity_of_contents}' name="quantity_of_contents" required="1" realname="Quantity of Contents"/></td>
					</tr>
					<tr class="alter">
						<td><label>Expiration Date <span class="red">*</span>:</label>
						<input type="text" value='{$data_set.prodinfo.0.expiration_date|date_format:"%m-%d-%Y"}' id="expiration_date" name="expiration_date" required="1" realname="Expiration Date" onfocus="javascript:showCalendar('expiration_date','expiration_date');"/>&nbsp;<a href="#" onClick="showCalendar('expiration_date','expiration_date_button');" onmouseover="showCalendar('expiration_date','expiration_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="expiration_date_button" alt="Click Here to Pick up the date" /></a></td>
					</tr>
					<tr>
						<td><label>Manufacturer :</label>
						<input type="radio" name="manufacture" id="manufacture" value="W" {if $data_set.prodinfo.0.manufacture eq 'W'}checked="checked"{/if}/>
						Weeks & Leo Co., Inc.
						<input type="radio" name="manufacture" id="manufacture" value="O" {if $data_set.prodinfo.0.manufacture eq 'O'}checked="checked"{/if}/>
					Other (specify):
						<input type="text" name="manufacture_other" id="manufacture_other" id="manu_other" {if $data_set.prodinfo.0.manufacture eq 'O'}value="{$data_set.prodinfo.0.manufacture_other}"{/if} /></td>
					</tr>
					<tr class="alter">
						<td><label>Supplier <span class="red">*</span>:</label>
						<input type="text" id="supplier" name="supplier" required="1" realname="Supplier" value="{$data_set.prodinfo.0.supplier}"/></td>
					</tr>
					<tr>
						<td><label>Lot Number <span class="red">*</span>:</label>
						<input type="text" id="lot_no" name="lot_no" required="1" realname="Lot Number" value="{$data_set.prodinfo.0.lot_no}"/></td>
					</tr>
					<tr class="alter">
						<td><table width="100%" border="0" cellspacing="0" cellpadding="0">
							<tr>
								<td><label>Date Received <span class="red">*</span>:</label>
								<input type="text" id="date_received" value="{$data_set.prodinfo.0.date_received|date_format:"%m-%d-%Y"}" name="date_received" required="1" realname="Date Received" onfocus="javascript:showCalendar('date_received','date_received');"/>&nbsp;<a href="#" onClick="showCalendar('date_received','date_received_button');" onmouseover="showCalendar('date_received','date_received_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_received_button" alt="Click Here to Pick up the date" /></a></td>
								<td><label>Date Mfd. <span class="red">*</span>:</label>
								<input type="text" id="date_mfd" name="date_mfd" required="1" value="{$data_set.prodinfo.0.date_mfd|date_format:"%m-%d-%Y"}" realname="Date Mfd" onfocus="javascript:showCalendar('date_mfd','date_mfd');"/>&nbsp;<a href="#" onClick="showCalendar('date_mfd','date_mfd_button');" onmouseover="showCalendar('date_mfd','date_mfd_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_mfd_button" alt="Click Here to Pick up the date" /></a></td>
								<td><label>Date Filled <span class="red">*</span>:</label>
								<input type="text" value="{$data_set.prodinfo.0.date_filled|date_format:"%m-%d-%Y"}" id="date_filled" name="date_filled" required="1" realname="Date Filled" onfocus="javascript:showCalendar('date_filled','date_filled');"/>&nbsp;<a href="#" onClick="showCalendar('date_filled','date_filled_button');" onmouseover="showCalendar('date_filled','date_filled_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_filled_button" alt="Click Here to Pick up the date" /></a></td>
							</tr>
						</table></td>
					</tr>
					<tr>
						<td id="bomDetails">
						  <label>Active Ingredients and Strength <span class="red">*</span>:</label>
						      {foreach from=$data_set.prodbom item=bom name=ind}
							  <br>
							    <label>&nbsp;</label>
							    <span>{$ind}</span>
							    <input name="materialId[]" id="materialId{$ind}" type="hidden" value="{$bom.product_id}" />
							    <input type="text" id="ingredients_strength_{$ind}" name="ingredients_strength[]" value="{$bom.material_name}" readonly="readonly" style="width:200px;" />
							    <span>{$bom.quantity} {$bom.name}</span> 
							    <input name="quantity[]" id="quantity{$ind}" type="hidden" value="{$bom.quantity}" />
							    <input name="unitId[]" id="unitId{$ind}" type="hidden" value="{$bom.unit_type_id}" />
							  <br>
						      {/foreach}

					    </td>
					</tr>
				</table>
			</div></td>
		</tr>
	</table></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th> E. Account Information </th>
        </tr>
        <tr>
          <td><label>Account Name <span class="red">*</span>:</label>
            <input type="text" id="account_name" name="account_name" value='{$data_set.accinfo.0.account_name}' required="1" realname="Account Name"/></td>
        </tr>
        <tr class="alter">
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Contact 1 <span class="red">*</span>:</label>
                  <input type="text" id="contact_1" name="contact_1" value='{$data_set.accinfo.0.contact_1}' required="1" realname="Contact 1"/></td>
                <td><label>Contact 2 <span class="red">*</span>:</label>
                  <input type="text" id="contact_2" name="contact_2" value='{$data_set.accinfo.0.contact_2}' required="1" realname="Contact 2"/></td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td><label>Address <span class="red">*</span>:</label>
            <input type="text" id="account_address" name="account_address" value='{$data_set.accinfo.0.account_address}' required="1" realname="Account Address"/></td>
        </tr>
        <tr class="alter">
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>City <span class="red">*</span>:</label>
                  <input type="text" id="account_city" name="account_city" value='{$data_set.accinfo.0.account_city}'  required="1" realname="Account City"/></td>
                <td><label>State <span class="red">*</span>:</label>
                  <input type="text" id="account_state" name="account_state" value='{$data_set.accinfo.0.account_state}' required="1" realname="Account State"/></td>
                <td><label>Zip Code <span class="red">*</span>:</label>
                  <input type="text" id="account_zip_code" name="account_zip_code" value='{$data_set.accinfo.0.account_zip_code}' required="1" realname="Account Zipcode"/></td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td><label>Telephone Number <span class="red">*</span>:</label>
            <input type="text" id="account_telephone_no" name="account_telephone_no" required="1" realname="Account Telephone No" value='{$data_set.accinfo.0.account_telephone_no}' /></td>
        </tr>
        <tr class="alter">
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="50%"> Requested product returned to Weeks & Leo :
                  <input type="radio" name="is_returned_to_wl" value="N" />
                  No
                  <input type="radio" name="is_returned_to_wl" value="Y" checked="true"/>
                  Yes </td>
                <td><label>Quantity <span class="red">*</span>:</label>
                  <input type="text" id="quantity1" value='{$data_set.accinfo.0.quantity1}' name="quantity1" required="1" realname="Account Quantity1"/></td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td><label>Date Received  <span class="red">*</span>:</label>
                  <input type="text" id="date_received_acc_info" name="date_received_acc_info"  value='{$data_set.accinfo.0.date_received|date_format:"%m-%d-%Y"}'  required="1" realname="Account Date Received" onfocus="javascript:showCalendar('date_received_acc_info','date_received_acc_info');" />&nbsp;<a href="#" onClick="showCalendar('date_received_acc_info','date_received_button_acc_info');" onmouseover="showCalendar('date_received_acc_info','date_received_acc_info_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_received_acc_info_button" alt="Click Here to Pick up the date" /></a>
		</td>
                <td><label>Quantity <span class="red">*</span>:</label>
                  <input type="text" id="quantity2" name="quantity2" required="1" value='{$data_set.accinfo.0.quantity2}' realname="Account Quantity2"/></td>
              </tr>
            </table></td>
        </tr>
        <tr class="alter">
          <td><label>Quantity of product in store <span class="red">*</span>:</label>
            <input type="text" id="qty_store" name="qty_store" value='{$data_set.accinfo.0.qty_store}' required="1" realname="Quantity of product in store"/></td>
        </tr>
        <tr>
          <td><label>Recommended removing products from shelf :</label>
            <input type="radio"  name="is_recommended_remove_self" value="Y" checked="true"/>
            Yes
            <input type="radio"  name="is_recommended_remove_self" value="N" />
            No </td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th> F. PROBLEM WITH PRODUCT </th>
        </tr>
        <tr>
          <td><label style="width:100%">Describe (attach additional documentation as necessary) <span class="red">*</span>:</label>
            <br />
            <br />
		<div id='TextBoxesGroup'>
		 
		  <table border="0" class="tbl_probProduct" width="100%">
		    {if $data_set.prob|@count gt 0}
		      {foreach from=$data_set.prob item=prob}
			<tr>
			  <td width="85px">Problem</td>
			  <td>
			    <textarea id="problem_data_0" name="problem_data[]" required="1" realname="problem" cols="75">{$prob.problem_data}</textarea>
			  </td>
			  <td>Reported By</td>
			  <td>
			    <input type="text" id="problem_report_by_0" name="problem_report_by[]" value='{$prob.problem_report_by}' required="1" realname="problem"  />
			    <input type="hidden" id="problem_id_0" value='{$prob.problem_id}' name="problem_id[]" />
			  </td>
			  <td>
			    {if $prob.file_name eq ''}
				<input type="file" id="problem_file_0" name="problem_file[]" />
				<input type="hidden" name="problem_hiddFile[]" value="0"/>
			    {else}
				<a href="../uploads/files/complaint/{$prob.file_name}" target="_blank">[Download Documentation - {$prob.file_name}]</a>
				<input type="file" id="problem_file_0" name="problem_file[]" style="display:none;" />
				<input type="hidden" name="problem_hiddFile[]" value="1"/>
			    {/if}
			  </td>
			  <td>
			    <input type="button" id="add_problem_0" name="add_problem_0" onclick="probProductAdd(this)" value="+" />
			  </td>
			  <td>
			    <input type="button" id="del_problem_0" name="del_problem_0" onclick="probProductDel(this)" value="-" />
			  </td>
			</tr>
		      {/foreach}
		    {else}
		      <tr>
			  <td width="85px">Problem</td>
			  <td>
			    <textarea id="problem_data_0" name="problem_data[]" required="1" realname="problem" cols="75"></textarea>
			  </td>
			  <td>Reported By</td>
			  <td>
			    <input type="text" id="problem_report_by_0" name="problem_report_by[]" value='' required="1" realname="problem"  />
			    <input type="hidden" id="problem_id_0" value='' name="problem_id[]" />
			  </td>
			  <td>
			    <input type="file" id="problem_file_0" name="problem_file[]" />
			  </td>
			  <td>
			    <input type="button" id="add_problem_0" name="add_problem_0" onclick="probProductAdd(this)" value="+" />
			  </td>
			  <td>
			    <input type="button" id="del_problem_0" name="del_problem_0" onclick="probProductDel(this)" value="-" />
			  </td>
			</tr>
		    {/if}
		  </table>
		    
        	</div>
        </td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th> G. ADVERSE EVENT</th>
        </tr>
        <tr>
          <td><label style="width:100%">Describe (attach additional documentation as necessary) <span class="red">*</span>:</label>
            <br />
            <br />

	    <table border="0" class="tbl_addDocumentation" width="100%">
	      {if $data_set.advevent|@count gt 0}
		{foreach from=$data_set.advevent item=ad}
		  <tr>
		    <td width="85px">Adverse event</td>
		    <td>
		      <textarea id="adv_eve_data_0" name="adv_eve_data[]" required="1" realname="Adverse Event" cols="75">{$ad.adv_eve_data}</textarea>
		    </td>
		    <td>Reported By</td>
		    <td>
		      <input type="text" id="adv_eve_comm_by_0" name="adv_eve_comm_by[]" required="1" value='{$ad.adv_eve_comm_by}' realname="problem" />
		      <input type="hidden" id="adv_eve_id_0" value='{$ad.adv_eve_id}' name="adv_eve_id[]" />
		    </td>
		    <td>
		      {if $ad.file_name eq ''}
			  <input type="file" id="adv_eve_file_0" name="adv_eve_file[]" />
			  <input type="hidden" name="adv_eve_hiddFile[]" value="0"/>
		      {else}
			  <a href="../uploads/files/complaint/{$ad.file_name}" target="_blank">[Download Documentation - {$ad.file_name}]</a>
			  <input type="file" id="adv_eve_file_0" name="adv_eve_file[]" style="display:none;" />
			  <input type="hidden" name="adv_eve_hiddFile[]" value="1"/>
		      {/if}
		    </td>
		    <td>
		      <input type="button" id="add_documentation_0" name="add_documentation_0" onclick="probDocumentationAdd(this)" value="+" />      
		    </td>
		    <td>
		      <input type="button" id="del_documentation_0" name="del_documentation_0" onclick="probDocumentationDel(this)" value="-" />      
		    </td>
		  </tr>
		{/foreach}
	      {else}
		<tr>
		  <td width="85px">Adverse event</td>
		  <td>
		    <textarea id="adv_eve_data_0" name="adv_eve_data[]" required="1" realname="Adverse Event" cols="75"></textarea>
		  </td>
		  <td>Reported By</td>
		  <td>
		    <input type="text" id="adv_eve_comm_by_0" name="adv_eve_comm_by[]" required="1" value='' realname="problem" />
		    <input type="hidden" id="adv_eve_id_0" value='' name="adv_eve_id[]" />
		  </td>
		  <td>
		    <input type="file" id="adv_eve_file_0" name="adv_eve_file[]" />
		  </td>
		  <td>
		    <input type="button" id="add_documentation_0" name="add_documentation_0" onclick="probDocumentationAdd(this)" value="+" />      
		  </td>
		  <td>
		    <input type="button" id="del_documentation_0" name="del_documentation_0" onclick="probDocumentationDel(this)" value="-" />      
		  </td>
		</tr>
	      {/if}
	    </table>
            
          </td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th>H. INVESTIGATION</th>
        </tr>
        <tr>
          <td><label style="width:100%">Describe (attach additional documentation as necessary) <span class="red">*</span>:</label>
            <br />
            <br />

	    <table border="0" class="tbl_addInvestigation" width="100%">
	      {if $data_set.inv|@count gt 0}
		{foreach from=$data_set.inv item=inv}
		    <tr>
		      <td width="85px">Investigation</td>
		      <td>
			<textarea id="comments_0" name="comments[]" required="1" realname="Adverse Event" cols="75">{$inv.comments}</textarea>
		      </td>
		      <td>Reported By</td>
		      <td>
			<input type="text" id="comments_by_0" name="comments_by[]" value='{$inv.comments_by}' required="1" realname="problem" />&nbsp;
			<input type="hidden" id="investigation_id_0" value='{$inv.investigation_id}' name="investigation_id[]" />
		      </td>
		      <td>
			{if $inv.file_name eq ''}
			  <input type="file" id="investigation_file_0" name="investigation_file[]" />
			  <input type="hidden" name="investigation_hiddFile[]" value="0"/>
			{else}
			  <a href="../uploads/files/complaint/{$inv.file_name}" target="_blank">[Download Documentation - {$inv.file_name}]</a>
			  <input type="file" id="investigation_file_0" name="investigation_file[]" style="display:none;" />
			  <input type="hidden" name="investigation_hiddFile[]" value="1"/>
			{/if}
		      </td>
		      <td>
			<input type="button" id="add_investigation_0" name="add_investigation_0" onclick="probInvestigationAdd(this)" value="+" />
		      </td>
		      <td>
			<input type="button" id="del_investigation_0" name="del_investigation_0" onclick="probInvestigationDel(this)" value="-" />
		      </td>
		    </tr>
		{/foreach}
	      {else}
		<tr>
		  <td width="85px">Investigation</td>
		  <td>
		    <textarea id="comments_0" name="comments[]" required="1" realname="Adverse Event" cols="75"></textarea>
		  </td>
		  <td>Reported By</td>
		  <td>
		    <input type="text" id="comments_by_0" name="comments_by[]" value='' required="1" realname="problem" />&nbsp;
		    <input type="hidden" id="investigation_id_0" value='' name="investigation_id[]" />
		  </td>
		  <td>
		    <input type="file" id="investigation_file_0" name="investigation_file[]" />
		  </td>
		  <td>
		    <input type="button" id="add_investigation_0" name="add_investigation_0" onclick="probInvestigationAdd(this)" value="+" />
		  </td>
		  <td>
		    <input type="button" id="del_investigation_0" name="del_investigation_0" onclick="probInvestigationDel(this)" value="-" />
		  </td>
		</tr>
	      {/if}
	    </table>

	</td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td><table width="100%" border="0" cellspacing="0" cellpadding="0" class="product-table">
        <tr>
          <th>I. RESULTS</th>
        </tr>
        <tr>
          <td><label style="width:100%">Describe (attach additional documentation as necessary) <span class="red">*</span>:</label>
            <br />
            <br />

	    <table border="0" class="tbl_addResult" width="100%">
	      {if $data_set.res|@count gt 0}
		{foreach from=$data_set.res item=res}
		    <tr>
		      <td width="85px">Results</td>
		      <td>
			<textarea id="res_comments" name="res_comments[]" required="1" realname="Results" cols="75">{$res.res_comments}</textarea>
		      </td>
		      <td>Reported By</td>
		      <td>
			<input type="text" id="res_commented_by" value='{$res.res_commented_by}' name="res_commented_by[]" required="1" realname="problem" />
			<input type="hidden" value='{$res.result_id}' id="result_id" name="result_id[]" />
		      </td>
		      <td>
			{if $res.file_name eq ''}
			  <input type="file" id="result_file_0" name="result_file[]" />
			  <input type="hidden" name="result_file_hiddFile[]" value="0"/>
			{else}
			  <a href="../uploads/files/complaint/{$res.file_name}" target="_blank">[Download Documentation - {$res.file_name}]</a>
			  <input type="file" id="result_file_0" name="result_file[]" style="display:none;" />
			  <input type="hidden" name="result_file_hiddFile[]" value="1"/>
			{/if}
		      </td>
		      <td>
			<input type="button" id="add_problem" name="add_problem" onclick="probResultAdd(this)" value="+" />
		      </td>
		      <td>
			<input type="button" id="del_problem" name="del_problem" onclick="probResultDel(this)" value="-" />
		      </td>
		    </tr>
		{/foreach}
	      {else}
		<tr>
		  <td width="85px">Results</td>
		  <td>
		    <textarea id="res_comments" name="res_comments[]" required="1" realname="Results" cols="75"></textarea>
		  </td>
		  <td>Reported By</td>
		  <td>
		    <input type="text" id="res_commented_by" value='' name="res_commented_by[]" required="1" realname="problem" />
		    <input type="hidden" value='' id="result_id" name="result_id[]" />
		  </td>
		  <td>
		    <input type="file" id="result_file_0" name="result_file[]" />
		  </td>
		  <td>
		    <input type="button" id="add_problem" name="add_problem" onclick="probResultAdd(this)" value="+" />
		  </td>
		  <td>
		    <input type="button" id="del_problem" name="del_problem" onclick="probResultDel(this)" value="-" />
		  </td>
		</tr>
	      {/if}
	    </table>

	</td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td>
    	<table width="100%" border="0" cellspacing="0" cellpadding="0" class="product-table">
          <tr>
            <td width="50%">
		<label>Notified Of Results :</label><br />

		<input type="radio" name="notified_results" id="consumer" value="C" {if $data_set.data.0.notified_results eq 'C' }checked{/if}/>&nbsp;Consumer<br />
                <input type="radio" name="notified_results" id="account" value="A" {if $data_set.data.0.notified_results eq 'A' }checked{/if}/>&nbsp;Account<br />
                <input type="radio" name="notified_results" id="sales_rep" value="SP" {if $data_set.data.0.notified_results eq 'SP' }checked{/if}/>&nbsp;Sales Rep<br />
                <input type="radio" name="notified_results" id="fda" value="FD" {if $data_set.data.0.notified_results eq 'FD' }checked{/if}/>&nbsp;FDA<br />
                <input type="radio" name="notified_results" id="other" value="O" {if $data_set.data.0.notified_results eq 'O' }checked{/if} />&nbsp;Other(specify)
            </td>
            <td align="left" valign="top">
            	Method <span class="red">*</span>:<input type="text" id="notified_method" name="notified_method" required="1" realname="Notified Method" value='{$data_set.data.0.notified_method}' /> / Date <span class="red">*</span>:<input type="text" id="notified_date" value="{$data_set.data.0.notified_date|date_format:"%m-%d-%Y"}" name="notified_date" required="1" realname="Notified Date" onfocus="javascript:showCalendar('notified_date','notified_date');"/>&nbsp;<a href="#" onClick="showCalendar('notified_date','notified_date');" onmouseover="showCalendar('notified_date','date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_button" alt="Click Here to Pick up the date" /></a>
            </td>
          </tr>
        </table>
    </td>
  </tr>
  <tr>
  	<td>&nbsp;</td>
  </tr>
  <tr>
  	<td>
    	<table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-table">
        	<tr>
            	<th colspan="2">J. FINAL REVIEW AND APPROVAL</th>
            </tr>
          <tr>
            <td>
            	<label>Quality Control <span class="red">*</span>:</label>
                <input type="text" id="quality_control_by" name="quality_control_by" value='{$data_set.data.0.quality_control_by}' required="1" realname="Quality Control"/>
            </td>
            <td>
            	<label>Date <span class="red">*</span>:</label>
                <input type="text" id="quality_control_date" name="quality_control_date" required="1" realname="Quality Control Date" value='{$data_set.data.0.quality_control_by|date_format:"%m-%d-%Y"}' onfocus="javascript:showCalendar('quality_control_date','quality_control_date');"/>&nbsp;<a href="#" onClick="showCalendar('quality_control_date','quality_control_date_button');" onmouseover="showCalendar('quality_control_date','quality_control_date')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="quality_control_date_button" alt="Click Here to Pick up the date" /></a>
            </td>
          </tr>
          <tr class="alter">
            <td>
            	<label>Company Officer <span class="red">*</span>:</label>
                <input type="text" id="company_officer_by" name="company_officer_by" value='{$data_set.data.0.company_officer_by}' required="1" realname="Company Officer"/>
            </td>
            <td>
            	<label>Date <span class="red">*</span>:</label>
                <input type="text" id="company_officer_date" value='{$data_set.data.0.company_officer_date|date_format:"%m-%d-%Y"}' name="company_officer_date" required="1" realname="Company Officer Date" onfocus="javascript:showCalendar('company_officer_date','company_officer_date');"/>&nbsp;<a href="#" onClick="showCalendar('company_officer_date','company_officer_date');" onmouseover="showCalendar('company_officer_date','company_officer_date')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="company_officer_date_button" alt="Click Here to Pick up the date" /></a>
            </td>
          </tr>
        </table>
    </td>	
  </tr>
  <tr>
      <td>
	<fieldset>
		<table width="100%">
			<tr>
				<td align="left"><strong>Save Note</strong></td>
			</tr>
			<tr>
				<td align="center">{include file="general/general_notes.tpl"}</td>
			</tr>
		</table>
	</fieldset>
      </td>
  </tr>
  <tr>
  	<td>&nbsp;</td>
  </tr>
  <tr>
  	<td align="center">
    	<input type="submit" id="submit" name="submit" value="Save" />
	{if $data_set.data.0.status_id }
	  {if $data_set.data.0.status_id gte 0 && $data_set.data.0.status_id lt 3 }
	    <input type="submit" id="submit" name="submitNext" value="Save &amp; Proceed" />
	  {/if}
	  {if $data_set.data.0.status_id eq 3 }
	    <input type="submit" id="submit" name="submitNext" value="Close Complaint" />
	  {/if}

	{/if}
    </td>
  </tr>
</table>
</form>
{include file="js/complaint_new_js.tpl"}
