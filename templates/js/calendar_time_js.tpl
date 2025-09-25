{literal}
<script language="javascript">
function check_date_format(date_val)
{
	var mySplitResult1 = date_val.split("/");
	var mySplitResult2 = date_val.split("-");
	alert(mySplitResult1[0]);
	alert(mySplitResult1[1]);
	alert(mySplitResult1[2]);
}
</script>
<script language = "Javascript">
/**
 * DHTML date validation script. Courtesy of SmartWebby.com (http://www.smartwebby.com/dhtml/)
 */
// Declaring valid date character, minimum year and maximum year

var dtCh1= "-";
var dtCh2= "/";
var minYear=1800;
var maxYear=2100;

function isInteger(s){
	var i;
    for (i = 0; i < s.length; i++){   
        // Check that current character is number.
        var c = s.charAt(i);
        if (((c < "0") || (c > "9"))) return false;
    }
    // All characters are numbers.
    return true;
}

function stripCharsInBag(s, bag){
	var i;
    var returnString = "";
    // Search through string's characters one by one.
    // If character is not in bag, append to returnString.
    for (i = 0; i < s.length; i++){   
        var c = s.charAt(i);
        if (bag.indexOf(c) == -1) returnString += c;
    }
    return returnString;
}

function daysInFebruary (year){
	// February has 29 days in any year evenly divisible by four,
    // EXCEPT for centurial years which are not also divisible by 400.
    return (((year % 4 == 0) && ( (!(year % 100 == 0)) || (year % 400 == 0))) ? 29 : 28 );
}
function DaysArray(n) {
	for (var i = 1; i <= n; i++) {
		this[i] = 31
		if (i==4 || i==6 || i==9 || i==11) {this[i] = 30}
		if (i==2) {this[i] = 29}
   } 
   return this
}
String.prototype.trim = function() { return this.replace(/^\s+|\s+$/, ''); };
function isDate(dtStr){
	var cond=2
	var daysInMonth = DaysArray(12)
	var pos1=dtStr.indexOf(dtCh1)
	var pos2=dtStr.indexOf(dtCh1,pos1+1)
	if (pos1==-1 || pos2==-1){
		var pos3=dtStr.indexOf(dtCh2)
		var pos4=dtStr.indexOf(dtCh2,pos3+1)
		if (pos3==-1 || pos4==-1){
			var cond=1
		}else{
			var cond=0
			pos1=pos3
			pos2=pos4
			
		}
	}
	//alert(pos4);
	var strMonth=dtStr.substring(0,pos1)
	//alert(strMonth);
	var strDay=dtStr.substring(pos1+1,pos2)
	var strYear=dtStr.substring(pos2+1)
	var strYear=strYear.trim();
	strYr=strYear
	if (strDay.charAt(0)=="0" && strDay.length>1) strDay=strDay.substring(1)
	if (strMonth.charAt(0)=="0" && strMonth.length>1) strMonth=strMonth.substring(1)
	for (var i = 1; i <= 3; i++) {
		if (strYr.charAt(0)=="0" && strYr.length>1) strYr=strYr.substring(1)
	}
	month=parseInt(strMonth)
	day=parseInt(strDay)
	year=parseInt(strYr)
	if ((pos1==-1 || pos2==-1) && cond==2){
		alert("The date format should be : mm-dd-yyyy or mm/dd/yyyy")
		
		return false
	}
	if ((pos3==-1 || pos4==-1) && cond==1){
		alert("The date format should be : mm-dd-yyyy or mm/dd/yyyy")
		
		return false
	}
	if (strMonth.length<1 || month<1 || month>12){
		alert("Please enter a valid month")
		return false
	}
	/*alert("minYear="+minYear);
	alert("maxYear="+maxYear);
	alert("year="+year);
	alert("strYear.length="+strYear.length);*/
	if (strDay.length<1 || day<1 || day>31 || (month==2 && day>daysInFebruary(year)) || day > daysInMonth[month]){
		alert("Please enter a valid day")
		return false
	}
	if (strYear.length != 4 || year==0 || year<minYear || year>maxYear){
		alert("Please enter a valid 4 digit year between "+minYear+" and "+maxYear)
		return false
	}
	//alert("dtCh"+dtCh);
	//alert(dtStr.indexOf(dtCh,pos2+1));
	/*if (dtStr.indexOf(dtCh,pos2)!=-1 || isInteger(stripCharsInBag(dtStr, dtCh))==false){*/
	//alert(stripCharsInBag(dtStr,dtCh));
	if (isNaN(stripCharsInBag(dtStr,dtCh))){
		alert("Please enter a valid date")
		return false
	}
return true
}

function ValidateForm_date(val){
	var dt=document.getElementById(val)
	if(dt.value){
	if (isDate(dt.value)==false){
		dt.value="";
		dt.focus()
		return false
	}}
    return true
 }

</script>
{/literal}
<script language="javascript">
	
	{literal}
		function showCalendar(txt_id,img_id){
		var cal = new Zapatec.Calendar.setup({
		
		inputField:txt_id,
		ifFormat:"%m-%d-%Y %I:%M %p",
		button:img_id,
		showsTime:true

		});
		

		}
	{/literal}


//+++++++++++++++++++++++   DATE CHECKING FUNCTION 
function check_date(from_date,to_date)
{ldelim}
	
	split_val1=new Array();
	split_val1=from_date.split("-");
	
	laterY=split_val1[2];
	laterM=split_val1[0];
	laterD=split_val1[1];
	if(!laterY && !laterD)
	{ldelim}
		split_val1=from_date.split("/");
		
	{rdelim}
	
	
	split_val2=new Array();
	split_val2=to_date.split("-");
	laterY=split_val2[2];
	laterM=split_val2[0];
	laterD=split_val2[1];
	if(!laterY && !laterD)
	{ldelim}
		split_val2=to_date.split("/");
		
	{rdelim}
	
	
	
//alert(split_val1[2]);				
if(parseInt(split_val1[2]) > parseInt(split_val2[2]))
{ldelim}
    
	alert("From date must be less than to date.");
	return 0;
{rdelim}else{ldelim}
	if(split_val1[2] == split_val2[2])
	{ldelim}
	if(Number(split_val1[0]) > Number(split_val2[0]))
			{ldelim}
			    
				alert("From date must be less than to date.");
				
				return 0;
				
			{rdelim}else{ldelim}
				if(split_val1[0] == split_val2[0]){ldelim}
					if(split_val1[1] >= split_val2[1])
					{ldelim}
						
						alert("From date must be less than to date.");
						return 0;
					{rdelim}else{ldelim}
						return 1;
					{rdelim}
				{rdelim}
			{rdelim}
		{rdelim}
      {rdelim}


{rdelim}
//***********************CHECK YOUR DATE AGAINST TODAY'S DATE**************
function timeDifference(endDate)
{ldelim}
	obj=endDate;
	endDate=document.getElementById(endDate).value;
	var currentTime = new Date();
	var month = currentTime.getMonth() + 1;
	var day = currentTime.getDate();
	var year = currentTime.getFullYear();
        startDate=month + "-" + day + "-" + year;
	



	date1 = startDate;
	date2 = endDate;
	
	laterdate = date1.split("-");
	laterY=laterdate[2];
	laterM=laterdate[0];
	laterD=laterdate[1];
	
	earlierdate = date2.split("-");
	earlierY=earlierdate[2];
	earlierM=earlierdate[0];
	earlierD=earlierdate[1];
	
	var laterdate = new Date(laterY,laterM,laterD);
	var earlierdate = new Date(earlierY,earlierM,earlierD);
	
	var difference = laterdate.getTime() - earlierdate.getTime();
	
	var daysDifference = Math.floor(difference/1000/60/60/24);
	difference -= daysDifference*1000*60*60*24
	var hoursDifference = Math.floor(difference/1000/60/60);
	difference -= hoursDifference*1000*60*60
	var minutesDifference = Math.floor(difference/1000/60);
	difference -= minutesDifference*1000*60
	var secondsDifference = Math.floor(difference/1000);
	
	if(daysDifference >= 0)
	{ldelim}
		alert("Date must be greater than today's date");
		document.getElementById(obj).value="";
		document.getElementById(obj).focus;
		return false;
	{rdelim}else{ldelim}
		return true;
	{rdelim}

{rdelim}
function timeDifference_1(startdate,endDate)
{ldelim}
	obj=endDate;
	endDate=document.getElementById(endDate).value;
	startDate=document.getElementById(startdate).value;
	



	date1 = startDate;
	date2 = endDate;
	
	laterdate = date1.split("-");
	laterY=laterdate[2];
	laterM=laterdate[0];
	laterD=laterdate[1];
	if(!laterY && !laterD)
	{ldelim}
		laterdate = date1.split("/");
		laterY=laterdate[2];
		laterM=laterdate[0];
		laterD=laterdate[1];
		//alert(laterD);
	{rdelim}
	earlierdate = date2.split("-");
	earlierY=earlierdate[2];
	earlierM=earlierdate[0];
	earlierD=earlierdate[1];
	//alert(earlierD+" "+earlierY+" "+earlierM);
	if(!earlierY && !earlierD)
	{ldelim}
		earlierdate = date2.split("/");
		earlierY=earlierdate[2];
		earlierM=earlierdate[0];
		earlierD=earlierdate[1];
		
	{rdelim}
	
	var laterdate = new Date(laterY,laterM,laterD);
	var earlierdate = new Date(earlierY,earlierM,earlierD);
	
	var difference = laterdate.getTime() - earlierdate.getTime();
	
	var daysDifference = Math.floor(difference/1000/60/60/24);
	difference -= daysDifference*1000*60*60*24
	var hoursDifference = Math.floor(difference/1000/60/60);
	difference -= hoursDifference*1000*60*60
	var minutesDifference = Math.floor(difference/1000/60);
	difference -= minutesDifference*1000*60
	var secondsDifference = Math.floor(difference/1000);
	
	if(daysDifference >= 0)
	{ldelim}
		
		return daysDifference;
	{rdelim}

{rdelim}
</script>