<?php
class qc extends common_class_function{  

	var  $last_insert_id=0;
	var  $po_id=null;
	var  $material_code=null;
	var  $basicInfo=array();
	var  $qc_others_info=array();
	var  $material_item_info=array();
	var  $vendor_id=null;
	var  $vendor_info=array();
	var  $ingredient_info=array();
	var  $sample_info_detail=array();
	var  $sample_info=array();
	var  $qc_status_info=array();
	var  $test_info=array();
	var  $upload_file_type=array("image/jpeg","pdf");
	var  $error=null;
	var  $mode=null;
	var  $qc_deviation_info=array();
	var  $material_reference_info=array();
	var  $materialImage = '';
	
	
	function qc($material_code=null,$mode="add",$vendor_id=null,$last_id=null) 
	{
		if($mode=="add")
		{
			$this->material_code=$material_code;
			$this->vendor_id=$vendor_id;
			$this->getBasicInfo($mode);
		}
		elseif($mode=="edit")
		{
			
			$this->material_code=$material_code;
			
			$this->last_insert_id=$last_id;
			$this->getBasicInfo($mode);
		}
	}
	
	/******************************   GET ALL QC INFORMATION  FOR ADD AND EDIT FORM  ********/
	function getBasicInfo($mode="add")
	{	
		if($mode=="add")
		{
			$table_name="$this->MATERIAL_RECEIVE as mr,$this->MATERIAL_MASTER mm,$this->VENDOR_MASTER as vm,$this->VENDOR_MATERIALS as vms";
			$field_name="vms.ing_per_txt1 as ing_active_txt1,vms.ing_per_txt2 as ing_active_txt2,mr.wl_item_no,mr.id as mrid,mr.date_received,mr.material_code,mr.lotno,vm.vendor_name,vm.id as vmid,mr.coa_date,mr.exp_date,mm.material_name,mm.id as mmid,mm.material_category_id,mr.bulk_expiration_date,mr.date_of_mfg,mr.mfg_date_not_specified,mr.exp_date_not_specified,mr.bulk_date_not_specified,mr.repackage_date_not_specified,mr.retest_date_not_specified,mr.retest_date,mr.repackage_date,mr.po_id";
			$where=" where mm.id=mr.material_master_id and vm.id=mr.vendor_id and vms.material_master_id=mm.id and vms.vendor_id=vm.id and mr.material_code='".$_REQUEST['code']."'";

			/*****************To fetch Delivery On Date From po_delivery***********/
			$basicInfoArray=$this->select_single_rs($table_name,$field_name,$where);
			if(!empty($basicInfoArray['delivery_receiver_id']))
			{
				$delivery_date=$this->select_result_set("$this->PO_DELIVERY_RECEIVER as pdr","","where pdr.id='".$basicInfoArray['delivery_receiver_id']."'","receive_date","");
				$basicInfoArray['date_delivery']=$delivery_date[0][0];
			}
			$this->basicInfo=$basicInfoArray;
			/*****************To fetch Delivery On Date From po_delivery***********/

			$table_name="$this->VENDOR_MASTER as vm";
			$field_name="vm.id as vmid,vm.vendor_name";
			$where=" where vm.id='".$this->vendor_id."'";
			$this->vendor_info=$this->select_single_rs($table_name,$field_name,$where);
			
			$this->vendor_id=$this->basicInfo['vmid'];
			$material_id=$this->basicInfo['mmid'];
			$material_receive_id=$this->basicInfo['mrid'];
			 
			/****************************    SELECT VENDOR MATERIAL ID FROM VENDOR_MATERIAL TABLE   ***/
			$table_name="$this->VENDOR_MATERIALS as vm";
			$field_name="vm.id as vmid,vm.image_path";
			$where=" where vm.vendor_id='".$this->vendor_id."' and vm.material_master_id='".$material_id."'";
			$material_vendor_id=$this->select_single_rs($table_name,$field_name,$where);
			//$_SESSION["material_image"]=$material_vendor_id['image_path'];
			$this->materialImage = $material_vendor_id['image_path'];
			$material_vendor_id=$material_vendor_id['vmid'];
			
			/*
			$qcImageSQL = $this->select_single_rs("$this->QC_MATERIAL_IMAGE","*"," where qc_id='".$_REQUEST['last_id']."'");
			
			if(isset($qcImageSQL['material_image'])){
			    $_SESSION["material_image"] = $qcImageSQL['material_image'];
			}*/
			//print_r($_SESSION);die();
			/***************************************************************************************/
			$this->material_reference_info=$this->select_result_set("$this->MATERIAL_REFERENCE mr,$this->REFERANCE_MASTER rm",""," where mr.reference_id=rm.id and mr.material_id='".$material_id."'","*");
			$table_name="$this->MATERIAL_INGREDIENT as mi,$this->INGREDIENT_MASTER as im";
			$field_name="mi.strength,mi.state,im.item,im.descr,mi.state,mi.id as miid,im.id as imidm";
			$where=" where mi.ingredient_id=im.id and mi.material_id='".$material_vendor_id."'";

			$this->ingredient_info=$this->select_result_set($table_name," order by LOWER(mi.state) ASC,im.item ",$where,$field_name);
			

			$table_name="$this->MATERIAL_RECEIVE_SAMPLE as mrs";
			$field_name="*";
			$where=" where mrs.material_receive_id='".$material_receive_id."'";
			$this->sample_info=$this->select_result_set($table_name,"",$where,$field_name);
			
			$this->material_item_info=$this->select_result_set("$this->MATERIAL_MASTER mm,$this->ITEM_MASTER im,$this->BOM bm"," order by im.item "," where bm.material_master_id=mm.id and bm.item_master_id=im.id and mm.id='".$material_id."'");

			$table_name="$this->TEST_MATERIAL as tmat,$this->TEST_MASTER as testmat,$this->TEST_TYPE_MASTER as ttmat";
			$field_name="ttmat.id as ttmatid,tmat.reference as tmatref,tmat.id as tmatid,tmat.spec,ttmat.name ttmatname,testmat.id as testmatid,testmat.test_name as testname,tmat.order_no";

			//$where=" where tmat.test_id=testmat.id and testmat.test_type_id=ttmat.id and tmat.material_id='".$material_id."'";
			$where=" where tmat.test_id=testmat.id and testmat.test_type_id=ttmat.id and tmat.material_id='".$material_id."' and tmat.vendor_id='".$this->vendor_id."'"; // added  and tmat.vendor_id='".$this->vendor_id."' to this condition. By Indranil Basu 2012-Feb-15

			$this->test_info=$this->select_result_set($table_name," order by tmat.order_no ",$where,$field_name);
		}
		elseif($mode=="edit")
		{
			$table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->QC_BASIC_INFO as qbi,$this->MATERIAL_RECEIVE as mr";
			
			$field_name="qbi.id as qbiid,mm.id as mmid,qbi.product_id,qbi.supplier_id,vm.id as vmid,qbi.qc_category,qbi.product_code as wl_item_no,qbi.received_date as date_received,qbi.material_code,qbi.lot_no as lotno,qbi.coa_date,mr.coa_image,mr.exp_date,mr.bulk_expiration_date,mr.date_of_mfg,qbi.grade,qbi.ref,mm.material_name,vm.vendor_name,qbi.qc_status,qbi.ing_active_txt1,qbi.ing_active_txt2,qbi.deviation,qbi.sample_test_type,qbi.resample_amt,qbi.resample_unit,qbi.perform_on,qbi.perform_by,qbi.sticker_pdf,qbi.deviation_log,qbi.deviation_log1,qbi.deviation_log2,mr.mfg_date_not_specified,mr.exp_date_not_specified,mr.bulk_date_not_specified,mr.repackage_date_not_specified,mr.retest_date_not_specified,mr.retest_date,mr.repackage_date,mr.po_id,mr.id as mrid,mr.delivery_receiver_id";
			
			$where=" where vm.id=qbi.supplier_id and mr.material_code=qbi.material_code and mm.id=qbi.product_id and qbi.id='".$this->last_insert_id."'";

			/*****************To fetch Delivery On Date From po_delivery***********/
			$basicInfoArray=$this->select_single_rs($table_name,$field_name,$where);
			
			if(!empty($basicInfoArray['delivery_receiver_id']))
			{
				$delivery_date=$this->select_result_set("$this->PO_DELIVERY_RECEIVER as pdr","","where pdr.id='".$basicInfoArray['delivery_receiver_id']."'","receive_date","");
				$basicInfoArray['date_delivery']=$delivery_date[0][0];
			}
			$this->basicInfo=$basicInfoArray;
			/*****************To fetch Delivery On Date From po_delivery***********/

			$material_id=$this->basicInfo['product_id'];
			$vendor_id=$this->basicInfo['supplier_id'];
			$selected_qc_id=$this->basicInfo['qc_status'];

			/****** Fetch deviation info for box1 ******/
			$this->qc_deviation_info=$this->select_result_set("$this->QC_DEVIATION_INFO"," order by id","where qc_id='".$this->last_insert_id."' and deviation_log='".$this->basicInfo['deviation_log']."'");

			/****** Fetch deviation info for box2 ******/			
			$this->qc_deviation_info_box2=$this->select_result_set("$this->QC_DEVIATION_INFO"," order by id","where qc_id='".$this->last_insert_id."' and deviation_log='".$this->basicInfo['deviation_log1']."'");

			/****** Fetch deviation info for box3 ******/
			$this->qc_deviation_info_box3=$this->select_result_set("$this->QC_DEVIATION_INFO"," order by id","where qc_id='".$this->last_insert_id."' and deviation_log='".$this->basicInfo['deviation_log2']."'");
			
		
			$this->qc_others_info=$this->select_single_rs("$this->QC_OTHER_INFO","*","where qc_basic_id='".$this->last_insert_id."'");

			$table_name="$this->VENDOR_MATERIALS as vm";
			$field_name="vm.id as vmid,vm.image_path";
			$where=" where vm.vendor_id='".$vendor_id."' and vm.material_master_id='".$material_id."'";
			$material_vendor_id=$this->select_single_rs($table_name,$field_name,$where);
			//$_SESSION["material_image"]=$material_vendor_id['image_path'];
			$material_vendor_id=$material_vendor_id['vmid'];
			$material_master_id=$material_id;
		      
			$qcImageSQL = $this->select_single_rs("$this->QC_MATERIAL_IMAGE","*"," where qc_id='".$_REQUEST['last_id']."'");
			
			if(isset($qcImageSQL['material_image'])){
			    //$_SESSION["material_image"] = $qcImageSQL['material_image'];
			    $this->materialImage = $qcImageSQL['material_image'];
			}

			/*if($selected_qc_id=="4")
			{	
				$table_name="$this->INGREDIENT_MASTER as im,$this->MATERIAL_INGREDIENT as mi left join $this->QC_INGREDIENT_MASTER as qim on (qim.material_ingr_id=mi.id and qim.qc_basic_id='".$this->last_insert_id."')";
				$field_name="mi.strength,mi.state,im.item,im.descr,mi.state,mi.id miid,qim.COA as coa,qim.deviation as qimdiv,im.id as imidm,qim.preform_by,qim.perform_on,qim.not_specified";
				$where=" where mi.ingredient_id=im.id and mi.material_id='".$material_vendor_id."'";
				$this->ingredient_info=$this->select_result_set($table_name," order by LOWER(mi.state) ASC,im.item ",$where,$field_name);
				

				$count_test_qc=$this->select_num_rows("$this->QC_TEST_MASTER",""," where qc_basic_id='".$this->last_insert_id."'");
				$table_name="$this->TEST_MASTER as testmat,$this->TEST_TYPE_MASTER as ttmat,$this->TEST_MATERIAL as tmat left join $this->QC_TEST_MASTER as qtm on (qtm.test_mat_id=tmat.id and qtm.qc_basic_id='".$this->last_insert_id."')";
				$field_name="ttmat.id as ttmatid,tmat.reference as tmatref,tmat.id as tmatid,tmat.spec,ttmat.name ttmatname,testmat.id as testmatid,testmat.test_name as testname,qtm.coa,qtm.coa_deviation as coadiv,qtm.normal_test,qtm.normal_deviation as modiv,qtm.preform_by,qtm.perform_on,tmat.order_no";
				
				//$where=" where tmat.test_id=testmat.id and testmat.test_type_id=ttmat.id and tmat.material_id='".$material_master_id."'";
				$where=" where tmat.test_id=testmat.id and testmat.test_type_id=ttmat.id and tmat.material_id='".$material_id."' and tmat.vendor_id='".$_REQUEST['vendor']."'";

				// start bad coding qc
				$this->test_info=$this->select_result_set($table_name," GROUP BY tmat.id ORDER BY tmat.order_no limit 0,".($count_test_qc)."",$where,$field_name);
				// end bad coding qc
			}
			else
			{ */
				$table_name="$this->QC_INGREDIENT_MASTER as qim";
				$field_name="qim.ingre_name as item,qim.strength,qim.state,qim.specifications,qim.COA as coa,qim.deviation as qimdiv,qim.material_ingr_id as miid,qim.material_ingr_id as imidm,qim.preform_by,qim.perform_on,qim.not_specified";
				$where=" where qim.qc_basic_id='".$this->last_insert_id."'";

				$this->ingredient_info=$this->select_result_set($table_name,"order by LOWER(qim.state) ASC",$where,$field_name);
				
				$table_name="$this->TEST_TYPE_MASTER as ttmat, $this->QC_TEST_MASTER as qtm";
				$field_name="ttmat.id as ttmatid,qtm.reference as tmatref,qtm.test_mat_id as tmatid,qtm.specifications as spec,ttmat.name ttmatname,qtm.test_name_id as testname,qtm.coa,qtm.coa_deviation as coadiv,qtm.normal_test,qtm.normal_deviation as modiv,qtm.preform_by,qtm.perform_on";
				
				/*$where=" where qtm.test_type_id=ttmat.id and qtm.qc_basic_id='".$this->last_insert_id."'
				GROUP BY tmatid ORDER BY ttmatname DESC";*/
				/* Fixing the query where sometimes qc_test_master.test_mat_id=0 and the groupby condition on tmatid is not relevent as it will always be unique */
				$where=" where qtm.test_type_id=ttmat.id and qtm.qc_basic_id='".$this->last_insert_id."' GROUP BY tmatid ORDER BY ttmatname DESC";
				
				$this->test_info=$this->select_result_set($table_name,"",$where,$field_name);
				
				//echo "<pre>";
				//print_r($this->test_info);die();
				
			//}

			/*******************************   MATERIAL REFERENCE INFO  ******************/
			$this->material_reference_info=$this->select_result_set("$this->MATERIAL_REFERENCE mr,$this->REFERANCE_MASTER rm",""," where mr.reference_id=rm.id and mr.material_id='".$material_id."'","*");
			
			/*****************************************************************************/
			
			
			$this->material_item_info=$this->select_result_set("$this->MATERIAL_MASTER mm,$this->ITEM_MASTER im,$this->BOM bm"," order by im.item "," where bm.material_master_id=mm.id and bm.item_master_id=im.id and mm.id='".$material_id."'");
			
			$table_name="$this->QC_STATUS as qs";
			$field_name="qs.id,qs.qc_status";
			$where=" where qs.id='".$selected_qc_id."'";
			$this->qc_status_info=$this->select_single_rs($table_name,$field_name,$where);
			
			
		    	$this->mode="display";
			
			
			$table_name="$this->QC_SAMPLE_MASTER";
			$field_name="qc_basic_id,material_receive_sample_id,Pkgs_to_Sample,Samples_Pkgs,Total_Samples,lab_visual";
			$where=" where qc_basic_id='".$this->last_insert_id."'";
			$this->sample_info=$this->select_result_set($table_name,"",$where,$field_name);	
		}
	}
	
   /************     END  	QC INFORMATION  FOR ADD AND EDIT FORM*************/
   function qc_deatil_status($qc_status)
   {
	$table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->QC_BASIC_INFO as qbi ,$this->QC_STATUS as qs,$this->MATERIAL_RECEIVE as mr LEFT JOIN $this->PO_DELIVERY_RECEIVER as pdr ON mr.delivery_receiver_id=pdr.id";

	$field_name="distinct qbi.id as qbiid,mm.id as mmid,vm.id as vmid,qbi.qc_category,qbi.product_code as wl_item_no,qbi.received_date as date_received,qbi.material_code,qbi.lot_no as lotno,qbi.coa_date,qbi.exp_date,qbi.grade,qbi.ref,mm.material_name,vm.vendor_name,qbi.modified_on,mr.date_received,mr.id as mrid,mr.po_id,mr.delivery_receiver_id,qs.qc_status,pdr.receive_date as date_delivery";
	
	$where=" where vm.id=qbi.supplier_id and mm.id=qbi.product_id and vm.id=mr.vendor_id and mm.id=mr.material_master_id and qs.id=qbi.qc_status and mr.material_code=qbi.material_code and qbi.qc_status='".$qc_status."' and mm.is_service_charges='N'";

	if(isset($_POST["txtPo"]) && !empty($_POST["txtPo"]))
		$where .=" and qbi.material_code like '%".mysql_real_escape_string($_POST["txtPo"])."%'";
	if(isset($_POST["vendor_idval"]) && !empty($_POST["vendor_idval"]))
		$where .=" and qbi.supplier_id='".mysql_real_escape_string($_POST["vendor_idval"])."'";
	if(isset($_POST["material_idval"]) && !empty($_POST["material_idval"]))
		$where .=" and qbi.product_id='".mysql_real_escape_string($_POST["material_idval"])."'";
	if(isset($_POST["search_material_id"]) && !empty($_POST["search_material_id"]))
		$where .=" and mm.id='".mysql_real_escape_string($_POST["search_material_id"])."'";


	$this->basicInfo=$this->select_result_set($table_name,"order by qbi.id desc",$where,$field_name);

	$basicInfoArray=$this->basicInfo;

	for($i=0;$i<count($basicInfoArray);$i++)
	{
		/************************************Getting location info*************************/
		$table_location="$this->INVENTORY_CELL as inc";
		$field_location="inc.qcid, inc.material_code, inc.roomid, inc.rackid, inc.rowid, inc.id, inc.is_available, inc.loc_id_num";
		$where_location=" where inc.qcid='".$basicInfoArray[$i]['qbiid']."'";

		$basicInfoArray[$i]['location']=$this->select_result_set($table_location,"",$where_location,$field_location);
		/************************************Getting location info*************************/	
	}

	$this->basicInfo=$basicInfoArray;
   
   }
   function qc_deatil_all()
   {
	$table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->QC_BASIC_INFO as qbi,$this->QC_STATUS as qs,$this->MATERIAL_RECEIVE as mr LEFT JOIN $this->PO_DELIVERY_RECEIVER as pdr ON mr.delivery_receiver_id=pdr.id";

	$field_name="distinct qbi.id as qbiid,mm.id as mmid,vm.id as vmid,qbi.qc_category,qbi.product_code as wl_item_no,qbi.received_date as date_received,qbi.material_code,qbi.lot_no as lotno,qbi.coa_date,qbi.exp_date,qbi.grade,qbi.ref,mm.material_name,vm.vendor_name,qbi.modified_on,mr.date_received,mr.id as mrid,mr.po_id,mr.delivery_receiver_id,qs.qc_status,pdr.receive_date as date_delivery";
	
	$where=" where vm.id=qbi.supplier_id and mm.id=qbi.product_id and vm.id=mr.vendor_id and mm.id=mr.material_master_id and qs.id=qbi.qc_status and mr.material_code=qbi.material_code
	and mm.is_service_charges='N'";

	if(isset($_POST["txtPo"]) && !empty($_POST["txtPo"]))
		$where .=" and qbi.material_code like '%".mysql_real_escape_string($_POST["txtPo"])."%'";
	if(isset($_POST["vendor_idval"]) && !empty($_POST["vendor_idval"]))
		$where .=" and qbi.supplier_id='".mysql_real_escape_string($_POST["vendor_idval"])."'";
	if(isset($_POST["material_idval"]) && !empty($_POST["material_idval"]))
		$where .=" and qbi.product_id='".mysql_real_escape_string($_POST["material_idval"])."'";
	if(isset($_POST["search_material_id"]) && !empty($_POST["search_material_id"]))
		$where .=" and mm.id='".mysql_real_escape_string($_POST["search_material_id"])."'";
		
		//echo "select ".$field_name." from ".$table_name." ".$where;


	$basicInfoArray=$this->select_result_set($table_name,"order by qbi.id desc",$where,$field_name);

	/*********************************Fetching pending*************************/
	$this->qc_deatil_pending();
	if(is_array($this->basicInfo) &&  !empty($this->basicInfo))
	{
		if(!is_array($basicInfoArray) && empty($basicInfoArray))
		{
			$basicInfoArray = array();
		}
		foreach($this->basicInfo as $pending)
		{
			array_push($basicInfoArray, $pending);
		}
	}
	/*********************************Fetching pending*************************/

	$this->basicInfo=$basicInfoArray;
   }	
   function qc_deatil_all_with_code($material_code)
   {
        $table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->QC_BASIC_INFO as qbi,$this->MATERIAL_RECEIVE as mr,$this->QC_STATUS as qs";

	$field_name="distinct qbi.id as qbiid,mm.id as mmid,vm.id as vmid,qbi.qc_category,qbi.product_code as wl_item_no,qbi.received_date as date_received,qbi.material_code,qbi.lot_no as lotno,qbi.coa_date,qbi.exp_date,qbi.grade,qbi.ref,mm.material_name,vm.vendor_name,qbi.modified_on,mr.date_received,mr.id as mrid,mr.po_id,mr.delivery_receiver_id,qs.qc_status";
	
	$where=" where vm.id=qbi.supplier_id and mm.id=qbi.product_id and vm.id=mr.vendor_id and mm.id=mr.material_master_id and qs.id=qbi.qc_status and mm.is_service_charges='N'";

	if(isset($material_code) && !empty($material_code))
	$where .=" and qbi.material_code='".$material_code."'"; 

	$this->basicInfo=$this->select_result_set($table_name,"order by qbi.id desc",$where,$field_name);
   
   }	
   function qc_deatil_pending()
   {
      
	 
	/***** Fix by Abhishek because Inprocess QC was also showing pending QC   *****/
	
	$table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->MATERIAL_RECEIVE as mr , $this->PO_DELIVERY_RECEIVER as pdr";

	$field_name="distinct mm.id as mmid,vm.id as vmid,mm.material_name,vm.vendor_name,mr.qc_status mrqc,mr.material_code,mr.date_received,mr.id as mrid,mr.po_id,mr.delivery_receiver_id,pdr.receive_date as date_delivery";
	
	$where=" where vm.id=mr.vendor_id and mm.id=mr.material_master_id and mr.qc_status < '2' and mr.delivery_receiver_id=pdr.id and mr.material_receive_status_id >= '3' and NOT EXISTS(SELECT qbi.material_code FROM qc_basic_master AS qbi WHERE qbi.material_code = mr.material_code) and mr.qc_material_or_not = 'Y' and mm.is_service_charges='N'";
	
	//echo "select ".$field_name." from ".$table_name." ".$where;

	
	if(isset($_POST["txtPo"]) && !empty($_POST["txtPo"]))
		$where .=" and mr.material_code like '%".mysql_real_escape_string($_POST["txtPo"])."%'";
	if(isset($_POST["vendor_idval"]) && !empty($_POST["vendor_idval"]))
		$where .=" and mr.vendor_id='".mysql_real_escape_string($_POST["vendor_idval"])."'";
	if(isset($_POST["material_idval"]) && !empty($_POST["material_idval"]))
		$where .=" and mr.material_master_id='".mysql_real_escape_string($_POST["material_idval"])."'";
	if(isset($_POST["search_material_id"]) && !empty($_POST["search_material_id"]))
		$where .=" and mm.id='".mysql_real_escape_string($_POST["search_material_id"])."'";
	
	$basicInfoArray=$this->select_result_set($table_name,"",$where,$field_name);
	
	$this->basicInfo=$basicInfoArray;

   }
   function new_qc_details()
   {
        $table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->MATERIAL_RECEIVE as mr";

	$field_name="mm.id as mmid,vm.id as vmid,mm.material_name,vm.vendor_name,mr.qc_status mrqc,mr.material_code,mr.date_received,mr.id as mrid,mr.po_id ";
	
	$where=" where vm.id=mr.vendor_id and mm.id=mr.material_master_id and mr.qc_status < '2' and mr.material_receive_status_id >= '3'";
	return($this->select_result_set($table_name,"",$where,$field_name));

   }
	
	/******************************   SAVE ALL QC INFORMATION  FOR ADD AND EDIT FORM  ********/
  	function saveQC($mode="add")
	{
		global $project_dir;
		global $_POST;
		$is_deviation=0;
		$material_received_dir=$project_dir."/uploads/images/qc";

		if($mode=="add")
		{
			$table="$this->MATERIAL_RECEIVE";
			$fieldname=array("qc_status");
			$values=array($_POST['qc_status']);
			$field_name="material_code";
			$cond_val=$_POST['mat_code'];
			//$this->updateRec($table,$fieldname,$values,$cond_val,$field_name);
			 
			$fieldname=array("material_receive_status_id");
			$values=array("6");
			$field_name="material_code";
			$cond_val=$_POST['mat_code'];
			//$this->updateRec($table,$fieldname,$values,$cond_val,$field_name);

			 if(isset($_POST['devEvents1']) && !empty($_POST['devEvents1']))
				$deviation=$_POST['txtDevLog'];
			 else
				$deviation="";

			 $table="$this->QC_BASIC_INFO";
			 $fieldname="qc_category,product_id,product_code,received_date,material_code,supplier_id,lot_no,coa_date,exp_date,grade,ing_active_txt1,ing_active_txt2,ref,qc_status,modified_by,modified_on,deviation,sample_test_type,resample_amt,resample_unit,perform_on,perform_by,deviation_log";
			 $values="'".$_POST['qc_category']."','".$_POST['mat_name']."','".$_POST['pro_code']."','".$_POST['rec_date']."','".$_POST['mat_code']."','".$_POST['vendor_id']."','".$_POST['lot_no']."','".$_POST['coa_date']."','".$_POST['exp_date']."','".$_POST['grade']."','".$_POST['txtActive1']."','".$_POST['txtActive2']."','".$_POST['checkbox1']."','".$_POST['qc_status']."','".$_SESSION['is-login']."','".time()."','".$_POST['qcMainDev']."','".$_POST['radRegular']."','".$_POST['txtResample']."','".$_POST['lab_sample_unit']."','".$_POST['sample_on']."','".$_POST['sample_by']."','".$deviation."'";
			
			$this->qc_id=$this->insertRec($table,$fieldname,$values);
			
			/** Start of QC Vendor Material Image */
			/** Indranil Basu **/
			$table_name="$this->VENDOR_MATERIALS as vm";
			$field_name="vm.id as vmid,vm.image_path";
			$where=" where vm.vendor_id='".$_POST['vendor_id']."' and vm.material_master_id='".$_POST['matIdForImage']."'";
			$material_vendor_sql = $this->select_single_rs($table_name,$field_name,$where);

			$material_image = $material_vendor_sql['image_path'];
			$material_vendor_id = $material_vendor_sql['vmid'];
			$this->insertRec("$this->QC_MATERIAL_IMAGE","qc_id, material_image","$this->qc_id,'$material_image'");
			/** End of QC Vendor Material Image */


			$table="$this->QC_DEVIATION_INFO";
			$fieldname="qc_id,date,record_of_events,investigation_by,approve,approved_by,approved_on";

			for($i=1;$i<=100;$i++)
			{
				if($_POST['devEvents'.$i])
				{
					$values="'".$this->qc_id."','".$_POST['devDate'.$i]."','".addslashes($_POST['devEvents'.$i])."','".$_POST['devInvestigation'.$i]."','".$_POST['devApprove'.$i]."','".$_POST['devApproveBy'.$i]."','".$_POST['devApproveOn'.$i]."'"; 
					$this->insertRec($table,$fieldname,$values);
				}
			}
			$table="$this->QC_OTHER_INFO";
			$fieldname="qc_basic_id,reserver_sample,note_book_number,page_number,release_sticker,reject_sticker,qc_sticker";
			$values="'".$this->qc_id."','".$_POST['chkReserve']."','".$_POST['txtLabNote']."','".$_POST['txtPageNumber']."','".$_POST['txtReleaseSticker']."','".$_POST['txtRejectedSticker']."','".$_POST['txtQCSticker']."'";

			$this->insertRec($table,$fieldname,$values);



			 $table_ingre="$this->QC_INGREDIENT_MASTER";
			 $fieldname_ingredient="qc_basic_id,material_ingr_id,ingre_name,strength,COA,state,not_specified,deviation,modified_by,modified_on,preform_by,perform_on";
			 
			
			
			for($i=0;$i<=$_POST['total_active'];$i++)
			{
				if($_POST['ingredent_item_active'.$i])
				{
					$values_ingredient="'".$this->qc_id."','".$_POST['mat_ingr_id'.$i]."','".$_POST['ingredent_item_active'.$i]."','".$_POST['ingredent_str_active'.$i]."','".$_POST['radiobutton_active'.$i]."','".$_POST['ingredent_state_active'.$i]."','".$_POST["all_chk_ing_active"]."','".$_POST['coadev_active'.$i]."','".$_SESSION['is-login']."','".time()."','".$_POST['txtIngPerformed_by_act'.$i]."','".$_POST['txtIngPerformed_on_act'.$i]."'";
					$this->insertRec($table_ingre,$fieldname_ingredient,$values_ingredient);
					if(!empty($_POST['coadev_active'.$i]))
					{
						$is_deviation=1;
					}
				}
				
			}

			
			for($i=0;$i<=$_POST['total_inactive'];$i++)
			{
				if($_POST['ingredent_item_inactive'.$i])
				{
					$values_ingredient="'".$this->qc_id."','".$_POST['mat_ingr_id_inactive'.$i]."','".$_POST['ingredent_item_inactive'.$i]."','".$_POST['ingredent_str_inactive'.$i]."','".$_POST['radiobutton_inactive'.$i]."','".$_POST['ingredent_state_inactive'.$i]."','".$_POST["all_chk_ing"]."','".$_POST['coadev_inactive'.$i]."','".$_SESSION['is-login']."','".time()."','".$_POST['txtIngPerformed_by'.$i]."','".$_POST['txtIngPerformed_on'.$i]."'";
					$this->insertRec($table_ingre,$fieldname_ingredient,$values_ingredient);

					if(!empty($_POST['coadev_inactive'.$i]))
					{
						$is_deviation=1;
					}
				}
				
			}

			for($i=0;$i<=$_POST['total_dietary'];$i++)
			{
				if($_POST['ingredent_item_dietary'.$i])
				{
					$values_ingredient="'".$this->qc_id."','".$_POST['mat_ingr_id_dietary'.$i]."','".$_POST['ingredent_item_dietary'.$i]."','".$_POST['ingredent_str_dietary'.$i]."','".$_POST['radiobutton_dietary'.$i]."','".$_POST['ingredent_state_dietary'.$i]."','".$_POST["all_chk_ing_dietary"]."','".$_POST['coadev_dietary'.$i]."','".$_SESSION['is-login']."','".time()."','".$_POST['txtIngPerformed_by_die'.$i]."','".$_POST['txtIngPerformed_on_die'.$i]."'";
					
					$this->insertRec($table_ingre,$fieldname_ingredient,$values_ingredient);
					if(!empty($_POST['coadev_dietary'.$i]))
					{
							$is_deviation=1;
					}
				}
			 
			}
			
			$table_sample="$this->QC_SAMPLE_MASTER";
			$fieldname_samples="qc_basic_id,material_receive_sample_id,Pkgs_to_Sample,Samples_Pkgs,Total_Samples,lab_visual";
			for($i=1;$i<=2;$i++)
			{
				$values_samples="'".$this->qc_id."','".$_POST['material_receive_sample_id'.$i]."','".$_POST['pkgs_to_sample'.$i]."','".$_POST['samples_pkgs'.$i]."','".$_POST['total_samples'.$i]."','".$_POST['exam_type'.$i]."'";
				
				$this->insertRec($table_sample,$fieldname_samples,$values_samples);
			}
			$table_test="$this->QC_TEST_MASTER";
			$fieldname_test="qc_basic_id,material_id,test_mat_id,test_type_id,test_name_id,specifications,reference,coa,coa_deviation,normal_test,normal_deviation,preform_by,perform_on,modified_by,modified_on";
			for($i=0;$i<=$_POST['total_test_type'];$i++)
			{
				$add_val=$i.$_POST['test_type'.$i];
				
				for($j=0;$j<=$_POST['total_test'];$j++)
				{
					$add_val=$j.$_POST['test_type'.$i];
					if($_POST['test_name'.$add_val])
					{
						$values_test="'".$this->qc_id."','".$_POST['mat_name']."','".$_POST['test_mat_id'.$add_val]."','".$_POST['test_type'.$i]."','".$_POST['test_name'.$add_val]."','".addslashes($_POST['test_spec'.$add_val])."','".$_POST['test_ref'.$add_val]."','".$_POST['coaacc'.$add_val]."','".$_POST['coadev'.$add_val]."','".$_POST['nom'.$add_val]."','".$_POST['ntdevv'.$add_val]."','".$_POST['txtTestPerform_by'.$add_val]."','".$_POST['txtTestPerform_on'.$add_val]."','".$_SESSION['is-login']."','".time()."'";
						//echo "<br>";
				
						$this->insertRec($table_test,$fieldname_test,$values_test);
						if(!empty($_POST['coadev'.$add_val]))
						{
							$is_deviation=1;
						}
						if(!empty($_POST['ntdevv'.$add_val]))
						{
							$is_deviation=1;
						}
					}
				}
			  
			}
		}
		else
		{
			$this->deleteRec_updated("$this->QC_INGREDIENT_MASTER"," where qc_basic_id=".$_POST['last_id']);
			$this->deleteRec_updated("$this->QC_SAMPLE_MASTER"," where qc_basic_id=".$_POST['last_id']);
			$this->deleteRec_updated("$this->QC_TEST_MASTER"," where qc_basic_id=".$_POST['last_id']);
			
			$table="$this->MATERIAL_RECEIVE";
			$fieldname=array("qc_status");
			$values=array($_POST['qc_status']);
			$field_name="material_code";
			$cond_val=$_POST['mat_code'];
			$this->updateRec($table,$fieldname,$values,$cond_val,$field_name);
			
			$fieldname=array("material_receive_status_id");
			$values=array($_POST['qc_status']);
			$field_name="material_code";
			$cond_val=$_POST['mat_code'];
			$this->updateRec($table,$fieldname,$values,$cond_val,$field_name);

			if(isset($_POST['devEvents1']) && !empty($_POST['devEvents1']))
			{
				$deviation=$_POST['txtDevLog'];
				
			}
			else
			{
				$deviation="";
			}
			 
			if(isset($_POST['box2devEvents1']) && !empty($_POST['box2devEvents1']))
			{
				$deviationBox2=$_POST['txtDevLog1'];
				
			}
			else
			{
				$deviationBox2="";
			}

			if(isset($_POST['box3devEvents1']) && !empty($_POST['box3devEvents1']))
			{
				$deviationBox3=$_POST['txtDevLog2'];
			}
			else
			{
				$deviationBox3="";
			}
		
			$table="$this->QC_BASIC_INFO";
			$fieldname=array("qc_category","product_id","product_code","received_date","material_code","supplier_id","lot_no","coa_date","exp_date","grade","ref","qc_status","modified_by","modified_on","ing_active_txt1","ing_active_txt2","deviation","sample_test_type","resample_amt","resample_unit","perform_on","perform_by","deviation_log","deviation_log1","deviation_log2");
			$values=array("'".$_POST['qc_category']."'","'".$_POST['mat_name']."'","'".$_POST['pro_code']."'","'".$_POST['rec_date']."'","'".$_POST['mat_code']."'","'".$_POST['vendor_id']."'","'".$_POST['lot_no']."'","'".$_POST['coa_date']."'","'".$_POST['exp_date']."'","'".$_POST['grade']."'","'".$_POST['checkbox1']."'","'".$_POST['qc_status']."'",'0',"'".time()."'","'".$_POST['txtActive1']."'","'".$_POST['txtActive2']."'","'".$_POST['qcMainDev']."'","'".$_POST['radRegular']."'","'".$_POST['txtResample']."'","'".$_POST['lab_sample_unit']."'","'".$_POST['sample_on']."'","'".$_POST['sample_by']."'","'".$deviation."'","'".$deviationBox2."'","'".$deviationBox3."'");

			$where=" where id=".$_POST['last_id'];
			$this->modRec($table,$fieldname,$values,$where);

			$sql_number=$this->select_num_rows("$this->QC_OTHER_INFO","","where qc_basic_id='".$_POST['last_id']."'");
			
			$sql="delete from $this->QC_DEVIATION_INFO where qc_id='".$_POST['last_id']."'";
			$this->query($sql);
			$table="$this->QC_DEVIATION_INFO";
			$fieldname="qc_id,deviation_log,date,record_of_events,investigation_by,approve,approved_by,approved_on";

			for($i=1;$i<=100;$i++)
			{
				 if($_POST['devEvents'.$i])
				 {
					$values="'".$_POST['last_id']."','".$deviation."','".$_POST['devDate'.$i]."','".addslashes($_POST['devEvents'.$i])."','".$_POST['devInvestigation'.$i]."','".$_POST['devApprove'.$i]."','".$_POST['devApproveBy'.$i]."','".$_POST['devApproveOn'.$i]."'"; 
					$this->insertRec($table,$fieldname,$values);
				 }
				 
				if($_POST['box2devEvents'.$i])
				 {
					$values="'".$_POST['last_id']."','".$deviationBox2."','".$_POST['box2devDate'.$i]."','".addslashes($_POST['box2devEvents'.$i])."','".$_POST['box2devInvestigation'.$i]."','".$_POST['box2devApprove'.$i]."','".$_POST['box2devApproveBy'.$i]."','".$_POST['box2devApproveOn'.$i]."'"; 
					$this->insertRec($table,$fieldname,$values);
				 }
				 
				if($_POST['box3devEvents'.$i])
				 {
					$values="'".$_POST['last_id']."','".$deviationBox3."','".$_POST['box3devDate'.$i]."','".addslashes($_POST['box3devEvents'.$i])."','".$_POST['box3devInvestigation'.$i]."','".$_POST['box3devApprove'.$i]."','".$_POST['box3devApproveBy'.$i]."','".$_POST['box3devApproveOn'.$i]."'"; 
					$this->insertRec($table,$fieldname,$values);
				 }
			}			

			if($sql_number>=1)
			{
				$table="$this->QC_OTHER_INFO";
				$fieldname=array("qc_basic_id","reserver_sample","note_book_number","page_number","release_sticker","reject_sticker","qc_sticker");
				
				 $values=array("'".$_POST['last_id']."'","'".$_POST['chkReserve']."'","'".$_POST['txtLabNote']."'","'".$_POST['txtPageNumber']."'","'".$_POST['txtReleaseSticker']."'","'".$_POST['txtRejectedSticker']."'","'".$_POST['txtQCSticker']."'");
				$where=" where qc_basic_id=".$_POST['last_id'];
	
				$this->modRec($table,$fieldname,$values,$where);
			}
			else
			{
				$table="$this->QC_OTHER_INFO";
				$fieldname="qc_basic_id,reserver_sample,note_book_number,page_number,release_sticker,reject_sticker,qc_sticker";
				$values="'".$_POST['last_id']."','".$_POST['chkReserve']."','".$_POST['txtLabNote']."','".$_POST['txtPageNumber']."','".$_POST['txtReleaseSticker']."','".$_POST['txtRejectedSticker']."','".$_POST['txtQCSticker']."'";
	
				$this->insertRec($table,$fieldname,$values);

			}

			 $this->qc_id=$_POST['last_id'];
			 $table_ingre="$this->QC_INGREDIENT_MASTER";
			 $fieldname_ingredient="qc_basic_id,material_ingr_id,ingre_name,strength,specifications,COA,state,not_specified,deviation,modified_by,modified_on,preform_by,perform_on";
			 
			for($i=0;$i<=$_POST['total_active'];$i++)
			{
				if($_POST['ingredent_item_active'.$i])
				{
					$values_ingredient="'".$this->qc_id."','".$_POST['mat_ingr_id'.$i]."','".$_POST['ingredent_item_active'.$i]."','".$_POST['ingredent_str_active'.$i]."','".$_POST['spec_active'.$i]."','".$_POST['radiobutton_active'.$i]."','".$_POST['ingredent_state_active'.$i]."','".$_POST["all_chk_ing_active"]."','".$_POST['coadev_active'.$i]."','".$_SESSION['is-login']."','".time()."','".$_POST['txtIngPerformed_by_act'.$i]."','".$_POST['txtIngPerformed_on_act'.$i]."'";

					$this->insertRec($table_ingre,$fieldname_ingredient,$values_ingredient);
					if(!empty($_POST['coadev_active'.$i]))
					{
						$is_deviation=1;
					}
				}
				
			}
			for($i=0;$i<=$_POST['total_dietary'];$i++)
			{
				if($_POST['ingredent_item_dietary'.$i])
				{
					$values_ingredient="'".$this->qc_id."','".$_POST['mat_ingr_id_dietary'.$i]."','".$_POST['ingredent_item_dietary'.$i]."','".$_POST['ingredent_str_dietary'.$i]."','".$_POST['spec_dietary'.$i]."','".$_POST['radiobutton_dietary'.$i]."','".$_POST['ingredent_state_dietary'.$i]."','".$_POST["all_chk_ing_dietary"]."','".$_POST['coadev_dietary'.$i]."','".$_SESSION['is-login']."','".time()."','".$_POST['txtIngPerformed_by_die'.$i]."','".$_POST['txtIngPerformed_on_die'.$i]."'";
					$this->insertRec($table_ingre,$fieldname_ingredient,$values_ingredient);
					if(!empty($_POST['coadev_dietary'.$i]))
					{
						$is_deviation=1;
					}
				}
			
			}
			 for($i=0;$i<=$_POST['total_inactive'];$i++)
			{
				 if($_POST['ingredent_item_inactive'.$i])
				 {
					$values_ingredient="'".$this->qc_id."','".$_POST['mat_ingr_id_inactive'.$i]."','".$_POST['ingredent_item_inactive'.$i]."','".$_POST['ingredent_str_inactive'.$i]."','".$_POST['spec_inactive'.$i]."','".$_POST['radiobutton_inactive'.$i]."','".$_POST['ingredent_state_inactive'.$i]."','".$_POST["all_chk_ing"]."','".$_POST['coadev_inactive'.$i]."','".$_SESSION['is-login']."','".time()."','".$_POST['txtIngPerformed_by'.$i]."','".$_POST['txtIngPerformed_on'.$i]."'";
					$this->insertRec($table_ingre,$fieldname_ingredient,$values_ingredient);
					if(!empty($_POST['coadev_inactive'.$i]))
					{
						$is_deviation=1;
					}
				  }
			 
			}
			
			
			$table_sample="$this->QC_SAMPLE_MASTER";
			$fieldname_samples="qc_basic_id,material_receive_sample_id,Pkgs_to_Sample,Samples_Pkgs,Total_Samples,lab_visual";
			
			// material_receive_sample_id is geting zero  check properly			
			for($i=1;$i<=2;$i++)
			{
				if($_POST['total_samples'.$i])
				{
					$values_samples="'".$this->qc_id."','".$_POST['material_receive_sample_id'.$i]."','".$_POST['pkgs_to_sample'.$i]."','".$_POST['samples_pkgs'.$i]."','".$_POST['total_samples'.$i]."','".$_POST['exam_type'.$i]."'";
				
					$this->insertRec($table_sample,$fieldname_samples,$values_samples);
				}
			  
			}
			
			
			$table_test="$this->QC_TEST_MASTER";
			$fieldname_test="qc_basic_id,material_id,test_mat_id,test_type_id,test_name_id,specifications,reference,coa,coa_deviation,normal_test,normal_deviation,preform_by,perform_on,modified_by,modified_on";
			for($i=0;$i<=$_POST['total_test_type'];$i++)
			{
			
				$add_val=$i.$_POST['test_type'.$i];
				
				for($j=0;$j<=$_POST['total_test'];$j++)
				{
					$add_val=$j.$_POST['test_type'.$i];
					if($_POST['test_name'.$add_val])
					{
						$values_test="'".$this->qc_id."','".$_POST['mat_name']."','".$_POST['test_mat_id'.$add_val]."','".$_POST['test_type'.$i]."','".$_POST['test_name'.$add_val]."','".$_POST['test_spec'.$add_val]."','".$_POST['test_ref'.$add_val]."','".$_POST['coaacc'.$add_val]."','".$_POST['coadev'.$add_val]."','".$_POST['nom'.$add_val]."','".$_POST['ntdevv'.$add_val]."','".$_POST['txtTestPerform_by'.$add_val]."','".$_POST['txtTestPerform_on'.$add_val]."','".$_SESSION['is-login']."','".time()."'";
						$this->insertRec($table_test,$fieldname_test,$values_test);

						if(!empty($_POST['coadev'.$add_val]))
						{
							$is_deviation=1;
						}
						if(!empty($_POST['ntdevv'.$add_val]))
						{
							$is_deviation=1;
						}
					}
				}
				
			}
			
		}
		if($mode=="add")
		{
			$this->last_insert_id=$this->qc_id;
			header("location: qc.php?last_id=".$this->qc_id."&code=".$_REQUEST['code']."&vendor=".$_REQUEST['vendor']."&page_action=qc&color=Y2");
		}
		elseif($mode=="edit")
		{
		    	$this->last_insert_id=$this->qc_id;
			header("location: qc.php?last_id=".$this->qc_id."&code=".$_REQUEST['code']."&vendor=".$_REQUEST['vendor']."&page_action=qc&color=Y2");
		}
		$table="$this->QC_BASIC_INFO";
		$fieldname=array("deviation_or_not");
		$values=array("'".$is_deviation."'");
		$where=" where id=".$this->qc_id;
		$this->modRec($table,$fieldname,$values,$where);
		
		$upload_dir=$material_received_dir."/shipping_ticket";
		$field_name='shippingticket';
		$shippingticket_file_name=$this->uploadFile($field_name,$upload_dir);
	}
	
	/**********************************  END ALL QC INFORMATION  FOR ADD AND EDIT FORM  ********/
	function uploadFile($field_name,$upload_dir)
	{
		global $_FILES;
		$file_name_without_extn=$this->material_code;
		if(!empty($_FILES[$field_name]['name']))
		{
			$ext = strtolower(end(explode('.', $_FILES[$field_name]['name'])));
			$file_name=$file_name_without_extn.".".$ext;
			if($this->upload_file($field_name,$upload_dir,$this->upload_file_type,$file_name)==false)
			{
				return "";
			}
			else
			{
				return $file_name;
			}
		}
	}
	function qc_deatil_deviation()
	{
		$table_name="$this->VENDOR_MASTER as vm,$this->MATERIAL_MASTER as mm,$this->QC_BASIC_INFO as qbi";
		$field_name="qbi.id as qbiid,mm.id as mmid,vm.id as vmid,qbi.qc_category,qbi.product_code as wl_item_no,qbi.received_date as date_received,qbi.material_code,qbi.lot_no as lotno,qbi.coa_date,qbi.exp_date,qbi.grade,qbi.ref,mm.material_name,vm.vendor_name,qbi.modified_on";
		
		$where=" where vm.id=qbi.supplier_id and mm.id=qbi.product_id and qbi.deviation_or_not='1'";
		$this->basicInfo=$this->select_result_set($table_name,"",$where,$field_name);
	}

}
