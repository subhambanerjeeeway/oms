<link href="../css/main.css" rel="stylesheet" type="text/css">


{capture name=purchase}
{include file="js/calendar_js.tpl"}
{include file="js/dropdown_search_js.tpl"}
{include file="js/tooltip_js.tpl"}
{include file="purchaseorder/new_po_js.tpl"}
<link rel="stylesheet" href="../prode_image/lightbox.css" type="text/css" media="screen" />
<script src="../prode_image/prototype.js" type="text/javascript"></script>
<script src="../prode_image/scriptaculous.js?load=effects" type="text/javascript"></script>
<script src="../prode_image/lightbox.js" type="text/javascript"></script>
{literal}
<script language="javascript">
function show(src,cap,owner) 
{
	var a=document.getElementById('large');
	var b="../prode_image/prodimg/";
	a.src = b + src;
	if(owner!='admin' && owner!='')
	{
		if(cap!='')
		{ 
		document.getElementById("idcap").innerHTML='<strong>'+cap+'<br> By <br>'+owner+'<strong>';
		}
		else
		{
		document.getElementById("idcap").innerHTML='<strong>By <br>'+owner+'<strong>';
		}
	}
	else
	{
		if(cap!='')
		{
		document.getElementById("idcap").innerHTML='<strong>'+cap+'<strong>';
		}
		else
		{
		document.getElementById("idcap").innerHTML='';
		}
	}	
}
function go_to_next_page(po_number,material_id,dreceive_id)
{
   document.frmDshipments.po_number.value=po_number;
   document.frmDshipments.material_id.value=material_id;
   document.frmDshipments.delivery_id.value=dreceive_id;
   document.frmDshipments.mode.value="next_page";
   document.frmDshipments.submit();
}
</script>
{/literal}
<form name="frmDshipments" action="" method="post" enctype="multipart/form-data"> 
<input type="hidden" name="po_number" value="" />
<input type="hidden" name="material_id" value="" />
<input type="hidden" name="delivery_id" value="" />
<input type="hidden" name="mode" value="" />
 <table width="100%">
<tr>
<td align="center" class="txtBlackbold_normal">
{$title}</td>
</tr>
</table>
<table width="100%" border="1" cellspacing="0" cellpadding="0">
  <tr>
    <td width="10%" valign="top" class="txtBlackbold_normal">PO Number </td>
    
    <td width="52%" valign="top" class="dg_header"><table width="100%" border="0" align="right" cellpadding="0" 
cellspacing="0">
      <tr>
	  <td width="20%" valign="top" class="txtBlackbold_normal">Receive Date </td>
        <td width="125" class="txtBlackbold_normal">Material Name </td>
        <td width="125" class="txtBlackbold_normal">Condition</td>
        <td width="125" class="txtBlackbold_normal">Note</td>
		 <td width="125" class="txtBlackbold_normal">Image</td>
      </tr>

    </table></td>
  </tr>
  {foreach from=$shipments item=shipments key=k}
  
  <tr>
    <td valign="top">{$k}</td>
    
    <td valign="top">
	<table width="100%" border="0" align="left" cellpadding="0" cellspacing="0">
	{foreach from=$shipments item=ship}
      <tr>
	  <td width="20%" align="left" valign="top">{include file="date.tpl" date=$ship.date}</td>
        <td width="125"><a href="#" onclick="javascript: go_to_next_page({$k},{$ship.mmid},{$ship.drid});">{$ship.mmname}</a></td>
        <td width="125">{$ship.dbccond}</td>
        <td width="125">{$ship.dbcnote}</td>
        <td width="125"><a href="../uploads/images/box_condition/{$ship.dbcimage}" rel="lightbox('aa','aa1')"><img src="../uploads/images/box_condition/{$ship.dbcimage}" height="20" width="40" border="0"></a></td>
      </tr>
      {/foreach}
    </table></td>
  </tr>
  {/foreach}
</table>
</form>