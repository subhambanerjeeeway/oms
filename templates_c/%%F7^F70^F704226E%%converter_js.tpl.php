<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:49
         compiled from js/converter_js.tpl */ ?>
<?php echo '
<script language="JavaScript">
var blankOption = \'- - - - - - - - - - - - - - - - - - - - - - - - - - - - - -\';
var selectedConversionType = \'\';
var converterTypes = new Object();
var converterTypesBaseUnits = new Array();
'; ?>

<?php $_from = $this->_tpl_vars['unit_types']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['v1']):
?>
converterTypes["<?php echo $this->_tpl_vars['v1']['unitType']; ?>
"] = new Array();
<?php $_from = $this->_tpl_vars['units']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['v']):
?>
<?php if ($this->_tpl_vars['v1']['unitType'] == $this->_tpl_vars['v']['unitType']): ?>
converterTypes["<?php echo $this->_tpl_vars['v1']['unitType']; ?>
"]["<?php echo $this->_tpl_vars['v']['name']; ?>
"] = "<?php echo $this->_tpl_vars['v']['factor']; ?>
";
<?php if ($this->_tpl_vars['v']['idMeasurement'] == '1'): ?>
converterTypesBaseUnits["<?php echo $this->_tpl_vars['v1']['unitType']; ?>
"]="<?php echo $this->_tpl_vars['v']['name']; ?>
";
<?php endif; ?>
<?php endif; ?>
<?php endforeach; endif; unset($_from); ?>
<?php endforeach; endif; unset($_from); ?>
<?php echo '
function isNumeric(value) {
  if (value == null || !value.toString().match(/^[-]?\\d*\\.?\\d*$/)) return false;
  return true;
}

function convertInputValue(inputVal,unitTo,toType,unitFrom,fromType,specific_gravity) 
{ 
	var tempInputValue = inputVal;
	selectedConversionType=toType;

	if (!isNumeric(tempInputValue) || tempInputValue == "") 
	{
	  /* alert(\'Please enter numeric value to perform unit conversion.\'); */
	  if(document.converterForm){
	    document.converterForm.convertInput.focus();
	    document.converterForm.convertInput.select();
	  }
	  return false;
	}
	else 
	{
		tempInputValue = parseFloat(tempInputValue);//alert (fromType + "---" + unitFrom);
		var tempConvertFrom = converterTypes[fromType][unitFrom];
		var tempConvertTo =  converterTypes[toType][unitTo];
		if (tempConvertFrom != \'\' && tempConvertTo != \'\') 
		{
			if(fromType == toType)
			{
				tempConvertFrom = parseFloat(eval(tempConvertFrom));
				tempConvertTo = parseFloat(eval(tempConvertTo));
				var tempOutputValue = tempInputValue * tempConvertTo / tempConvertFrom; 
			}
			else if((fromType=="Volume" && toType=="Weight") || (fromType=="Weight" && toType=="Volume"))
			{
				
				if(fromType=="Volume" && toType=="Weight")
				{
					tempInputValue=convertInputValue(tempInputValue,converterTypesBaseUnits["Volume"],"Volume",unitFrom,"Volume",1);
					tempOutputValue = tempInputValue * specific_gravity;
					tempOutputValue=convertInputValue(tempOutputValue,unitTo,"Weight",converterTypesBaseUnits["Weight"],"Weight",1);
				}
				else if(fromType=="Weight" && toType=="Volume")
				{
					tempInputValue=convertInputValue(tempInputValue,converterTypesBaseUnits["Weight"],"Weight",unitFrom,"Weight",1);
					
					tempOutputValue = tempInputValue / specific_gravity;
					tempOutputValue=convertInputValue(tempOutputValue,unitTo,"Volume",converterTypesBaseUnits["Volume"],"Volume",1);		
				}
			}
			else
			{
				if(fromType=="Weight" && toType=="Length")
				{
				    var tempOutputValue = Number(Number(tempInputValue)/Number(specific_gravity));
				} else if(fromType=="Length" && toType=="Weight"){
				    var tempOutputValue = Number(Number(tempInputValue)*Number(specific_gravity));
				}
			}			
			//alert(inputVal+"----"+unitTo+"----"+toType+"----"+unitFrom+"----"+fromType+"----"+specific_gravity+"-----"+tempOutputValue);
			 
			return tempOutputValue;
		}
	}
}
</script>
'; ?>
