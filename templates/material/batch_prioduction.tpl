{capture name=batchProduction}

<fieldset><legend>Batch Quantity Check</legend>
<table width="100%">
		<tr><td>Mat Id</td><td>Material Name</td><td>Material Code</td><td>Inventory</td><td>Pending QC</td><td>Pending Receive</td><td>BOM QTY Per Item</td><td>Received QTY To Run Batch</td><td>Short FALL</td></tr>
<tr><td>1</td><td>Acetamin 500 mg Tablets</td><td><input name="radiobutton" type="radio" value="radiobutton" checked>
  08001A</td>
<td>100000</td><td>1000</td><td>1000</td><td>100</td><td>100000</td><td>0</td></tr>
<tr><td>3</td><td>Bottle Sleeve 85</td><td><input name="radiobutton1" type="radio" value="radiobutton" checked="checked">
  08001C</td>
<td>1000</td><td>1000</td><td>1000</td><td>1</td><td>1000</td><td>0</td></tr>
<tr><td>4</td><td>Bottle Cap CRC 38-400</td><td><input name="radiobutton2" type="radio" value="radiobutton" checked="checked">
  08001D</td>
<td>1000</td><td>1000</td><td>1000</td><td>1</td><td>1000</td><td>0</td></tr>
</table>
</fieldset>
<fieldset><legend>Action</legend>
sdfghksdfhgjkhsdfjklghjklsdfghlghklj
</fieldset>
{/capture}
{include file="dialog.tpl" content=$smarty.capture.batchProduction  title=$title}

