{config_load file='config1.conf.txt'}
<html>


<head>
	
	<title>
		{$title}{$image_path}
	</title>
	
	<link href="{$smarty.config.css_path}/main.css" rel="stylesheet" type="text/css" />
	<script type="text/javascript" src="{$smarty.config.js_calender}/src/calendar.js"></script>


	<script type="text/javascript" src="{$smarty.config.js_calender}/lang/calendar-en.js"></script>
	
	<link href="{$smarty.config.js_calender}/themes/aqua.css" rel="stylesheet" type="text/css">
	<script src="{$smarty.config.menu_js}/jquery.min.js" type="text/javascript" ></script>
	<link href="{$smarty.config.css_path}/tooltip.css" rel="stylesheet" type="text/css" />
	<script src="{$smarty.config.menu_js}/tooltip.js" type="text/javascript" ></script>
	<script language="JavaScript">
	jQuery.noConflict();
	</script>	

	<script src="{$smarty.config.menu_js}/animatedcollapse.js" type="text/javascript" ></script>
	<script type="text/javascript" src="{$smarty.config.menu_js}/thickbox.js"></script>
	<link rel="stylesheet" href="{$smarty.config.css_path}/thickbox.css" type="text/css" media="screen" />

	<style>
#displaybox-ajax {ldelim}
	z-index: 10000;
	
	background-color:#000000;
	position:fixed; top:0px; left:0px; width:100%; height:7%; color:#FFFFFF; text-align:center; vertical-align:middle;
{rdelim}
</style>
</head>

<body "preloadImages('{$smarty.config.image_path}/item.gif', '{$smarty.config.image_path}/material.gif', '{$smarty.config.image_path}/po.gif', '{$smarty.config.image_path}/mr.gif','{$smarty.config.image_path}/qc.gif','{$smarty.config.image_path}/admin.gif','{$smarty.config.image_path}/item_hover.gif','{$smarty.config.image_path}/material_ho.gif','{$smarty.config.image_path}/po_hover.gif','{$smarty.config.image_path}/mr_hover.gif','{$smarty.config.image_path}/qc_hover.gif','{$smarty.config.image_path}/admin_hover.gif')">
	
<noscript><meta http-equiv="refresh" content="2; URL={$smarty.config.home}/enable_javascript.php"></noscript>
<div id="displaybox-ajax" style="display: none;"><img src="{$smarty.config.image_path}/ajax-loader(2).gif"><br>Please wait .....</div>
<table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">

<tr>
	<td align="center" valign="top"><input type="hidden" name="txtDiv" id="txtDiv" value="0">{if $window_type eq 1 or $smarty.request.popup eq "1"}
	
	{else}
			{include file=customer/header.tpl}	
	{/if}		
	</td>
</tr>
<!-- ***************** pathcrumb goes here*******************-->
<tr>
	<td height="30" valign="middle" align="left" style="padding-left:15px;">
			<b>{$bread|upper}</b>
	</td>
</tr>
<!-- ***********************path  crumb ends here****************-->
{if $err_case}
<tr>

 <td align="center" valign="top">
 {if $err_case}
  <script type="text/javascript" src="{$smarty.config.menu_js}/fade-in-out.js"></script>
   <div id="fadeBlock" style="background-color:#fb7f70;width:100%;height:30px;text-align:center;">

     <table width="98%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr>
        <td align="center" valign="middle" style="padding-bottom:6px;" width="98%"><strong>{$err_case}</strong></td><td width="2%"><a href="#" onclick="javascript: document.getElementById('fadeBlock').style.display='none';">X</td>
      </tr>
    </table>
   </div>
   
 {/if}
 </td>
</tr>
{/if}
<tr>
	<td width="100%" align="left" valign="top" class="leftHead">
			{$title}
    </td>
</tr>
<tr>
	<td width="100%" height="100%" align="center" valign="top">
			{include file=customer/main.tpl}
    </td>
</tr>
<tr>
	<td align="center" valign="bottom">
			{include file=customer/footer.tpl}	</td>
</tr>
</table>	
</body>
</html>
{if $err_case}
<script type="text/javascript">fade('fadeBlock');</script>
{/if}
