{config_load file='config1.conf.txt'}
 {include file="js/calendar_js.tpl"}
 <link href="{$smarty.config.css_path}/main.css" rel="stylesheet" type="text/css" />
	<link href="{$smarty.config.js_calender}/css/xc2_default.css" rel="stylesheet" type="text/css" />
	<link href="{$smarty.config.js_tabmenu_path}/tabcontent.css" type="text/css" rel="stylesheet" />
  <form name="frmBatch" action="#" method="post">
<table>
 <tr>
   <td> Process Room Location: </td>
	 <td>
						<select name="pRoom" id="pRoom">
							<option value="A1">A1</option>
						</select>
	</td></tr>
	<tr>
	 <td>From Date:<input name="from_date" id="from_date" onClick="hideCalendars();" value="08-04-2008 00:00:00" type="text" class="textarea_text" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmBatch.from_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" />
					
	</td>
	<td>To Date:<input name="to_date" id="to_date" onClick="hideCalendars();" value="08-13-2008 00:00:00" type="text" class="textarea_text" size="10" />
                    <img src="{$smarty.config.image_path}/cal.gif" align="absmiddle" onClick="showCalendar('',document.frmBatch.to_date,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" />
	    
	</td>
	</tr>
	<tr><td align="right"><input type="button" name="btnAcc" value="Apply" onclick="javascript: window.close();" /></td><td><input type="button" name="btnCen" value="Cancel" onclick="javascript: window.close();"/></td></tr>
 </table>
 </form>