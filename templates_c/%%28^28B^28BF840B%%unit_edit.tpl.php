<?php /* Smarty version 2.6.18, created on 2016-11-30 16:23:05
         compiled from unit/unit_edit.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'upper', 'unit/unit_edit.tpl', 15, false),)), $this); ?>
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
    
    <?php $_from = $this->_tpl_vars['unitList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['i'] => $this->_tpl_vars['unitInfo']):
?>
    <tr style="<?php if ($this->_tpl_vars['unitInfo']['unitType'] == 'Length'): ?>background-color: #a7bbbc;<?php endif; ?><?php if ($this->_tpl_vars['unitInfo']['unitType'] == 'Unit'): ?>background-color: #bad1d3;<?php endif; ?><?php if ($this->_tpl_vars['unitInfo']['unitType'] == 'Volume'): ?>background-color: #d0ebed;<?php endif; ?><?php if ($this->_tpl_vars['unitInfo']['unitType'] == 'Weight'): ?>background-color: #eaf7f7;<?php endif; ?>">
	<td align="center"><input type="hidden" value="<?php echo $this->_tpl_vars['unitInfo']['id']; ?>
" name="unitId<?php echo $this->_tpl_vars['i']; ?>
" id="unitId<?php echo $this->_tpl_vars['i']; ?>
" /> <?php echo $this->_tpl_vars['unitInfo']['unitType']; ?>
<input type="hidden" name="hiddUnitType<?php echo $this->_tpl_vars['i']; ?>
" id="hiddUnitType<?php echo $this->_tpl_vars['i']; ?>
" value="<?php echo $this->_tpl_vars['unitInfo']['unitType']; ?>
"></td>
	<td align="center"><?php echo ((is_array($_tmp=$this->_tpl_vars['unitInfo']['full_name'])) ? $this->_run_mod_handler('upper', true, $_tmp) : smarty_modifier_upper($_tmp)); ?>
</td>
	<td align="center"><?php echo $this->_tpl_vars['unitInfo']['name']; ?>
</td>
	<td align="left">
	  <input type="text" name="txtFactor<?php echo $this->_tpl_vars['i']; ?>
" id="txtFactor<?php echo $this->_tpl_vars['i']; ?>
" value="<?php echo $this->_tpl_vars['unitInfo']['factor']; ?>
" />
	  <input type="hidden" value="<?php echo $this->_tpl_vars['unitInfo']['idMeasurement']; ?>
" name="base<?php echo $this->_tpl_vars['i']; ?>
" id="base<?php echo $this->_tpl_vars['i']; ?>
" />
	  <input type="hidden" value="<?php echo $this->_tpl_vars['unitInfo']['idMeasurement']; ?>
" name="curbase<?php echo $this->_tpl_vars['i']; ?>
" id="curbase<?php echo $this->_tpl_vars['i']; ?>
" />
	</td>
	<td>
	    <input type="radio" name="rbtnBase<?php echo $this->_tpl_vars['unitInfo']['unitType']; ?>
" id="rbtnBase<?php echo $this->_tpl_vars['unitInfo']['unitType']; ?>
<?php echo $this->_tpl_vars['i']; ?>
" <?php if ($this->_tpl_vars['unitInfo']['idMeasurement'] == '1'): ?>checked<?php endif; ?> value="<?php echo $this->_tpl_vars['i']; ?>
" onclick="setBaseUnit(<?php echo $this->_tpl_vars['unitInfo']['id']; ?>
, this.value)" />
	</td>
    </tr>
    <?php endforeach; endif; unset($_from); ?>
    <tr>
      <td colspan="5" align="center">
	<input type="submit" name="btnSave" value="Save" onclick="checkUnitSaveForm()">
      </td>
    </tr>
  </table>
</form>
<?php echo '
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
  
  jQuery("input[type=radio]").attr(\'disabled\',true);
  
  jQuery("#changeBaseUnit").click(function(){
    
    if(jQuery(this).attr("checked")){
      jQuery("input[type=radio]").attr(\'disabled\',false);
      //jQuery("input[type=text]").attr(\'readonly\',\'readonly\');
    }
    else{
      jQuery("input[type=radio]").attr(\'disabled\',true);
      //jQuery("input[type=text]").removeAttr(\'readonly\');
    }
    
    });
  
  });
</script>
'; ?>