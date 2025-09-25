<script language="javascript">

function split_time_date(val)
{ldelim}
	var pos=val.indexOf('-');
	var len=val.length;
	var month=val.substring(0,pos);
	//alert("Month"+month);
	var text=val.substring(pos+1,len);
	//alert(text);
	var pos2=text.indexOf('-');
	var day=text.substring(0,pos2);
	//alert("Day"+day);
	var topic=text.substring(pos2+1,text.length);
	var pos3=topic.indexOf(' ');
	var year=topic.substring(0,pos3);
	//alert("Year"+year);
	document.getElementById("req_year").value=year;
	var topic1=text.substring(pos3+4,text.length);
	//alert(topic1);
	var pos4=topic1.indexOf(':');
	var hour=topic1.substring(0,pos4);
	//alert(n4);
	var minute=text.substring(pos4+9,text.length);
	
	return(mktime(hour, minute, 0, month, day, year));
{rdelim}


function mktime() {ldelim}
	/*
		To Call This Function 
		
		mktime(HH,MM,SS,Month,Day,Full Year)
	*/
    var no, ma = 0, mb = 0, i = 0, d = new Date(), argv = arguments, argc = argv.length;
    d.setHours(0,0,0); d.setDate(1); d.setMonth(1); d.setYear(1972);
 
    var dateManip = {ldelim}
        0: function(tt){ldelim} return d.setHours(tt); {rdelim},
        1: function(tt){ldelim} return d.setMinutes(tt); {rdelim},
        2: function(tt){ldelim} set = d.setSeconds(tt); mb = d.getDate() - 1; return set; {rdelim},
        3: function(tt){ldelim} set = d.setMonth(parseInt(tt)-1); ma = d.getFullYear() - 1972; return set; {rdelim},
        4: function(tt){ldelim} return d.setDate(tt+mb); {rdelim},
        5: function(tt){ldelim} return d.setYear(tt+ma); {rdelim}
    {rdelim};
    
    for( i = 0; i < argc; i++ ){ldelim}
        no = parseInt(argv[i]*1);
        if (isNaN(no)) {ldelim}
            return false;
        {rdelim} else {ldelim}
            // arg is number, let's manipulate date object
            if(!dateManip[i](no)){ldelim}
                // failed
                return false;
            {rdelim}
        {rdelim}
    {rdelim}
 
    return Math.floor(d.getTime()/1000);
{rdelim}


</script>