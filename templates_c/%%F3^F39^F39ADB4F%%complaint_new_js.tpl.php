<?php /* Smarty version 2.6.18, created on 2016-10-11 15:53:25
         compiled from js/complaint_new_js.tpl */ ?>
<script language="javaScript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/jquery.min.js" type="text/javascript"></script>
<script language="javaScript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/complaint_table_row.js" type="text/javascript"></script>
<?php echo '
<script language="javaScript" type="text/javascript">
    $("#batch").change(function () {
	bodyContent = $.ajax({
      	url: "../ajax/ajax_complaint.php",
      	beforeSend : function(){
			$("#product_info").hide();
			$("#loading").show();
      		},
		global: false,
		type: "POST",
		data: ({batch_id : $(\'#batch_hidden\').val(),material_id: $(this).val(),mode : \'product_desc\',batch_code : $(\'#batch\').val()}),
		dataType: "html",
		async:false,
		success: function(msg){
				$("#product_info").html(msg);
				$("#product_info").show("slow");
				$("#loading").hide();
			}
		}
	).responseText;
    });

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
				html = \'<label>Active Ingredients and Strength <span class="red">*</span>:</label>\';
				p = 1;
				for(i=0; i < bomArr.length -1; i++){
				  
				  bom = bomArr[i].split("|");
				  html += \'<span>\'+p+\'</span>\';
				  html += \'<input name="materialId[]" id="materialId\'+p+\'" type="hidden" value="\'+bom[3]+\'" />\';
				  html += \'<input style="width:200px;" type="text" id="ingredients_strength_\'+p+\'" name="ingredients_strength[]" value="\'+bom[0]+\'" readonly />\';
				  html += \'<input type="hidden" id="quantity\'+p+\'" name="quantity[]" value="\'+bom[1]+\'">\';
				  html += \'<input type="hidden" id="unitId\'+p+\'" name="unitId[]" value="\'+bom[4]+\'" >\';
				  html += \'<span>\'+bom[1]+\' \'+bom[2]+\'</span> <br><br>\';
				  html += \'<label>&nbsp;</label>\';
				  p++;
				}
				$("#bomDetails").html(html);
				
				$("#loading").hide();
			}
		}
	).responseText;
    });
    
</script>
'; ?>
