<?php /* Smarty version 2.6.18, created on 2016-06-06 15:08:59
         compiled from js/validation_js.tpl */ ?>
<script language="javaScript" src="<?php echo $this->_config[0]['vars']['menu_js']; ?>
/jquery.min.js" type="text/javascript"></script>
<?php echo '
<style  type="text/css">
.input_error {
    border:1px solid #BE4C43!important;
    color: #BE4C43;
}
.red {
    color: #FF0000;
}
</style>

 
<script language="javascript"> 
function validateForm()
{
	var flag = true;
	$(".error").remove();
	$(".input_error").removeClass();

	$("[required=1]").each(function(){
	if(flag == true)
	$(this).focus();
	
	//check for null and space
	if($(this).val() == \'\' || $.trim($(this).val())!=$(this).val())
	{
		if($(this).val() == \'\')	
		{
			flag = false;
			$(this).val(\'\');
	    		$(this).addClass(\'input_error\');
			$(this).after(\'<p class="error" style="color:red;" >Please enter \'+$(this).attr("realname")+\'</p>\');

		}
	}
	
	//check for email and number
	if($(this).attr("validType") == "email" && $(this).val() != \'\')
	{
		if(validate_email($(this).attr(\'id\'))==false)
		{
			flag = false;
			$(this).val(\'\');
	    		$(this).addClass(\'input_error\');
			$(this).after(\'<p class="error" style="color:red;" >Please enter correct \'+$(this).attr("realname")+\'</p>\');
		}
	}
	else if($(this).attr("validType") == "number" && $(this).val() != \'\')
	{
		if(isNaN($(this).val()))
		{
			flag = false;
			$(this).val(\'\');
	    		$(this).addClass(\'input_error\');
			$(this).after(\'<p class="error" style="color:red;" >Please enter number for \'+$(this).attr("realname")+\'</p>\');
		}
	}
});
return flag;
}

function validate_email(field)
{
	var ele = document.getElementById(field);
	var apos=ele.value.indexOf("@");
	var dotpos=ele.value.lastIndexOf(".");
	var len = ele.value.length;

	  if (apos<1||dotpos-apos<2||len-1==dotpos)
	 	 return false;
	  else 
		return true;
}

function calculateFinal(){
  if(document.getElementById(\'actQtyManu\').value != ""){
    if(!isNumeric(Number(document.getElementById(\'actQtyManu\').value))){
      alert("Please enter numeric value to perform the quantity changes.");
      return false;
    }

    rows = document.getElementById("rows_count").value;
    qtyManufactureDiff = Number(document.getElementById(\'actQtyManu\').value) - Number(document.getElementById(\'item_qty\').value);

    for(i = 1; i <= rows; i++){
	qtyPerItem = document.getElementById("bom_qty_per_item" + i).value;
	//
	oldConsumption = document.getElementById("oldqty_to_run_batch" + i).value;

	newConsump = getConsumption(oldConsumption, qtyPerItem, qtyManufactureDiff, document.getElementById("mat_type" + i).value);
	if(document.getElementById("mat_type" + i).value == "P" || document.getElementById("mat_type" + i).value == "L"){
	    newConsump = newConsump;
	}
	document.getElementById("new_qty_to_run_batch" + i).innerHTML = newConsump.toFixed(5);
	document.getElementById("qty_to_run_batch" + i).value = newConsump.toFixed(5);


	if(document.getElementById("mat_type" + i).value == "P" || document.getElementById("mat_type" + i).value == "L"){
	    if(newConsump == oldConsumption)
		diffConsumption = newConsump;
	    else
		diffConsumption = calculateFinalInventory(newConsump, oldConsumption);
	}else{
	    diffConsumption = calculateFinalInventory(newConsump, oldConsumption);
	}
	fromType = document.getElementById("qty_to_run_batch_unit_type" + i).value;
	fromUnit = document.getElementById("qty_to_run_batch_unit" + i).value;
	toType = document.getElementById("inventory_qty_unit_type" + i).value;
	toUnit = document.getElementById("inventory_qty_unit" + i).value;
	spgt = document.getElementById("spgt" + i).value;

	inventoryDiff = convertInputValue(diffConsumption,fromUnit,fromType,toUnit,toType,spgt);
	//newInventory = Number(document.getElementById("old_inventory_qty"+i).value) - Number(inventoryDiff);
	//alert(newInventory);
	matid = document.getElementById("mat_master_id"+i).value;//alert("matID"+matid);
	pbmiid = document.getElementById("matID"+matid).value;
	document.getElementById("remaining_inventory"+ pbmiid ).value = Number(document.getElementById("old_remaining_inventory"+ pbmiid ).value) - Number(inventoryDiff);
	document.getElementById("lbl_remaining_inventory"+ pbmiid ).innerHTML = document.getElementById("remaining_inventory"+ pbmiid ).value;

	document.getElementById("good"+ pbmiid ).value = newConsump.toFixed(5);
	document.getElementById("lbl_good"+ pbmiid ).innerHTML = newConsump.toFixed(5);

	document.getElementById("total"+ pbmiid ).value = Number(newConsump.toFixed(5)) + Number(document.getElementById("bad"+ pbmiid ).value);
	document.getElementById("totalId"+ pbmiid ).innerHTML = Number(newConsump.toFixed(5)) + Number(document.getElementById("bad"+ pbmiid ).value);
    }
    
    var actual_qty = document.getElementById(\'actQtyManu\').value;
    var qty_to_manufacture = document.getElementById(\'item_qty\').value;
    conf = confirm("Original Batch Qty = "+qty_to_manufacture+"\\n"+
		    "New Batch Qty = "+actual_qty+"\\n"+
		    "Do you want to proceed with changes ? ");
    if(conf == true){
	document.frmBatch.mode.value = "saveActManQty";
	document.frmBatch.submit();
    }else{
	window.location.reload();
    }
  }else{
    alert("Please enter the value of Actual Qty Manufactured.");
  }
}

function getConsumption(oldConsumption, qtyPerItem, qtyManufactureDiff, materialType){
    oldItemQty = document.getElementById("item_qty").value;
    if(document.getElementById("mat_type" + i).value == "P" || document.getElementById("mat_type" + i).value == "L"){
	newConsumption = Number(Number(Number(oldItemQty) * Number(qtyPerItem)) + Number(qtyPerItem * Number(qtyManufactureDiff)));
	//newConsumption = Math.ceil(newConsumption);
    }else{
	newConsumption = Number(Number(oldConsumption) + Number(qtyPerItem * Number(qtyManufactureDiff)));
    }
    
    return newConsumption;
}

function calculateFinalInventory(newConsump, oldConsumption){
    diffConsumption = Number(newConsump) - Number(oldConsumption);
    return diffConsumption;
}

function consumeMaterial(material_code,batch_id,batch_code,material_name)
{

	var choice=confirm("Material Name: "+material_name+"\\n Material Code : "+material_code+"\\n\\n You are about to deplete the material quantity ?");
	if(choice)
	{
	    window.location="completed_batch.php?batch_id="+batch_id+"&batch_code="+batch_code+"&material_code="+material_code+"&mode=consumeMaterial";
	}
}
function makeMaterial(batch_id)
{

	var choice=confirm("You are about to convert this batch into material. \\n\\n Do you want to proceed ?");
	if(choice)
	{
	    window.location="completed_batch.php?batch_id="+batch_id+"&mode=makematerial";
	}
}
function print_pallet_tags()
{
     var no_of_tags=document.getElementById("no_of_tags").value;
     var batch_code=document.getElementById("batch_code").value;
     var lot_no=document.getElementById("lot_no").value;
     var expiry_date=document.getElementById("expiry_date").value;
     var item_code=document.getElementById("item_code").value;
     var item_name=document.getElementById(\'item_name\').value;
     var item_size=document.getElementById("item_size").value;
     var qty_per_pallet=document.getElementById("qty_per_pallet").value;
     var current_date=new Date();
     var printed_date=(current_date.getMonth()+1)+"-"+current_date.getDate()+"-"+current_date.getFullYear();
     
     if (no_of_tags>=1)
     {
        var ppWindow = window.open("", "ppWindow", "toolbar=yes, scrollbars=yes, resizable=yes, top=50, left=500, width=600, height=800");
        for(var i=0;i<no_of_tags;i++)
        {
           ppWindow.document.write("<div style=\'padding-top:10px;font-size:20px;\'>");
           ppWindow.document.write("<h1>Batch code : "+batch_code+"</h1>");
           ppWindow.document.write("<h1>Lot No. : "+lot_no+"</h1>");
           ppWindow.document.write("<h1>Expiry Date : "+expiry_date+"</h1>");
           ppWindow.document.write("<h1>Item Code : "+item_code+"</h1>");
           ppWindow.document.write("<h1>Item Name : "+item_name+"</h1>");
           ppWindow.document.write("<h1>Item Size : "+item_size+"</h1>");
           ppWindow.document.write("<h1>Qty per Pallet : "+qty_per_pallet+"</h1>");
           ppWindow.document.write("<h1>Printed on : "+printed_date+"</h1>");
           ppWindow.document.write("</div><br/>");
           ppWindow.document.write("<div style=\'margin:0 auto;text-align:center;font-size:22px;\'><h1>IN-PROCESS</h1></div>");
           ppWindow.document.write("<div style=\'page-break-before: always;\'></div>");
        }
        ppWindow.window.print();
     }
     else
     {
        alert("Cannot print tags.. please check your numbers!!!")
     }
     
}
function checkPDFUpload()
{
    if(document.getElementById("pdf_path").value=="")
    {
	    alert("Plese upload a PDF file.");
	    document.getElementById("pdf_path").focus();
	    return false;
    }
    if(document.getElementById("descr").value=="")
    {
	    alert("Plese enter the description.");
	    document.getElementById("descr").focus();
	    return false;
    }
    if(document.getElementById("revision_no").value=="")
    {
	    alert("Plese enter the revision no.");
	    document.getElementById("revision_no").focus();
	    return false;
    }
    document.frmBatch.mode.value="upload_pdf";
    document.frmBatch.submit();
    return true;
}
</script>
'; ?>