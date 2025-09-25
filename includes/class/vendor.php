<?php
class vendor extends common_class_function{

	var $vendor_id=0;   
	var $vendor_array=array();
		
	
	function getallvendors() 
	{
		return($this->select_result_set("$this->VENDOR_MASTER"," order by vendor_name"," where id > 0"));
	}
	
	
	function vendor($id=0) 
	{
		if($id!=0)
		{
			$this->vendor_id=$id;
			$this->vendor_array=$this->select_single_rs("$this->VENDOR_MASTER","*","where id='$this->vendor_id'");
		}
	}
	
	function save_vendor($mode="add")
	{
		if($mode=="add")
		{
			$email_not_link="0";
			if(isset($_POST['keyemail'])) 
			  $email_not_link .=":".$_POST['keyemail'];
			else
			  $email_not_link .=":0";
			if(isset($_POST['altemail'])) 
			  $email_not_link .=":".$_POST['altemail'];
			else
			  $email_not_link .=":0";
		    if(isset($_POST['repemail'])) 
			  $email_not_link .=":".$_POST['repemail'];
			else
			  $email_not_link .=":0";
			
			$fieldname="vendor_name,Key_contact_name,Alternate_contact_name,rep_contact_name,email,alternate_contact_email,rep_contact_email,address,city,state,country,zip,phone1,phone2,fax,web,Supplier_since,vndor_type,Other_details,modified_by,modified_on,po_email_option1,po_email_option2,fob";
			$value="'".$_POST['vname']."','".$_POST['kname']."','".$_POST['aname']."','".$_POST['rname']."','".$_POST['email']."','".$_POST['altEmail']."','".$_POST['repEmail']."','".$_POST['vaddr']."','".$_POST['vcity']."','".$_POST['vstate']."','".$_POST['vcountry']."','".$_POST['vzip']."','".$_POST['phone1']."','".$_POST['phone2']."','".$_POST['fax']."','".$_POST['web-site']."','".$this->generate_date($_POST['txtDate'])."','".$_POST['19']."','".$_POST['20']."','".$_SESSION["logged_in_user_name"]."','".time()."','".$email_not_link."','".$_POST["confEmail"]."','".$_POST["fob_id"]."'";
			
			 $sel_record=$this->select_cond("$this->VENDOR_MASTER",$_POST['1'],"vendor_name");
			 $count = $this->num_rows();
			
			 $this->vendor_id=$this->insertRec("$this->VENDOR_MASTER",$fieldname,$value);
			 return($this->vendor_id);
		 }
		 elseif($mode=="editSave")
		 {
		 	$supplier_science=$this->generate_date($_POST['txtDate']);
			$val=time();
			$email_not_link="0";
			if(isset($_POST['keyemail'])) 
			  $email_not_link .=":".$_POST['keyemail'];
			else
			  $email_not_link .=":0";
			if(isset($_POST['altemail'])) 
			  $email_not_link .=":".$_POST['altemail'];
			else
			  $email_not_link .=":0";
		    if(isset($_POST['repemail'])) 
			  $email_not_link .=":".$_POST['repemail'];
			else
			  $email_not_link .=":0";$fieldname="vendor_name,Key_contact_name,Alternate_contact_name,rep_contact_name,email,alternate_contact_email,rep_contact_email,address,city,state,country,zip,phone1,phone2,fax,web,Supplier_since,vndor_type,Other_details,modified_by,modified_on,po_email_option1,po_email_option2,fob";
			$value="'".$_POST['vname']."'`'".$_POST['kname']."'`'".$_POST['aname']."'`'".$_POST['rname']."'`'".$_POST['email']."'`'".$_POST['altEmail']."'`'".$_POST['repEmail']."'`'".$_POST['vaddr']."'`'".$_POST['vcity']."'`'".$_POST['vstate']."'`'".$_POST['vcountry']."'`'".$_POST['vzip']."'`'".$_POST['phone1']."'`'".$_POST['phone2']."'`'".$_POST['fax']."'`'".$_POST['web-site']."'`'".$this->generate_date($_POST['txtDate'])."'`'".$_POST['19']."'`'".$_POST['20']."'`'".$_SESSION["logged_in_user_name"]."'`'".time()."'`'".$email_not_link."'`'".$_POST["confEmail"]."'`'".$_POST["fob_id"]."'";
			
			$fieldname=explode(",",$fieldname);
			$value=explode("`",$value);
			$insert_val=$this->updateRec("$this->VENDOR_MASTER",$fieldname,$value,$_POST['vendorId'],"id");
		 }
	}
	
	function delete_vendor()
	{
	  $del_val=$this->deleteRec("$this->VENDOR_MASTER","id",$_POST['vendorId']);
	}
	
	function clone_vendor()
	{
		$val=time();
		$name=$_POST['vname']."(clone)";
		$key_name=$_POST['kname']."(clone)";
		$email_not_link="0";
			if(isset($_POST['keyemail'])) 
			  $email_not_link .=":".$_POST['keyemail'];
			else
			  $email_not_link .=":0";
			if(isset($_POST['altemail'])) 
			  $email_not_link .=":".$_POST['altemail'];
			else
			  $email_not_link .=":0";
		    if(isset($_POST['repemail'])) 
			  $email_not_link .=":".$_POST['repemail'];
			else
			  $email_not_link .=":0";
			
			$fieldname="vendor_name,Key_contact_name,Alternate_contact_name,rep_contact_name,email,alternate_contact_email,rep_contact_email,address,city,state,country,zip,phone1,phone2,fax,web,Supplier_since,vndor_type,Other_details,modified_by,modified_on,po_email_option1,po_email_option2";
			$value="'".$name."','".$key_name."','".$_POST['aname']."','".$_POST['rname']."','".$_POST['email']."','".$_POST['altEmail']."','".$_POST['repEmail']."','".$_POST['vaddr']."','".$_POST['vcity']."','".$_POST['vstate']."','".$_POST['vcountry']."','".$_POST['vzip']."','".$_POST['phone1']."','".$_POST['phone2']."','".$_POST['fax']."','".$_POST['web-site']."','".$this->generate_date($_POST['txtDate'])."','".$_POST['19']."','".$_POST['20']."','".$_SESSION["logged_in_user_name"]."','".time()."','".$email_not_link."','".$_POST["confEmail"]."'";
		$this->vendor_id=$this->insertRec("$this->VENDOR_MASTER",$fieldname,$value);
	}
	
	
	function search_vendor()
	{
		$where="WHERE 1=1 ";
		
		if($_SERVER['REQUEST_METHOD']=="POST")
		{
			$date_from=$this->generate_date($_POST['from']);
			$date_to=$this->generate_date($_POST['txtDateto']);
			
			if($_POST['vendor']!="")
			{
				$vendor=$this->escapeSingleQuatation($_POST['vendor']);
				$where .="AND vm.vendor_name like  '".$vendor."%'  " ;
			}
			if($_POST['material']!="")
			{
				$material=$this->escapeSingleQuatation($_POST['material']);
				$where .="AND mm.material_name like  '".$material."%'  " ;
			}
			if($_POST['search_material_id']!="")
			{
				$search_material_id=$this->escapeSingleQuatation($_POST['search_material_id']);
				$where .="AND mm.id='".$search_material_id."'" ;
			}
			if($_POST['txtVendorDesignation']!="")
			{
				$txtVendorDesignation=$this->escapeSingleQuatation($_POST['txtVendorDesignation']);
				$where .="AND vms.supplier_description1 like  '%".$txtVendorDesignation."%'  " ;
			}
			if($_POST['from']!="" && $date_to!="")
			{
				$where .="AND (po.order_date BETWEEN  '".$date_from."' AND  '".$date_to."') ";
			}
			if($_POST['chkStatus']!="")
			{
			 	$where .="AND (po.po_status_id =  '".$_POST['chkStatus']."')";
			}
		}
		$where .=" GROUP  BY vm.id, vm.vendor_name, vm.Key_contact_name";
		return($this->select_result_set("$this->VENDOR_MASTER AS vm
LEFT  JOIN $this->PURCHASE_ORDER AS po ON vm.id = po.vendor_id
LEFT  JOIN $this->VENDOR_MATERIALS AS vms ON vms.vendor_id = vm.id
LEFT  JOIN material_master AS mm ON mm.id = vms.material_master_id","",$where,"vm.id,vm.vendor_name,vm.phone1,vm.email,vm.Key_contact_name"));
	}
	
	
	
	
	
}
