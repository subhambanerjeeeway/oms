{capture name=material_spplier}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/specified_dropdownseach.js"}
<script language="javascript">
function search_mode()
{ldelim}

		document.frmnewpo.mode.value="search";
		document.frmnewpo.submit();
{rdelim}
function hide_all_div()
     {ldelim}
			document.getElementById('vendor').value="";
			document.getElementById('material').value="";
			document.getElementById('from_date').value="";
			document.getElementById('to_date').value="";
	 {rdelim}
function hide_div()
{ldelim}
	document.getElementById("search_vendor_all").style.display="none";
{rdelim}
</script>

<form action="" method="post" name="frmnewpo" id="frmnewpo" enctype="multipart/form-data">
<input type="hidden"  name="mode" value="" />
<input type="hidden"  name="rowsel" id="rowsel" value="" />
<input type="hidden"  name="maxrow" id="maxrow" value="" />
<input type="hidden" name="mat_id" id="mat_id" value="" />

  
<div id="all_display">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td align="center">
       <table cellspacing="0" cellpadding="0" width="100%" border="0">
        <tbody>
		<tr>
		<td>
		<table width="8%" border="0" cellspacing="5" cellpadding="0" class="msgBGNew posLeft">
				<tr>
				<!--<td><input type="button" name="edit" value="Edit" onClick="return activeEditForm();" /></td>-->
				<td><input type="button" name="new" value="NEW" onClick="javascript: location.href='new_material_supplier.php?page_action={$smarty.get.page_action}&color={$smarty.get.color}&order_by={$smarty.get.order_by}&order={$smarty.get.order}&page={$smarty.get.page}&vendor_id={$smarty.request.vendor_id}';" /></td>
				<!--<td><input type="button" name="save" value="Save" onClick="SubmitTheForm();" /></td>-->
				<!--<td><input type="button" name="cancel" value="Cancel" onClick="return SubmitTheForm();" /></td>-->
				{if $smarty.session.mode_in_session eq "search_mat_ven"}
					<td><input type="button" name="btnBack" value="VIEW ALL" onclick="javascript: location.href='material_supplier.php?mode=all&page_action=vendor&color=B1';" /></td>
				{/if}
				<!--<td><input type="button" name="btnSearch" value="SEARCH" onclick="javascript: document.getElementById('search_vendor_all').style.display='block';" />
				</td>-->
				<!--<td><input type="checkbox" name="email" value="1" />
				Email</td>-->
				</tr>
       </table>
		</td>
		</tr>
        <tr>
            <td align="left" width="100%" ><div id="search_vendor_all" style="display:none;">
				<table width="100%" border="0" align="left" cellpadding="5" cellspacing="0" style="margin-top:20px;"  class="bodLogin">
                  <tr><td colspan="2">&nbsp;</td></tr>
                  <tr>
                  <td class="dg_header" colspan="2">Find Records</td><td width="61">&nbsp;</td><td width="811" align="right"><a href="#" onclick="javascript: hide_div();"><strong>XCLOSE</strong></a></td>
                  </tr>
				   <tr>
                  <td width="59">Vendor&nbsp;&nbsp;:</td>
                  <td width="145" ><div id=txtArea >
					
					<input type="text" name="vendor" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="vendor" onkeyup="specified_search_function(this.value,'search_vendor','vendor_master','vendor_name',this.value,'vendor','txtArea','vendor_supplier');" value="" ><input type="hidden"  id='vendor_idval'  name='vendor_idval' value="" />
					</div>
					<div id="search_vendor" style="display:none;" class="tile" ></div></td>
				  <td width="61" align="center">Material&nbsp;&nbsp;:</td><td width="811"><div id=txtArea2 >
			<input type="text" name="material" cols="20" rows="1" AUTOCOMPLETE=OFF class="txtboxs" id="material" onkeyup="specified_search_function(this.value,'search_material','material_master','material_name',this.value,'material','txtArea2','material_supplier');" value="" >
			<input type="hidden"  id='material_idval'  name='material_idval' />
						</div>
						<div id="search_material" style="display:none;" class="tile" ></div></td>
                  </tr>
				   <tr>
                  <td>From&nbsp;&nbsp;:</td><td><input name="from_date" id="from_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.from_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
				  <td align="left">To&nbsp;&nbsp;:</td><td><input name="to_date" id="to_date" onClick="hideCalendars();" type="text" class="textarea_text" value="" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmnewpo.to_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
                  </tr>
		<tr>
			<td align="right" style="padding-top:10px;">&nbsp;</td>
			<td colspan="3" align="left" style="padding-top:10px;"><input type="button" name="btnSearch" value="SEARCH" onclick="javascript: search_mode();"  />&nbsp;&nbsp;<input type="button" name="btnClear" value="CLEAR" onclick="hide_all_div();" /></td>
		</tr>
		<tr>
			<td colspan="4" align="right">&nbsp;</td>
		</tr>
                </table>
            </div></td></tr>
		 <tr>
		 <td>
		                <!-- Lising View               -->
						
			<table border="0" cellspacing="1" cellpadding="3" width="100%" style="margin: 20px 0pt 0pt;">
			<tr>
				<td colspan="5" align="right" class="material_page_search_bar">{$paging}</td>
			</tr>
                        <tr>
                         	<td colspan="5">&nbsp;</td>
                        </tr>
                          <tr>
			    <td width="10%" class="headNew1" style="font-weight:bold; color:#000; font-size:11px;"><a style="font-weight:bold; color:#000; font-size:11px;" href="?page_action={$smarty.request.page_action}&color={$smarty.request.color}&sel_search={$smarty.request.sel_search}&mode={$smarty.request.mode}&row_per_page={$smarty.request.row_per_page}&order_by=mmid{if $smarty.request.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.request.page}&vendor_id={$smarty.request.vendor_id}">Material ID</a></td>
                            <td width="30%" class="headNew1"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=material_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}&vendor_id={$smarty.request.vendor_id}" style="font-weight:bold; color:#000; font-size:11px;">Material Name</a></td>			
                            <td width="20%" class="headNew1"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=vendor_name{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}&vendor_id={$smarty.request.vendor_id}" style="font-weight:bold; color:#000; font-size:11px;">Vendor Name</a></td>
                            <!--td class="headNew1"><a href="?page_action={$smarty.get.page_action}&color={$smarty.get.color}&sel_search={$smarty.get.sel_search}&mode={$smarty.get.mode}&row_per_page={$smarty.get.row_per_page}&order_by=strength_size{if $smarty.get.order eq 'asc'}&order=desc{else}&order=asc{/if}&page={$smarty.get.page}" style="font-weight:bold; color:#000; font-size:11px;">Strength</a></td!-->			
                            <td class="headNew1" style="font-weight:bold; color:#000; font-size:11px;">Pricing</td>
                            <td class="headNew1" style="font-weight:bold; color:#000; font-size:11px;">Back Label</td>
                          </tr>
			  {if $material_ven ne 0}
				{foreach from=$material_ven item=material}
				<tr onmouseover="this.style.backgroundColor='#dfefff';" onmouseout="this.style.backgroundColor='#fff';">
				<td class="td_sub" style="padding-left:2px; border:1px solid #eee;">{$material.mmid|str_pad:5:"0":$smarty.const.STR_PAD_LEFT}</td>	
				<td valign="top" class="td_sub" style="padding-left:2px; border:1px solid #eee;"><a href="new_material_supplier.php?mat_v_id={$material.vmid}&ven_id={$smarty.request.vendor_id}&mat_id={$material.mmid}">{$material.material_name}</a></td>
				<td valign="top" class="td_sub" style="padding-left:2px; border:1px solid #eee;"><a href="../vendor/vendor_detail.php?id={$material.vmmid}&&row_per_page={$row_per_page}&page={$page}&mode={$mode}&page_action=vendor&color=B2" target="_blank" title="Go to vendor list page.">{$material.vendor_name}</a></td>
				<td valign="top" class="td_sub" style="padding-left:2px; border:1px solid #eee;">
				{if $material.vmid ne ""}			
				<!--<a href="vendor_material_pricing.php?mat_v_id={$material.vmid}&ven_id={$smarty.get.vendor_id}&page_action={$smarty.get.page_action}&color={$smarty.get.color}&order_by={$smarty.get.order_by}&order={$smarty.get.order}&page={$smarty.get.page}" style="text-decoration:none;">-->
					<a href="new_material_supplier.php?mat_v_id={$material.vmid}&ven_id={$smarty.request.vendor_id}&mat_id={$material.mmid}&page_action={$smarty.get.page_action}&color={$smarty.get.color}&order_by={$smarty.get.order_by}&order={$smarty.get.order}&page={$smarty.get.page}"><span>
						{if $pricing[$material.vmid]}
							<table width="100%" border="0" bordercolor="#eee">
								<tr style="background:#d2d6dc;">
									<td width="20%"><strong>Min</strong></td><td width="20%"><strong>Max</strong></td><td width="20%"><strong>Cost</strong></td><td width="20%"><strong>From</strong></td><td width="20%"><strong>To</strong></td>
								</tr>		
								{foreach from=$pricing[$material.vmid] item=i}
								<tr>
									<td align="left" valign="top" style="border:1px solid #eee;">{$i.min_qty}</td>
									<td align="left" valign="top" style="border:1px solid #eee;">{$i.max_qty}</td>
									<td align="left" valign="top" style="border:1px solid #eee;">${$i.cost}</td>
									<td align="left" valign="top" style="border:1px solid #eee;">{include file="date.tpl" date=$i.price_from}</td>
									<td align="left" valign="top" style="border:1px solid #eee;">{include file="date.tpl" date=$i.price_to}</td>
								</tr>
								{/foreach}
							</table>
						{else}
							No Record Founds
						{/if}
					</span></a>
				{/if}
			    	</td>
                            	<td class="td_sub" style="padding-left:2px; border:1px solid #eee;" align="left" valign="top">
				{if $material.vmid ne ""}
					<a href="new_material_supplier.php?mat_v_id={$material.vmid}&ven_id={$smarty.request.vendor_id}&mat_id={$material.mmid}&page_action={$smarty.get.page_action}&color={$smarty.get.color}&order_by={$smarty.get.order_by}&order={$smarty.get.order}&page={$smarty.get.page}">View</a>
				{/if}
				</td>
                          </tr>
			{/foreach}
		{else}
		<tr>
			<td colspan="5">no record found</td></tr>
		{/if}
                 <tr>
			<td>&nbsp;</td>
		 </tr>
		 <tr>
			<td colspan="5" align="right" class="material_page_search_bar">{$paging}</td>
		 </tr>
                  </table></td>
	  </tr>
		 
        </tbody>
      </table>
        </td>
  </tr>
 
  <tr>
  <td align="left" style="padding-top:10px;">
    </td>
  </tr>
</table>
</div>

 </form>
  {/capture}
 {include file="dialog.tpl" content=$smarty.capture.material_spplier title= $title}
