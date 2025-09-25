<?php
class complaint extends common_class_function
{
	var $result_obj =  array();

	function __construct(){
		$_SESSION[tab_menu] = "complaint";
		parent::__construct();
	}
	
	function getComplaintNo()
	{
		$complaintRecordCount=$this->select_num_rows("$this->COMPLAINT_DATA","","",$select="*");
		if($complaintRecordCount==0)
		{
			$newComplaintNo="C".Date("y")."001";
		}
		else
		{
			$no=$this->select_result_set("$this->COMPLAINT_DATA"," ORDER BY complaint_id DESC","where mid(comp_num,2,2) = '".Date("y")."'","concat('C',mid(max(comp_num),2)+1) as comp_num");
			//print_r($no);
			$newComplaintNo=$no[0][comp_num];
			//echo "->".$newComplaintNo;
		}
		return $newComplaintNo;
	}
	function userInfo()
	{
		$sql_user=$this->select_result_set("$this->USERS_MASTER"," ORDER BY id asc","","*");
		return $sql_user;
	}
	/*function getDateFormatted($givenDate){
	    $date = explode($givenDate);
	    print_r($date);die();
	    return $date;
	}*/
	function complaintDataOperation($data, $mode='add', $id)
	{
		$table="$this->COMPLAINT_DATA";
		$res_data = array();
		if($mode=="add"){
			/***********insert into complain data************/
			
			$fieldname="`complaint_id` ,
						`comp_num` ,
						`received_date` ,
						`taken_by` ,
						`management_by` ,
						`management_date` ,
						`qc_by` ,
						`qc_date` ,
						`plaint_supervisor_by` ,
						`plaint_supervisor_date` ,
						`sales_rep_by` ,
						`sales_rep_date` ,
						`notified_results` ,
						`notified_method` ,
						`notified_date` ,
						`quality_control_by` ,
						`quality_control_date` ,
						`company_officer_by` ,
						`company_officer_date` ,
						`status_id` ,
						`is_active`";

			$values="null,
					'".$_POST['comp_num']."',
					'".strtotime(str_replace("-","/",$_POST['received_date']))."',
					'".$_POST['taken_by']."',
					'".$_POST['management_by']."',
					'".strtotime(str_replace("-","/",$_POST['management_date']))."',
					'".$_POST['qc_by']."',
					'".strtotime(str_replace("-","/",$_POST['qc_date']))."',
					'".$_POST['plaint_supervisor_by']."',
					'".strtotime(str_replace("-","/",$_POST['plaint_supervisor_date']))."',
					'".$_POST['sales_rep_by']."',
					'".strtotime(str_replace("-","/",$_POST['sales_rep_date']))."',
					'".$_POST['notified_results']."',
					'".$_POST['notified_method']."',
					'".strtotime(str_replace("-","/",$_POST['notified_date']))."',
					'".$_POST['quality_control_by']."',
					'".strtotime(str_replace("-","/",$_POST['quality_control_date']))."',
					'".$_POST['company_officer_by']."',
					'".strtotime(str_replace("-","/",$_POST['company_officer_date']))."',
					'1',
					'Y'";
			$this->complaint_id=$this->insertRec($table,$fieldname,$values);

			$res_data = $this->complaint_id;
			/***********insert into complain data************/
		}
		elseif($mode == "edit"){
			if($id != ''){
			    $table="$this->COMPLAINT_DATA";
			    $fields = array(
					"received_date" ,
					"taken_by" ,
					"management_by" ,
					"management_date" ,
					"qc_by" ,
					"qc_date" ,
					"plaint_supervisor_by" ,
					"plaint_supervisor_date" ,
					"sales_rep_by" ,
					"sales_rep_date" ,
					"notified_results" ,
					"notified_method" ,
					"notified_date" ,
					"quality_control_by" ,
					"quality_control_date" ,
					"company_officer_by" ,
					"company_officer_date" 
				      );
			    $values = array(
					"'".strtotime(str_replace("-","/",$_POST['received_date']))."'",
					"'".$_POST['taken_by']."'",
					"'".$_POST['management_by']."'",
					"'".strtotime(str_replace("-","/",$_POST['management_date']))."'",
					"'".$_POST['qc_by']."'",
					"'".strtotime(str_replace("-","/",$_POST['qc_date']))."'",
					"'".$_POST['plaint_supervisor_by']."'",
					"'".strtotime(str_replace("-","/",$_POST['plaint_supervisor_date']))."'",
					"'".$_POST['sales_rep_by']."'",
					"'".strtotime(str_replace("-","/",$_POST['sales_rep_date']))."'",
					"'".$_POST['notified_results']."'",
					"'".$_POST['notified_method']."'",
					"'".strtotime(str_replace("-","/",$_POST['notified_date']))."'",
					"'".$_POST['quality_control_by']."'",
					"'".strtotime(str_replace("-","/",$_POST['quality_control_date']))."'",
					"'".$_POST['company_officer_by']."'",
					"'".strtotime(str_replace("-","/",$_POST['company_officer_date']))."'"
				      );
			    $where = ' where complaint_id = \''.$id.'\'';
			    $this->modRec($table,$fields,$values,$where);

			    //die();
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == "del"){
			if($id != ''){
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintUpdateStatus($data, $mode='edit', $id){
		$table = "$this->COMPLAINT_DATA";
		$res_data = array();
		if($mode=="edit"){
			if($id != ''){
				
				$fields = array(
					    "status_id" 
					  );
				$values = array(
					    "'".($data['statusId']+1)."'"
					  );
				$where = ' where complaint_id = \''.$id.'\'';
				$this->modRec($table,$fields,$values,$where);
			}
		}
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}


	function complaintAccountInfoOperation($data, $mode='add', $id){
		
		$data = $this->sanitizeData($data);

		$table="$this->COMPLAINT_ACCOUNT_INFO";
		$res_data = array();
		if($mode == "add"){
			if($id != ''){
				
				$fieldname="complaint_id,
							account_name,
							contact_1,
							contact_2,
							account_address,
							account_city,
							account_state,
							account_zip_code,
							account_telephone_no,
							is_returned_to_wl,
							quantity1,
							date_received,
							quantity2,
							qty_store,
							is_recommended_remove_self,
							is_active";
				
				$values="'".$id."',
						'".$data[account_name]."',
						'".$data[contact_1]."',
						'".$data[contact_2]."',
						'".$data[account_address]."',
						'".$data[account_city]."',
						'".$data[account_state]."',
						'".$data[account_zip_code]."',
						'".$data[account_telephone_no]."',
						'".$data[is_returned_to_wl]."',
						'".$data[quantity1]."',
						'".strtotime(str_replace("-","/",$data[date_received_acc_info]))."',
						'".$data[quantity2]."',
						'".$data[qty_store]."',
						'".$data[is_recommended_remove_self]."',
						'Y'";
				
				$this->insertRec($table,$fieldname,$values);
			}
			else{
				die("no relation is given");
			}
		}
		elseif($mode == "edit"){
			if($id != ''){
			    $data = $this->sanitizeData($data);
			    $table="$this->COMPLAINT_ACCOUNT_INFO";
			    $fields = array(
					  "account_name",
					  "contact_1",
					  "contact_2",
					  "account_address",
					  "account_city",
					  "account_state",
					  "account_zip_code",
					  "account_telephone_no",
					  "is_returned_to_wl",
					  "quantity1",
					  "date_received",
					  "quantity2",
					  "qty_store",
					  "is_recommended_remove_self"
					);

			    $values = array(
					  "'".$data['account_name']."'",
					  "'".$data['contact_1']."'",
					  "'".$data['contact_2']."'",
					  "'".$data['account_address']."'",
					  "'".$data['account_city']."'",
					  "'".$data['account_state']."'",
					  "'".$data['account_zip_code']."'",
					  "'".$data['account_telephone_no']."'",
					  "'".$data['is_returned_to_wl']."'",
					  "'".$data['quantity1']."'",
					  "'".strtotime(str_replace("-","/",$data['date_received_acc_info']))."'",
					  "'".$data['quantity2']."'",
					  "'".$data['qty_store']."'",
					  "'".$data['is_recommended_remove_self']."'"
				      );
			    //modRec($table,$fields,$values,$where)
			    $where = " where complaint_id='".$id."' ";
			    $this->modRec($table,$fields,$values,$where);
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == "del"){
			if($id != ''){
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintInitialReportOperation($data, $mode='add', $id){
		$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_INITIAL_REPORTER";
		$res_data = array();
		
		if($mode == "add"){
			if($id != ''){
				
				$fieldname="complaint_id,
							complaint_source,
							source_other,
							complainant_name,
							account_name,
							initial_address,
							initial_city,
							initial_state,
							initial_zip_code,
							initial_home_phone,
							initial_work_phone,
							initial_cell_phone,
							made_by,
							made_other,
							is_active";
				
				$values="'".$id."',
						'".$data[complaint_source]."',
						'".$data[source_other]."',
						'".$data[complainant_name]."',
						'".$data[account_name]."',
						'".$data[initial_address]."',
						'".$data[initial_city]."',
						'".$data[initial_state]."',
						'".$data[initial_zip_code]."',
						'".$data[initial_home_phone]."',
						'".$data[initial_work_phone]."',
						'".$data[initial_cell_phone]."',
						'".$data[made_by]."',
						'".$data[made_other]."',
						'Y'";
				
				$this->insertRec($table,$fieldname,$values);
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == 'edit'){
			if($id != ''){
				$fields = array(
						"complaint_source",
						"source_other",
						"complainant_name",
						"account_name",
						"initial_address",
						"initial_city",
						"initial_state",
						"initial_zip_code",
						"initial_home_phone",
						"initial_work_phone",
						"initial_cell_phone",
						"made_by",
						"made_other"
					    );
				$values = array(
						"'".$data[complaint_source]."'",
						"'".$data[source_other]."'",
						"'".$data[complainant_name]."'",
						"'".$data[account_name]."'",
						"'".$data[initial_address]."'",
						"'".$data[initial_city]."'",
						"'".$data[initial_state]."'",
						"'".$data[initial_zip_code]."'",
						"'".$data[initial_home_phone]."'",
						"'".$data[initial_work_phone]."'",
						"'".$data[initial_cell_phone]."'",
						"'".$data[made_by]."'",
						"'".$data[made_other]."'"
					  );
				$where = " where complaint_id = '".$id."'";
				$this->modRec($table,$fields,$values,$where);
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == 'del'){
			if($id != ''){
				
			}
			else{
				die("no table id is given");
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintFilesOperation($data, $mode='add', $id){
		$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_FILES";
		$res_data = array();
		
		if($mode == "add"){
			if($id != ''){
				
				$fieldname="complaint_id,
							file_name,
							reason,
							upload_date,
							is_active";
				
				$values="'".$id."',
						'".$data[file_name]."',
						'".$data[reason]."',
						'".$data[upload_date]."',
						'Y'";
				
				$this->insertRec($table,$fieldname,$values);
			}
		}
		elseif($mode == 'edit'){
			if($id != ''){
			}
		}
		elseif($mode == 'del'){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintInvestigationOperation($data, $mode='add', $id){
		//$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_INVESTIGATION";
		$res_data = array();
		
		if($mode == "add"){
			if($id != ''){
				for($i = 0; $i < count($data['comments']); $i++){
				    $newfilename = rand();
				    $filename = basename($_FILES['investigation_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);

				    if(!move_uploaded_file($_FILES['investigation_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = '';
					$file_ext = '';
				    } 
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname="complaint_id,
						comments,
						comments_by,
						comments_date,
						is_active,
						file_name";
				    $values="'".$id."',
						    '".$data['comments'][$i]."',
						    '".$data['comments_by'][$i]."',
						    '".time()."',
						    'Y',
						    '".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);

				    

				}
			}
		}
		elseif($mode == 'edit'){
		      if($id != ''){
			  $condition = " where complaint_id='$id'";
			  
			  $prob_data = $this->select_result_set($table,''," where complaint_id='".$id."'", ' investigation_id ');
			  $existing = array();
			  for($j = 0; $j < count($prob_data); $j++){
			      $existing[] = $prob_data[$j]['investigation_id'];
			  }

			  for($i = 0; $i < count($data['investigation_id']); $i++){
				if (in_array((int)$data['investigation_id'][$i], $existing)) {
				    /** ****************************************************** **/
				    /**          UPDATE Adverse OF THE COMPLAINT SECTION       **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['investigation_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    if(!move_uploaded_file($_FILES['investigation_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    if($data['investigation_hiddFile'][$i] == 0){
					/** Uploading file while updating **/
					$fields = array(
						    "comments" ,
						    "comments_by",
						    "file_name"
						  );
					$values = array(
						    "'".$data['comments'][$i]."'",
						    "'".$data['comments_by'][$i]."'",
						    "'".$fPath."'"
						  );
				    }else{
					/** updating the problem of the complaint section **/
					$fields = array(
						    "comments" ,
						    "comments_by"
						  );
					$values = array(
						    "'".$data['comments'][$i]."'",
						    "'".$data['comments_by'][$i]."'"
						  );
				    }
				    $where = ' where investigation_id = \''.$data['investigation_id'][$i].'\'';
				    $this->modRec($table,$fields,$values,$where);
				} else {
				    /** ****************************************************** **/
				    /**        INSERT NEW Adverse OF THE COMPLAINT SECTION     **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['investigation_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    
				    if(!move_uploaded_file($_FILES['investigation_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname = "complaint_id,
						  comments,
						  comments_by,
						  comments_date,
						  is_active, 
						  file_name";
				    $values = "'".$id."',
					      '".$data['comments'][$i]."',
					      '".$data['comments_by'][$i]."',
					      '".time()."',
					      'Y', 
					      '".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);
				}
			    }
			    $del_arr = array_diff($existing, $data['investigation_id']);
			    if(is_array($del_arr) && count($del_arr) > 0){
				$this->deleteRec_updated($table, " where investigation_id IN(".implode(",",$del_arr).")");
			    }
		      }
		}
		elseif($mode == 'del'){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintProductBOMInfoOperation($data, $mode='add', $id){
		$table="$this->COMPLAINT_PRODUCT_BOM";
		$res_data = array();
		if($mode == "add"){
			if($id != ''){
				$product_id = $data['product_ID'];
				for($i = 0; $i < count($data['materialId']); $i++){
					$fieldname = "complaint_id,
						      product_id,
						      material_id,
						      material_name,
						      quantity,
						      unit_type_id,
						      is_active";
					$values = "'".$id."',
						  '".$product_id."',
						  '".$data['materialId'][$i]."',
						  '".$data['ingredients_strength'][$i]."',
						  '".$data['quantity'][$i]."',
						  '".$data['unitId'][$i]."',
						  'Y'";
					$this->insertRec($table,$fieldname,$values);
				}
				
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				/*
				SELECT b.product_bom_id, b.complaint_id, b.product_id, i.item, b.material_id, b.material_name, b.quantity, b.unit_type_id, cm.name
				FROM costbasis_master AS cm, complaint_product_bom AS b, item_master AS i
				WHERE 
				cm.id = b.unit_type_id AND i.id = b.product_id AND b.complaint_id =1
				*/
				$tbl = " costbasis_master AS cm, complaint_product_bom AS b, item_master AS i ";
				$where = " where cm.id = b.unit_type_id AND i.id = b.product_id AND complaint_id = '".$id."'";
				$res_data = $this->select_result_set($tbl,'',$where," b.product_bom_id, b.complaint_id, b.product_id, i.item, b.material_id, b.material_name, b.quantity, b.unit_type_id, cm.name");
			}
			else{
				die("no table id is given");
			}
		}
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}

	function complaintProductInfoOperation($data, $mode='add', $id){
		$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_PRODUCT_INFO";
		$res_data = array();
		
		if($mode == "add"){
			if($id != ''){
				
				$fieldname="complaint_id,
					name,
					class,
					class_other,
					item_no,
					quantity_of_contents,
					contents_unit,
					batch_code,
					batch_id,
					expiration_date,
					manufacture,
					manufacture_other,
					supplier,
					lot_no,
					date_received,
					date_mfd,
					date_filled,
					is_active";
				
				$values="'".$id."',
						'".$data[product]."',
						'".$data[category]."',
						'".$data[class_other]."',
						'".$data[item_no]."',
						'".$data[quantity_of_contents]."',
						'".$data[contents_unit]."',
						'".$data[batch]."',
						'".$data[batch_ID]."',
						'".strtotime(str_replace("-","/",$data[expiration_date]))."',
						'".$data[manufacture]."',
						'".$data[manufacture_other]."',
						'".$data[supplier]."',
						'".$data[lot_no]."',
						'".strtotime(str_replace("-","/",$data[date_received]))."',
						'".strtotime(str_replace("-","/",$data[date_mfd]))."',
						'".strtotime(str_replace("-","/",$data[date_filled]))."',
						'Y'";
				
				$this->insertRec($table,$fieldname,$values);
			}
		}
		elseif($mode == 'edit'){
			if($id != ''){
			    $fields = array(
					"name",
					"class",
					"class_other",
					"item_no",
					"quantity_of_contents",
					"contents_unit",
					"batch_code",
					"batch_id",
					"expiration_date",
					"manufacture",
					"manufacture_other",
					"supplier",
					"lot_no",
					"date_received",
					"date_mfd",
					"date_filled"
				      );
				
			    $values = array(
					  "'".$data[product]."'",
					  "'".$data[category]."'",
					  "'".$data[class_other]."'",
					  "'".$data[item_no]."'",
					  "'".$data[quantity_of_contents]."'",
					  "'".$data[contents_unit]."'",
					  "'".$data[batch]."'",
					  "'".$data[batch_ID]."'",
					  "'".strtotime(str_replace("-","/",$data[expiration_date]))."'",
					  "'".$data[manufacture]."'",
					  "'".$data[manufacture_other]."'",
					  "'".$data[supplier]."'",
					  "'".$data[lot_no]."'",
					  "'".strtotime(str_replace("-","/",$data[date_received]))."'",
					  "'".strtotime(str_replace("-","/",$data[date_mfd]))."'",
					  "'".strtotime(str_replace("-","/",$data[date_filled]))."'"
				      );
			    $where = " where complaint_id='".$id."'";
			    $this->modRec($table,$fields,$values,$where);
			}
		}
		elseif($mode == 'del'){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		//echo "<pre>";print_r($res_data);echo "</pre>";
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintResultOperation($data, $mode='add', $id){
		//$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_RESULT";
		$res_data = array();
		
		if($mode == "add"){
			if($id != ''){
				for($i = 0; $i < count($data['res_comments']); $i++){
				    $newfilename = rand();
				    $filename = basename($_FILES['result_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);

				    if(!move_uploaded_file($_FILES['result_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = '';
					$file_ext = '';
				    } 
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname="complaint_id,
							    res_comments,
							    res_commented_by,
							    res_commented_date,
							    is_active,
							    file_name";
				    
				    $values="'".$id."',
						    '".$data['res_comments'][$i]."',
						    '".$data['res_commented_by'][$i]."',
						    '".time()."',
						    'Y',
						    '".$fPath."'";
				    
				    $this->insertRec($table,$fieldname,$values);
				    
				}
			}
		}
		elseif($mode == "edit"){
			if($id != ''){
			    $condition = " where complaint_id='$id'";

			    $prob_data = $this->select_result_set($table,''," where complaint_id='".$id."'", ' result_id ');
			    $existing = array();
			    for($j = 0; $j < count($prob_data); $j++){
				$existing[] = $prob_data[$j]['result_id'];
			    }
			    
			    for($i = 0; $i < count($data['result_id']); $i++){
				if (in_array((int)$data['result_id'][$i], $existing)) {
				    /** ****************************************************** **/
				    /**          UPDATE RESULT  OF THE COMPLAINT SECTION       **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['result_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    if(!move_uploaded_file($_FILES['result_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    if($data['result_file_hiddFile'][$i] == 0){
					/** Uploading file while updating **/
					$fields = array(
						    "res_comments" ,
						    "res_commented_by",
						    "file_name"
						  );
					$values = array(
						    "'".$data['res_comments'][$i]."'",
						    "'".$data['res_commented_by'][$i]."'",
						    "'".$fPath."'"
						  );
				    }else{
					/** updating the problem of the complaint section **/
					$fields = array(
						    "res_comments" ,
						    "res_commented_by"
						  );
					$values = array(
						    "'".$data['res_comments'][$i]."'",
						    "'".$data['res_commented_by'][$i]."'"
						  );
				    }
				    $where = ' where result_id = \''.$data['result_id'][$i].'\'';
				    $this->modRec($table,$fields,$values,$where);
				} else {
				    /** ****************************************************** **/
				    /**        INSERT NEW PROBLEM OF THE COMPLAINT SECTION     **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['result_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    
				    if(!move_uploaded_file($_FILES['result_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname = "complaint_id,
						  res_comments,
						  res_commented_by,
						  res_commented_date,
						  is_active, 
						  file_name";
				    $values = "'".$id."',
					      '".$data['res_comments'][$i]."',
					      '".$data['res_commented_by'][$i]."',
					      '".time()."',
					      'Y', 
					      '".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);
				}
			    }
			    $del_arr = array_diff($existing, $data['result_id']);
			    if(is_array($del_arr) && count($del_arr) > 0){
				$this->deleteRec_updated($table, " where result_id IN(".implode(",",$del_arr).")");
			    }

			    





			}
		}
		elseif($mode == "del"){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintStatusOperation($data, $mode='add', $id){
		$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_STATUS";
		$res_data = array();
		
		if($mode == "add"){
			
			if($id != ''){
				$fieldname="status_name,
							is_active";
				
				$values="'".$data[status_name]."',
						'Y'";
				
				$this->insertRec($table,$fieldname,$values);
			}
		}
		elseif($mode == "edit"){
			if($id != ''){
			}
		}
		elseif($mode == "del"){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintProblemOperation($data, $mode='add', $id){
		//$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_PROBLEM";
		$res_data = array();
		
		if($mode == "add"){
			if($id != ''){
				for($i = 0; $i < count($data['problem_data']); $i++){
				    $newfilename = rand();
				    $filename = basename($_FILES['problem_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);

				    if(!move_uploaded_file($_FILES['problem_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    } 
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname = "complaint_id,
						    problem_data,
						    problem_report_by,
						    create_date,
						    is_active,
						    file_name";
			    
				    $values = "'".$id."',
						'".$data['problem_data'][$i]."',
						'".$data['problem_report_by'][$i]."',
						'".time()."',
						'Y',
						'".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);
				}
			}
		}
		elseif($mode == "edit"){
			if($id != ''){
			    $condition = " where complaint_id='$id'";

			    $prob_data = $this->select_result_set($table,''," where complaint_id='".$id."'", ' problem_id ');
			    $existing = array();
			    for($j = 0; $j < count($prob_data); $j++){
				$existing[] = $prob_data[$j]['problem_id'];
			    }

			    for($i = 0; $i < count($data['problem_id']); $i++){
				if (in_array((int)$data['problem_id'][$i], $existing)) {
				    /** ****************************************************** **/
				    /**          UPDATE PROBLEM OF THE COMPLAINT SECTION       **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['problem_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    if(!move_uploaded_file($_FILES['problem_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    if($data['problem_hiddFile'][$i] == 0){
					/** Uploading file while updating **/
					$fields = array(
						    "problem_data" ,
						    "problem_report_by",
						    "file_name"
						  );
					$values = array(
						    "'".$data['problem_data'][$i]."'",
						    "'".$data['problem_report_by'][$i]."'",
						    "'".$fPath."'"
						  );
				    }else{
					/** updating the problem of the complaint section **/
					$fields = array(
						    "problem_data" ,
						    "problem_report_by"
						  );
					$values = array(
						    "'".$data['problem_data'][$i]."'",
						    "'".$data['problem_report_by'][$i]."'"
						  );
				    }
				    $where = ' where problem_id = \''.$data['problem_id'][$i].'\'';
				    $this->modRec($table,$fields,$values,$where);
				} else {
				    /** ****************************************************** **/
				    /**        INSERT NEW PROBLEM OF THE COMPLAINT SECTION     **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['problem_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    
				    if(!move_uploaded_file($_FILES['problem_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname = "complaint_id,
						  problem_data,
						  problem_report_by,
						  create_date,
						  is_active, 
						  file_name";
				    $values = "'".$id."',
					      '".$data['problem_data'][$i]."',
					      '".$data['problem_report_by'][$i]."',
					      '".time()."',
					      'Y', 
					      '".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);
				}
			    }
			    $del_arr = array_diff($existing, $data['problem_id']);
			    if(is_array($del_arr) && count($del_arr) > 0){
				$this->deleteRec_updated($table, " where problem_id IN(".implode(",",$del_arr).")");
			    }
			}
		}
		elseif($mode == "del"){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}
	
	function complaintAdverseEventOperation($data, $mode='add', $id){
		//$data = $this->sanitizeData($data);
		$table="$this->COMPLAINT_ADVERSE_EVENT";
		$res_data = array();

		if($mode == "add"){
			if($id != ''){
				/** This code is done by Sajal: And commented By Indranil Basu 
				$fieldname="complaint_id,
							adv_eve_data,
							adv_eve_comm_by,
							adv_eve_date,
							is_active";
				
				$values="'".$id."',
						'".$data[adv_eve_data]."',
						'".$data[adv_eve_comm_by]."',
						'".time()."',
						'Y'";
				
				$this->insertRec($table,$fieldname,$values);
				*********************************************************** **/
				

				
				for($i = 0; $i < count($data['adv_eve_data']); $i++){
				    $newfilename = rand();
				    $filename = basename($_FILES['adv_eve_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    if(!move_uploaded_file($_FILES['adv_eve_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = '';
					$file_ext = '';
				    } 
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname="complaint_id,
						adv_eve_data,
						adv_eve_comm_by,
						adv_eve_date,
						is_active,
						file_name";
				
				    $values="'".$id."',
						'".$data['adv_eve_data'][$i]."',
						'".$data['adv_eve_comm_by'][$i]."',
						'".time()."',
						'Y',
						'".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);
				}
			}
		}
		elseif($mode == "edit"){
			if($id != ''){
			    $condition = " where complaint_id='$id'";

			    $adv_data = $this->select_result_set($table,''," where complaint_id='".$id."'", ' adv_eve_id ');
			    $existing = array();
			    for($j = 0; $j < count($adv_data); $j++){
				$existing[] = $adv_data[$j]['adv_eve_id'];
			    }
			    
			    for($i = 0; $i < count($data['adv_eve_id']); $i++){
				if (in_array((int)$data['adv_eve_id'][$i], $existing)) {
				    /** ****************************************************** **/
				    /**          UPDATE Adverse OF THE COMPLAINT SECTION       **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['adv_eve_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    if(!move_uploaded_file($_FILES['adv_eve_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    if($data['adv_eve_hiddFile'][$i] == 0){
					/** Uploading file while updating **/
					$fields = array(
						    "adv_eve_data" ,
						    "adv_eve_comm_by",
						    "file_name"
						  );
					$values = array(
						    "'".$data['adv_eve_data'][$i]."'",
						    "'".$data['adv_eve_comm_by'][$i]."'",
						    "'".$fPath."'"
						  );
				    }else{
					/** updating the problem of the complaint section **/
					$fields = array(
						    "adv_eve_data" ,
						    "adv_eve_comm_by"
						  );
					$values = array(
						    "'".$data['adv_eve_data'][$i]."'",
						    "'".$data['adv_eve_comm_by'][$i]."'"
						  );
				    }
				    $where = ' where adv_eve_id = \''.$data['adv_eve_id'][$i].'\'';
				    $this->modRec($table,$fields,$values,$where);
				} else {
				    /** ****************************************************** **/
				    /**        INSERT NEW Adverse OF THE COMPLAINT SECTION     **/
				    /** ****************************************************** **/
				    $newfilename = rand();
				    $filename = basename($_FILES['adv_eve_file']['name'][$i]);
				    $file_ext = substr($filename, strrpos($filename, '.') + 1);
				    
				    if(!move_uploaded_file($_FILES['adv_eve_file']['tmp_name'][$i], '/var/www/vhosts/oms.weeksandleo.com/httpdocs/uploads/files/complaint/'.$newfilename.".".$file_ext)){
					echo "<b>file not uploaded...</b>";
					$newfilename = "";
					$file_ext = "";
				    }
				    if(''!=$newfilename && ''!=$file_ext )
					$fPath = $newfilename.".".$file_ext;
				    else
					$fPath = '';
				    $fieldname = "complaint_id,
						  adv_eve_data,
						  adv_eve_comm_by,
						  adv_eve_date,
						  is_active, 
						  file_name";
				    $values = "'".$id."',
					      '".$data['adv_eve_data'][$i]."',
					      '".$data['adv_eve_comm_by'][$i]."',
					      '".time()."',
					      'Y', 
					      '".$fPath."'";
				    $this->insertRec($table,$fieldname,$values);
				}
			    }
			    $del_arr = array_diff($existing, $data['adv_eve_id']);
			    if(is_array($del_arr) && count($del_arr) > 0){
				$this->deleteRec_updated($table, " where adv_eve_id IN(".implode(",",$del_arr).")");
			    }
			    
			}
		}
		elseif($mode == "del"){
			if($id != ''){
			}
		}
		elseif($mode == "fetch"){
			if($id != ''){
				$where = "Where complaint_id = '".$id."'";
				$res_data = $this->select_result_set($table,'order by complaint_id',$where);
				//print_r($res_data);
			}
			else{
				die("no table id is given");
			}
		}
		
		if(!empty($res_data)){
			return $res_data;
		}
		else{
			return 1;
		}
	}

	function listComplaintHistory($comp_num="",$batch_code="",$status_id=""){
	    /*
	      SELECT complaint_data.*, taken.full_name as taken_by_name, managed.full_name as managed_by_name, qcby.full_name as qc_by_name, supervisor.full_name as plaint_supervisor_by_name
	      FROM 
	      complaint_data 

	      LEFT JOIN users_master taken
	      ON complaint_data.taken_by = taken.id

	      LEFT JOIN users_master managed
	      ON complaint_data.management_by = managed.id

	      LEFT JOIN users_master qcby
	      ON complaint_data.qc_by = qcby.id

	      LEFT JOIN users_master supervisor
	      ON complaint_data.plaint_supervisor_by = supervisor.id

	      LEFT JOIN users_master salesrep
	      ON complaint_data.sales_rep_by = salesrep.id

	      select_result_set($table_name,$orderby="",$where="",$select="*")
	    */

	    $str='';
	    if($comp_num != '')
		    $str .=" AND cd.comp_num like '".mysql_escape_string(trim($comp_num))."%'";
	    if($batch_code != '')
		    $str .=" AND batch_code like '".mysql_escape_string(trim($batch_code))."%'";
	    if($status_id != '')
		    $str .=" AND cd.status_id = '".mysql_escape_string(trim($status_id))."'";

	    $table =  "complaint_product_info AS pci, 
		       complaint_status as cs, ".$this->COMPLAINT_DATA ." as cd 
		      LEFT JOIN ".$this->USERS_MASTER." taken
		      ON cd.taken_by = taken.id

		      LEFT JOIN ".$this->USERS_MASTER." managed
		      ON cd.management_by = managed.id

		      LEFT JOIN ".$this->USERS_MASTER." qcby
		      ON cd.qc_by = qcby.id

		      LEFT JOIN ".$this->USERS_MASTER." supervisor
		      ON cd.plaint_supervisor_by = supervisor.id

		      LEFT JOIN ".$this->USERS_MASTER." salesrep
		      ON cd.sales_rep_by = salesrep.id";

	    $select = "pci.batch_code as batch_code, cd.*, cs.status_name as status_name, taken.full_name as taken_by_name, managed.full_name as managed_by_name, qcby.full_name as qc_by_name, supervisor.full_name as plaint_supervisor_by_name";
	    $where = " where pci.complaint_id = cd.complaint_id AND cs.status_id=cd.status_id ".$str;

	    $data = $this->select_result_set($table," ORDER BY cd.complaint_id ",$where,$select);
	    $this->result_obj = $data;
	}
}
?>
