<br/>
<h2>{$title}</h2>
<br/>
<form name="frmNozzle" action="set_nozzle.php" method="POST">
    <input type="hidden" name="mode" value="{$mode}" />    
    <table width="70%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	    <td><b>Batch Code</b></td>
	    <td>
		{$batchinfo.batch_code}
		<input type="hidden" name="batch_id" id="batch_id" align="right" value="{$batchinfo.pbid}" size="8" readonly />
	    </td>
	</tr>
	<tr>
	    <td><b>Specific Gravity</b></td>
	    <td>
		<input type="text" name="spg" id="spg" value="{if $spgr gt 0}{$spgr}{else}1{/if}" size="8"  style="text-align:right;" {if $spgr gt 0}readonly="readonly"{/if} onblur="calculateMinWeight(this)" />
		
	    </td>
	</tr>
	<tr>
	    <td><b>Fill Requirement</b></td><td><input type="text" name="itemsize" id="itemsize" value="{$itemsize}" size="8" readonly   style="text-align:right;"/> {$itemUnitName}<input type="hidden" name="itemUnitName" id="itemUnitName" value="{$itemUnitName}" /><input type="hidden" name="itemUnitId" id="itemUnitId" value="{$itemUnitId}" /><input type="hidden" name="itemUnitType" id="itemUnitType" value="{$itemUnitType}" /></td>

	    <td><b>Minimum Wt.</b></td><td><input type="text" name="minWeight" id="minWeight" value="{$minWeight}" size="8"  style="text-align:right;" readonly="readonly" /> gram</td>
	</tr>
    </table>
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
	<tr>
	    <td colspan="9">&nbsp;</td>
	</tr>
	<tr>
	    <td><b>Check#</b></td>
	    <td colspan="8">Checked By/Date/Time</td>
	</tr>
	<tr>
	    <td><b>Head No.</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center">
		    <input type="checkbox" name="nozzleid[]" checked="checked" id="nozzleid{$smarty.section.nozzleindex.index}" value="{$smarty.section.nozzleindex.index}" onclick="activateNozzle(this, {$smarty.section.nozzleindex.index})" />&nbsp;{$smarty.section.nozzleindex.index}
		</td>
	    {/section}
	    
	    <td align="center"><b>Total</b></td>
	    <td align="center"><b>Average</b></td>
	</tr>
	<tr>
	    <td><b>Gross Wt. (g)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center">
		    <input type="text" name="grwt[]" id="grwt{$smarty.section.nozzleindex.index}" value="0" size="8" onblur="calculateNetValues(this, '{$smarty.section.nozzleindex.index}');"  style="text-align:right;" />
		</td>
	    {/section}
	    
	    <td align="center"><input type="text" name="total03" readonly id="total03" value="0" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg03" readonly id="avg03" value="0" size="8"   style="text-align:right;"/></td>
	</tr>
	<tr>
	    <td><b>Empty Wt. (g)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center">
		    <input type="text" name="empwt[]" id="empwt{$smarty.section.nozzleindex.index}" value="0" size="8" onblur="calculateNetValues(this, '{$smarty.section.nozzleindex.index}');"  style="text-align:right;" />
		</td>
	    {/section}
	    <td align="center"><input type="text" name="total04" readonly id="total04" value="0" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg04" readonly id="avg04" value="0" size="8"  style="text-align:right;" /></td>
	</tr>
	<tr>
	    <td><b>Net Wt. (g)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center"><input type="text" name="netwt[]" id="netwt{$smarty.section.nozzleindex.index}" value="0" size="8" readonly   style="text-align:right;"/></td>
	    {/section}    
	    <td align="center"><input type="text" name="total04" readonly id="total05" value="0" size="8"   style="text-align:right;"/></td>
	    <td align="center"><input type="text" name="avg05" readonly id="avg05" value="0" size="8"   style="text-align:right;"/></td>
	</tr>

	<tr>
	    <td><b>Net Wt. (oz)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center"><input type="text" name="netwtoz[]" id="netwtoz{$smarty.section.nozzleindex.index}" value="0" size="8" readonly   style="text-align:right;"/></td>
	    {/section}    
	    <td align="center"><input type="text" name="total06" readonly id="total06" value="0" size="8"   style="text-align:right;"/></td>
	    <td align="center"><input type="text" name="avg06" readonly id="avg06" value="0" size="8"   style="text-align:right;"/></td>
	</tr>



        
	<tr {if  $itemUnitType ne "Volume"}style="display: none;"{/if}>
	    <td><b>Net Vol. (mL)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center"><input type="text" name="netvolml[]" id="netvolml{$smarty.section.nozzleindex.index}" value="0" size="8" readonly  style="text-align:right;" /></td>
	    {/section}    
	    <td align="center"><input type="text" name="total01" readonly id="total01" value="0" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg01" readonly id="avg01" value="0" size="8"  style="text-align:right;" /></td>
	</tr>
	<tr {if  $itemUnitType ne "Volume"}style="display: none;"{/if}>
	    <td><b>Net Vol. (fl oz)</b></td>
	    {section name=nozzleindex start=1 loop=$nozzle_number+1 step=1}
		<td align="center"><input type="text" name="netvolfl[]" id="netvolfl{$smarty.section.nozzleindex.index}" value="0" size="8" readonly  style="text-align:right;" /></td>
	    {/section}
	    <td align="center"><input type="text" name="total02" readonly id="total02" value="0" size="8"  style="text-align:right;" /></td>
	    <td align="center"><input type="text" name="avg02" readonly id="avg02" value="0" size="8"  style="text-align:right;" /></td>
	</tr>
	<tr>
	    <td colspan="9">&nbsp;</td>
	</tr>
	<tr >
	    <td colspan="9">
		<input type="hidden" name="nozzleSign" id="nozzleSign" value="" />
		<select id="usersignin" name="usersignin">
		    <option value="">Signin</option>
		    {foreach from=$all_user_list item=userInfo}
			    <option value="{$userInfo.id}" {if $induction_userid eq $userInfo.id || $smarty.session.logged_in_user_name eq $userInfo.loginname} selected{/if}>{$userInfo.loginname}</option>
		    {/foreach}
		</select>&nbsp;
		<input type="password" name="userpass" id="userpass" />&nbsp;
		<input type="button" name="btnLgn" id="btnLgn" value="Sign" onclick="waitAndShowLoadingImageForPassword(1);" />
	    </td>
	</tr>
	<tr>
	    <td colspan="9" align="center">
	      <input type="submit" name="btnNozzle" id="btnNozzle" value="Save" onclick="javascript:validateForm();" disabled="disabled">
	      
	    </td>
	</tr>
    </table>
</form>
{*include file="../js/converter_js.tpl"*}
{literal}
  <script language="JavaScript">
var blankOption = '- - - - - - - - - - - - - - - - - - - - - - - - - - - - - -';
var selectedConversionType = '';
var converterTypes = new Object();


converterTypes['Length'] = new Array();
converterTypes['Length']['cm'] = '100';
converterTypes['Length']['ft'] = '3.28083989501312';
converterTypes['Length']['mm'] = '1000';
converterTypes['Length']['in'] = '39.3700787402';
converterTypes['Length']['km'] = '0.001';
converterTypes['Length']['mt'] = '1';
converterTypes['Length']['yd'] = '1.0936132983377';

/*
converterTypes['Length']['centimeter'] = '0.01';
converterTypes['Length']['feet'] = '0.3048';
converterTypes['Length']['millimeter'] = '0.001';
converterTypes['Length']['inch'] = '0.03';
converterTypes['Length']['km'] = '1000';
converterTypes['Length']['meter'] = '1';
converterTypes['Length']['yard'] = '0.9144';
*/


/*
$converterTypes['Length']['centimeter'] = 100;
$converterTypes['Length']['feet'] = 3.28083989501312;
$converterTypes['Length']['millimeter'] = 1000;
$converterTypes['Length']['inch'] = 39.3700787402;
$converterTypes['Length']['km'] = 0.001;
$converterTypes['Length']['meter'] = 1;
$converterTypes['Length']['yard'] = 1.0936132983377;
*/


converterTypes['Volume'] = new Array();
converterTypes['Volume']['ga'] = '0.26420';//'0.2641720524';//'0.219968764';
converterTypes['Volume']['lt'] = '1';
converterTypes['Volume']['ml'] = '1000';
//converterTypes['Volume']['ml (cc)'] = '1000';
converterTypes['Volume']['fo'] = '33.8140227018';
converterTypes['Volume']['lq'] = '1.05668820943259';
converterTypes['Volume']['lp'] = '2.11337641886518';
/*
converterTypes['Volume']['gallon'] = '3785.41178';
converterTypes['Volume']['liter'] = '1000';
converterTypes['Volume']['ml'] = '1';
converterTypes['Volume']['ml (cc)'] = '1';
converterTypes['Volume']['fl oz'] = '29.5735296';
converterTypes['Volume']['liquid quart'] = '946.35';
converterTypes['Volume']['liquid pint'] = '473.18';
*/


converterTypes['Weight'] = new Array();
converterTypes['Weight']['gm'] = '1000';
converterTypes['Weight']['kg'] = '1';
converterTypes['Weight']['lb'] = '2.20462262184877';
converterTypes['Weight']['oz'] = '35.2739619495804';
converterTypes['Weight']['mg'] = '1000000';

/*
converterTypes['Weight']['gram'] = '1';
converterTypes['Weight']['kg'] = '1000';
converterTypes['Weight']['lb'] = '453.6';
converterTypes['Weight']['oz'] = '28.35';
converterTypes['Weight']['mg'] = '0.001';
*/


/*
$converterTypes['Weight']['gram'] = 1000;
$converterTypes['Weight']['kg'] = 1;
$converterTypes['Weight']['lb'] = 2.20462262184877;
$converterTypes['Weight']['oz'] = 35.2739619495804;
$converterTypes['Weight']['mg'] = 1000000;
*/


converterTypes['Unit'] = new Array();
converterTypes['Unit']['un'] = '1';
converterTypes['Unit']['dz'] = '12';
converterTypes['Unit']['hu'] = '100';
converterTypes['Unit']['th'] = '1000';
converterTypes['Unit']['IU'] = '1';




function convertInputValue(inputVal,unitFrom,fromType,unitTo,toType,specific_gravity) 
{ //alert(inputVal+"--"+unitFrom+"----"+fromType+"---"+unitTo+"---"+toType+"---"+specific_gravity);
   var tempInputValue = inputVal;
   selectedConversionType=toType;
	if (isNaN(tempInputValue) || tempInputValue == '') 
	{
	  alert('Please type in a Number to Convert.');
	  document.converterForm.convertInput.focus();
	  document.converterForm.convertInput.select();
	}
	else 
	{
		tempInputValue = parseFloat(tempInputValue);//alert (fromType + "---" + unitFrom);
		var tempConvertFrom =converterTypes[fromType][unitFrom];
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
					tempInputValue=convertInputValue(tempInputValue,unitFrom,"Volume","liter","Volume",1);
					tempOutputValue = tempInputValue * specific_gravity;
					tempOutputValue=convertInputValue(tempOutputValue,"kg","Weight",unitTo,"Weight",1);
				}
				else if(fromType=="Weight" && toType=="Volume")
				{
					tempInputValue=convertInputValue(tempInputValue,unitFrom,"Weight","kg","Weight",1);
					
					tempOutputValue = tempInputValue / specific_gravity;
					tempOutputValue=convertInputValue(tempOutputValue,"lt","Volume",unitTo,"Volume",1);		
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
			//return (tempOutputValue*specific_gravity);
			return tempOutputValue;
		}
	}
}


  </script>
  <script>
      jQuery(document).ready(function(){
	jQuery('input[type="text"]').focus(function(){
	    if(jQuery(this).val() == 0){ 
		jQuery(this).val("");
	    }
	});
	jQuery('input[type="text"]').blur(function(){
	    if(jQuery(this).val() == ''){
		jQuery(this).val("0");
	    }
	});
	
      });
      function calculateNetValues(THIS, index){
	  var grosswt = document.getElementById("grwt" + index).value;
	  var emptywt = document.getElementById("empwt" + index).value;
	  if(grosswt > 0 || emptywt > 0 ){
	  netwt = Number(grosswt) - Number(emptywt);
	  document.getElementById("netwt" + index).value = netwt.toFixed(2);

	  convertedNetWtKg = convertInputValue(netwt, "gm", "Weight", "kg", "Weight", 1);
	  convertedNetWtOz = convertInputValue(convertedNetWtKg, "kg", "Weight", "oz", "Weight", 1);
	  document.getElementById("netwtoz" + index).value = convertedNetWtOz.toFixed(2);


	  convertedNetWtMl = convertInputValue(netwt, "gm", "Weight", "ml", "Volume", document.getElementById('spg').value);
	  document.getElementById("netvolml" + index).value = convertedNetWtMl.toFixed(2);

	  convertedNetWtFlOz = convertInputValue(convertedNetWtMl, "ml", "Volume", "fo", "Volume", 1);
	  document.getElementById("netvolfl" + index).value = convertedNetWtFlOz.toFixed(2);

	  getTotal();
	  } else {
	    return false;
	  }
      }

      function getTotal(){
	  var totalVolMl = 0;
	  var totalVolFlOz = 0;
	  var totalGrossWt = 0;
	  var totalEmptyWt = 0;
	  var totalNetWt = 0;
	  var totalNetWtOz = 0;

	  var activeNozzle = 0;
	  for(i = 1; i <= {/literal}{$nozzle_number}{literal}; i++){
	      if(document.getElementById("nozzleid"+i).checked){
		  activeNozzle = activeNozzle + 1;
		  totalVolMl   = Number(totalVolMl) +  Number(document.getElementById("netvolml" + i).value);
		  totalVolFlOz = Number(totalVolFlOz) + Number(document.getElementById("netvolfl" + i).value);

		  totalGrossWt = Number(totalGrossWt) + Number(document.getElementById("grwt" + i).value);
		  totalEmptyWt = Number(totalEmptyWt) + Number(document.getElementById("empwt" + i).value);
		  totalNetWt   = Number(totalNetWt) + Number(document.getElementById("netwt" + i).value);
		  totalNetWtOz   = Number(totalNetWtOz) + Number(document.getElementById("netwtoz" + i).value);
	      }
	  }
	  document.getElementById("total01").value = totalVolMl.toFixed(2);
	  document.getElementById("total02").value = totalVolFlOz.toFixed(2);

	  document.getElementById("total03").value = totalGrossWt.toFixed(2);
	  document.getElementById("total04").value = totalEmptyWt.toFixed(2);
	  document.getElementById("total05").value = totalNetWt.toFixed(2);
	  document.getElementById("total06").value = totalNetWtOz.toFixed(2);

	  avg01 = totalVolMl / activeNozzle;
	  avg02 = totalVolFlOz / activeNozzle;

	  avg03 = totalGrossWt / activeNozzle;
	  avg04 = totalEmptyWt / activeNozzle;
	  avg05 = totalNetWt / activeNozzle;
	  avg06 = totalNetWtOz / activeNozzle;

	  document.getElementById("avg01").value = avg01.toFixed(2);
	  document.getElementById("avg02").value = avg02.toFixed(2);

	  document.getElementById("avg03").value = avg03.toFixed(2);
	  document.getElementById("avg04").value = avg04.toFixed(2);
	  document.getElementById("avg05").value = avg05.toFixed(2);
	  document.getElementById("avg06").value = avg06.toFixed(2);


	  return true;
      }

      function calculateMinWeight(THIS){
	  spgr 		= THIS.value;
	  itemSize 	= document.getElementById("itemsize").value;
	  itemUnitName 	= document.getElementById("itemUnitName").value;
	  itemUnitType 	= document.getElementById("itemUnitType").value;
	  minWeight 	= convertInputValue(itemSize, itemUnitName, itemUnitType, "gm", "Weight", spgr);
	  document.getElementById("minWeight").value = minWeight.toFixed(2);

      }

      function activateNozzle(THIS, nozzleId){
	  if(THIS.checked){
	      document.getElementById("grwt"+THIS.value).removeAttribute('readonly');
	      document.getElementById("empwt"+nozzleId).removeAttribute('readonly');
	  } else {
	      document.getElementById("grwt"+nozzleId).value = 0;
	      document.getElementById("grwt"+nozzleId).setAttribute('readonly','readonly');

	      document.getElementById("empwt"+nozzleId).value = 0;
	      document.getElementById("empwt"+nozzleId).setAttribute('readonly','readonly');

	      document.getElementById("netwt"+nozzleId).value = 0;

	      document.getElementById("netvolml"+nozzleId).value = 0;

	      document.getElementById("netvolfl"+nozzleId).value = 0;

	      getTotal();
	  }
      }

      function waitAndShowLoadingImageForPassword(type)
      {
	var pass=document.getElementById("userpass").value;
	document.getElementById("nozzleSign").value = document.getElementById("usersignin").value;
	sendRequestNew("../ajax/batch_processing.php","userid="+document.getElementById("usersignin").value+"&pass="+document.getElementById("userpass").value+"&type="+type+"&action_type=nozzle_password_validate","POST",responseForNozzlePassword);
      }
      function responseForNozzlePassword()
      {
	      var data=null;
	      if (req.readyState==READY_STATE_COMPLETE)
	      {
		      var xmlDoc = req.responseText;
		      if(xmlDoc == 1){
			  document.getElementById("usersignin").disabled=true;
			  document.getElementById("userpass").value="";
			  document.getElementById("userpass").disabled=true;
			  document.getElementById("btnLgn").disabled=true;
			  document.getElementById("btnNozzle").disabled=false;
			  
		      }else{
			  document.getElementById("nozzleSign").value="";
			  alert("Please enter the correct password");
			  document.getElementById("userpass").value="";
			  document.getElementById("userpass").focus();
			  document.getElementById("btnNozzle").disabled=true;
		      }
	      }
      }
</script>

  </script>
{/literal}
