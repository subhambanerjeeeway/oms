{literal}
<script language="javascript">
var frmName_original="";
zxcAddEvent=window.addEventListener?function(zxcel,zxct,zxcf){ zxcel.addEventListener(zxct,zxcf,false); }:function(zxcel,zxct,zxcf){ zxcel.attachEvent('on' +zxct,zxcf);};

function Init(frmName){
 var els=document[frmName].elements;
 frmName_original=frmName;
 for (var zxc0=0;zxc0<els.length;zxc0++){
  if (els[zxc0].type=='radio'||els[zxc0].type=='checkbox'){
   zxcAddEvent(els[zxc0],'click',CkChange); // only required to check every change
   els[zxc0].current=els[zxc0].checked;

 }else if (els[zxc0].type=='hidden'){
   

 }
  else {
   zxcAddEvent(els[zxc0],'change',CkChange);   // only required to check every change
   els[zxc0].current=els[zxc0].value;
  }
 }
}


function CkChange(){

 var els=document[frmName_original].elements;
 var change=false;
 if(document.getElementById("is_saved").value==0)
 {
 for (var zxc0=0;zxc0<els.length;zxc0++){
  if (els[zxc0].type=='radio'||els[zxc0].type=='checkbox'){
   if (els[zxc0].checked!=els[zxc0].current){
    change=true;
    els[zxc0].current=els[zxc0].checked;   // only required to check every change
   }
 }else if (els[zxc0].type=='hidden'){
    //change=false;
 }
  else if (els[zxc0].value!=els[zxc0].current){
 //alert(els[zxc0].value+"="+els[zxc0].current);
 // alert(els[zxc0].current);
  //els[zxc0].current=els[zxc0].value;    // only required to check every change
   change=true;
 }
 }
 }
 return change;
}

function goodbye(e) {
	//alert(CkChange());
	if(CkChange())
	{
		if(!e) e = window.event;
		//e.cancelBubble is supported by IE - this will kill the bubbling process.
		e.cancelBubble = true;
		e.returnValue = 'You sure you want to leave?'; //This is displayed on the dialog
	
		//e.stopPropagation works in Firefox.
		if (e.stopPropagation) {
			e.stopPropagation();
			e.preventDefault();
		}
	}
}
window.onbeforeunload=goodbye;
</script>
{/literal}