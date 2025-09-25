<?
/*
	THIS CLASS ONLY USED FOR GENERAL NOTES LIKE FORUMS FOR ALL PAGES ALL OVER SITE
	
	DEVELOPED BY: KUNAL MAITY




*/
class general_notes extends common_class_function{ 

	var $section_page=0;
    function general_notes($page_section=0)
	{
		$this->section_page=$page_section;
	}
	function add_notes($last_insert_id)
	{
		if(!empty($_POST['generalNote']))
		{
		$table="$this->GENERAL_NOTES";
		
		$fieldname="note_for_id,section_page,notes,posted_by,posted_on";
		
		$values="'".$last_insert_id."','".$this->section_page."','".$this->escapeSingleQuatation($_POST['generalNote'])."','".$_SESSION["logged_in_user_name"]."','".time()."'";
		
		$this->material_test_id=$this->insertRec($table,$fieldname,$values);
		}
	
	}
	
	function fetch_all($current_page,$id)
	{
	    $table="$this->GENERAL_NOTES";
		$where=" where section_page='".$current_page."' and note_for_id='".$id."'";
		return($this->select_result_set($table," order by id ASC ",$where));
	
	}

	function fetch_all_on_complete($id)
	{
	    $table="$this->GENERAL_NOTES";
		$where=" where note_for_id='".$id."' and section_page IN ('plan_batch.php', 'pre_production.php', 'finish_batch.php', 'completed_batch.php')";
		return($this->select_result_set($table," order by id ASC ",$where));
	
	}
	
	function delete_record($current_page,$id)
	{
	   $condition= " where section_page='".$current_page."' and note_for_id='".$id."'";
	   $this->deleteRec_updated("$this->GENERAL_NOTES",$condition);
		
	}
	function add_node_status($last_insert_id,$mode)
	{
		$str=$_SESSION["logged_in_user_name"]." ".$mode;
		$str=$str." on ".date("F j, Y, g:i a")." from IP ".$_SERVER['REMOTE_ADDR']."<br>";

		$table="$this->GENERAL_NOTES";
		$fieldname="note_for_id,section_page,notes,posted_by,posted_on";
		$values="'".$last_insert_id."','".$this->section_page."','".$str."','".$_SESSION["logged_in_user_name"]."','".time()."'";

		$this->material_test_id=$this->insertRec($table,$fieldname,$values);
	}
}
?>
