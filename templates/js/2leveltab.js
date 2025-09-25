var mastertabvar=new Object()
mastertabvar.baseopacity=0
mastertabvar.browserdetect=""

function showsubmenu(masterid, id){
	
	if (typeof highlighting!="undefined")
	{
	       
	     clearInterval(highlighting);
	       
	}
	submenuobject=document.getElementById(id);
	//alert(submenuobject.innerHTML);
	if(navigator.appName=="Microsoft Internet Explorer" && navigator.userAgent.toLowerCase().indexOf('msie 6') != -1)
	{
	    as_browser=navigator.appName;
	}else{
		as_browser=submenuobject.filters;
	}
	
	mastertabvar.browserdetect=as_browser? "ie" : typeof submenuobject.style.MozOpacity=="string"? "mozilla" : "";
	
	hidesubmenus(mastertabvar[masterid]);
	submenuobject.style.display="block";
	
	instantset(mastertabvar.baseopacity);
	gradualfade(submenuobject);
	
	highlighting=setInterval("gradualfade(submenuobject)",-3);

}

function hidesubmenus(submenuarray){
	for (var i=0; i<submenuarray.length; i++)
		document.getElementById(submenuarray[i]).style.display="none"
}

function instantset(degree){
  // alert(degree);
   if(navigator.userAgent.toLowerCase().indexOf('msie 6')==-1){
	if (mastertabvar.browserdetect=="mozilla")
	     submenuobject.style.MozOpacity=degree/100;
	else if (mastertabvar.browserdetect=="ie")
	     submenuobject.filters.alpha.opacity=degree;
   }
}


function gradualfade(cur2){
    
	if (mastertabvar.browserdetect=="mozilla" && cur2.style.MozOpacity<1)
	cur2.style.MozOpacity=Math.min(parseFloat(cur2.style.MozOpacity)+0.99999, 0.99999)
	else if (mastertabvar.browserdetect=="ie" && cur2.filters.alpha.opacity<100)
	cur2.filters.alpha.opacity+=90;
	
	else if (typeof highlighting!="undefined") //fading animation over
	clearInterval(highlighting)
}

function initalizetab(tabid){
	mastertabvar[tabid]=new Array()
	var menuitems=document.getElementById(tabid).getElementsByTagName("li")
	for (var i=0; i<menuitems.length; i++){
	if (menuitems[i].getAttribute("rel")){
	menuitems[i].setAttribute("rev", tabid) //associate this submenu with main tab
	mastertabvar[tabid][mastertabvar[tabid].length]=menuitems[i].getAttribute("rel") //store ids of submenus of tab menu
	//alert(menuitems[i].className);
	if (menuitems[i].className=="selected")
	showsubmenu(tabid, menuitems[i].getAttribute("rel"))
	menuitems[i].getElementsByTagName("a")[0].onclick=function(){
	showsubmenu(this.parentNode.getAttribute("rev"), this.parentNode.getAttribute("rel"))
	}
	}
	}
}