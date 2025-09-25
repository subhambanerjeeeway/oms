<script language="javascript">
 function closeToggleBox()
{ldelim}
	document.getElementById("demodiv").style.display='none';
{rdelim}
function responseShowSignInBox() 
{ldelim}
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{ldelim}
		var xmlDoc = req.responseText;
		document.getElementById("loginBoxID").innerHTML=xmlDoc;
	{rdelim}
{rdelim}

function responseForPassword()
{ldelim}
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{ldelim}
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split('^');

		if(xmlArray[0]=='F')
		{ldelim}
			document.getElementById("errorLoginId").innerHTML="<font color='red'><i>Invalid username/password...Please try again.</font></i>";
			document.getElementById("countID"+xmlArray[1]).innerHTML=xmlArray[2];
		{rdelim}
		else if(xmlArray[0]=='S')
		{ldelim}
			document.getElementById("countID"+xmlArray[1]).innerHTML=xmlArray[2];
			for(i=1;i<=2;i++){ldelim}
			    document.getElementById("done_by"+i).value = xmlArray[3];
			{rdelim}
			closeToggleBox();
		{rdelim}
	{rdelim}
{rdelim}


function responseSignIn()
{ldelim}
	var data=null;
	if (req.readyState==READY_STATE_COMPLETE)
	{ldelim}
		var xmlDoc = req.responseText;
		var xmlArray=xmlDoc.split('^');

		if(xmlArray[0]=='F')
		{ldelim}
			document.getElementById("errorLoginId").innerHTML="<font color='red'><i>Invalid username/password...Please try again.</font></i>";
			document.getElementById("countID"+xmlArray[1]).innerHTML=xmlArray[2];
		{rdelim}
		else if(xmlArray[0]=='S')
		{ldelim}
			document.getElementById("countID"+xmlArray[1]).innerHTML=xmlArray[2];
			closeToggleBox();
		{rdelim}
	{rdelim}
{rdelim}

function showPasswordBox(str,iState, userid) // 1 visible, 0 hidden
{ldelim}
	document.getElementById("errorLoginId").innerHTML=''

	if(userid == '')
	    return false;

	if(document.getElementById("count_val").value == ""){ldelim}
	    alert("Please enter the count value");
	    return false;
	{rdelim}	

	var myWidth = 0, myHeight = 0;
	if( typeof( window.innerWidth ) == 'number' ) 
	{ldelim}
		myWidth = window.innerWidth;
		myHeight = window.innerHeight;
	{rdelim} 
	else if(document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight )) 
	{ldelim}
		myWidth = document.documentElement.clientWidth;
		myHeight = document.documentElement.clientHeight;
	{rdelim} 
	else if(document.body && (document.body.clientWidth || document.body.clientHeight)) 
	{ldelim}
		myWidth = document.body.clientWidth;
		myHeight = document.body.clientHeight;
	{rdelim}
 
	var Width = myWidth+500;
	var hight= myHeight;
	document.getElementById("headerTD").innerHTML="<u>Please Sign In</u>";
	
	var obj = document.layers ? document.layers["demodiv"] :
	document.getElementById ?  document.getElementById("demodiv").style :
	document.all["demodiv"].style;
	obj.display = document.layers ? (iState ? "block" : "none") :(iState ? "block" : "none");

	hight=document.getElementById("mY").value;

	document.getElementById("demodiv").style.left=Width/130;
	document.getElementById("demodiv").style.top=Number(hight)+380;

	sendRequestNew("{$smarty.config.ajax}/batch_processing.php","type="+str+"&action_type=induction_login"+"&userid="+userid,"POST",responseShowSignInBox);
{rdelim}


function toggleBox(str,iState) // 1 visible, 0 hidden
{ldelim}
	document.getElementById("errorLoginId").innerHTML=''

	var myWidth = 0, myHeight = 0;
	if( typeof( window.innerWidth ) == 'number' ) 
	{ldelim}
		myWidth = window.innerWidth;
		myHeight = window.innerHeight;
	{rdelim} 
	else if(document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight )) 
	{ldelim}
		myWidth = document.documentElement.clientWidth;
		myHeight = document.documentElement.clientHeight;
	{rdelim} 
	else if(document.body && (document.body.clientWidth || document.body.clientHeight)) 
	{ldelim}
		myWidth = document.body.clientWidth;
		myHeight = document.body.clientHeight;
	{rdelim}

	var Width = myWidth+500;
	var hight= myHeight;
	document.getElementById("headerTD").innerHTML="<u>Please Sign In</u>";
	
	var obj = document.layers ? document.layers["demodiv"] :
	document.getElementById ?  document.getElementById("demodiv").style :
	document.all["demodiv"].style;
	obj.display = document.layers ? (iState ? "block" : "none") :(iState ? "block" : "none");

	hight=document.getElementById("mY").value;

	document.getElementById("demodiv").style.left=Width/130;
	document.getElementById("demodiv").style.top=Number(hight)+380;

	sendRequestNew("{$smarty.config.ajax}/batch_processing.php","type="+str+"&&action_type=induction_login","POST",responseShowSignInBox);
{rdelim}

function checkPasswordField(type)
{ldelim}
	if(document.getElementById("pass").value=='')
	{ldelim}
		alert("Please enter your password");
		document.getElementById("pass").focus();
		return false;
	{rdelim}
	document.getElementById("countID"+type).innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'><br><font color='red'><b>Please Wait</b></font>";

	setTimeout("waitAndShowLoadingImageForPassword("+type+")",2000);
{rdelim}

function checkIsSignInOrPasswordRequired(type)
{ldelim}
    var userid = document.getElementById("done_by"+type).value
    if(userid == "" || userid == 0){ldelim}
	alert("Please select the user."); return false;
    {rdelim}

    if(document.getElementById("count_val").value == ""){ldelim}
	alert("Please enter the count value");
	document.getElementById("count_val").focus();
	return false;
    {rdelim}

    if(document.getElementById("count_val").value)
    {ldelim}
	    count_val=document.getElementById("count_val").value;
    {rdelim}
    else
    {ldelim}
	    count_val={$batch_info.item_qty};
    {rdelim}

    sendRequestNew("../ajax/batch_processing.php","userid="+userid+"&type="+type+"&batch_id={$smarty.request.batch_id}&action_type=induction_login_validate_direct&count_val="+count_val,"POST",responseSignIn);
    
{rdelim}

function checkLoginField(type)
{ldelim}
	if(document.getElementById("username").value=='')
	{ldelim}
		alert("Please enter your user name");
		document.getElementById("username").focus();
		return false;
	{rdelim}
	if(document.getElementById("pass").value=='')
	{ldelim}
		alert("Please enter your password");
		document.getElementById("pass").focus();
		return false;
	{rdelim}
	document.getElementById("countID"+type).innerHTML="<image src='../templates/images/ajax_loader_batch.gif' border='0'><br><font color='red'><b>Please Wait</b></font>";

	setTimeout("waitAndShowLoadingImage("+type+")",2000);
{rdelim}

function waitAndShowLoadingImage(type)
{ldelim}
	if(document.getElementById("count_val").value)
	{ldelim}
		count_val=document.getElementById("count_val").value;
	{rdelim}
	else
	{ldelim}
		count_val={$batch_info.item_qty};
	{rdelim}

	var username=document.getElementById("username").value;
	var pass=document.getElementById("pass").value;

	sendRequestNew("../ajax/batch_processing.php","username="+document.getElementById("username").value+"&pass="+document.getElementById("pass").value+"&type="+type+"&batch_id={$smarty.request.batch_id}&action_type=induction_login_validate&count_val="+count_val,"POST",responseSignIn);
{rdelim}


function waitAndShowLoadingImageForPassword(type)
{ldelim}
	if(document.getElementById("count_val").value)
	{ldelim}
		count_val=document.getElementById("count_val").value;
	{rdelim}
	else
	{ldelim}
		count_val={$batch_info.item_qty};
	{rdelim}

	var pass=document.getElementById("pass").value;

	sendRequestNew("../ajax/batch_processing.php","userid="+document.getElementById("userid").value+"&pass="+document.getElementById("pass").value+"&type="+type+"&batch_id={$smarty.request.batch_id}&action_type=induction_password_validate&count_val="+count_val,"POST",responseForPassword);
{rdelim}

  function processEnterKey(e,button)
  {ldelim}
      if (null == e)
	  e = window.event ;
      if (e.keyCode == 13) {ldelim}
	  document.getElementById(button).click();
	  return false;
      {rdelim}
  {rdelim}
        
</script>