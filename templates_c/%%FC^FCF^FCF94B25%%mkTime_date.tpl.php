<?php /* Smarty version 2.6.18, created on 2016-06-06 14:48:49
         compiled from js/mkTime_date.tpl */ ?>
<script language="javascript">

function split_time_date(val)
{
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
}


function mktime() {
	/*
		To Call This Function 
		
		mktime(HH,MM,SS,Month,Day,Full Year)
	*/
    var no, ma = 0, mb = 0, i = 0, d = new Date(), argv = arguments, argc = argv.length;
    d.setHours(0,0,0); d.setDate(1); d.setMonth(1); d.setYear(1972);
 
    var dateManip = {
        0: function(tt){ return d.setHours(tt); },
        1: function(tt){ return d.setMinutes(tt); },
        2: function(tt){ set = d.setSeconds(tt); mb = d.getDate() - 1; return set; },
        3: function(tt){ set = d.setMonth(parseInt(tt)-1); ma = d.getFullYear() - 1972; return set; },
        4: function(tt){ return d.setDate(tt+mb); },
        5: function(tt){ return d.setYear(tt+ma); }
    };
    
    for( i = 0; i < argc; i++ ){
        no = parseInt(argv[i]*1);
        if (isNaN(no)) {
            return false;
        } else {
            // arg is number, let's manipulate date object
            if(!dateManip[i](no)){
                // failed
                return false;
            }
        }
    }
 
    return Math.floor(d.getTime()/1000);
}


</script>