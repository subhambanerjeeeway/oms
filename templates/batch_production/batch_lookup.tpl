<link href="../templates/css/main.css" rel="stylesheet" type="text/css" />
	<table width="100%" border="0" cellpadding="3" cellspacing="3">
		<tr>
			<td colspan="8" bgcolor="#99ccff" align="right">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="8" align="right">
			  <div align="center" id="ffh">
				  <fieldset>
					  <legend>Batch Lookup</legend>
					  <form method="post" action="" id="planbatchfrm" name="planbatchfrm">
					    <table width="90%" cellspacing="2" cellpadding="2" border="0" align="center">
						    <tbody>
						    <tr>
							    <td align="left" class="head"><strong>Batch Code</strong></td>
							    <td align="left" class="head"><input type="text" name="plan_bat_code" id="plan_bat_code" value="" >&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
							  <tr>
							    <td align="left" class="head"><strong>Item Code</strong></td>
							    <td align="left" class="head"><strong><input type="text" name="plan_ite_code" id="plan_ite_code" value="" ></strong></td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
							  <tr>
							    <td align="left" class="head"><strong>Batch Status</strong></td>
							    <td align="left" colspan="3" class="head">
							    <select name="plan_bat_stat" id="plan_bat_stat" >
									<option value="0" >All</option>
									<option value="1" >Planned</option>
									<option value="5" >Finished</option>
									<option value="6" >Cancelled</option>
								</select>
							    &nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
							  <tr>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head"><input type="button" value=" Search " id="planbatchsub" name="planbatchsub" onclick="test();" />&nbsp;<input type="button" onclick="test('clearall');" name="viewall" value=" View All " ></td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" class="head">&nbsp;</td>
							    <td align="left" colspan="3" class="head">&nbsp;</td>
							  </tr>
					      </tbody>
					    </table>
					  </form>
				  </fieldset> 
			</div>
			</td>
		</tr>
		<tr>
			<td colspan="8" bgcolor="#99ccff" align="right">&nbsp;</td>
		</tr>
		<tr>
			<td><div align="center" id="ffh">
				<fieldset>
					<legend>Batch List</legend>
					<img src="/oms/templates/images/loadingAnimation.gif" id="loading" style="display:none"/>
					<div id="batch_list" >
					<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
						<tr bgcolor="#999999">
							<td nowrap="true">Batch Code</td>
							<td nowrap="true">Material Name</td>
							<td nowrap="true">Item Code</td>
							<td nowrap="true">Batch Qty</td>
							<td nowrap="true">Batch Status</td>
							<td nowrap="true">Start Date</td>
							<td nowrap="true">End Date</td>
						</tr>					
					  {if isset($all_batch)}
							{section name=loop loop=$all_batch}
								<tr>
									<td>{$all_batch[loop].batch_code}</td>
									<td>{$all_batch[loop].item}</td>
									<td>{$all_batch[loop].item_number}</td>
									<td>{$all_batch[loop].item_qty}</td>
									<td>{$all_batch[loop].status_name}</td>
									<td>{$all_batch[loop].schedule_start_time}</td>
									<td>{$all_batch[loop].schedule_end_time}</td>
								</tr>
							{/section}
						{else}
						    <tr>
							    <td colspan="8" style="color:#FF0000;" align="center">No Batch Found</td>
						    </tr>
						{/if}
						</table>
					</div>
				</fieldset>
			</div></td>
		</tr>
	</table>
{include file="js/batch_lookup_js.tpl"}
