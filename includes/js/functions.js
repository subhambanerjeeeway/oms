var xmlHttp = GetXmlHttpObject();


function getPoDescr(poid,matid)
{
	xmlHttp.open('get','getpodescr.php?matid='+matid+'&poid='+poid,true);
	xmlHttp.onreadystatechange = stateChanged_getpodescr;
	xmlHttp.send(null);
}


function getMatByPO(poid)
{
	
	xmlHttp.open('get','getmatbypo.php?poid='+poid,true);	
	xmlHttp.onreadystatechange = stateChanged_getmat;
	xmlHttp.send(null);
}


function getcost(supp,qty,matid,rowid)
{
	xmlHttp.open('get','Getcalculate.php?supp='+supp+'&matid='+matid+'&rowid='+rowid+'&qty='+qty,true);	
	xmlHttp.onreadystatechange = stateChanged_calculate;
	xmlHttp.send(null);
}

function sortlist(table,by,filter,phpfile)
{
	xmlHttp.open('get','sortlist.php?table='+table+'&by='+by+'&filter='+filter+'&phpfile='+phpfile,true);	
	xmlHttp.onreadystatechange = stateChanged_saved;
	xmlHttp.send(null);
}

function catlist(table,by,filter,phpfile)
{
	xmlHttp.open('get','catList.php?table='+table+'&by='+by+'&filter='+filter+'&phpfile='+phpfile,true);	
	xmlHttp.onreadystatechange = stateChanged_saved;
	xmlHttp.send(null);
}

function getAjaxDropdown(table , whfld , whvalue , sortby )
{
	xmlHttp.open('get','getcatList.php?table='+table+'&whfld='+whfld+'&whvalue='+whvalue+'&sortby='+sortby,true);	
	xmlHttp.onreadystatechange = stateChanged_saved;
	xmlHttp.send(null);
}

function getAjaxDescr(value)
{
	xmlHttp.open('get','getDescr.php?value='+value,true);	
	xmlHttp.onreadystatechange = stateChanged_descr;
	xmlHttp.send(null);
}

function getAjaxMaterial(value)
{
	xmlHttp.open('get','getMaterial.php?value='+value,true);	
	xmlHttp.onreadystatechange = stateChanged_material;
	xmlHttp.send(null);
}

function getAjaxMatQty()
{
	xmlHttp.open('get','getMatQty.php?idSupp='+document.users_body.flts.value+'&idMaterial='+document.users_body.matidsel.value+'&idManufacturer='+document.users_body.manufactureridsel.value,true);	
	xmlHttp.onreadystatechange = stateChanged_Qty;
	xmlHttp.send(null);
}


function clicked(obj , events , dest )
{
	switch(events)
	{
		case 'New':
			obj.New.disabled=true;
			obj.edit.disabled=true;
			obj.save.disabled=false;
			obj.Delete.disabled=true;
			obj.cancel.disabled=false;
			enablefileds();
			clearfileds();
			refreshleft();
			document.users_body.target="right";
			document.users_body.action=dest;
			document.users_body.act.value='new';
			break;
		case 'edit':
			obj.New.disabled=true;
			obj.edit.disabled=true;
			obj.save.disabled=false;
			obj.Delete.disabled=false;
			obj.cancel.disabled=false;
			document.users_body.target="right";
			document.users_body.action=dest;
			document.users_body.act.value='edit';
			enablefileds();
			break;
		case 'save':
			document.users_body.target="right";
			document.users_body.action=dest;
			document.users_body.submit();
			break;
		case 'delete':
			if(confirm("Are You Sure to delete?"))
			{
			document.users_body.target="right";
			document.users_body.action=dest;
			document.users_body.act.value='delete';
			document.users_body.submit();
			}
			break;
		case 'cancel':
			document.users_body.target="right";
			document.users_body.action=dest;
			document.users_body.act.value='';
			document.users_body.submit();
			break;
	}
}

function submitit(table,dest)
{
	document.users_nav.table.value=table;
	document.users_nav.target="right";
	document.users_nav.action=dest;
	document.users_nav.submit();
}


function GetXmlHttpObject()
{ 
var objXMLHttp=null
if (window.XMLHttpRequest)
{
objXMLHttp=new XMLHttpRequest()
}
else if (window.ActiveXObject)
{
	try
		{      
	  		objXMLHttp=new ActiveXObject("Msxml2.XMLHTTP");      
		}
	catch (e)
		{
			objXMLHttp=new ActiveXObject("Microsoft.XMLHTTP")
		}
}
return objXMLHttp
} 


function stateChanged_saved() 
{ 
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		response= xmlHttp.responseText;
		if (window.ActiveXObject)
		{
			document.getElementById("flt1").innerHTML='<table width="100%">'+response+'</table>';
		}
		else
		{
			document.getElementById("flt").innerHTML=response;
		}
	} 
} 

function stateChanged_descr() 
{ 
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		response= xmlHttp.responseText;
		var descid="desc"+document.users_body.rowsel.value;
		document.getElementById(descid).value=response;
	} 
} 

function stateChanged_material() 
{ 
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		response= xmlHttp.responseText;
		document.getElementById("strength"+document.users_body.rowsel.value).value=response;
		document.getElementById("matid"+document.users_body.rowsel.value).value=document.getElementById("mat"+document.users_body.rowsel.value).value;
		getAjaxMatQty();
	} 
} 

function stateChanged_Qty()
{
	response= xmlHttp.responseText;
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		if (window.ActiveXObject)
		{
			obj=document.getElementById('tabbody2');
			obj.innerHTML='<table width="100%" cellpadding="0" cellspacing="1" id="tab2" >'+response+'</table>';
		}
		else
		{
			obj=document.getElementById('tab2');
			obj.innerHTML=response;
		} 
	} 
}

function stateChanged_calculate() 
{ 
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		response= xmlHttp.responseText;
		if (window.ActiveXObject)
		{
			document.getElementById("cost"+document.users_body.rowsel.value).value=response;
			
		}
		else
		{
			document.getElementById("cost"+document.users_body.rowsel.value).value=response;
			
		}
		gettotal();
	} 
}
function stateChanged_getmat()
{
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		response= xmlHttp.responseText;
		
		if (window.ActiveXObject)
		{
			document.getElementById("idMaterial").innerHTML=response;
		}
		else
		{
			document.getElementById("divMaterial").innerHTML='<select name="idMaterial" id="idMaterial" style="width:400px" onChange="getPoDescr(document.users_body.idPurchaseOrder.value,document.users_body.idMaterial.value)">'+response+'</select>';
		}
	} 
}
function stateChanged_getpodescr()
{
	if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete")
	{ 
		
		response= xmlHttp.responseText;
		if (window.ActiveXObject)
		{
			document.getElementById("QuantityOrdered").value=response;
		}
		else
		{
			document.getElementById("QuantityOrdered").value=response;
		}
	} 
}
