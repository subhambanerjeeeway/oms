<link rel="stylesheet" type="text/css" href="{$smarty.config.css_path}/mouseovertabs.css">
<link rel="stylesheet" type="text/css" href="{$smarty.config.css_path}/cssverticalmenu.css">
{literal}
	<script language=Javascript>
		function Volusion_Tab_Menu(arg_section)
		{
			/*
			if (document.getElementById("tabs_span_" + arg_section).style.display == "block")
			{

			}
			else
			{
				document.getElementById("tabs_span_orders").style.display = "none";
				document.getElementById("tabs_span_img_orders").style.display = "";
				document.getElementById("tabs_span_img_ovr_orders").style.display = "none";
				document.getElementById("tabs_span_reports").style.display = "none";
				document.getElementById("tabs_span_img_reports").style.display = "";
				document.getElementById("tabs_span_img_ovr_reports").style.display = "none";
				document.getElementById("tabs_span_inventory").style.display = "none";
				document.getElementById("tabs_span_img_inventory").style.display = "";
				document.getElementById("tabs_span_img_ovr_inventory").style.display = "none";
				document.getElementById("tabs_span_customers").style.display = "none";
				document.getElementById("tabs_span_img_customers").style.display = "";
				document.getElementById("tabs_span_img_ovr_customers").style.display = "none";
				document.getElementById("tabs_span_webmaster").style.display = "none";
				document.getElementById("tabs_span_img_webmaster").style.display = "";
				document.getElementById("tabs_span_img_ovr_webmaster").style.display = "none";
				document.getElementById("tabs_span_settings").style.display = "none";
				document.getElementById("tabs_span_img_settings").style.display = "";
				document.getElementById("tabs_span_img_ovr_settings").style.display = "none";
				document.getElementById("tabs_span_system").style.display = "none";
				document.getElementById("tabs_span_img_system").style.display = "";
				document.getElementById("tabs_span_img_ovr_system").style.display = "none";

				if (arg_section != 'hide')
				{
					document.getElementById("tabs_span_" + arg_section).style.display = "block";
					document.getElementById("tabs_span_img_" + arg_section).style.display = "none";
					document.getElementById("tabs_span_img_ovr_" + arg_section).style.display = "";
				}
			}
			*/
		}
		function show_third_level(str)
		{
			document.getElementById(str).style.display = "block";
		}
	</script>
{/literal}
<script language="javascript">
function show_hide(id)
{ldelim}
	for(i=1;i<=9;i++)
	{ldelim}
		if(i!=3)
		document.getElementById(i).style.display="none";
	{rdelim}
	document.getElementById(id).style.display="inline";

	{if $smarty.session.tab_menu ne "item"}
		document.getElementById("11").className="itemTab";
	{/if}
	{if $smarty.session.tab_menu ne "material"}
		document.getElementById("21").className="materialTab";
	{/if}
	{if $smarty.session.tab_menu ne "po"}
		document.getElementById("41").className="purchaseTab";
	{/if}
	{if $smarty.session.tab_menu ne "mr"}
		document.getElementById("51").className="materialReceiveTab";
	{/if}

	{if $smarty.session.tab_menu ne "qc"}
		document.getElementById("61").className="qcTab";
	{/if}
	{if $smarty.session.tab_menu ne "batch"}
		document.getElementById("71").className="batchTab";
	{/if}
	{if $smarty.session.tab_menu ne "admin"}
		document.getElementById("81").className="adminTab";
	{/if}
	{if $smarty.session.tab_menu ne "complaint"}
		document.getElementById("91").className="complaintTab";
	{/if}
	/*{if $smarty.session.tab_menu ne "reports"}
		document.getElementById("101").className="reportsTab";
	{/if}*/
	/*{if $smarty.session.tab_menu ne "unit"}
		document.getElementById("101").className="unitTab";
	{/if}*/


	if(id==1)
		document.getElementById(id+"1").className="itemTabSelected";
	if(id==2)
		document.getElementById(id+"1").className="materialTabSelected";
	if(id==3)
		document.getElementById(id+"1").className="vendorTabSelected";
	if(id==4)
		document.getElementById(id+"1").className="purchaseTabSelected";
	if(id==5)
		document.getElementById(id+"1").className="materialReceiveTabSelected";
	if(id==6)
		document.getElementById(id+"1").className="qcTabSelected";
	if(id==7)
		document.getElementById(id+"1").className="batchTabSelected";
	if(id==8)
		document.getElementById(id+"1").className="adminTabSelected";
	if(id==9)
		document.getElementById(id+"1").className="complaintTabSelected";
	/*if(id==10)
		document.getElementById(id+"1").className="reportsTabSelected";*/
{rdelim}
</script>
You are logged in as {$smarty.session.myName} || <a href="{$smarty.config.admin}/logout.php">logout</a>
<br>
<div id="mytabsmenu" class="tabsmenuclass" style="height:41px;">
	<ul>
		<li><a href="#" id="11" onclick="javascript: show_hide(1); " {if $smarty.session.tab_menu eq "item"}class="itemTabSelected" {else} class="itemTab"{/if}>ITEM</a></li>
		<li><a href="#" id="21" onclick="javascript: show_hide(2); " {if $smarty.session.tab_menu eq "material"}class="materialTabSelected" {else} class="materialTab"{/if}>MATERIAL</a></li>
		<li><a href="#" id="41" onclick="javascript: show_hide(4); " {if $smarty.session.tab_menu eq "po"}class="purchaseTabSelected" {else} class="purchaseTab"{/if}>PURCHASE ORDER{if $smarty.request.page_action eq "po"}&#9660;{/if}</a></li>
		<li><a onclick="javascript: show_hide(5);" href="#" rel="5" {if $smarty.session.tab_menu eq "mr"}class="materialReceiveTabSelected" {else} class="materialReceiveTab"{/if} id="51"  >MATERIAL RECEIVING{if $smarty.request.page_action eq "mr"}&#9660;{/if}</a></li>
		<li><a href="#" id="61" {if $smarty.session.tab_menu eq "qc"}class="qcTabSelected" {else} class="qcTab"{/if} onclick="javascript: show_hide(6);">QC{if $smarty.request.page_action eq "qc"}&#9660;{/if}</a></li>
		<li><a href="#" onclick="javascript: show_hide(7);" id="71" {if $smarty.request.page_action eq "batch"}class="batchTabSelected" {else} class="batchTab"{/if}>BATCH{if $smarty.request.page_action eq "batch"}&#9660;{/if}</a></li>
		<li><a href="#" id="81" onclick="javascript: show_hide(8); " {if $smarty.session.tab_menu eq "admin"}class="adminTabSelected" {else} class="adminTab"{/if}>CONFIG</a></li>
		<li><a href="#" id="91" onclick="javascript: show_hide(9); " {if $smarty.session.tab_menu eq "complaint"}class="complaintTabSelected" {else} class="complaintTab"{/if}>Complaint</a></li>
		{*<li><a href="#" id="101" onclick="javascript: show_hide(10); " {if $smarty.session.tab_menu eq "reports"}class="reportsTabSelected" {else} class="reportsTab"{/if}>REPORTS</a></li>
		<li><a href="#" id="101" onclick="javascript: show_hide(10); " {if $smarty.session.tab_menu eq "unit"}class="unitTabSelected" {else} class="unitTab"{/if}>Unit</a></li> *}
	</ul>
	<div style="clear:both;"></div>
</div>

<div id="mysubmenuarea" class="tabsmenucontentclass">
	<div id="1" class="tabsmenucontent" {if $smarty.session.tab_menu eq "item"} {else}style="display:none;"{/if}>
		<div style="padding-left:0px;">
			<div style="background:#cc0000; height: 30px; width:100%; border-top:none;">
				<ul style="padding-left:5px;">
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "item_item"}class="simple-select"{else}class="simple"{/if} linkindex="0"  href="{$smarty.config.material}/item.php?mode=all">Master</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "item_bom"}class="simple-select"{else}class="simple"{/if} linkindex="1" href="{$smarty.config.bom}/bom.php">BOM</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "item_category"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.material}/item_category.php" >Category</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "item_package"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.material}/item_package.php">Item Package Type </a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "item_inventory"}class="simple-select"{else}class="simple"{/if}  href="{$smarty.config.material}/item_inventory.php?mode=all">Item Inventory</a></li>
				</ul>
			</div>
		</div>
	</div>

	<div id="2" class="tabsmenucontent" {if $smarty.session.tab_menu eq "material"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#ec8811;">
			<div style="background:#ec8811; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "mm"}class="simple-select"{else}class="simple"{/if} linkindex="2" href="{$smarty.config.material}/material.php?mode=all">Master</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "mv"}class="simple-select"{else}class="simple"{/if} linkindex="5" href="{$smarty.config.vendor}/vendor_page.php?mode=all">Vendor</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "material_category"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.material}/material_category.php">Category</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "material_reference"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.material}/material_reference.php">Reference</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "material_ingredient"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.material}/ingredient.php?mode=all">Ingredient</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" href="{$smarty.config.material}/room_list.php">Location-Room</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "qc_test"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.material}/test_perform.php?mode=all">Test</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"> <a class="simple" href="{$smarty.config.material}/test_type.php?mode=all">Test Type</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="4" class="tabsmenucontent" {if $smarty.session.tab_menu eq "po"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#109f10;">
			<div style="background:#109f10; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a class="simple" linkindex="6" href="{$smarty.config.purchase_order}/purchase_order.php?mode=new">New</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="6" href="{$smarty.config.purchase_order}/purchase_order.php?mode=search">Search</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="6" href="{$smarty.config.purchase_order}/purchase_order.php?mode=all&result=clear">All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.status eq "1"}class="simple-select"{else}class="simple"{/if} linkindex="7" href="{$smarty.config.purchase_order}/purchase_order.php?status=1&result=clear">Open</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.status eq "2"}class="simple-select"{else}class="simple"{/if} linkindex="7" href="{$smarty.config.purchase_order}/purchase_order.php?status=2&result=clear">Sent</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.status eq "9"}class="simple-select"{else}class="simple"{/if} linkindex="7" href="{$smarty.config.purchase_order}/purchase_order.php?status=9&result=clear">Confirmed(PO Price)</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.status eq "8"}class="simple-select"{else}class="simple"{/if} linkindex="7" href="{$smarty.config.purchase_order}/purchase_order.php?status=8&result=clear">Confirmed(New Price)</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.status eq "7"}class="simple-select"{else}class="simple"{/if} linkindex="7" href="{$smarty.config.purchase_order}/purchase_order.php?status=7&result=clear">Completed</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.status eq "5"}class="simple-select"{else}class="simple"{/if} linkindex="7" href="{$smarty.config.purchase_order}/purchase_order.php?status=5&result=clear">Cancelled</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="5" class="tabsmenucontent" {if $smarty.session.tab_menu eq "mr"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#409fff;">
			<div style="background:#409fff; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "mr_pending_delivery"}class="simple-select"{else}class="simple"{/if} linkindex="8" href="{$smarty.config.purchase_order}/pending_delivery.php">Pending Delivery</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "mr_delivery"}class="simple-select"{else}class="simple"{/if} linkindex="9" href="{$smarty.config.purchase_order}/delivery_receive_report.php">Delivered</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="10" href="{$smarty.config.shipments}/shipments.php?mode=all&status=p">Pending Receive</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="10" href="{$smarty.config.shipments}/shipments.php?mode=all&status=r">Received</a> &nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="{$smarty.config.shipments}/shipments.php?mode=all&status=pr">Partial Receive</a>&nbsp;|&nbsp;</li>
					<li class="simple" ><a class="simple" linkindex="11" href="{$smarty.config.shipments}/new_inventory_location.php">New Inventory Location</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="{$smarty.config.shipments}/production_stock.php?mode=all">Production Stock</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="{$smarty.config.shipments}/mrp.php?mode=all">MRP</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="{$smarty.config.shipments}/inventory_cost.php?mode=all">Inventory Cost</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="{$smarty.config.shipments}/stock_adjustment_list.php?action=list">Stock Adjustment</a>&nbsp;|&nbsp;</li>
					<li class="simple" ><a class="simple" linkindex="11" href="{$smarty.config.shipments}/adjustment_reason.php?action=list">Reason</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="6" class="tabsmenucontent" {if $smarty.session.tab_menu eq "qc"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#1060bf;">
			<div style="background:#1060bf; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a {if $smarty.request.qc_status eq "all"}class="simple-select"{else}class="simple"{/if} linkindex="11" href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=all">All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.qc_status eq "pending"}class="simple-select"{else}class="simple"{/if} linkindex="11" href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=pending">Pending</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.qc_status eq "process"}class="simple-select"{else}class="simple"{/if} linkindex="12" href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=process">In&ndash;process</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.qc_status eq "submit"}class="simple-select"{else}class="simple"{/if} linkindex="13" href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=submit">Submitted</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.qc_status eq "released"}class="simple-select"{else}class="simple"{/if} linkindex="14" href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=released">Released</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.qc_status eq "rejected"}class="simple-select"{else}class="simple"{/if} linkindex="15" href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=rejected">Rejected</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="15" {if $smarty.request.qc_status eq "cancelled"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.shipments}/qc_status.php?mode=all&qc_status=cancelled">Cancelled</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a {if $smarty.request.qc_status eq "deviations"}class="simple-select"{else}class="simple"{/if} linkindex="16" href="{$smarty.config.shipments}/deviation.php?mode=all&qc_status=showdeviationlist">Deviations</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="7" class="tabsmenucontent" {if $smarty.request.page_action eq "batch" || $smarty.session.tab_menu eq "batch"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#93a1a2;">
			<div style="background:#93a1a2; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a class="simple" linkindex="17" href="{$smarty.config.batch_production}/plan_batch.php?page_action=batch&color=D2 &sub_color=D21">New</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="17" href="{$smarty.config.batch_production}/common_batch.php?mode=all&batch_status=0&page_action=batch&color=D2&sub_color=D21">All</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="17" href="{$smarty.config.batch_production}/common_batch.php?mode=all&batch_status=1&page_action=batch&color=D2&sub_color=D21">Planned</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="22" href="{$smarty.config.batch_production}/common_batch.php?mode=all&batch_status=5&page_action=batch&color=D6&sub_color=D61">Finished</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="23" href="{$smarty.config.batch_production}/common_batch.php?mode=all&batch_status=6&page_action=batch&color=D6&sub_color=D61">Cancelled</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="8" class="tabsmenucontent" {if $smarty.session.tab_menu eq "admin"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#109f93;">
			<div style="background:#109f93; height: 30px; width:100%; border-top:none; padding-left:0px;">
				<ul class="sddm" style=" padding:0; padding-top:0px; margin:0;">
					<li class="simple">
					<a {if $smarty.session.tab_sub_menu eq "admin_um"}class="simple-select"{else}class="simple"{/if} href="{$smarty.config.admin}/user_list.php">User Management</a>
					<span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "admin_role"}class="simple-select"{else}class="simple"{/if} linkindex="21" href="{$smarty.config.admin}/roles_list.php">Roles</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a class="simple" linkindex="22" href="#">Alert Preferences</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a class="simple" linkindex="20" href="{$smarty.config.admin}/processing_line.php">Processing Line</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a {if $smarty.session.tab_sub_menu eq "admin_billship"}class="simple-select"{else}class="simple"{/if} linkindex="23" href="{$smarty.config.billshipaddress}/bill_ship_address.php" >Bill To/Ship To Address</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
				        <li class="simple"><a class="simple" linkindex="21" href="/unit_conversion/unit_edit.php">Unit</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a class="simple" linkindex="21" href="#" onclick="window.open('/unit_conversion/unit_calculator.php','unitCalculator','width=500,height=250')">Unit Conversion Calculator</a></li>
					{* <li class="simple"><a class="simple" linkindex="21" href="http://oms.ewaycorp.cal/optimize_database.php?link=http://oms.ewaycorp.cal">Optimize Database</a></li>*}
				</ul>
			</div>
		</div>
	</div>
	<div id="9" class="tabsmenucontent" {if $smarty.session.tab_menu eq "complaint"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#9933cc;">
			<div style="background:#9933cc; height: 30px; width:100%; border-top:none; padding-left:0px;">
				<ul>
					<li class="simple"><a class="simple" linkindex="17" href="{$smarty.config.complaint}/complaint_all.php">All</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="23" href="{$smarty.config.complaint}/complaint_inprocess.php">Inprocess</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="24" href="{$smarty.config.complaint}/complaint_submitted.php">Submitted</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="25" href="{$smarty.config.complaint}/complaint_close.php">Closed</a></li>
				</ul>
			</div>
		</div>
	</div>
	{*
	<div id="10" class="tabsmenucontent" {if $smarty.session.tab_menu eq "reports"} {else}style="display:none;"{/if}>
		<div style="padding-left:5px; background:#C46F6B;">
			<div style="background:#C46F6B; height: 30px; width:100%; border-top:none; padding-left:0px;">
				<ul>
					<li class="simple"><a class="simple" linkindex="17" href="{$smarty.config.admin}/reports.php">View Reports</a></li>
				</ul>
			</div>
		</div>
	</div>
	*}

	<br style="clear: left;">
</div>
