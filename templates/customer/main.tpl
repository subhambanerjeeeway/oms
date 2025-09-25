{if $main eq "index"}
	{include file="index.tpl"}
{elseif $main eq "materialsupplierpricing"}
	{include file="material/vendor_material_pricing.tpl"}
{elseif $main eq "addvendor"}
	{include file="vendor/add_vendor.tpl"}
{elseif $main eq "vendorpage"}
	{include file="vendor/vendor_page.tpl"}
{elseif $main eq "vendordetail"}
	{include file="vendor/vendor_detail.tpl"}
{elseif $main eq "purchaseorder"}
	{include file="purchaseorder/purchase_order.tpl"}
{elseif $main eq "newpo"}
	{include file="purchaseorder/new_po.tpl"}
{elseif $main eq "poedit"}
	{include file="purchaseorder/po_edit.tpl"}
{elseif $main eq "newpo-report"}
	{include file="purchaseorder/new_po_report.tpl"}
{elseif $main eq "purchaseorderdetail"}
	{include file="purchaseorder/detail_po_report.tpl"}
{elseif $main eq "deliveryReceiver"}
	{include file="purchaseorder/delivery_receiver.tpl"}
{elseif $main eq "material"}
	{include file="material/material.tpl"}
{elseif $main eq "newmaterial"}
	{include file="material/new_material.tpl"}
{elseif $main eq "detailmaterial"}
	{include file="material/detail_material.tpl"}
{elseif $main eq "materialsupplier"}
	{include file="material/material_supplier.tpl"}
{elseif $main eq "materialsupplierinfo"}
	{include file="material/material_vendor_info.tpl"}

{elseif $main eq "materialsupplierback"}
	{include file="material/material_back_label.tpl"}
{elseif $main eq "billship"}
	{include file="billshipaddress/bill_ship_address.tpl"}
{elseif $main eq "new_billship"}
	{include file="billshipaddress/new_billship.tpl"}
{elseif $main eq "materialCategory"}
	{include file="material/material_category.tpl"}
{elseif $main eq "materialCategoryEdit"}
	{include file="material/material_category_edit.tpl"}
{elseif $main eq "materialCategoryEdit_sub"}
	{include file="material/material_sub_category_edit.tpl"}
{elseif $main eq "dShip"}
	{include file="shipments/damaged_shipments.tpl"}
{elseif $main eq "newmaterialsupplier"}
	{include file="material/new_material_supplier.tpl"}
{elseif $main eq "newmaterialsupplierprint"}
	{include file="material/new_material_supplier_print.tpl"}
{elseif $main eq materialrecive}
	{include file="shipments/material_receive.tpl"} 
{elseif $main eq "qc"}
	{include file="shipments/qc.tpl"} 
{elseif $main eq "Ship"}
	{include file="shipments/shipments.tpl"}
{elseif $main eq "ingredient"}
	{include file="material/ingredient.tpl"}
{elseif $main eq "material_ingredient"}
	{include file="material/material_ingredient.tpl"}
{elseif $main eq "ingredient_detail"}
	{include file="material/ingredient_detail.tpl"}
{elseif $main eq "material_ingredient_detail"}
	{include file="material/material_ingredient_detail.tpl"}
{elseif $main eq "Item"}
	{include file="material/item.tpl"}
{elseif $main eq "item_detail"}
	{include file="material/item_detail.tpl"}
{elseif $main eq "test_type"}
	{include file="material/test_type.tpl"}
{elseif $main eq "test_type_detail"}
	{include file="material/test_type_detail.tpl"}
{elseif $main eq "performtest"}
	{include file="material/test_perform.tpl"}
{elseif $main eq "performtestdetail"}
	{include file="material/test_perform_details.tpl"}
{elseif $main eq "materialtest"}
	{include file="material/material_test.tpl"}
{elseif $main eq "materialtestdetails"}
	{include file="material/material_test_details.tpl"}
{elseif $main eq "Inventory"}
	{include file="inventory/inventory.tpl"}
{elseif $main eq "bom"}
	{include file="bom/bom.tpl"}
{elseif $main eq "qc_status"}
	{include file="shipments/qc_status.tpl"}
{elseif $main eq "deviation"}
	{include file="shipments/deviation.tpl"}

{* stock adjustment*}
{elseif $main eq "stock_adjustment"}
	{include file="shipments/stock_adjustment.tpl"}
{elseif $main eq "stock_adjustment_detail"}
	{include file="shipments/stock_adjustment_detail.tpl"}
{elseif $main eq "adjustment_reason"}
	{include file="shipments/adjustment_reason.tpl"}
{elseif $main eq "adjustment_reason_detail"}
	{include file="shipments/adjustment_reason_detail.tpl"}
{*end stock adjustment*}

{elseif $main eq "new_inventory_location"}
	{include file="shipments/new_inventory_location.tpl"}
        
        
{elseif $main eq "item_inventory"}
	{include file="material/item_inventory.tpl"}

{elseif $main eq "bom_detail"}
	{include file="bom/detail_bom.tpl"}
{elseif $main eq "batchqty"}
	{include file="batch_production/plan_batch.tpl"}
{elseif $main eq "request_labels"}
	{include file="batch_production/request_labels.tpl"}
{elseif $main eq "pack_qty_check"}
	{include file="batch_production/package_batch.tpl"}
{elseif $main eq "batchlabel"}
	{include file="batch_production/batch_label.tpl"}
{elseif $main eq "batchproduction"}
	{include file="batch_production/batch_production.tpl"}
{elseif $main eq "batch_finish"}
	{include file="batch_production/finish_batch.tpl"}
{elseif $main eq "batch_complete"}
	{include file="batch_production/complete_batch.tpl"}
{elseif $main eq "startbatch"}
	{include file="material/start_batch.tpl"}
{elseif $main eq "Room"}
	{include file="material/room_rack_shelf_slot.tpl"}
{elseif $main eq "Detail Room"}
	{include file="material/detail_room_rack.tpl"}
{elseif $main eq "linkroom"}
	{include file="material/add_location_room_link.tpl"}
{elseif $main eq "rbatchlabel"}
	{include file="batch_production/request_labels.tpl"}
{elseif $main eq "batch_pop"}
	{include file="pop_up/batch_pop.tpl"}
{elseif $main eq "viewcalendar"}
	{include file="modules/Event_calendar/viewcalendar.tpl"}
{elseif $main eq "view_event"}
	{include file="modules/Event_calendar/view_event.tpl"}
{elseif $main eq "add_event"}
	{include file="modules/Event_calendar/add_event.tpl"}
{elseif $main eq "edit_event"}
	{include file="modules/Event_calendar/edit_event.tpl"}
{elseif $main eq "common_batch"}
	{include file="batch_production/common_batch.tpl"}
{elseif $main eq "ebatch"}
	{include file="batch_production/edit_plan_batch.tpl"}
{elseif $main eq "end_batch"}
	{include file="batch_production/batch_last_page.tpl"}
{elseif $main eq "ppchk"}
	{include file="batch_production/pre_production_chk.tpl"}
{elseif $main eq "prepro"}
	{include file="batch_production/pre_production.tpl"}
{elseif $main eq "preInduction"}
	{include file="batch_production/induction_page.tpl"}
{elseif $main eq "deliveryedit"}
	{include file="purchaseorder/info_delivery_receiver.tpl"}
{elseif $main eq "receiveReport"}
	{include file="purchaseorder/delivery_receive_report.tpl"}
{elseif $main eq "material_ref"}
	{include file="material/detail_material_reference.tpl"}
{elseif $main eq "material_reference"}
	{include file="material/material_reference.tpl"}
{elseif $main eq "received_material"}
	{include file="shipments/received_material.tpl"}
{elseif $main eq "item_package"}
	{include file="material/item_package.tpl"}
{elseif $main eq "itemCategory"}
	{include file="material/item_category.tpl"}
{elseif $main eq "itemCategoryEdit"}
	{include file="material/item_category_edit.tpl"}
{elseif $main eq "SitemCategory"}
	{include file="material/sub_item_category.tpl"}
{elseif $main eq "pack_bom"}
	{include file="bom/pack_bom.tpl"}
{elseif $main eq "inv_location_room"}
	{include file="inventory/location_room.tpl"}
{elseif $main eq "login"}
	{include file="login.tpl"}
{elseif $main eq "notAuth"}
	{include file="notAuthorise.tpl"}
{elseif $main eq "userslist"}
	{include file="admin/user_list.tpl"}
{elseif $main eq "processing_line"}
	{include file="admin/processing_line.tpl"}
{elseif $main eq "users-registration"}
	{include file="admin/register.tpl"}
{elseif $main eq "users-edit"}
	{include file="admin/user_edit.tpl"}
{elseif $main eq "other_prefences"}
	{include file="admin/other_prefences.tpl"}
{elseif $main eq "roleslist"}
	{include file="admin/roles_list.tpl"}
{elseif $main eq "rolesadd"}
	{include file="admin/roles.tpl"}
{elseif $main eq "rolesedit"}
	{include file="admin/roles_edit.tpl"}
{elseif $main eq "users-edit"}
	{include file="admin/user_edit.tpl"}
{elseif $main eq "special_edit"}
	{include file="shipments/special_edit.tpl"}
{elseif $main eq "free_delivery1"}
	{include file="purchaseorder/free_delivery_receive_report.tpl"}
{elseif $main eq "freedeliveryReceiver"}
	{include file="purchaseorder/free_delivery_receiver.tpl"}
{elseif $main eq "freedeliveryedit"}
	{include file="purchaseorder/info_free_delivery_receiver.tpl"}
{elseif $main eq "FreeShip"}
	{include file="shipments/free_shipments.tpl"}
{elseif $main eq "production_stock"}
	{include file="shipments/production_stock.tpl"}
{elseif $main eq "mrp"}
	{include file="shipments/mrp.tpl"}
{elseif $main eq "inventory_cost"}
	{include file="shipments/inventory_cost.tpl"}
{elseif $main eq "admin_confirm_po"}
	{include file="purchaseorder/make_po_confirm.tpl"}
{elseif $main eq "qc_check_before_create"}
	{include file="shipments/check_befor_qc.tpl"}
{elseif $main eq "pending_delivery"}
	{include file="purchaseorder/pending_delivery.tpl"}
{elseif $main eq "inventory_room_list"}
	{include file="material/room_list.tpl"}

{* Start Inventary Rooms Assign Module*}
{elseif $main eq "add_rooms"}
	{include file="material/add_rooms.tpl"}
{elseif $main eq "inventory_rack_list"}
	{include file="material/rack_list.tpl"}
{elseif $main eq "add_racks"}
	{include file="material/add_racks.tpl"}
{elseif $main eq "inventory_section_list"}
	{include file="material/section_list.tpl"}
{elseif $main eq "add_sections"}
	{include file="material/add_sections.tpl"}
{elseif $main eq "inventory_row_list"}
	{include file="material/row_list.tpl"}
{elseif $main eq "add_rows"}
	{include file="material/add_rows.tpl"}
{elseif $main eq "inventory_col_list"}
	{include file="material/col_list.tpl"}
{elseif $main eq "add_cols"}
	{include file="material/add_cols.tpl"}
{elseif $main eq "inventory_cell_list"}
	{include file="material/cell_list.tpl"}
{elseif $main eq "add_cells"}
	{include file="material/add_cells.tpl"}
{elseif $main eq "material_loc_assign"}
	{include file="material/material_loc_assign.tpl"}
{* Start Inventary Rooms Assign Module*}


{* Start Complaint Report*}
{elseif $main eq "complaint_all"}
	{include file="complaint/complaint_all.tpl"}
{elseif $main eq "complaint_new"}
	{include file="complaint/complaint_new.tpl"}
{elseif $main eq "complaint_inprocess"}
	{include file="complaint/complaint_inprocess.tpl"}
{elseif $main eq "complaint_submitted"}
	{include file="complaint/complaint_submitted.tpl"}
{elseif $main eq "complaint_close"}
	{include file="complaint/complaint_close.tpl"}
{* Start Complaint Report*}


{* Start Unit Conversion *}
{elseif $main eq "unit_edit"}
	{include file="unit/unit_edit.tpl"}
{* End Unit Conversion *}

{elseif $main eq "reports"}
	{include file="admin/reports.tpl"}
        
{/if}