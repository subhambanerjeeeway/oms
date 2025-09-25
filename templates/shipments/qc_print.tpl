{assign var=present_sample value=$present_sample}
<table width="99%" border="0" cellspacing="0" cellpadding="0" align="center">
	<tr>
		<td align="center" >&nbsp;</td>
	</tr>
	<tr>
		<td align="center" class="txtBlackbold" style="font-family:Arial, Helvetica, sans-serif;"><strong>Weeks &amp; Leo Company, Inc.</strong></td>
	</tr>
	<tr>
		<td align="center" class="txtBlackbold_normal" height="30"><strong>Quality Control  Analysis</strong></td>
	</tr>
	<tr>
		<td align="center" class="leftHead"><strong>Present Status Of This QC is "{if $qc_status_info.qc_status}{$qc_status_info.qc_status}{else}Open{/if}"</strong></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
	</tr>
	{assign var=basic_info value=$basic_info}
	<tr>
		<td align="left"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td><span class="txtBlackbold_normal"><b>Quality Control Category:</b> 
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
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Material Name :</strong> <span class="leftHead" style="font-size:12px; padding-left:0;">{$basic_info.material_name}</span>&nbsp;<input type="hidden" name="mat_name" value="{$basic_info.mmid}" />&nbsp;&nbsp;</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Material Id  :</strong> {$basic_info.mmid}</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Delivery Date : </strong>{include file="date.tpl" date=$basic_info.date_delivery}</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal" colspan="2"> <strong>Material Code : </strong>{$basic_info.material_code}</td>
			</tr>
			<tr>
				<td colspan="2" align="left" valign="middle" class="txtBlackbold_normal"><strong>supplier :</strong>
				{if $vendor_info.vendor_name}
					{$vendor_info.vendor_name}
				{else}
					{$basic_info.vendor_name}
				{/if}</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Lot No.:</strong> {$basic_info.lotno}</td>
			
				<td align="left" valign="middle" class="txtBlackbold_normal"> <strong>Date COA Received :</strong>
				{if $basic_info.coa_image ne ''}
					{include file="date.tpl" date=$basic_info.coa_date}
				{else}
					{include file="date.tpl" date=$basic_info.coa_date}
				{/if}
				</td>
				<td align="left" valign="middle" class="txtBlackbold_normal"> <span class="leftHead" style="font-size:12px; padding-left:0;"></span><input type="hidden" name="exp_date" value="{$basic_info.exp_date}" /></td>
			</tr>
			<tr>
				<td colspan="5"><table width="100%" border="0" cellspacing="0" cellpadding="0">
					<tr>
						<td class="txtBlackbold_normal">
							<table border="0" cellspacing="0" cellpadding="0">
								<tr>
									<td class="txtBlackbold_normal"><strong>References:</strong>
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
									<td>&nbsp;</td>
									<td style="padding-left:10px;">&nbsp;</td>
								</tr>
								<tr>
									<td class="txtBlackbold_normal" colspan="3"><strong>Date Mfg:</strong> {if $basic_info.mfg_date_not_specified eq "Y"}Not Specified{else}{include file="date.tpl" date=$basic_info.date_of_mfg}{/if}&nbsp;&nbsp;&nbsp;<strong>Exp Date:</strong>{if $basic_info.exp_date_not_specified eq "Y"}Not Specified{else}{include file="date.tpl" date=$basic_info.exp_date}{/if}&nbsp;&nbsp;&nbsp; 
									<strong>Bulk Expiration Date:</strong>
									{if $basic_info.bulk_date_not_specified eq "Y"}Not Specified{else}{if $basic_info.bulk_expiration_date eq ""}Not Specified{else}{include file="date.tpl" date=$basic_info.bulk_expiration_date}{/if}{/if}<br>
									<strong>Repackage By  Date:</strong>{if $basic_info.repackage_date_not_specified eq "Y"}Not Specified{else}{if $basic_info.repackage_date eq ""}Not Specified{else}{include file="date.tpl" date=$basic_info.repackage_date}{/if}{/if}<br>
									<strong>Retest  Date:</strong>{if $basic_info.retest_date_not_specified eq "Y"}Not Specified{else}{if $basic_info.retest_date eq ""}Not Specified{else}{include file="date.tpl" date=$basic_info.retest_date}{/if}{/if}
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
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td align="left"><table width="71%" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td width="59%" align="center" valign="top">
				<table width="100%" border="0" cellspacing="2" cellpadding="2" class="bodLogin">
				<tr>
					<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="3"><strong>Sampling Information :</strong></td>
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
				<td width="2%">&nbsp;</td>
				<td width="56%"  align="left" valign="middle"><input type="hidden" name="total_samples{$count}" value="{$samples.Total_Samples}"><input type="hidden" name="exam_type{$count}" value="{if $samples.lab_visual eq 'v'}v{else}l{/if}">{$samples.Total_Samples}</td>	 
				</tr>
				{assign var=count value=$count+1}
				{/foreach}
				</table>
				<table cellspacing="2" cellpadding="2" class="bodLogin" width="99%">
					<tr>
						<td><strong><u>Test Type</u></strong></td>
						<td nowrap="true"><strong><u>Resample Amount</u></strong></td>
						<td nowrap="true"><strong><u>Performed By</u></strong></td>
					</tr>
					<tr>
						<td nowrap="true"><input type="hidden" name="sample_by" id="sample_by" value="{$basic_info.perform_by}"><input type="hidden" name="sample_on" id="sample_on" value="{$basic_info.perform_on}">
						<input type="radio" name="radRegular" value="Regular" onclick="javascript: set_name_date_sample('perform_by_on');" {if $basic_info.sample_test_type eq "Regular"} checked {/if}>Regular<input type="radio" name="radRegular" value="Retest" onclick="javascript: set_name_date_sample('perform_by_on');" {if $basic_info.sample_test_type eq "Retest"} checked {/if}>Retest</td><td>{$basic_info.resample_amt}{include file="dropdown_unit.tpl" name="lab_sample_unit" id="lab_sample_unit" class="" field="name"   var=$costbasis index=$basic_info.resample_unit}</td><td id="perform_by_on">{$basic_info.perform_by} on {$basic_info.perform_on}</td>
					</tr> 	
				</table></td>
				<td width="41%"><b>Material Image</b><br>
				{assign var="not_avail_img" value=$qc_materialImage}<img src="{if $qc_materialImage ne "1" && $qc_materialImage ne ""}{if file_exists("../uploads/images/material/$not_avail_img")}../uploads/images/material/{$qc_materialImage}{else}../uploads/images/no_image.jpg{/if}{else}../uploads/images/no_image.jpg{/if}" height="120" width="120"></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center"><table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
			<tr>
				<td valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0" class="bodLogin">
					<tr>
						<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>Ingredients</strong></td>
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
										<td width="20%" align="left" valign="middle"><strong>Amount</strong>&nbsp;per <input type="text" name="txtActive1" size="4" value="{$basic_info.ing_active_txt1}">&nbsp;<input type="text" name="txtActive2" size="6" value="{$basic_info.ing_active_txt2}">&nbsp;</td>
										<td width="20%" align="left" valign="middle"><strong>Strength</strong></td>
										<td width="20%" align="left" valign="middle"><strong>Label/COA/Other</strong></td>
										<td width="20%" align="left" valign="middle"><strong>Performed By</strong></td>
									</tr>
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
					<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="7"><strong>Tests</strong></td>
				</tr>
				{foreach from=$test_info item=test_info}
				{if $test_type_name ne $test_info.ttmatname}
				<tr>
					<td colspan="9" align="left" style="padding-bottom:5px; padding-top:15px;">
						<strong>{$test_info.ttmatname}</strong>
						<input type="hidden" name="test_type{$test_type_count}" value="{$test_info.ttmatid}" />
						<input type="hidden" name="total_test_type" value="{$test_type_count}" />
					</td>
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
				</tr>
				{assign var=test_type_count value=$test_type_count+1}
				{/if}
				<tr onmouseout="this.style.backgroundColor='#fff';" onmouseover="this.style.backgroundColor='#dfefff';" style="background-color: rgb(255, 255, 255);">
					<td width="12%" align="left" valign="top" style="border: 1px solid rgb(238, 238, 238);">{$test_info.testname}</td>
					<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);">{$test_info.spec}</td>
					<td width="18%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);">{$test_info.tmatref}</td>
					<td width="15%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><label><div align="left">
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
					N/S
					</div>
				</label></td>
				<td>&nbsp;</td>
				<td width="21%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">{$test_info.modiv}
				</div><input type="hidden" name="total_test" value="{$test_count}" /><input type="hidden" name="txtTestPerform_by{$test_count}{$test_info.ttmatid}" id="txtTestPerform_by{$test_count}{$test_info.ttmatid}" value="{$test_info.preform_by}"><input type="hidden" name="txtTestPerform_on{$test_count}{$test_info.ttmatid}" id="txtTestPerform_on{$test_count}{$test_info.ttmatid}" value="{$test_info.perform_on}"></td>
				<td width="17%" align="left" valign="top" class="txtBlackbold_normal" style="border: 1px solid rgb(238, 238, 238);"><div align="left">
					{if $test_info.normal_test eq "Acc"}
						<input name="nom{$test_count}{$test_info.ttmatid}" id="nom1{$test_count}{$test_info.ttmatid}" type="radio" value="Acc"  onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');" checked="checked" />
					{else}
						<input name="nom{$test_count}{$test_info.ttmatid}" id="nom1{$test_count}{$test_info.ttmatid}" type="radio" value="Acc" onclick="javascript: set_name_date('{$test_count}{$test_info.ttmatid}');"  />
					{/if}Acc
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
		<td align="left"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			<tr><td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2">Others Information</td>
			</tr>
			<tr>	
				<td><input type="checkbox" name="chkReserve" value="Y" {if $qc_others_info.reserver_sample} checked{/if}>Reserve Sample Retained</td>
				<td>&nbsp;</td>
			</tr>
			<tr>	
				
				<td>Lab Notebook No.{$qc_others_info.note_book_number}</td>
			</tr>
			<tr>	
				<td>Page Number : {$qc_others_info.page_number}</td>
			</tr>
			{if $basic_info.qc_status ge 3}
			<tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><u>Sticker Printing Information</u></td>
			</tr>
			<tr>
				<td>
					<table>
						<tr>
							<td>No. of release sticker to be printed:</td>
							<td>{$qc_others_info.release_sticker}</td>

						</tr>
						<tr>
							<td>No. of rejected sticker to be printed:</td>
							<td>{$qc_others_info.reject_sticker}</td>

						</tr>
						<tr>
							<td>No. of quarantine sticker to be printed:</td>
							<td>{$qc_others_info.qc_sticker}</td>

						</tr>
						<tr>
							<td colspan="2" align="center">&nbsp;</td>

						</tr>
					</table>

				</td>
			</tr>
			{/if}
		</table></td>
	</tr>
	<!-- Code block QC Deveation Box1-->
	<tr>
		<td align="center">&nbsp;</td>
	</tr>
	<tr>
		<td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
			<tr>
				<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>QC Deviation Box1</strong></td>
			</tr>
			<tr>
				<td class="leftHeadSub" align="right" style="padding-left: 3px;" colspan="2">{if $basic_info.deviation_log}Deviation Log No # {$basic_info.deviation_log}{/if}<input type="hidden" name="txtDevLog" value="{if $basic_info.deviation_log}{$basic_info.deviation_log}{else}{$deviation_log}{/if}"></td>
			</tr>
			<tr>
				<td>{assign var=count value=1}<table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin" id="tab1">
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
								<td>{$deviation_info.date}</td>
								<td>{$deviation_info.record_of_events}</td>
								<td>{$deviation_info.investigation_by}</td>
								<td>
								{include file="dropdown.tpl" name="devApprove$count" id="devApprove$count" class="" field="name" var=$approve_state index=$deviation_info.approve extra="onchange='set_approve($count)'"}
								</td>
								<td>{$deviation_info.approved_by}</td>
								<td>{$deviation_info.approved_on}</td>
								<td>&nbsp;</td>
							</tr>	
							{assign var=count value=$count+1} 
						{/foreach}
					{/if}		
				</table></td>
			</tr>			  
			<!-- Code block QC Deveation Box2-->  			  
			<tr>
				<td align="center">&nbsp;</td>
			</tr>
			<tr>
				<td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
					<tr>
						<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>QC Deviation Box2</strong></td>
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
										<td>{$deviation_info.date}</td>
										<td>{$deviation_info.record_of_events}</td>
										<td>{$deviation_info.investigation_by}</td>
										<td>
											{include file="dropdown.tpl" name="box2devApprove$count" id="box2devApprove$count" class="" field="name" var=$approve_state index=$deviation_info.approve extra="onchange='box2set_approve($count)'"}
										</td>
										<td>{$deviation_info.approved_by}</td>
										<td>{$deviation_info.approved_on}</td>
										<td>&nbsp;</td>
										<td>&nbsp;</td>
									</tr>	
								{assign var=count value=$count+1} 
								{/foreach}
							{/if}		
						</table></td>
					</tr>
					<!-- Code block QC Deveation Box3-->
					<tr>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
						<td align="center" class="leftHeadSub"><table width="100%" border="0" align="center" cellpadding="4" cellspacing="1" class="bodLogin">
							<tr>
								<td class="leftHeadSub" align="left" style="padding-left: 3px;" colspan="2"><strong>QC Deviation Box3</strong></td>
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
											<td>{$deviation_info.date}</td>
											<td>{$deviation_info.record_of_events}</td>
											<td>{$deviation_info.investigation_by}</td>
											<td>
											{include file="dropdown.tpl" name="box3devApprove$count" id="box3devApprove$count" class="" field="name" var=$approve_state index=$deviation_info.approve extra="onchange='box3set_approve($count)'"}
											</td>
											<td>{$deviation_info.approved_by}</td>
											<td>{$deviation_info.approved_on}</td>
											<td>&nbsp;</td><td>&nbsp;</td>
										</tr>	
											{assign var=count value=$count+1} 
											{/foreach}
										{/if}		
									</table>
								</td>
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
						{/if}</td>
					</tr>
					<tr>
						<td align="center"><!--<textarea name="qcMainDev" cols="100" >{$basic_info.deviation}</textarea>--></td>
					</tr>
					<tr>
						<td align="center">&nbsp;</td>
					</tr>
					<tr>
						<td align="center" class="leftHead">Present Status Of This QC is "{if $qc_status_info.qc_status}{$qc_status_info.qc_status}{else}Open{/if}"</td>
					</tr>
					<tr>
						<td align="center" class="leftHead"><input type="hidden" name="txtTestPerform_by" id="txtTestPerform_by" value="{$smarty.session.myName}"> <input type="hidden" name="txtTestPerform_on" id="txtTestPerform_on" value="{$smarty.now|date_format}"></td>
					</tr>
					<tr>
						<td> {include file="general/general_notes.tpl" mode="print"}</td>
					</tr>	
				</table></td>
			</tr>
		</table></td>
	</tr>
</table>
<script language="JavaScript">
	window.print();
</script>
