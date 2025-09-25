function show_hide(id)
{
   for(i=1;i<=8;i++)
   {
	if(i!=3)
	   document.getElementById(i).style.display="none";   
   }
  
   document.getElementById(id).style.display="inline";

    document.getElementById("11").className="itemTab";

    document.getElementById("21").className="materialTab";

    //document.getElementById("31").className="vendorTab";

    document.getElementById("41").className="purchaseTab";

    document.getElementById("51").className="materialReceiveTab";

    document.getElementById("61").className="qcTab";

    document.getElementById("71").className="batchTab";

    document.getElementById("81").className="adminTab";
    
    
    
    
   if(id==1)   
    document.getElementById(id+"1").className="itemTabSelected";
   if(id==2)   
    document.getElementById(id+"1").className="materialTabSelected";
   if(id==3)   
    document.getElementById(id+"1").className="vendorTabSelected";
   if(id==4)   
    document.getElementById(id+"1").className="purchaseTabSelected";
   if(id==5)   
    document.getElementById(id+"1").className="materialReceiveTabSelected";
   if(id==6)   
    document.getElementById(id+"1").className="qcTabSelected";
   if(id==7)   
    document.getElementById(id+"1").className="batchTabSelected";
   if(id==8)   
    document.getElementById(id+"1").className="adminTabSelected";
}