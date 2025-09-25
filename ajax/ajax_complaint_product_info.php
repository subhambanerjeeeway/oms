<?
ob_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/complaint.php";

$db=new common_class_function();

$batch_material=$db->select_single_rs("$db->PLAN_BATCH_MATERIAL_INFO AS pbmi,$db->PLAN_BATCH_BASIC_INFO AS pbbi,$db->material_RECEIVE as mr","pbmi.*,pbbi.item_id"," WHERE pbbi.id=pbmi.batch_id AND  pbmi.batch_id='".$_REQUEST['batch_id']."'");

$category_material=$db->select_result_set("$db->MATERIAL_CATEGORY_MASTER mcm","ORDER BY mcm.category_name ASC","","mcm.id,mcm.category_name");

$item_info=$db->select_single_rs("$db->ITEM_MASTER im","im.item"," WHERE im.id='".$batch_material['item_id']."'");
?>
<table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-info">
	<tr class="alter">
		<td><label>Product Class :</label>
			<select name="category_id" id="category_id">
			<?
			foreach($category_material as $category)
			{
			?>
			<option value="<?=$category['id']?>"><?=stripslashes($category['category_name'])?></option>
			<?
			}
			?>
			</select>
		</td>
	</tr>
	<tr>
		<td><label>Item Name <span class="red">*</span>:</label>
		<input type="text" id="item_name" name="item_name" required="1" realname="Item Name" value="<?=$item_info['item']?>" size="40" maxlength="40"/></td>
	</tr>
	<tr class="alter">
		<td><label>Quantity of Contents <span class="red">*</span>:</label>
		<input type="text" id="quantity_of_contents" name="quantity_of_contents" required="1" realname="Quantity of Contents" value="<?=$batch_material['item_qty']?>"/></td>
	</tr>
	<tr class="alter">
		<td><label>Expiration Date <span class="red">*</span>:</label>
		<input type="text" id="expiration_date" name="expiration_date" required="1" realname="Expiration Date" onfocus="javascript:showCalendar('expiration_date','expiration_date');"/>&nbsp;<a href="#" onClick="showCalendar('expiration_date','expiration_date_button');" onmouseover="showCalendar('expiration_date','expiration_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="expiration_date_button" alt="Click Here to Pick up the date" /></a></td>
	</tr>
	<tr>
		<td><label>Manufacturer :</label>
		<input type="radio" name="manufacture" id="manufacture" value="W" checked="checked"/>
		Weeks & Leo Co., Inc.
		<input type="radio" name="manufacture" id="manufacture" value="O"/>
	Other (specify):
		<input type="text" name="manufacture_other" id="manufacture_other" id="manu_other" /></td>
	</tr>
	<tr class="alter">
		<td><label>Supplier <span class="red">*</span>:</label>
		<input type="text" id="supplier" name="supplier" required="1" realname="Supplier"/></td>
	</tr>
	<tr>
		<td><label>Lot Number <span class="red">*</span>:</label>
		<input type="text" id="lot_no" name="lot_no" required="1" realname="Lot Number"/></td>
	</tr>
	<tr class="alter">
		<td><table width="100%" border="0" cellspacing="0" cellpadding="0">
			<tr>
				<td><label>Date Received <span class="red">*</span>:</label>
				<input type="text" id="date_received" name="date_received" required="1" realname="Date Received" onfocus="javascript:showCalendar('date_received','date_received');"/>&nbsp;<a href="#" onClick="showCalendar('date_received','date_received_button');" onmouseover="showCalendar('date_received','date_received_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_received_button" alt="Click Here to Pick up the date" /></a></td>
				<td><label>Date Mfd. <span class="red">*</span>:</label>
				<input type="text" id="date_mfd" name="date_mfd" required="1" realname="Date Mfd" onfocus="javascript:showCalendar('date_mfd','date_mfd');"/>&nbsp;<a href="#" onClick="showCalendar('date_mfd','date_mfd_button');" onmouseover="showCalendar('date_mfd','date_mfd_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_mfd_button" alt="Click Here to Pick up the date" /></a></td>
				<td><label>Date Filled <span class="red">*</span>:</label>
				<input type="text" id="date_filled" name="date_filled" required="1" realname="Date Filled" onfocus="javascript:showCalendar('date_filled','date_filled');"/>&nbsp;<a href="#" onClick="showCalendar('date_filled','date_filled_button');" onmouseover="showCalendar('date_filled','date_filled_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_filled_button" alt="Click Here to Pick up the date" /></a></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td><label>Active Ingredients and Strength <span class="red">*</span>:</label>
		<span>1</span>
		<input type="text" id="ingredients_strength_1" name="ingredients_strength_1" />
		<span>20 mg/5 mL</span> <br>
		<br>
		<label>&nbsp;</label>
		<span>2</span>
		<input type="text" id="ingredients_strength_2" name="ingredients_strength_2" />
		<span>20 mg/5 mL</span> <br>
		<br>
		<label>&nbsp;</label>
		<span>3</span>
		<input type="text" id="ingredients_strength_3" name="ingredients_strength_3" />
		<span>20 mg/5 mL</span> <br>
		<br>
		<label>&nbsp;</label>
		<span>4</span>
		<input type="text" id="ingredients_strength_4" name="ingredients_strength_4" />
		<span>20 mg/5 mL</span> <br>
		<br>
		<label>&nbsp;</label>
		<span>5</span>
		<input type="text" id="ingredients_strength_5" name="ingredients_strength_5" />
		<span>20 mg/5 mL</span> <br>
		<br>
		<label>&nbsp;</label>
		<span>6</span>
		<input type="text" id="ingredients_strength_6" name="ingredients_strength_6" />
		<span>20 mg/5 mL</span></td>
	</tr>
</table>