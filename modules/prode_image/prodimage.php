
<link rel="stylesheet" href="css1/lightbox.css" type="text/css" media="screen" />
<script src="js/prototype.js" type="text/javascript"></script>
<script src="js/scriptaculous.js?load=effects" type="text/javascript"></script>
<script src="js/lightbox.js" type="text/javascript"></script>
<script language="javascript">
function show(src,cap,owner) 
{
	var a=document.getElementById('large');
	var b="../prodimg/";
	a.src = b + src;
	if(owner!='admin' && owner!='')
	{
		if(cap!='')
		{ 
		document.getElementById("idcap").innerHTML='<strong>'+cap+'<br> By <br>'+owner+'<strong>';
		}
		else
		{
		document.getElementById("idcap").innerHTML='<strong>By <br>'+owner+'<strong>';
		}
	}
	else
	{
		if(cap!='')
		{
		document.getElementById("idcap").innerHTML='<strong>'+cap+'<strong>';
		}
		else
		{
		document.getElementById("idcap").innerHTML='';
		}
	}	
}
</script>
<table style="width:100%;" border="0" cellspacing="0" cellpadding="0">
      
                 
                 
												   <tr>
													 <td align="center" valign="top"><a href="115827gallery_image.jpg" rel="lightbox('aa','aa1')"><img src="115827gallery_image.jpg" border="0" class="img_brdr"></a></td>
												   </tr>
												   
                 
               
</table>

