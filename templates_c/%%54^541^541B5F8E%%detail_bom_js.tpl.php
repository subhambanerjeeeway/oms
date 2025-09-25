<?php /* Smarty version 2.6.18, created on 2016-06-14 12:08:17
         compiled from bom/detail_bom_js.tpl */ ?>
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "js/insertRow_js.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<script type="text/javascript">
	var tableid=new Array();

	tableid[0]="tab1";
	tableid[1]="tab2";
	tableid[2]="tab3";

	var cols=new Array();
	cols[0]=new Array();
	cols[1]=new Array();
	cols[2]=new Array();

	cols[0][0]='material_category';
	cols[0][1]='material_id';
	cols[0][2]='mat_id_view';
	cols[0][3]='qty';
	cols[0][4]='unit_id';
	cols[0][5]='unit_type';
	cols[0][6]='price';
	cols[0][7]='delete';
		
	cols[1][0]='material_category_pack';
	cols[1][1]='material_id_pack';
	cols[1][2]='mat_id_view_pack';
	cols[1][3]='qty_pack';
	cols[1][4]='unit_id_pack';
	cols[1][5]='unit_type';
	cols[1][6]='price';
	cols[1][7]='delete_pack';

	cols[2][0]='material_category_label';
	cols[2][1]='material_id_label';
	cols[2][2]='mat_id_view_label';
	cols[2][3]='qty_label';
	cols[2][4]='unit_id_label';
	cols[2][5]='unit_type';
	cols[2][6]='price';
	cols[2][7]='delete_label';
	
	
						
 	var type=new Array();
	type[0]=new Array();
	type[1]=new Array();
	type[2]=new Array();
	
	type[0][0]='dropdown';
	type[0][1]='dropdown';
	type[0][2]='dropdown';
	type[0][3]='text';
	type[0][4]='dropdown';
	type[0][5]='label';
	type[0][6]='label';
	type[0][7]='button';
		
	type[1][0]='dropdown';
	type[1][1]='dropdown';
	type[1][2]='dropdown';
	type[1][3]='text';
	type[1][4]='dropdown';
	type[1][5]='label';
	type[1][6]='label';
	type[1][7]='button';
	
	type[2][0]='dropdown';
	type[2][1]='dropdown';
	type[2][2]='dropdown';
	type[2][3]='text';
	type[2][4]='dropdown';
	type[2][5]='label';
	type[2][6]='label';
	type[2][7]='button';

	var extra=new Array();
	extra[0]=new Array();
	extra[1]=new Array();
	extra[2]=new Array();


	extra[0][0]='';
	extra[0][2]='onKeyup="javascript: check_float(event,this.id);"';
	extra[1][2]='onKeyup="javascript: check_float(event,this.id);"';
	extra[2][2]='onKeyup="javascript: check_float(event,this.id);"';

function checkVar(i,c1,tableindex)
{
	if(tableindex==0)
	{
		switch(i)
		{
			case 0:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'category_name','var' => $this->_tpl_vars['category'],'parent_cat' => $this->_tpl_vars['parent_category'],'extra' => "onchange=\"insertRow('+tableindex+');show_material(this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
						
				break;
			case 1:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => "",'var' => "",'extra' => "onchange=\"select_material_id(\'mat_id_view\',this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 2:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => "",'var' => "",'extra' => "onchange=\"select_material_id(\'material_id\',this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 4:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['units'],'index' => '21','return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
				
				break;
			
		}		
	}
	
	if(tableindex==1)
	{
		switch(i)
		{
			case 0:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'category_name','var' => $this->_tpl_vars['category_pack'],'parent_cat' => $this->_tpl_vars['parent_category'],'extra' => "onchange=\"insertRow('+tableindex+');show_material_pack(this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 1:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => "",'var' => "",'extra' => "onchange=\"select_material_id(\'mat_id_view_pack\',this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 2:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => "",'var' => "",'extra' => "onchange=\"select_material_id(\'material_id_pack\',this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 4:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['units'],'index' => '21','return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
				break;
			
		}		
	}
	if(tableindex==2)
	{
		switch(i)
		{
			case 0:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_category_bom.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'category_name','var' => $this->_tpl_vars['category_pack'],'parent_cat' => $this->_tpl_vars['parent_category'],'extra' => "onchange=\"insertRow('+tableindex+');show_material_label(this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 1:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => "",'var' => "",'extra' => "onchange=\"select_material_id(\'mat_id_view_label\',this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 2:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => "",'var' => "",'extra' => "onchange=\"select_material_id(\'material_id_label\',this.value,obj.rows.length-2);\"",'return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
				break;
			case 4:
				c1.innerHTML=<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "dropdown_unit.tpl", 'smarty_include_vars' => array('name' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'id' => "'+cols[tableindex][i]+(obj.rows.length-1)+'",'class' => "",'field' => 'name','var' => $this->_tpl_vars['units'],'index' => '21','return' => 'yes')));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>	
				break;
			
		}		
	}
}	
</script>

