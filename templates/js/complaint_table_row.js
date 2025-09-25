    function probProductAdd(THIS){  
	var rows = $('.tbl_probProduct tbody tr').length;
	newRow = '';
	newRow += '<tr>';
	newRow += '<td>Problem</td>';
	newRow += '<td>';
	newRow += '<textarea id="problem_data_' + rows + '" name="problem_data[]" required="1" realname="problem" cols="75"></textarea>';
	newRow += '</td>';
	newRow += '<td>Reported By</td>';
	newRow += '<td>';
	newRow += '<input type="text" id="problem_report_by_' + rows + '" name="problem_report_by[]" value="" required="1" realname="problem"  />';
	newRow += '<input type="hidden" id="problem_id_' + rows + '" value="" name="problem_id[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="file" id="problem_file_0" name="problem_file[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="add_problem_' + rows + '" name="add_problem_' + rows + '" onclick="probProductAdd(this)" value="+" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="del_problem_' + rows + '" name="del_problem_' + rows + '" onclick="probProductDel(this)" value="-" />';
	newRow += '</td>';
	newRow += '</tr>';
	$('.tbl_probProduct').append(newRow);
    }
    function probProductDel(THIS)  {
      rows = $('.tbl_probProduct tbody tr').length;
      if(rows > 1){
	tblElem = THIS.parentNode.parentNode.parentNode;
	tblElem.deleteRow(THIS.parentNode.parentNode.rowIndex);
      }
      else if(rows == 1){
	$(".probProductAdd").removeAttr("disabled");
	$(".probProductDel").attr("disabled", "disabled");
      }
    }

    
    
    
    
      function probDocumentationAdd(THIS){
	var rows = $('.tbl_addDocumentation tbody tr').length;
	newRow = '';
	newRow += '<tr>';
	newRow += '<td>Adverse event</td>';
	newRow += '<td>';
	newRow += '<textarea id="adv_eve_data_' + rows + '" name="adv_eve_data[]" required="1" realname="Adverse Event" cols="75"></textarea>';
	newRow += '</td>';
	newRow += '<td>Reported By</td>';
	newRow += '<td>';
	newRow += '<input type="text" id="adv_eve_comm_by_' + rows + '" name="adv_eve_comm_by[]" required="1" value="" realname="problem" />';
	newRow += '<input type="hidden" id="adv_eve_id_' + rows + '" value="" name="adv_eve_id[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="file" id="adv_eve_file_0" name="adv_eve_file[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="add_documentation_' + rows + '" name="add_documentation_' + rows + '" onclick="probDocumentationAdd(this)" value="+" />';      
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="del_documentation_' + rows + '" name="del_documentation_' + rows + '" onclick="probDocumentationDel(this)" value="-" />';      
	newRow += '</td>';
	newRow += '</tr>';
	$('.tbl_addDocumentation').append(newRow);
	//$.getScript("/oms_live/templates/js/complaint_table_row.js");
	//$(this).attr("disabled","disabled")
      }

    
    function probDocumentationDel(THIS){
      rows = $('.tbl_addDocumentation tbody tr').length;
      if(rows > 1){
	tblElem = THIS.parentNode.parentNode.parentNode;
	tblElem.deleteRow(THIS.parentNode.parentNode.rowIndex);
      }
      else if(rows == 1){
	$(".probDocumentationAdd").removeAttr("disabled");
	$(".probDocumentationDel").attr("disabled", "disabled");
      }
    }
    
    
    
    
    
    function probInvestigationAdd(THIS){
	var rows = $('.tbl_addInvestigation tbody tr').length;
	newRow = '';

	newRow += '<tr>';
	newRow += '<td>Investigation</td>';
	newRow += '<td>';
	newRow += '<textarea id="comments_' + rows + '" name="comments[]" required="1" realname="Adverse Event" cols="75"></textarea>';
	newRow += '</td>';
	newRow += '<td>Reported By</td>';
	newRow += '<td>';
	newRow += '<input type="text" id="comments_by_' + rows + '" name="comments_by[]" value="" required="1" realname="problem" />&nbsp;';
	newRow += '<input type="hidden" id="investigation_id_' + rows + '" value="" name="investigation_id[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="file" id="investigation_file_0" name="investigation_file[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="add_investigation_' + rows + '" name="add_investigation_' + rows + '" onclick="probInvestigationAdd(this)" value="+" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="del_investigation_' + rows + '" name="del_investigation_' + rows + '" onclick="probInvestigationDel(this)" value="-" />';
	newRow += '</td>';
	newRow += '</tr>';
	$('.tbl_addInvestigation').append(newRow);
	//$.getScript("/oms_live/templates/js/complaint_table_row.js");
	//$(this).attr("disabled","disabled")
    }
    function probInvestigationDel(THIS){
      rows = $('.tbl_addInvestigation tbody tr').length;
      if(rows > 1){
	tblElem = THIS.parentNode.parentNode.parentNode;
	tblElem.deleteRow(THIS.parentNode.parentNode.rowIndex);
      }
      else if(rows == 1){
	$(".probInvestigationAdd").removeAttr("disabled");
	$(".probInvestigationDel").attr("disabled", "disabled");
      }
    }
    
    
    
    
    function probResultAdd(THIS){
	var rows = $('.tbl_addResult tbody tr').length;
	newRow = '';

	newRow += '<tr>';
	newRow += '<td>Results</td>';
	newRow += '<td>';
	newRow += '<textarea id="res_comments" name="res_comments[]" required="1" realname="Results" cols="75"></textarea>';
	newRow += '</td>';
	newRow += '<td>Reported By</td>';
	newRow += '<td>';
	newRow += '<input type="text" id="res_commented_by" value="" name="res_commented_by[]" required="1" realname="problem" />';
	newRow += '<input type="hidden" value="" id="result_id" name="result_id[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="file" id="result_file_0" name="result_file[]" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="add_problem" name="add_problem" onclick="probResultAdd(this)" value="+" />';
	newRow += '</td>';
	newRow += '<td>';
	newRow += '<input type="button" id="del_problem" name="del_problem" onclick="probResultDel(this)" value="-" />';
	newRow += '</td>';
	newRow += '</tr>';
	
	
	$('.tbl_addResult').append(newRow);
	//$.getScript("/oms_live/templates/js/complaint_table_row.js");
	//$(this).attr("disabled","disabled")
    }
    function probResultDel(THIS){
      rows = $('.tbl_addResult tbody tr').length;
      if(rows > 1){
	tblElem = THIS.parentNode.parentNode.parentNode;
	tblElem.deleteRow(THIS.parentNode.parentNode.rowIndex);
      }
      else if(rows == 1){
	$(".probInvestigationAdd").removeAttr("disabled");
	$(".probInvestigationDel").attr("disabled", "disabled");
      }
    }