<script language="javascript">
function to_page(row_per_page,mode,sel_search,page,e)
{
  if(e.keyCode==13){
       window.location="?mode="+mode+"&sel_search="+sel_search+"&row_per_page="+row_per_page+"&page="+page;
	  }else{
	     return false;
	  }
	return false;
}
function go_to_p(url)
{
	 window.location="?"+url;
	
}
</script>
<?php
class DoubleBarLayout implements PageLayout {

	public function fetchPagedLinks($parent, $queryVars) {
	
		$currentPage = $parent->getPageNumber();
		if(!empty($_SERVER['QUERY_STRING']))
		{
			$full_query_string = $_SERVER['QUERY_STRING'];
			$query_string=explode("&page=",$_SERVER['QUERY_STRING']);
		}
		else{
			$full_query_string = $_SESSION['query_string'];
			$query_string=explode("&page=",$_SESSION['query_string']);
		}
		
		
		if(!empty($_SESSION['row_per_page']))
			   	$_REQUEST['row_per_page']=$_SESSION['row_per_page'];
		//$str = "<span class=\"txtBlackbold_small\">Select Row Per Page <select name='row_per_page' onChange=\"javascript: window.location='?".$full_query_string."&row_per_page='+this.value\"></span>";
// start bad coding		
		$path_parts = pathinfo($_SERVER['PHP_SELF']);
		//print("<pre>");
		//print_r($path_parts);
		//echo $path_parts['basename'];
		if($path_parts['basename']=="material_supplier.php"){
			$str = "<span class=\"txtBlackbold_small\">Select Row Per Page <select name='row_per_page' onChange=\"javascript: window.location='?vendor_id=".$_REQUEST['vendor_id']."&table_name=".$_REQUEST['table_name']."&sel_search=".$_REQUEST['sel_search']."&mode=".$_REQUEST['mode']."&page_action=".$_REQUEST['page_action']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&color=".$_REQUEST['color']."&row_per_page='+this.value\"></span>";
		}
		else{
			$str = "<span class=\"txtBlackbold_small\">Select Row Per Page <select name='row_per_page' onChange=\"javascript: window.location='?id=".$_REQUEST['id']."&table_name=".$_REQUEST['table_name']."&sel_search=".$_REQUEST['sel_search']."&mode=".$_REQUEST['mode']."&page_action=".$_REQUEST['page_action']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&color=".$_REQUEST['color']."&row_per_page='+this.value\"></span>";
		}
// end bad coding			   	
			   	
			
		if($_REQUEST['row_per_page']=="20"){
		      $str .="<option value='20' selected >20</option>";
		}else{
		      $str .="<option value='20' >20</option>";
		}
		if($_REQUEST['row_per_page']=="50"){
		      $str .="<option value='50' selected >50</option>";
		}else{
		      $str .="<option value='50' >50</option>";
		}
		if($_REQUEST['row_per_page']=="100"){
		      $str .="<option value='100' selected >100</option>";
		}else{
		      $str .="<option value='100' >100</option>";
		}
		if($_REQUEST['row_per_page']=="500"){
		      $str .="<option value='500' selected >500</option>";
		}else{
		      $str .="<option value='500' >500</option>";
		}
		
		$str .="</select>";

		

		//write statement that handles the previous and next phases
	   	//if it is not the first page then write previous to the screen
		
		
		
		for($i = $currentPage - 2; $i <= $currentPage + 10; $i++) {
			//if i is less than one then continue to next iteration		
			if($i < 1) {
				continue;
			}
	
			if($i > $parent->fetchNumberPages()) {
				break;
			}
	
			if($i == $currentPage) {
			   if(!empty($_REQUEST['row_per_page']))
			   {
			    $row_per_page=$_REQUEST['row_per_page'];
			    }else{
				 $row_per_page=20;
				}
				$path_parts = pathinfo($_SERVER['PHP_SELF']);
				if($path_parts['basename']=="material_supplier.php"){
					
					$str .= " <i>Page <input type='text' name='go_to_page' value='$i' size='3' onkeyup=\"javascript: to_page(".$row_per_page.",'".$_REQUEST['mode']."','".$_REQUEST['sel_search']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page_action=".$_REQUEST['page_action']."&color=".$_REQUEST['color']."&vendor_id=".$_REQUEST['vendor_id']."',this.value,event)\"></i> of ".$parent->fetchNumberPages()." || Total Record ".$parent->total_record;
				}
				else{
					$str .= " <i>Page <input type='text' name='go_to_page' value='$i' size='3' onkeyup=\"javascript: to_page(".$row_per_page.",'".$_REQUEST['mode']."','".$_REQUEST['sel_search']."&order_by=".$_REQUEST['order_by']."&order=".$_REQUEST['order']."&page_action=".$_REQUEST['page_action']."&color=".$_REQUEST['color']."',this.value,event)\"></i> of ".$parent->fetchNumberPages()." || Total Record ".$parent->total_record;
				}
				
			}
			else {
				//$str .= "<a href=\"?row_per_page=".$_REQUEST['row_per_page']."&page=$i$queryVars\">$i</a>";
			}
			//($i == $currentPage + 2 || $i == $parent->fetchNumberPages()) ? $str .= " " : $str .= " | ";              //determine if to print bars or not
		}//end for
		
	if(!$parent->isFirstPage()) {
			if($currentPage != 1 ) {
				    $url=$query_string[0]."&page=1".$queryVars;
					$str .= "<a href='?".$query_string[0]."&page=1$queryVars' title='Start'><input type='button' name='first' value='|<' onclick='javascript: go_to_p(\"$url\");'></a> ";
			}
		}
		
		if(!$parent->isFirstPage()) {
			$previousPage = $currentPage - 1;
			$url=$query_string[0]."&page=".$previousPage.$queryVars;
			$str .= "  <a href=\"?".$query_string[0]."&page=$previousPage.$queryVars\"><input type='button' name='prev' value='<' onclick='javascript: go_to_p(\"$url\");'> </a> ";
		}

		if(!$parent->isLastPage()) {
			$nextPage = $currentPage + 1;
			$url=$query_string[0]."&page=".$nextPage.$queryVars;
			$str .= "<a href=\"?".$query_string[0]."&page=$nextPage$queryVars\"><input type='button' name='next' value='>' onclick='javascript: go_to_p(\"$url\");'></a>";
		}
		
		if (!$parent->isLastPage()) {
			if($currentPage != $parent->fetchNumberPages())
			{
				$url=$query_string[0]."&page=".$parent->fetchNumberPages().$queryVars;
				$str .= "  <a href=\"?".$query_string[0]."&page=".$parent->fetchNumberPages()."$queryVars\" title=\"Last\"><input type='button' name='last' value='>|' onclick='javascript: go_to_p(\"$url\");'></a>";
			}
		}
		
		
		
		return $str;
	}
}
?>