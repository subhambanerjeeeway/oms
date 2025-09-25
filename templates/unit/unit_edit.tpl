<form action="" name="frmUnit" method="post">
  <input name="mode" value="save" type="hidden" />
  <table border="1" width="65%" cellspacing="0" cellpadding="0" class="product-table" >
    <tr>
      <th align="center">Unit Type</th>
      <th align="center">Unit</th>
      <th align="center">Symbol</th>
      <th align="center">Conversion Factor (Base value is 1)</th>
      <th align="center"><input type="checkbox" id="changeBaseUnit" name="changeBaseUnit" title="Check to modify base units"> Base Unit</th>
    </tr>
    
    {foreach from=$unitList item=unitInfo key=i}
    <tr style="{if $unitInfo.unitType eq "Length"}background-color: #a7bbbc;{/if}{if $unitInfo.unitType eq "Unit"}background-color: #bad1d3;{/if}{if $unitInfo.unitType eq "Volume"}background-color: #d0ebed;{/if}{if $unitInfo.unitType eq "Weight"}background-color: #eaf7f7;{/if}">
	<td align="center"><input type="hidden" value="{$unitInfo.id}" name="unitId{$i}" id="unitId{$i}" /> {$unitInfo.unitType}<input type="hidden" name="hiddUnitType{$i}" id="hiddUnitType{$i}" value="{$unitInfo.unitType}"></td>
	<td align="center">{$unitInfo.full_name|upper}</td>
	<td align="center">{$unitInfo.name}</td>
	<td align="left">
	  <input type="text" name="txtFactor{$i}" id="txtFactor{$i}" value="{$unitInfo.factor}" />
	  <input type="hidden" value="{$unitInfo.idMeasurement}" name="base{$i}" id="base{$i}" />
	  <input type="hidden" value="{$unitInfo.idMeasurement}" name="curbase{$i}" id="curbase{$i}" />
	</td>
	<td>
	    <input type="radio" name="rbtnBase{$unitInfo.unitType}" id="rbtnBase{$unitInfo.unitType}{$i}" {if $unitInfo.idMeasurement eq '1'}checked{/if} value="{$i}" onclick="setBaseUnit({$unitInfo.id}, this.value)" />
	</td>
    </tr>
    {/foreach}
    <tr>
      <td colspan="5" align="center">
	<input type="submit" name="btnSave" value="Save" onclick="checkUnitSaveForm()">
      </td>
    </tr>
  </table>
</form>
{literal}
<script type="text/javascript">
function setBaseUnit(baseUnit, pos){
  //alert(baseUnit+"  "+pos);
  var baseUnitValue=parseFloat(document.getElementById("txtFactor"+pos).value);
  for(i=0;i<23;i++){
	  if(document.getElementById("hiddUnitType"+i).value == document.getElementById("hiddUnitType"+pos).value){
	      if(i != pos)
	      {
		  document.getElementById("curbase"+i).value = baseUnit;
	      }
	      else
	      {
		  document.getElementById("curbase"+i).value = 1;
	      }
	      var tempUnit=parseFloat(document.getElementById("txtFactor"+i).value);
	      var currentUnit=tempUnit/baseUnitValue;
	      document.getElementById("txtFactor"+i).value=currentUnit;
	  }
	  
      }
}

function checkUnitSaveForm(){
    return true;
}

jQuery(document).ready(function(){
  
  jQuery("input[type=radio]").attr('disabled',true);
  
  jQuery("#changeBaseUnit").click(function(){
    
    if(jQuery(this).attr("checked")){
      jQuery("input[type=radio]").attr('disabled',false);
      //jQuery("input[type=text]").attr('readonly','readonly');
    }
    else{
      jQuery("input[type=radio]").attr('disabled',true);
      //jQuery("input[type=text]").removeAttr('readonly');
    }
    
    });
  
  });
</script>
{/literal}