<?
ob_start();
include "../includes/libs.inc.php";
include "../includes/db_mysql.php";
include "../includes/class/common_class_function.php";
include "../includes/class/complaint.php";

$db = new common_class_function();

//if(!empty($_REQUEST['batch_id']) && $_REQUEST['mode']=="product_desc")
if(!empty($_REQUEST['batch_code']) && $_REQUEST['mode']=="product_desc")
{
	$sql_material_info=$db->select_single_rs("$db->PLAN_BATCH_BASIC_INFO pbbi,$db->PLAN_BATCH_MATERIAL_INFO pbmi,$db->ITEM_MASTER im","*","WHERE pbbi.id=pbmi.batch_id and pbbi.item_id=im.id  AND pbbi.batch_code='".trim($_REQUEST['batch_code'])."'","im.id, im.item,im.item_number,im.item_category_id");

	$item_category=$db->select_result_set("$db->MATERIAL_CATEGORY_MASTER","","WHERE category_for='i' and parent_id='0'","*");
	//print_r($item_category);
	
	if(count($item_category) > 0){
?>
<table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-info">
	<tr>
		<td><label>Product Name <span class="red">*</span>:</label>
		<input type="text" id="product" name="product" class="product_name" value="<?=$sql_material_info['item']?>" required="1" realname="Product Name" onkeyup="javascript:ajax_showOptions(this,'getProductInfo',event)" size="30"  maxlength="30"/><input type="hidden" id="product_hidden" name="product_ID" value="<?=$sql_material_info['id']?>"></td>
	</tr>
	<tr class="alter">
		<td><label>Product Class :</label>
		<select name="class" id="class">
		<?
			foreach($item_category as $category)
			{
		?>
			<option value="<?=$category['id']?>" 	
                        <?=$sql_material_info['item_category_id']==$category['id']?'selected':'';?>><?=stripslashes($category['category_name'])?></option>
		<?
			}
		?>
		</select>
		</td>
	</tr>
	<tr>
		<td><label>Item No <span class="red">*</span>:</label>
		<input type="text" id="item_no" name="item_no" required="1" realname="Item No" value="<?=$sql_material_info['item_number']?>"/></td>
	</tr>
	<tr class="alter">
		<td><label>Quantity of Contents <span class="red">*</span>:</label>
		<input type="text" id="quantity_of_contents" name="quantity_of_contents" required="1" realname="Quantity of Contents" value="<?=$sql_material_info['item_size']?>"/></td>
	</tr>
	<tr class="alter">
		<td><label>Expiration Date <span class="red">*</span>:</label>
		<input type="text" id="expiration_date" name="expiration_date" required="1" realname="Expiration Date" onfocus="javascript:showCalendar('expiration_date','expiration_date');"/>&nbsp;<a href="#" onClick="showCalendar('expiration_date','expiration_date_button');" onmouseover="showCalendar('expiration_date','expiration_date_button')"><img src="../templates/images/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="expiration_date_button" alt="Click Here to Pick up the date" /></a></td>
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
				<input type="text" id="date_received" name="date_received" required="1" realname="Date Received" onfocus="javascript:showCalendar('date_received','date_received');"/>&nbsp;<a href="#" onClick="showCalendar('date_received','date_received_button');" onmouseover="showCalendar('date_received','date_received_button')"><img src="../templates/images/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_received_button" alt="Click Here to Pick up the date" /></a></td>
				<td><label>Date Mfd. <span class="red">*</span>:</label>
				<input type="text" id="date_mfd" name="date_mfd" required="1" realname="Date Mfd" onfocus="javascript:showCalendar('date_mfd','date_mfd');"/>&nbsp;<a href="#" onClick="showCalendar('date_mfd','date_mfd_button');" onmouseover="showCalendar('date_mfd','date_mfd_button')"><img src="../templates/images/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_mfd_button" alt="Click Here to Pick up the date" /></a></td>
				<td><label>Date Filled <span class="red">*</span>:</label>
				<input type="text" id="date_filled" name="date_filled" required="1" realname="Date Filled" onfocus="javascript:showCalendar('date_filled','date_filled');"/>&nbsp;<a href="#" onClick="showCalendar('date_filled','date_filled_button');" onmouseover="showCalendar('date_filled','date_filled_button')"><img src="../templates/images/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="date_filled_button" alt="Click Here to Pick up the date" /></a></td>
			</tr>
		</table></td>
	</tr>
	<tr>
		<td id="bomDetails"><label>Active Ingredients and Strength <span class="red">*</span>:</label>
	<?php
	/*
	    SELECT mm.id, mm.material_name, bm.qty, bm.unit_id
	    FROM material_master AS mm, item_master AS im, BOM AS bm
	    WHERE mm.id = bm.material_master_id
	    AND bm.item_master_id = im.id
	    AND im.id =293
	*/
	    //select_result_set($table_name,$orderby="",$where="",$select="*")

	    $tables = " costbasis_master AS cm, material_master AS mm, item_master AS im, BOM AS bm";
	    $where = " WHERE cm.id = bm.unit_id
		      AND mm.id = bm.material_master_id
		      AND bm.item_master_id = im.id
		      AND im.id = '".$sql_material_info['id']."' ";
	    $select = " mm.id, mm.material_name, bm.qty, bm.unit_id as unitId, cm.name, cm.unitType ";
	    $bomDetails = $db->select_result_set($tables, " ORDER BY mm.material_name ", $where, $select);
	    if(is_array($bomDetails) && count($bomDetails) > 0){
		$p = 1;
		foreach($bomDetails as $bD){
		  
	?>
		<br>
		  <label>&nbsp;</label>
		  <span><?= $p ?></span>
		  <input name="materialId[]" id="materialId<?=$p ?>" type="hidden" value="<?php echo $bD[id]; ?>" />
		  <input type="text" id="ingredients_strength_<?=$p ?>" name="ingredients_strength[]" value="<?php echo $bD[material_name]; ?>" readonly="readonly" style="width:200px;" />
		  <span><?php echo $bD[qty]; ?> <?php echo $bD[name]; ?></span> 
		  <input name="quantity[]" id="quantity<?=$p ?>" type="hidden" value="<?php echo $bD[qty]; ?>" />
		  <input name="unitId[]" id="unitId<?=$p ?>" type="hidden" value="<?php echo $bD[unitId]; ?>" />
		<br>
	<?php
		$p++;
	      }
	    }
	?>
	    </td>
	</tr>
</table>
<?php
}else{
?>
    <table width="100%" border="1" cellspacing="0" cellpadding="0" class="product-info">
	    <tr>
		    <td><label>Product Name <span class="red">*</span>:</label>
		    <input type="text" id="name" name="name" class="product_name" required="1" realname="Product Name" onkeyup="javascript:ajax_showOptions(this,'getProductInfo',event)"/><input type="hidden" id="product_ID" name="product_ID"></td>
	    </tr>
	    <tr class="alter">
		    <td><label>Product Class :</label>
		    {include file="dropdown.tpl" var=$item_category field="category_name" name="class" id="class"}</td>
	    </tr>
	    <tr>
		    <td><label>Item No <span class="red">*</span>:</label>
		    <input type="text" id="item_no" value='{$data_set.prodinfo.0.item_no}' name="item_no" required="1" realname="Item No"/></td>
	    </tr>
	    <tr class="alter">
		    <td><label>Quantity of Contents <span class="red">*</span>:</label>
		    <input type="text" id="quantity_of_contents" value='{$data_set.prodinfo.0.quantity_of_contents}' name="quantity_of_contents" required="1" realname="Quantity of Contents"/></td>
	    </tr>
	    <tr class="alter">
		    <td><label>Expiration Date <span class="red">*</span>:</label>
		    <input type="text" value='{$data_set.data.0.expiration_date|date_format:"%d-%m-%Y"}' id="expiration_date" name="expiration_date" required="1" realname="Expiration Date" onfocus="javascript:showCalendar('expiration_date','expiration_date');"/>&nbsp;<a href="#" onClick="showCalendar('expiration_date','expiration_date_button');" onmouseover="showCalendar('expiration_date','expiration_date_button')"><img src="{$smarty.config.image_path}/cal.gif" align="absmiddle"  width="14"  height="14" border="0" id="expiration_date_button" alt="Click Here to Pick up the date" /></a></td>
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
		    <td id="bomDetails"><label>Active Ingredients and Strength <span class="red">*</span>:</label>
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
<?php
}
}else{
  echo "";
}
?>
<script>
     $(".product_name").change(function (){
	bodyContent = $.ajax({
      	url: "../ajax/ajax_complaint_item_bom.php",
      	beforeSend : function(){
			$("#loading").show();
      		},
		global: false,
		type: "POST",
		data: ({item_id : $("#product_hidden").val()}),
		dataType: "html",
		async:false,
		success: function(msg){
				/*
				Vitamin E 400 IU Softgel:25450
				@
				Back Label Vitamin E 400 IU:1:unit
				###Bottle Cap RS 38-400 Black - Nutra cap:1:unit
				###Box Label Sticker 0.5 X 2.0:0.083:unit
				###Carton 100cc-120cc:0.083:unit
				###PET Dark Amber Bottle 100cc:1:unit
				###Vitamin E 400 IU Softgels:100:unit###
				*/
				resultArr = msg.split("@");
				itemArr = resultArr[0].split(":");
				$("#item_no").val(itemArr[1]);
				$("#quantity_of_contents").val(itemArr[2]);
				$("#class").val(itemArr[3]);

				bomArr = resultArr[1].split("###");
				html = '<label>Active Ingredients and Strength <span class="red">*</span>:</label>';
				p = 1;
				for(i=0; i < bomArr.length -1; i++){
				  
				  bom = bomArr[i].split("|");
				  html += '<span>'+p+'</span>';
				  html += '<input name="materialId[]" id="materialId'+p+'" type="hidden" value="'+bom[3]+'" />';
				  html += '<input style="width:200px;" type="text" id="ingredients_strength_'+p+'" name="ingredients_strength[]" value="'+bom[0]+'" readonly />';
				  html += '<input type="hidden" id="quantity'+p+'" name="quantity[]" value="'+bom[1]+'">';
				  html += '<input type="hidden" id="unitId'+p+'" name="unitId[]" value="'+bom[4]+'" >';
				  html += '<span>'+bom[1]+' '+bom[2]+'</span> <br><br>';
				  html += '<label>&nbsp;</label>';
				  p++;
				}
				$("#bomDetails").html(html);
				
				$("#loading").hide();
			}
		}
	).responseText;
    });
</script>