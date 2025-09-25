<html>
	
<head>
	<title>{$title}</title>
{literal}
<style type="text/css">
	body, table{
	font-size: 12px;
	font-family: Verdana, Geneva, sans-serif;
	}
</style>
	<script language="JavaScript">
		
	</script>
{/literal}
	</head>
	<body>
<table align="center" width="100%" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>
	<tr>
		<td valign="top">		
			<div id="ffh" align="center">
				<fieldset style="padding-top:3px;">
					<legend>{$title}</legend>
					{if $material_code}
					<table align="center" width="80%" border="0" cellpadding="2" cellspacing="2">
						<tr><td align="left" width="20%" valign="top"><strong>Material Code </strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top">{$material_code}</td></tr>
						<tr><td align="left" width="20%" valign="top"><strong>Material Name </strong></td><td align="center" width="1%" valign="top"><strong>:</strong></td><td align="left" valign="top">{$material_name|wordwrap:50:"<br/>"}</td></tr>
					</table>
					{/if}
					{if $error_msg}
					<center><span style="color:red">{$error_msg}</span></center>
					{/if}
					<form name="frmUnitCalculator" id="frmUnitCalculator" action="{$smarty.server.PHP_SELF}" method="post">
					<table align="center" border="0" cellpadding="2" cellspacing="2">
						<tr>
							<td align="left"><strong>From Quantity :</strong></td>
							<td align="left"><input name="fromQty" id="fromQty" type="text" value="{$fromQty}"/></td>
							<td align="left">
								{include file="dropdown_unit.tpl" var=$units  field="name" name="fromMaterialUnit" index=$fromMaterialUnit}
							</td>
						</tr>
						<tr>
							<td align="left"><strong>Specific Gravity :</strong></td>
							<td align="left"><input name="specific_gravity" id="specific_gravity" type="text" size="3" value="{if $specific_gravity}{$specific_gravity}{else}1{/if}"/></td>
							<td align="left">Conversion Factor :<input name="conversion_factor" id="conversion_factor" type="text" size="3" value="{if $conversion_factor}{$conversion_factor}{else}0{/if}"/></td>
						</tr>
						<tr>
							<td align="left"><strong>To Quantity :</strong></td>
							<td align="left"><strong><input name="toQty" id="toQty" type="text" value="{$toQty}" /></strong></td>
							<td align="left">
								{include file="dropdown_unit.tpl" var=$units  field="name" name="toMaterialUnit" index=$toMaterialUnit}
							</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right"><input name="btnCalculate" id="toQty" type="submit" value="Calculate" /></td>
						</tr>
					</table>
					</form>
				</fieldset> 
			</div>
		</td>
	</tr>
	<tr> 
		<td align="right" bgcolor="#99ccff">&nbsp;</td>
	</tr>   
</table>
</body>
</html>