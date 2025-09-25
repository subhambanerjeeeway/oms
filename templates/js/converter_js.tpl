{literal}
<script language="JavaScript">
var blankOption = '- - - - - - - - - - - - - - - - - - - - - - - - - - - - - -';
var selectedConversionType = '';
var converterTypes = new Object();
var converterTypesBaseUnits = new Array();
{/literal}
{foreach from=$unit_types item=v1}
converterTypes["{$v1.unitType}"] = new Array();
{foreach from=$units item=v}
{if $v1.unitType eq $v.unitType}
converterTypes["{$v1.unitType}"]["{$v.name}"] = "{$v.factor}";
{if $v.idMeasurement eq "1"}
converterTypesBaseUnits["{$v1.unitType}"]="{$v.name}";
{/if}
{/if}
{/foreach}
{/foreach}
{literal}
function isNumeric(value) {
  if (value == null || !value.toString().match(/^[-]?\d*\.?\d*$/)) return false;
  return true;
}

function convertInputValue(inputVal,unitTo,toType,unitFrom,fromType,specific_gravity) 
{ 
	var tempInputValue = inputVal;
	selectedConversionType=toType;

	if (!isNumeric(tempInputValue) || tempInputValue == "") 
	{
	  /* alert('Please enter numeric value to perform unit conversion.'); */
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
		if (tempConvertFrom != '' && tempConvertTo != '') 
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
{/literal}
