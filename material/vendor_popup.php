<script langauge="javascript">
function post_value(val){
opener.document.getElementById("manufacturer").value = val;
self.close();
}
</script>

<?php error_reporting(2039);
    session_start();
	include "../includes/auth.php";
	include "../includes/libs.inc.php";
	include "../includes/db_mysql.php";
	include "../includes/class/common_class_function.php";
	include "../includes/class/vendor.php";    
	require_once "../includes/class/pagination/Paginated.php";
	require_once "../includes/class/pagination/DoubleBarLayout.php";
	$vendor=new vendor();
	main();
	function main(){
				global $smarty;
				global $vendor;
				
				$vendors=$vendor->getallvendors();
				$page = $_GET['page'];
				//*********************************************   INSTRUCTION FOR PAGINATION    
				//constructor takes three parameters
				//1. array to be paged
				//2. number of results per page (optional parameter. Default is 10)
				//3. the current page (optional parameter. Default  is 1)
				//************************************************    END OF INSTRUCTION *********
			  if(!empty($_REQUEST['row_per_page']))
				{
				 	$row_per_page=$_REQUEST['row_per_page'];
				}else{
					if(!empty($_SESSION['row_per_page']))
			   				$row_per_page=$_SESSION['row_per_page'];
						else
				       		 $row_per_page=10;
				}
				
					if(isset($_REQUEST['order_by']))	$vendors=$vendor->sort_pagination_array($vendors,$_REQUEST['order_by'],$_REQUEST['order']);
					$pagedResults = new Paginated($vendors,$row_per_page, $page);
					$vendors=$pagedResults->getResult();
					$pagedResults->setLayout(new DoubleBarLayout());
					?>
					<table width="100%" >
					<tr>
						<td bgcolor="#cc99ff"><?php echo $pagedResults->fetchPagedNavigation();?></td>
					</tr>
					<?php
					foreach($vendors as $res)
					{?>
						
						<tr>
						    <td><a href="#" onClick="javascript: post_value('<?php echo $res['vendor_name'];?>')"><?php echo $res['vendor_name'];?></td>
						</tr>

                        
						
					<?php }?>
					<tr>
					   <td bgcolor="#cc99ff"><?php echo $pagedResults->fetchPagedNavigation();?></td>
					</tr>
					</table>
              <?php			
					//important to set the strategy to be used before a call to fetchPagedNavigation
					$pagedResults->setLayout(new DoubleBarLayout());
					//$smarty->assign("paging",$pagedResults->fetchPagedNavigation());
				
                }?>
	

