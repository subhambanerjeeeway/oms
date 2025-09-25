<?php
 $link = mysql_connect("localhost", "wnloms", "pFHW4YZ6TOuMppgq9Tmt");
 mysql_select_db("wnloms",$link);

$sqlPo="SELECT * FROM po_materials";
$rsPO=mysql_query($sqlPo) or die("Error in getting PO INFO ".mysql_error());

$count=0;
while($rowSql=mysql_fetch_array($rsPO))
{
	if(!empty($rowSql['po_id']))
	{
		$sql="SELECT * FROM po_materials WHERE po_id=".$rowSql['po_id']." AND material_id IN(SELECT material_id FROM delivery_receiver AS dr,po_delivery_receiver AS pdr WHERE dr.id=pdr.id AND po_id=".$rowSql['po_id'].")";
		$rsSql=mysql_query($sql) or die("Error in getting materials info ".mysql_error());

		while($rowSql=mysql_fetch_array($rsSql))
		{
			$count++;
			$sqlUpdate="UPDATE po_materials SET is_delivered='1' 
				    WHERE po_id='".$rowSql['po_id']."' 
				    AND material_id='".$rowSql['material_id']."'";

			mysql_query($sqlUpdate) or die("aaaaaaaa ".mysql_error());
			
		}
	}
}
?>