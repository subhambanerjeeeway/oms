<?php
ob_start();
class common_class_function extends DB_Sql  {



   var $scramble1;      // 1st string of ASCII characters
   var $scramble2;      // 2nd string of ASCII characters
   var $errors;         // array of error messages
   var $adj;            // 1st adjustment value (optional)
   var $mod;            // 2nd adjustment value (optional)
   var $row_per_page=20;


/***********************     VARIABLE AGAINST PERTICULAR TABLE   **********************************/

var $BACK_LABEL="back_label";
var $BATCH_LABEL_ROLL_INFO="batch_label_roll_info";
var $BATCH_LABEL_INFO="batch_label_info";
var $BATCH_PRODUCTION_ROOM="batch_production_room";
var $BATCH_INVENTORY_QTY="batch_inventory_qty";
var $BATCH_STATUS_MASTER="batch_status_master";
var $BATCH_PACKAGE_INVENTORY_QTY="batch_package_inventory_qty";
var $BATCH_FINISH="batch_finish";
var $BATCH_MATERIAL_USAGE="batch_material_usage";

var $ADMIN_PREFERENCES="admin_preferences";

var $BOM="BOM";

var $COATING_MASTER="coating_master";
var $CALENDAR_EVENTS="calendar_events";
var $COLOR_MASTER="color_master";
var $COMPANY_INFO="company_info";
var $COSTBASIS_MASTER="costbasis_master";
var $CONSUMPTION_RATE="consumption_rate";

var $DELIVERY_BOX_CONDITION="delivery_box_condition";
var $DELIVERY_RECEIVER="delivery_receiver";

var $FINAL_BATCH_FINISH_QTY="final_batch_finish_qty";
var $FINAL_PRODUCTION_TEST="final_production_test";
var $FINAL_BATCH_MAT_INFO="final_batch_mat_info";
var $FLAVOR_MASTER="flavor_master";
var $FOB_MASTER="fob_master";
var $FORM_WHEN_RECEIVED_MASTER="frmwhnrecvd_master";

var $GENERAL_NOTES="general_notes";

var $INGREDIENT_MASTER="ingredient_master";
var $INDUCTION_TEST_MASTER="induction_test_master";
var $ITEM_MASTER="item_master";
var $ITEM_PACKAGE_TYPE="item_package_type";

var $LOCATION_ROOM="location_room";
var $LOCATION_ROOM_CATEGORY="location_room_category";
var $LEAD_TIME_BASIS_MASTER="leadtimebasis_master";

var $MANUFACTURER="manufacturer";
var $MATERIAL_CATEGORY_MASTER="material_category_master";
var $MATERIAL_INGREDIENT="material_ingredient";
var $MATERIAL_MASTER="material_master";
var $MATERIAL_RECEIVE="material_receive";
var $MATERIAL_RECEIVE_CASK="material_receive_cask";
var $MATERIAL_RECEIVE_QTY="material_receive_qty";
var $MATERIAL_TEST_MASTER="material_test_master";
var $MATERIAL_REFERENCE="material_reference";
var $MATERIAL_RECEIVE_SAMPLE="material_receive_sample";
var $MATERIAL_RECEIVE_STATUS_ID="material_receive_status_id";

var $ODOR_MASTER="odor_master";

var $PLAN_BATCH_BASIC_INFO="plan_batch_basic_info";
var $PLAN_BATCH_MATERIAL_INFO="plan_batch_material_info";
var $PLAN_BATCH_PACKING_MASTER="plan_batch_packing_master";
var $PLAN_BATCH_PACKED_MATERIAL_INFO="plan_batch_packed_material_info";
var $BATCH_FINAL_MATERIAL_LIST="batch_final_material_list";

var $PO_DELIVERY_RECEIVER="po_delivery_receiver";
var $PO_MATERIALS="po_materials";
var $PO_MATERIALS_TEMP="po_materials_temp";
var $PO_MATERIAL_RECEIVE="po_material_receive";
var $PO_STATUS="po_status";
var $PO_STATUS_MAPPING="po_status_mapping";

var $PRODUCTION_TEST_SIGNATURE="production_test_signature";
var $PRODUCT_MASTER="product_master";
var $PRE_PRODUCTION_TEST="pre_production_test";
var $PURCHASE_ORDER="purchase_order";

var $PACKAGED_BOM_MASTER="packaged_BOM_master";
var $PACKED_BOM_MATERIAL_INFO="packed_bom_material_info";


var $SHAPE_MASTER="shape_master";
var $SHIPMENT_METHOD="shipment_method";

var $TAB_MENU="tab_menu";

var $TEST_MASTER="test_master";
var $TEST_MATERIAL="test_material";
var $TEST_TYPE_MASTER="test_type_master";

var $UNIT_TYPES="unit_types";

var $VENDOR_MASTER="vendor_master";
var $VENDOR_MATERIALS="vendor_materials";
var $VENDORE_PRICING_MASTER="vendor_pricing_master";

var $WARE_HOUSE_ADDRESS="ware_house_address";

var $QC_BASIC_INFO="qc_basic_master";
var $QC_INGREDIENT_MASTER="qc_ingredient_master";
var $QC_SAMPLE_MASTER=" qc_sample_info";
var $QC_TEST_MASTER="qc_test_master";
var $QC_STATUS="qc_status";
var $QC_OTHER_INFO="qc_other_info";
var $QC_DEVIATION_INFO="qc_deviation_info";
var $QC_GENERAL_NOTE="qc_general_notes";
var $QC_MATERIAL_IMAGE="qc_material_image";

var $REFERANCE_MASTER="reference_master";
var $RACK="rack";
var $SHELF="shelf";
var $SLOT="slot";
var $SELF_SECTION_COLUMN="self_section_column";
var $ROOM_RACK_SHELF_SLOT="room_rack_shelf_slot";
var $USER_TYPE="user_type";
var $USERS_MASTER="users_master";
var $USER_PAGE_SECTION="user_page_section";
var $USER_TYPE_PERMISSION="user_type_permission";

// inventory location
var $INVENTORY_ROOM ="inventory_room";
var $INVENTORY_RACK ="inventory_rack";
var $INVENTORY_SECTION ="inventory_section";
var $INVENTORY_ROW ="inventory_row";
var $INVENTORY_COLUMN ="inventory_column";
var $INVENTORY_CELL ="inventory_cell";

// Complaint Report
var $COMPLAINT_DATA ="complaint_data";
var $COMPLAINT_FILES ="complaint_files";
var $COMPLAINT_ACCOUNT_INFO ="complaint_account_info";
var $COMPLAINT_INITIAL_REPORTER ="complaint_initial_reporter";
var $COMPLAINT_INVESTIGATION="complaint_investigation";
var $COMPLAINT_PRODUCT_INFO ="complaint_product_info";
var $COMPLAINT_RESULT ="complaint_result";
var $COMPLAINT_STATUS ="complaint_status";
var $COMPLAINT_ADVERSE_EVENT ="complaint_adverse_event";
var $COMPLAINT_PROBLEM ="complaint_problem";
var $COMPLAINT_PRODUCT_BOM = "complaint_product_bom";

//STOCK HISTORY
var $STOCK_HISTORY_MASTER = "stock_history_master";
var $STOCK_HISTORY_REASON = "stock_history_reason";


/**********************         END  ***************************************************/
/**********************   PRE DEFINED ERRORS *********************************/
var $ERROR_SAVE="Record saved successfully";
var $ERROR_RECEIVE="Received successfully";
var $ERROR_UPDATE="Record updated successfully";
var $ERROR_EMAIL_SEND="Send email successfully";
var $ERROR_GENERAL_NOTE="Note submitted successfully";
var $ERROR_PO_CANCEL="PO has been cancelled";
var $ERROR_IMAGE_FAILED="Image not uploaded";

var $ERROR_PDF_FAILED="PDF not uploaded";
var $ERROR_WRONG_FILE_TYPE="Wrong File Type. Please upload pdf, jpeg, jpg, gif file";
var $ERROR_PDF_SUCCESS="File uploaded successfully";

var $ERROR_IMAGE_SUCCESS="Image uploaded successfully";
var $ERROR_DELETE="Deleted successfully";
var $ERROR_IMG_DELETE="Image deleted successfully";
var $ERROR_IMG_SIZE="Image size will be maximum 2 MB";
var $ERROR_IMG_EXT="Image extension does not match(Extension will be jpg,jpeg,png,gif.)";
var $USER_EXIST="User name already exist.";
var $PO_CANCEL="This PO has been canceled.";
var $ERROR_EXIST="Record is already exist. Please try with another";
var $ERROR_ASSIGN="Material location has been successfully assigned";
var $ERROR_ADDED="Record is added successfully";
var $ERROR_UN_ASSIGN="Material location has been successfully un-assigned";
var $ERROR_BATCH_PLAN="Batch has been planned successfully";
var $ERROR_BATCH_UPDATE="Batch has been updated successfully";
var $ERROR_BATCH_CANCEL="Batch has been cancelled successfully";

var  $units=array();
var  $unit_types=array();

function generate_error($err)
{

	if($err==1)
	{
		$_SESSION['err']=$this->ERROR_UPDATE;
		return($this->ERROR_UPDATE);
	}

	if($err==2)
	{
		$_SESSION['err']=$this->ERROR_IMAGE_EXT;
		return($this->ERROR_IMAGE_EXT);
	}
	if($err==3)
	{
		$_SESSION['err']=$this->ERROR_SAVE;
		return($this->ERROR_SAVE);
	}
	if($err==4)
	{
		$_SESSION['err']=$this->ERROR_DELETE;
		return($this->ERROR_DELETE);
	}
	if($err==5)
	{
		$_SESSION['err']=$this->ERROR_IMG_DELETE;
		return($this->ERROR_IMG_DELETE);
	}
	if($err==6)
	{
		$_SESSION['err']=$this->ERROR_IMG_SIZE;
		return($this->ERROR_IMG_SIZE);
	}
	if($err==7)
	{
		$_SESSION['err']=$this->USER_EXIST;
		return($this->USER_EXIST);
	}
	if($err==9)
	{
		$_SESSION['err']=$this->PO_CANCEL;
		return($this->PO_CANCEL);
	}
	if($err==10)
	{
		$_SESSION['err']=$this->ERROR_EXIST;
		return($this->ERROR_EXIST);
	}
	if($err==11)
	{
		$_SESSION['err']=$this->ERROR_ASSIGN;
		return($this->ERROR_ASSIGN);
	}
	if($err==12)
	{
		$_SESSION['err']=$this->ERROR_ADDED;
		return($this->ERROR_ADDED);
	}
	if($err==13)
	{
		$_SESSION['err']=$this->ERROR_UN_ASSIGN;
		return($this->ERROR_UN_ASSIGN);
	}
	if($err==14)
	{
		$_SESSION['err']=$this->ERROR_BATCH_PLAN;
		return($this->ERROR_BATCH_PLAN);
	}
	if($err==15)
	{
		$_SESSION['err']=$this->ERROR_BATCH_UPDATE;
		return($this->ERROR_BATCH_UPDATE);
	}
	if($err==16)
	{
		$_SESSION['err']=$this->ERROR_BATCH_CANCEL;
		return($this->ERROR_BATCH_CANCEL);
	}
	if($err==17)
	{
		$_SESSION['err']=$this->ERROR_PDF_FAILED;
		return($this->ERROR_PDF_FAILED);
	}
	if($err==18)
	{
		$_SESSION['err']=$this->ERROR_WRONG_FILE_TYPE;
		return($this->ERROR_WRONG_FILE_TYPE);
	}
	if($err==19)
	{
		$_SESSION['err']=$this->ERROR_PDF_SUCCESS;
		return($this->ERROR_PDF_SUCCESS);
	}

}

 function common_class_function ()
   {
      // Each of these two strings must contain the same characters, but in a different order.
      // Use only printable characters from the ASCII table.
      // Do not use single quote, double quote or backslash as these have special meanings in PHP.
      // Each character can only appear once in each string.
      $this->scramble1 = '! #$%&()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[]^_`abcdefghijklmnopqrstuvwxyz{|}~';
      $this->scramble2 = 'f^jAE]okIOzU[2&q1{3`h5w_794p@6s8?BgP>dFV=m D<TcS%Ze|r:lGK/uCy.Jx)HiQ!#$~(;Lt-R}Ma,NvW+Ynb*0X';

      if (strlen($this->scramble1) <> strlen($this->scramble2)) {
         trigger_error('** SCRAMBLE1 is not same length as SCRAMBLE2 **', E_USER_ERROR);
      } // if

      $this->adj = 1.75;    // this value is added to the rolling fudgefactors
      $this->mod = 3;       // if divisible by this the adjustment is made negative

   } // constructor

   /* Set Cost Units to the system */

   function setCostUnits()
   {
      if(isset($_SESSION['cost_units']) && isset($_SESSION['cost_units_types']))
      {
	    $this->units=$_SESSION['cost_units'];
	    $this->unit_types=$_SESSION['cost_units_types'];
      }
      else
      {
	    $this->units=$this->select_result_set("$this->COSTBASIS_MASTER",""," order by unitType","*");
	    $this->unit_types=$this->select_result_set("$this->COSTBASIS_MASTER","","order by unitType","distinct unitType");
	    $_SESSION['cost_units']=$this->units;
	    $_SESSION['cost_units_types']=$this->unit_types;
      }
   }





	 /*function to convert value from one unit to another unit
	 * argument  1. value to be converted 2.From type 3.From unit 4.To type 5.To unit
	 * return converted value if they are of same type else return the value
	 *
	*/

	function getConversion($inputValue=0, $convertToType="Length", $convertTo="mt",$convertFromType="Length", $convertFrom="cm", $speficGravity='', $conversionFactor=0)
	{
	        $this->setCostUnits();
		/** Defining the conversion array **/
		$converterTypes = array();
		$converterTypesBaseUnits = array();
		foreach($this->unit_types as $v1)
		{
			$converterTypes[$v1['unitType']]=array();
			foreach($this->units as $v){
				if ($v1['unitType'] == $v['unitType']){
				$converterTypes[$v1['unitType']][$v['name']] = $v['factor'];
					if ($v['idMeasurement'] == "1"){
					$converterTypesBaseUnits[$v1['unitType']] = $v['name'];
					}
				}
			}
		}

		if($convertFromType == $convertToType && $convertFromType != "" && $convertToType != "" && $convertFrom != "" && $convertTo != "")
		{
			$outputValue = $inputValue * $converterTypes[$convertToType][$convertTo] / $converterTypes[$convertFromType][$convertFrom];
			if($conversionFactor > 0) {
				$outputValue = ($outputValue*$conversionFactor);
			}
		}
		elseif(($convertFromType=="Volume" && $convertToType=="Weight") || ($convertFromType=="Weight" && $convertToType=="Volume"))
		{
			if($convertFromType=="Volume" && $convertToType=="Weight")
			{
				$inputValue=$inputValue * ($converterTypes["Volume"][$converterTypesBaseUnits["Volume"]] / $converterTypes["Volume"][$convertFrom]);
				$outputValue = ($conversionFactor > 0) ? ($inputValue*$conversionFactor) : ($inputValue*$speficGravity);
        $outputValue= $outputValue * $converterTypes["Weight"][$convertTo];
			}
			elseif($convertFromType=="Weight" && $convertToType=="Volume")
			{
				$inputValue=$inputValue * $converterTypes["Weight"][$converterTypesBaseUnits["Weight"]] / $converterTypes["Weight"][$convertFrom];
				$outputValue = ($conversionFactor > 0) ? ($inputValue/$conversionFactor) : ($inputValue/$speficGravity);
				$outputValue= $outputValue * $converterTypes["Volume"][$convertTo];
			}
		}
		else
		{
			if($convertFromType =="Weight" && $convertToType == "Length")
				{
				    $outputValue = ($conversionFactor > 0) ?  ($inputValue/$conversionFactor) : ($inputValue/$speficGravity);
				}
			elseif($convertFromType == "Length" && $convertToType == "Weight"){
				    $outputValue = ($conversionFactor > 0) ? ($inputValue*$conversionFactor) : ($inputValue*$speficGravity) ;

				}
		}
		return $outputValue;
	}

	function getUnitName($id)
	{
		$unit=$this->select_single_rs("$this->COSTBASIS_MASTER as cbm","name","
		WHERE cbm.id='".$id."'ORDER BY cbm.id DESC","");
		return $unit[0];
	}
	function getUnitTypeName($id)
	{
		$unit=$this->select_single_rs("$this->COSTBASIS_MASTER as cbm","unitType","
		WHERE cbm.id='".$id."'ORDER BY cbm.id DESC","");
		return $unit[0];
	}

function encrypt ($key, $source, $sourcelen=0)
{
    $this->errors = array();

    $fudgefactor = $this->_convertKey($key);
    if ($this->errors) return;
    if (empty($source)) {
         $this->errors[] = 'No value has been supplied for encryption';
         return;
      } // if
   while (strlen($source) < $sourcelen) {
         $source .= ' ';
      } // while
    $target  = NULL;
    $factor2 = 0;
    for ($i = 0; $i < strlen($source); $i++) {
 		 $char1 = substr($source, $i, 1);
         $num1 = strpos($this->scramble1, $char1);
         if ($num1 === false) {
            $this->errors[] = "Source string contains an invalid character ($char1)";
            return;
         } // if
    $adj = $this->_applyFudgeFactor($fudgefactor);
    $factor1 = $factor2 + $adj;
    $num2    = round($factor1) + $num1;
    $num2    = $this->_checkRange($num2);
    $factor2 = $factor1 + $num2;
	$char2 = substr($this->scramble2, $num2, 1);
    $target .= $char2;
     } // for

      return $target;

} // encrypt

function _convertKey ($key)
   {
      if (empty($key)) {
         $this->errors[] = 'No value has been supplied for the encryption key';
         return;
      } // if

      $array[] = strlen($key);
	  $tot = 0;
      for ($i = 0; $i < strlen($key); $i++) {

         $char = substr($key, $i, 1);
         $num = strpos($this->scramble1, $char);
         if ($num === false) {
            $this->errors[] = "Key contains an invalid character ($char)";
            return;
         } // if

         $array[] = $num;
         $tot = $tot + $num;


      } // for

      $array[] = $tot;

      return $array;

} // _convertKey
function _applyFudgeFactor (&$fudgefactor)
{
      $fudge = array_shift($fudgefactor);
      $fudge = $fudge + $this->adj;
      $fudgefactor[] = $fudge;

      if (!empty($this->mod)) {           // if modifier has been supplied
         if ($fudge % $this->mod == 0) {  // if it is divisible by modifier
            $fudge = $fudge * -1;         // reverse then sign
         } // if
      } // if
	return $fudge;

} // _applyFudgeFactor
function _checkRange ($num)
{
    $num = round($num);
    $limit = strlen($this->scramble1);
    while ($num >= $limit) {
         $num = $num - $limit;
      } // while
     while ($num < 0) {
         $num = $num + $limit;
      } // while
    return $num;

} // _checkRange

function decrypt ($key, $source)
   {

      $this->errors = array();

      $fudgefactor = $this->_convertKey($key);
      if ($this->errors) return;
      if (empty($source)) {
         $this->errors[] = 'No value has been supplied for decryption';
         return;
      } // if

      $target  = NULL;
      $factor2 = 0;
      for ($i = 0; $i < strlen($source); $i++) {
         $char2 = substr($source, $i, 1);
         $num2  = strpos($this->scramble2, $char2);
         if ($num2 === false) {
            $this->errors[] = "Source string contains an invalid character ($char2)";
            return;
         } // if
         $adj = $this->_applyFudgeFactor($fudgefactor);
         $factor1 = $factor2 + $adj;

         $num1    = $num2 - round($factor1);        // generate offset for $scramble1
          $num1    = $this->_checkRange($num1);      // check range

         $factor2 = $factor1 + $num2;               // accumulate in $factor2

         $char1 = substr($this->scramble1, $num1, 1);
         $target .= $char1;

      } // for

      return rtrim($target);

} // decrypt
function validate_login()
{
	$where="where loginname='".$_POST["username"]."' and is_active='1'";
	$rs=$this->select_single_rs("$this->USERS_MASTER","*",$where);

	if($this->decrypt("kunal",$rs["password"])==$_POST["pass"] && $_POST["username"]==$rs["loginname"])
	{
		$_SESSION["is_admin_or_not"]=$rs["is_admin"];
		$_SESSION["logged_in_user_name"]=$rs["full_name"];
		$_SESSION["logged_in_user_designation"]=$rs["designation"];
		return 1;
	}else{
		return 0;
	}

}
function validate_password()
{
	$where="where id='".$_POST["userid"]."' and is_active='1'";
	$rs=$this->select_single_rs("$this->USERS_MASTER","*",$where);

	if($this->decrypt("kunal",$rs["password"])==$_POST["pass"] && $_POST["userid"]==$rs["id"])
	{
		$_SESSION["is_admin_or_not"]=$rs["is_admin"];
		$_SESSION["logged_in_user_name"]=$rs["full_name"];
		$_SESSION["logged_in_user_designation"]=$rs["designation"];
		return 1;
	}else{
		return 0;
	}

}
function getLoginName($userId)
{
	$where="where id='".$userId."' and is_active='1'";
	$rs=$this->select_single_rs("$this->USERS_MASTER"," id, loginname ",$where);

	if($userId==$rs["id"])
	{
		return $rs['loginname'];
	}else{
		return '';
	}

}
/******************************** END  **************************************/
/***********************    GET LETTERS IN ARRAY  ***********************************/
/**************************   ERROR VALUES   **************************/

/***************************/

function get_english_letter($type)
{

	$count=0;
	if($type=="lowerCase"){
		for($i=97;$i<=122;$i++)
		{
			$getLetter[$count]=chr($i);
			$count++;
		}
	}else{
		for($i=65;$i<=90;$i++)
		{
			$getLetter[$count]=chr($i);
			$count++;
		}
	}
	return $getLetter;
}
/**************************************************************************/

function insertRec($table,$fields,$values) {

	global $err;

	if($table != "" && $fields != "" && $values != "") {
				$query = "INSERT INTO ".$table."(".$fields.") VALUES(".$values.")";

				$this->query($query);
				if(mysql_affected_rows() > 0) {

					Return mysql_insert_id();
				}else{

					Return 0;
				}
	}else{
		Return 0;
	}
}
function deleteRec($table,$fields_name,$values) {
	global $err;
	if($table != "" && $fields_name != "" & $values != "") {
				$query = "DELETE FROM ".$table." WHERE ".$fields_name."='".$values."'";
				$this->query($query);
	}
}

function deleteRec_updated($table,$condition) {
	global $err;
	if($table != "" && $condition != "") {
				$query = "DELETE FROM ".$table." ".$condition;
				$this->query($query);
	}
}
function updateRec($table,$fields,$values,$cond_val,$field_name) {
	global $err;
	if($table != "" && $fields != "" & $values != "") {
	$count=count($fields);
	$query = "UPDATE ".$table." SET $fields[0]=$values[0]";

	for($i=1;$i<$count;$i++)
	{
	  $query .=", $fields[$i]=$values[$i]";
	}

	$query=$query." WHERE $field_name='".$cond_val."'";

				$this->query($query);
	}
}

function modRec($table,$fields,$values,$where) {
	global $err;
	if($table != "" && $fields != "" & $values != "") {
	$count=count($fields);
	$query = "UPDATE ".$table." SET $fields[0]=$values[0]";
	for($i=1;$i<$count;$i++)
	{
	 $query .=", $fields[$i]=$values[$i]";
	}
	$query=$query." ".$where;

	$this->USER_ID=$this->query($query);
	}
}

function select_cond($table_name,$cond_val,$cond_field)
{
    /* No empty queries, please, since PHP4 chokes on them. */
	if($table_name!=""){
	  $Query_user="select * from ".$table_name." where ".$cond_field."='".$cond_val."'";
	 }
    if ($this->Debug)
      printf("Debug: query = %s<br>\n", $Query_user);

    $this->USER_ID = $this->query($Query_user);
    /*$this->Row   = 0;
    $this->Errno = mysql_errno();
    $this->Error = mysql_error();*/
    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
	return $this->USER_ID;
}

function select_table($table_name)
{
    /* No empty queries, please, since PHP4 chokes on them. */
	if($table_name!=""){
	  $Query_user="select * from ".$table_name;
	 }
    if ($this->Debug)
      printf("Debug: query = %s<br>\n", $Query_user);

    $this->USER_ID = $this->query($Query_user);
    /*$this->Row   = 0;
    $this->Errno = mysql_errno();
    $this->Error = mysql_error();*/
    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
	return $this->USER_ID;
}

function select_single_rs($table_name,$field_name="*",$where="")
{
    /* No empty queries, please, since PHP4 chokes on them. */
	if($table_name!=""){
	  $Query_user="select ".$field_name." from ".$table_name." ".$where;
	 }
	//echo $Query_user;exit();
    if ($this->Debug)
      printf("Debug: query = %s<br>\n", $Query_user);

    $this->USER_ID = $this->query($Query_user);
    /*$this->Row   = 0;
    $this->Errno = mysql_errno();
    $this->Error = mysql_error();*/
    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
	//return $this->USER_ID;

	$result_set=mysql_fetch_array($this->USER_ID);
	//$result_set=$res[$field_name];
	if(!empty($result_set)) {
	return $result_set;
	}else{
	 return 0;
	}
}

function select_result_set($table_name,$orderby="",$where="",$select="*", $limitStart = '', $limitEnd = '')
{

    $result_set=array();

    if($table_name!=""){
	$Query_user=($where!=""?"select ".$select." from ".$table_name." ".$where." ".$orderby:"select ".$select." from ".$table_name." ".$orderby);
    }

    if((int)$limitStart >= 0 && (int)$limitEnd > 0){
	$Query_user .= " LIMIT $limitStart, $limitEnd ";
    }

    
    if ($this->Debug)
	printf("Debug: query = %s<br>\n", $Query_user);

    $this->USER_ID = $this->query($Query_user);

    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
    while($res=mysql_fetch_array($this->USER_ID))
    {
	$result_set[]=$res;
    }
    if(!empty($result_set))
    {
	return $result_set;
    }else{
	return 0;
	}
	
}


function select_max_rs($table_name,$field_name,$where="")
{
    /* No empty queries, please, since PHP4 chokes on them. */
	if($table_name!=""){
	  $Query_user="select max(".$field_name.") as maxval from ".$table_name." ".$where;
	 }
	 //echo $Query_user;
    if ($this->Debug)
      printf("Debug: query = %s<br>\n", $Query_user);

    $this->USER_ID = $this->query($Query_user);
    /*$this->Row   = 0;
    $this->Errno = mysql_errno();
    $this->Error = mysql_error();*/
    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
	//return $this->USER_ID;
	$res=mysql_fetch_array($this->USER_ID);
	$result_set=$res['maxval'];
	if(!empty($result_set)) {
	return $result_set;
	}else{
	 return 0;
	}
}

/***********************************   FOR   PAGINATION ONLY***********/
function select_user_limit($start,$toshow,$table_name,$order="",$fields="*")
{
    /* No empty queries, please, since PHP4 chokes on them. */

	  $Query_user="select ".$fields." from ".$table_name." ".$order." LIMIT $start,$toshow";
    if ($this->Debug)
      printf("Debug: query = %s<br>\n", $Query_user);

    $this->USER_ID = $this->query($Query_user);
    /*$this->Row   = 0;
    $this->Errno = mysql_errno();
    $this->Error = mysql_error();*/
    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
	//return $this->USER_ID;
	while($res=mysql_fetch_array($this->USER_ID))
	{
		$result_set[]=$res;
	}
	if(!empty($result_set))
	{ return $result_set;
	}else{
	  return 0;
	}
}

function select_num_rows($table_name,$orderby="",$where="",$select="*")
{
     $result_set=array();

  if($table_name!=""){
  	 $Query_user=($where!=""?"select ".$select." from ".$table_name." ".$where." ".$orderby:"select ".$select." from ".$table_name." ".$orderby);
	 }
    if ($this->Debug)
      printf("Debug: query = %s<br>\n", $Query_user);
    //echo $Query_user;
    $this->USER_ID = $this->query($Query_user);
    /*$this->Row   = 0;
    $this->Errno = mysql_errno();
    $this->Error = mysql_error();*/
    if (!$this->USER_ID) {
      $this->halt("Invalid SQL: ".$Query_user);
    }

    # Will return nada if it fails. That's fine.
	$res=mysql_num_rows($this->USER_ID);
	//die();
	if(!empty($res))
	{ return $res;
	}else{
	  return 0;
	}
}
//***********************************************     FUNCTION TO GENERATE DATE TIME STAMP IN DD-MM-YYYY*/

function generate_date($date)
{
    $dateForm=explode("-",$date);


	if(!$dateForm[1] && !$dateForm[2])
	{
		$dateForm=explode("/",$date);
		$dateForm1=$dateForm[1]."-".$dateForm[0]."-".$dateForm[2];
	}else{

		$dateForm1=$dateForm[1]."-".$dateForm[0]."-".$dateForm[2];
	}

	$date_from1=mktime(0, 0, 0, $dateForm[0], $dateForm[1], $dateForm[2]);
	//echo $dateForm[0]."-".$dateForm[1]."-".$dateForm[2];die();
	//echo strtotime($dateForm); die();
	return $date_from1;
}

function upload_file($field_name,$upload_dir,$type_array,$file_name)
{
	global $_FILES;

	if(empty($_FILES[$field_name]['name'])) return true;
	$type=explode("/",$_FILES[$field_name]['type']);
	$file_dest=$upload_dir."/".$file_name.".".$type[1];
	$file_tmp=$_FILES[$field_name]['tmp_name'];
    $file_type=$_FILES[$field_name]['type'];
	$new_name=$file_name.".".$type[1];

	if(!in_array($file_type,$type_array))
	{
		$this->errors[]="File Type ".$file_type." is not supported";
		return false;
	}

	if(!move_uploaded_file($file_tmp,$file_dest))
	{
		$this->errors[]="Cannot copy image to the destination.Please check permission";

		return false;
	}
	else
	{
		$path = $file_dest;
		$user_name = "projects";

// Set the user
		chown($path, $user_name);
		return $new_name;

	}
}

	function mailit($email , $name , $from_name , $from ,$subject , $msg,$bcc="")
	{

		$mail = new PHPMailer;

		//$mail->Sender = $from_name."<".$from.">";
		//$mail->Sendmail = "/usr/sbin/sendmail";
	        $mail->SMTPDebug = 0;
		$mail->IsSMTP();
//    		$mail->Host     = "smtp.mailgun.org";
//		$mail->Port     = "465";
//		$mail->SMTPSecure = 'ssl';
//		$mail->SMTPAuth = true;
//		$mail->Username = "oms@outgoingmailserver.net";
//		$mail->Password = "7~tr{q(V,G";

	        $mail->Host     = "smtp.mailgun.org";
		$mail->Port     = "465";
		$mail->SMTPSecure = 'ssl';
		$mail->SMTPAuth = true;
		$mail->Username = "oms@weeksandleo.com";
		$mail->Password = "7~tr{q(V,G";

		if(!empty($bcc))
		$mail->AddBCC($bcc);
		$mail->From = $from;
		$mail->FromName = $from_name;
		$mail->Subject = $subject;
		$mail->Body    = stripslashes($msg);
		//$mail->AltBody = stripslashes($tpl_message);
		$mail->IsHTML(true);
		$mail->AddAddress($email , $name);

		if(!$mail->Send())
		{
			echo "Mailer error: " . $mail->ErrorInfo;

			exit;
		}

		$mail->ClearAllRecipients();

	}

	function sort_pagination_array($data,$order_by_field,$order)
	{
		if(!empty($order_by_field)){
			$new_data=array();

			foreach($data as  $key=>$value)
			{
				$sort[$key]=$value[$order_by_field];
			}

			$asc_desc=($order=="asc"?SORT_ASC:SORT_DESC);
			array_multisort($sort,$asc_desc,$data);
		}
		return($data);
	}
	function checkRecordExist($table_name,$field_name_array,$field_values_array)
	{
		$query="SELECT * FROM ".$table_name." WHERE 1";

		for($i=0;$i<count($field_name_array);$i++)
		{
			$query .=" AND ".$field_name_array[$i]."='".$field_values_array[$i]."'";
		}


		if ($this->Debug)
		printf("Debug: query = %s<br>\n", $query);

		$this->USER_ID = $this->query($query);

		if (!$this->USER_ID)
		{
			$this->halt("Invalid SQL: ".$query);
		}

		$rsquery=$this->query($query);
		if(mysql_num_rows($rsquery)>0)
		return 1;
		else
		return 0;

	}
	function escapeSingleQuatation($string)
	{
		$phrase=$string;
		$healthy=array("'");
		$yummy=array("''");
		$newphrase=str_replace($healthy,$yummy,$phrase);
		return $newphrase;
	}
	protected function sanitizeData( $values ){

		if(is_array($values)){
			$ret_array = array();
			while(list($k, $val)= each($values)){

				$data[$k] =  mysql_escape_string( $val );
			}
			$ret_array = $data;
		}
		else{
			$ret_array =  mysql_escape_string( $values );
		}

		return $ret_array;
	}
}

?>


<?php
/**
 * File: $Id: breadcrumb.inc.php, 2009/04/24
 * -----------------------------------------------------------------------
 * Purpose of file: Show the directories and their links in path form
 *                  Home > Firstdir > Seconddir > Etc > filename.php
 * Information: If you use this script please contact me with a url or
 *              product information plus the product :) and please keep
 *              all header information intact. Cheers!

 * -----------------------------------------------------------------------

 */

class breadcrumb extends common_class_function {

  function show_breadcrumb() {
    /*$sql="select * from user_page_section where section_name='".$file_name."' or add_page='".$file_name."' or edit_page='".$file_name."' or delete_page='".$file_name."'";
	$rs_query=mysql_query($sql);
	$rs=mysql_fetch_array($rs_query);*/
  	$file_name=$_SERVER['SCRIPT_NAME'];
  	$file_explode=explode("/",$file_name);
  	$length=count($file_explode);
  	$file_name=$file_explode[$length-1];
  	$rs=$this->select_single_rs("user_page_section","*","where section_name='".$file_name."' or add_page='".$file_name."' or edit_page='".$file_name."' or delete_page='".$file_name."'");

    return $rs["fieldset"]." > ";
  }

}

?>
