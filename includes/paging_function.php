<?
function paging_search($page,$makepages,$toshow,$page_name,$query_string)
{	
	$block=20;
	$count=0;
	$totalBlock=ceil($makepages/$block);
	$nextpage=$page+1;
	$start=($page-1)*$toshow;
			
		if($makepages > 1)
		 {  
			if(isset($_GET['pageBlock']))
				$pageBlock=$_GET['pageBlock'];
			else
				$pageBlock=1;
			
			if($pageBlock > 1)
				$i=$pageBlock;
			else
				$i=1;		
			$stop=$i+($block-1);
			
			
	        $str.='';
			########FOR PREVIOUS BUTTON SHOWING#########
						
				if($page-1==0)
				{ 
					$page=$page-1;					
					$pageBlock1=$pageBlock - $block;					
					$str.='<img src="../templates/images/Prev_Page_Gray.gif" border="0" >&nbsp;';
				}
				else
				{
					$page=$page-1;
					$str.='<a href="'.$page_name.'&pageBlock='.$pageBlock.'&page='.$page.$extra_field.$query_string.'" class="txtblue" style="text-decoration:none;" ><img src="../templates/images/Prev_Page.gif" border="0" ></a>&nbsp;';
				}
			
	
			########FOR NEXT BUTTON SHOWING#########
			
			
				if($page==$makepages-1){ 
				
					$pageBlock1 =$pageBlock + $block;
					$str.='<img src="../templates/images/Next_Page_gray.gif" border="0" >';
				} else {
					$str.='<a href="'.$page_name.'&pageBlock='.$pageBlock.'&page='.$nextpage.$extra_field.$query_string.'" class="txtblue" style="text-decoration:none;" ><img src="../templates/images/Next_Page.gif" border="0" ></a>';
				}
			
	}
	
	return $str;
}

