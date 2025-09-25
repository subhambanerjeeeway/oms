<?php /* Smarty version 2.6.18, created on 2017-06-13 08:54:22
         compiled from customer/header.tpl */ ?>
<link rel="stylesheet" type="text/css" href="<?php echo $this->_config[0]['vars']['css_path']; ?>
/mouseovertabs.css">
<link rel="stylesheet" type="text/css" href="<?php echo $this->_config[0]['vars']['css_path']; ?>
/cssverticalmenu.css">
<?php echo '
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

				if (arg_section != \'hide\')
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
'; ?>

<script language="javascript">
function show_hide(id)
{
	for(i=1;i<=9;i++)
	{
		if(i!=3)
		document.getElementById(i).style.display="none";
	}
	document.getElementById(id).style.display="inline";

	<?php if ($_SESSION['tab_menu'] != 'item'): ?>
		document.getElementById("11").className="itemTab";
	<?php endif; ?>
	<?php if ($_SESSION['tab_menu'] != 'material'): ?>
		document.getElementById("21").className="materialTab";
	<?php endif; ?>
	<?php if ($_SESSION['tab_menu'] != 'po'): ?>
		document.getElementById("41").className="purchaseTab";
	<?php endif; ?>
	<?php if ($_SESSION['tab_menu'] != 'mr'): ?>
		document.getElementById("51").className="materialReceiveTab";
	<?php endif; ?>

	<?php if ($_SESSION['tab_menu'] != 'qc'): ?>
		document.getElementById("61").className="qcTab";
	<?php endif; ?>
	<?php if ($_SESSION['tab_menu'] != 'batch'): ?>
		document.getElementById("71").className="batchTab";
	<?php endif; ?>
	<?php if ($_SESSION['tab_menu'] != 'admin'): ?>
		document.getElementById("81").className="adminTab";
	<?php endif; ?>
	<?php if ($_SESSION['tab_menu'] != 'complaint'): ?>
		document.getElementById("91").className="complaintTab";
	<?php endif; ?>
	/*<?php if ($_SESSION['tab_menu'] != 'reports'): ?>
		document.getElementById("101").className="reportsTab";
	<?php endif; ?>*/
	/*<?php if ($_SESSION['tab_menu'] != 'unit'): ?>
		document.getElementById("101").className="unitTab";
	<?php endif; ?>*/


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
}
</script>
You are logged in as <?php echo $_SESSION['myName']; ?>
 || <a href="<?php echo $this->_config[0]['vars']['admin']; ?>
/logout.php">logout</a>
<br>
<div id="mytabsmenu" class="tabsmenuclass" style="height:41px;">
	<ul>
		<li><a href="#" id="11" onclick="javascript: show_hide(1); " <?php if ($_SESSION['tab_menu'] == 'item'): ?>class="itemTabSelected" <?php else: ?> class="itemTab"<?php endif; ?>>ITEM</a></li>
		<li><a href="#" id="21" onclick="javascript: show_hide(2); " <?php if ($_SESSION['tab_menu'] == 'material'): ?>class="materialTabSelected" <?php else: ?> class="materialTab"<?php endif; ?>>MATERIAL</a></li>
		<li><a href="#" id="41" onclick="javascript: show_hide(4); " <?php if ($_SESSION['tab_menu'] == 'po'): ?>class="purchaseTabSelected" <?php else: ?> class="purchaseTab"<?php endif; ?>>PURCHASE ORDER<?php if ($_REQUEST['page_action'] == 'po'): ?>&#9660;<?php endif; ?></a></li>
		<li><a onclick="javascript: show_hide(5);" href="#" rel="5" <?php if ($_SESSION['tab_menu'] == 'mr'): ?>class="materialReceiveTabSelected" <?php else: ?> class="materialReceiveTab"<?php endif; ?> id="51"  >MATERIAL RECEIVING<?php if ($_REQUEST['page_action'] == 'mr'): ?>&#9660;<?php endif; ?></a></li>
		<li><a href="#" id="61" <?php if ($_SESSION['tab_menu'] == 'qc'): ?>class="qcTabSelected" <?php else: ?> class="qcTab"<?php endif; ?> onclick="javascript: show_hide(6);">QC<?php if ($_REQUEST['page_action'] == 'qc'): ?>&#9660;<?php endif; ?></a></li>
		<li><a href="#" onclick="javascript: show_hide(7);" id="71" <?php if ($_REQUEST['page_action'] == 'batch'): ?>class="batchTabSelected" <?php else: ?> class="batchTab"<?php endif; ?>>BATCH<?php if ($_REQUEST['page_action'] == 'batch'): ?>&#9660;<?php endif; ?></a></li>
		<li><a href="#" id="81" onclick="javascript: show_hide(8); " <?php if ($_SESSION['tab_menu'] == 'admin'): ?>class="adminTabSelected" <?php else: ?> class="adminTab"<?php endif; ?>>CONFIG</a></li>
		<li><a href="#" id="91" onclick="javascript: show_hide(9); " <?php if ($_SESSION['tab_menu'] == 'complaint'): ?>class="complaintTabSelected" <?php else: ?> class="complaintTab"<?php endif; ?>>Complaint</a></li>
			</ul>
	<div style="clear:both;"></div>
</div>

<div id="mysubmenuarea" class="tabsmenucontentclass">
	<div id="1" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'item'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:0px;">
			<div style="background:#cc0000; height: 30px; width:100%; border-top:none;">
				<ul style="padding-left:5px;">
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'item_item'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="0"  href="<?php echo $this->_config[0]['vars']['material']; ?>
/item.php?mode=all">Master</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'item_bom'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="1" href="<?php echo $this->_config[0]['vars']['bom']; ?>
/bom.php">BOM</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'item_category'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['material']; ?>
/item_category.php" >Category</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'item_package'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['material']; ?>
/item_package.php">Item Package Type </a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'item_inventory'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?>  href="<?php echo $this->_config[0]['vars']['material']; ?>
/item_inventory.php?mode=all">Item Inventory</a></li>
				</ul>
			</div>
		</div>
	</div>

	<div id="2" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'material'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#ec8811;">
			<div style="background:#ec8811; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'mm'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="2" href="<?php echo $this->_config[0]['vars']['material']; ?>
/material.php?mode=all">Master</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'mv'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="5" href="<?php echo $this->_config[0]['vars']['vendor']; ?>
/vendor_page.php?mode=all">Vendor</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'material_category'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['material']; ?>
/material_category.php">Category</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'material_reference'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['material']; ?>
/material_reference.php">Reference</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'material_ingredient'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['material']; ?>
/ingredient.php?mode=all">Ingredient</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" href="<?php echo $this->_config[0]['vars']['material']; ?>
/room_list.php">Location-Room</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'qc_test'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['material']; ?>
/test_perform.php?mode=all">Test</a>&nbsp;&nbsp;|&nbsp;&nbsp;</li>
					<li class="simple"> <a class="simple" href="<?php echo $this->_config[0]['vars']['material']; ?>
/test_type.php?mode=all">Test Type</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="4" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'po'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#109f10;">
			<div style="background:#109f10; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a class="simple" linkindex="6" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?mode=new">New</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="6" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?mode=search">Search</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="6" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?mode=all&result=clear">All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['status'] == '1'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="7" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?status=1&result=clear">Open</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['status'] == '2'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="7" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?status=2&result=clear">Sent</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['status'] == '9'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="7" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?status=9&result=clear">Confirmed(PO Price)</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['status'] == '8'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="7" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?status=8&result=clear">Confirmed(New Price)</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['status'] == '7'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="7" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?status=7&result=clear">Completed</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['status'] == '5'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="7" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/purchase_order.php?status=5&result=clear">Cancelled</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="5" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'mr'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#409fff;">
			<div style="background:#409fff; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'mr_pending_delivery'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="8" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/pending_delivery.php">Pending Delivery</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'mr_delivery'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="9" href="<?php echo $this->_config[0]['vars']['purchase_order']; ?>
/delivery_receive_report.php">Delivered</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="10" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/shipments.php?mode=all&status=p">Pending Receive</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="10" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/shipments.php?mode=all&status=r">Received</a> &nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/shipments.php?mode=all&status=pr">Partial Receive</a>&nbsp;|&nbsp;</li>
					<li class="simple" ><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/new_inventory_location.php">New Inventory Location</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/production_stock.php?mode=all">Production Stock</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/mrp.php?mode=all">MRP</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/inventory_cost.php?mode=all">Inventory Cost</a>&nbsp;|&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/stock_adjustment_list.php?action=list">Stock Adjustment</a>&nbsp;|&nbsp;</li>
					<li class="simple" ><a class="simple" linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/adjustment_reason.php?action=list">Reason</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="6" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'qc'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#1060bf;">
			<div style="background:#1060bf; height: 30px; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'all'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=all">All</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'pending'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="11" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=pending">Pending</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'process'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="12" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=process">In&ndash;process</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'submit'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="13" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=submit">Submitted</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'released'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="14" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=released">Released</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'rejected'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="15" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=rejected">Rejected</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="15" <?php if ($_REQUEST['qc_status'] == 'cancelled'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/qc_status.php?mode=all&qc_status=cancelled">Cancelled</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a <?php if ($_REQUEST['qc_status'] == 'deviations'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="16" href="<?php echo $this->_config[0]['vars']['shipments']; ?>
/deviation.php?mode=all&qc_status=showdeviationlist">Deviations</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="7" class="tabsmenucontent" <?php if ($_REQUEST['page_action'] == 'batch' || $_SESSION['tab_menu'] == 'batch'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#93a1a2;">
			<div style="background:#93a1a2; width:100%; border-top:none;">
				<ul>
					<li class="simple"><a class="simple" linkindex="17" href="<?php echo $this->_config[0]['vars']['batch_production']; ?>
/plan_batch.php?page_action=batch&color=D2 &sub_color=D21">New</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="17" href="<?php echo $this->_config[0]['vars']['batch_production']; ?>
/common_batch.php?mode=all&batch_status=0&page_action=batch&color=D2&sub_color=D21">All</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="17" href="<?php echo $this->_config[0]['vars']['batch_production']; ?>
/common_batch.php?mode=all&batch_status=1&page_action=batch&color=D2&sub_color=D21">Planned</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="22" href="<?php echo $this->_config[0]['vars']['batch_production']; ?>
/common_batch.php?mode=all&batch_status=5&page_action=batch&color=D6&sub_color=D61">Finished</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="23" href="<?php echo $this->_config[0]['vars']['batch_production']; ?>
/common_batch.php?mode=all&batch_status=6&page_action=batch&color=D6&sub_color=D61">Cancelled</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div id="8" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'admin'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#109f93;">
			<div style="background:#109f93; height: 30px; width:100%; border-top:none; padding-left:0px;">
				<ul class="sddm" style=" padding:0; padding-top:0px; margin:0;">
					<li class="simple">
					<a <?php if ($_SESSION['tab_sub_menu'] == 'admin_um'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> href="<?php echo $this->_config[0]['vars']['admin']; ?>
/user_list.php">User Management</a>
					<span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'admin_role'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="21" href="<?php echo $this->_config[0]['vars']['admin']; ?>
/roles_list.php">Roles</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a class="simple" linkindex="22" href="#">Alert Preferences</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a class="simple" linkindex="20" href="<?php echo $this->_config[0]['vars']['admin']; ?>
/processing_line.php">Processing Line</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a <?php if ($_SESSION['tab_sub_menu'] == 'admin_billship'): ?>class="simple-select"<?php else: ?>class="simple"<?php endif; ?> linkindex="23" href="<?php echo $this->_config[0]['vars']['billshipaddress']; ?>
/bill_ship_address.php" >Bill To/Ship To Address</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
				        <li class="simple"><a class="simple" linkindex="21" href="/unit_conversion/unit_edit.php">Unit</a><span style="line-height:22px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</span></li>
					<li class="simple"><a class="simple" linkindex="21" href="#" onclick="window.open('/unit_conversion/unit_calculator.php','unitCalculator','width=500,height=250')">Unit Conversion Calculator</a></li>
									</ul>
			</div>
		</div>
	</div>
	<div id="9" class="tabsmenucontent" <?php if ($_SESSION['tab_menu'] == 'complaint'): ?> <?php else: ?>style="display:none;"<?php endif; ?>>
		<div style="padding-left:5px; background:#9933cc;">
			<div style="background:#9933cc; height: 30px; width:100%; border-top:none; padding-left:0px;">
				<ul>
					<li class="simple"><a class="simple" linkindex="17" href="<?php echo $this->_config[0]['vars']['complaint']; ?>
/complaint_all.php">All</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="23" href="<?php echo $this->_config[0]['vars']['complaint']; ?>
/complaint_inprocess.php">Inprocess</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="24" href="<?php echo $this->_config[0]['vars']['complaint']; ?>
/complaint_submitted.php">Submitted</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</li>
					<li class="simple"><a class="simple" linkindex="25" href="<?php echo $this->_config[0]['vars']['complaint']; ?>
/complaint_close.php">Closed</a></li>
				</ul>
			</div>
		</div>
	</div>
	
	<br style="clear: left;">
</div>