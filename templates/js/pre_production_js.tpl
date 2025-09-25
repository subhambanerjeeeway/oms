<script type="text/javascript">	
	/******************************************New javascript function****************************/
	function responseShowSignInBox() 
	{ldelim}
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			document.getElementById("loginDivId").innerHTML=xmlArray[0];
			/************************************************/
		{rdelim}
	{rdelim}
	
	function showSignInBox(sign_type,str,pos) // 1 visible, 0 hidden
	{ldelim}
		var iState=1;
		var myWidth = 0, myHeight = 0;
		if( typeof( window.innerWidth ) == 'number') 
		{ldelim}
			myWidth = window.innerWidth;
			myHeight = window.innerHeight;
		{rdelim} 
		else if( document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight )) 
		{ldelim}
			myWidth = document.documentElement.clientWidth;
			myHeight = document.documentElement.clientHeight;
		{rdelim} 
		else if( document.body && (document.body.clientWidth || document.body.clientHeight)) 
		{ldelim}
			myWidth = document.body.clientWidth;
			myHeight = document.body.clientHeight;
		{rdelim}
		var Width = myWidth+500;
		var hight= myHeight;

		document.getElementById("headerTD").innerHTML="<u>Please sign in for Pre-Production Check</u>";
		
		var obj = document.layers ? document.layers["demodiv"] :
		document.getElementById ?  document.getElementById("demodiv").style :
		document.all["demodiv"].style;
		obj.display = document.layers ? (iState ? "block" : "none") :
		(iState ? "block" : "none");
		hight=document.getElementById("mY").value;

		document.getElementById("demodiv").style.left=Width/130;
		document.getElementById("demodiv").style.top=Number(hight)+380;

		sendRequestNew("../ajax/batch_processing.php","test_id="+str+"&sign_type="+sign_type+"&pos="+pos+"&action_type=login","POST",responseShowSignInBox);
	{rdelim}
	/******************************************New javascript function****************************/

	function showPasswordBox(sign_type,str,pos, userid)
	{ldelim}
		if(userid == '' || userid == 0)
		{ldelim}
		      alert("Please select a user.");
		      return false;
		{rdelim}
		/*
		if(document.getElementById("a_value" + pos).value == ""){ldelim}
		      alert("Please enter A.value");
		      document.getElementById("a_value" + pos).focus();
		      return false;
		{rdelim}
		*/

		var iState=1;
		var myWidth = 0, myHeight = 0;
		if( typeof( window.innerWidth ) == 'number') 
		{ldelim}
			myWidth = window.innerWidth;
			myHeight = window.innerHeight;
		{rdelim} 
		else if( document.documentElement && (document.documentElement.clientWidth || document.documentElement.clientHeight )) 
		{ldelim}
			myWidth = document.documentElement.clientWidth;
			myHeight = document.documentElement.clientHeight;
		{rdelim} 
		else if( document.body && (document.body.clientWidth || document.body.clientHeight)) 
		{ldelim}
			myWidth = document.body.clientWidth;
			myHeight = document.body.clientHeight;
		{rdelim}
		var Width = myWidth+500;
		var hight= myHeight;

		document.getElementById("headerTD").innerHTML="<u>Please enter the password for Pre-Production Check</u>";
		
		var obj = document.layers ? document.layers["demodiv"] :
		document.getElementById ?  document.getElementById("demodiv").style :
		document.all["demodiv"].style;
		obj.display = document.layers ? (iState ? "block" : "none") :
		(iState ? "block" : "none");
		hight=document.getElementById("mY").value;

		document.getElementById("demodiv").style.left=Width/130;
		document.getElementById("demodiv").style.top=Number(hight)+380;
		
		var a_value = document.getElementById("a_value"+pos).value;
		sendRequestNew("../ajax/batch_processing.php","test_id="+str+"&sign_type="+sign_type+"&pos="+pos+"&action_type=password"+"&uid="+userid+"&a_value="+a_value,"POST",responsePasswordBox);

	{rdelim}

	function responsePasswordBox() 
	{ldelim}
		var data=null;
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			document.getElementById("loginDivId").innerHTML=xmlArray[0];
			/************************************************/
		{rdelim}
	{rdelim}

	function closeToggleBox()
	{ldelim}
		document.getElementById("demodiv").style.display='none';
	{rdelim}
	
	function edit_form()
	{ldelim}
		document.getElementById("mode").value="edit";
		document.frmPreproductionchk.submit();
	{rdelim}
	
	function doSignIn(sign_type,test_id,pos){ldelim}
	    uid = 0;

	    if(sign_type == "done")
	    {ldelim}
		if(document.getElementById("done_by" + pos)){ldelim}
		    if(document.getElementById("done_by" + pos).value == ""){ldelim}
			  alert("Please select a user");
			  document.getElementById("done_by" + pos).focus();
			  return false;
		    {rdelim}
		{rdelim}
	    {rdelim} else {ldelim}
		if(document.getElementById("checked_by" + pos)){ldelim}
		    if(document.getElementById("checked_by" + pos).value == ""){ldelim}
			  alert("Please select a user");
			  document.getElementById("checked_by" + pos).focus();
			  return false;
		    {rdelim}
		{rdelim}
	    {rdelim}

/*
	    if(document.getElementById("a_value" + pos).value == ""){ldelim}
		  alert("Please enter A.value");
		  document.getElementById("a_value" + pos).focus();
		  return false;
	    {rdelim}
*/

	    if(sign_type == "done")
	      uid = document.getElementById("done_by"+pos).value;
	    else
	      uid = document.getElementById("checked_by"+pos).value;

	    a_value = document.getElementById("a_value"+pos).value;
	    sendRequestNew("../ajax/batch_processing.php","userid="+uid+"&test_id="+test_id+"&sign_type="+sign_type+"&pos="+pos+"&batch_id="+{$smarty.request.batch_id}+"&action_type=account_validate"+"&a_value="+a_value,"POST",responseDoSignIn);

	{rdelim}
	function responseDoSignIn()
	{ldelim}
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			if(xmlArray[4]=='S')
			{ldelim}
				var action_id=xmlArray[1];
				document.getElementById(action_id).innerHTML=xmlArray[2];
				document.getElementById(xmlArray[3]).value='Y';
				closeToggleBox();
				for(i=1; i<=24; i++)
				{ldelim}
				    if(document.getElementById("done_by"+i) && xmlArray[6] == "done")
				    {ldelim}
					document.getElementById("done_by"+i).value = xmlArray[5];
				    {rdelim}
				    if(document.getElementById("checked_by"+i) && xmlArray[6] == "check")
				    {ldelim}
					document.getElementById("checked_by"+i).value = xmlArray[5];
				    {rdelim}
				{rdelim}
			{rdelim}
			else
			{ldelim}
				document.getElementById("errorLoginId").innerHTML="<font color='red'><i>Invalid username/password...Please try again.</font></i>";
			{rdelim}
			/************************************************/
		{rdelim}
	{rdelim}


	function checkPasswordField(test_id,sign_type,pos, uid, a_value)
	{ldelim}
		
		if(document.getElementById("pass").value=='')
		{ldelim}
			alert("Please enter your password");
			document.getElementById("pass").focus();
			return false;
		{rdelim}
		
		var pass=document.getElementById("pass").value;

		sendRequestNew("../ajax/batch_processing.php","userid="+uid+"&pass="+pass+"&test_id="+test_id+"&sign_type="+sign_type+"&pos="+pos+"&batch_id="+{$smarty.request.batch_id}+"&action_type=password_validate"+"&a_value="+a_value,"POST",responsePassword);
	{rdelim}

	function responsePassword()
	{ldelim}
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			if(xmlArray[4]=='S')
			{ldelim}
				var action_id=xmlArray[1];
				document.getElementById(action_id).innerHTML=xmlArray[2];
				document.getElementById(xmlArray[3]).value='Y';
				closeToggleBox();
				for(i=1; i<=24; i++)
				{ldelim}
				    if(document.getElementById("done_by"+i) && xmlArray[6] == "done")
				    {ldelim}
					document.getElementById("done_by"+i).value = xmlArray[5];
				    {rdelim}
				    if(document.getElementById("checked_by"+i) && xmlArray[6] == "check")
				    {ldelim}
					document.getElementById("checked_by"+i).value = xmlArray[5];
				    {rdelim}
				{rdelim}
			{rdelim}
			else
			{ldelim}
				document.getElementById("errorLoginId").innerHTML="<font color='red'><i>Invalid username/password...Please try again.</font></i>";
			{rdelim}
			/************************************************/
		{rdelim}
	{rdelim}

	function checkLoginField(test_id,sign_type,pos)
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
		var username=document.getElementById("username").value;
		var pass=document.getElementById("pass").value;

		sendRequestNew("../ajax/batch_processing.php","username="+username+"&pass="+pass+"&test_id="+test_id+"&sign_type="+sign_type+"&pos="+pos+"&batch_id="+{$smarty.request.batch_id}+"&action_type=login_validate","POST",responseSignIn);
	{rdelim}
	function responseSignIn()
	{ldelim}
		if (req.readyState==READY_STATE_COMPLETE)
		{ldelim}
			var xmlDoc = req.responseText;
			var xmlArray=xmlDoc.split("^");
			if(xmlArray[4]=='S')
			{ldelim}
				var action_id=xmlArray[1];
				document.getElementById(action_id).innerHTML=xmlArray[2];
				document.getElementById(xmlArray[3]).value='Y';
				closeToggleBox();
			{rdelim}
			else
			{ldelim}
				document.getElementById("errorLoginId").innerHTML="<font color='red'><i>Invalid username/password...Please try again.</font></i>";
			{rdelim}
			/************************************************/
		{rdelim}
	{rdelim}	

	function validateNext()
	{ldelim}	
		row = document.getElementById("number_of_row").value - 1;
		if(document.getElementById("a_value" + row))
		{ldelim}
			for(i=1; i <= row; i++){ldelim}
				/*
				if(document.getElementById("a_value" + i)){ldelim}
					if(document.getElementById("a_value" + i).value == ""){ldelim}
						alert("Please enter all the A.values");
						document.getElementById("a_value" + i).focus();
						return false;
					{rdelim}
				{rdelim}
				*/
				if(document.getElementById("done_by" + i)){ldelim}
					alert("Please sign all the Done By/Date");
					document.getElementById("done_by" + i).focus();
					return false;
				{rdelim}
				if(document.getElementById("checked_by" + i)){ldelim}
					alert("Please sign all the Checked By/Date");
					document.getElementById("checked_by" + i).focus();
					return false;
				{rdelim}
			{rdelim}
			location.href='pre_production.php?batch_id={$smarty.request.batch_id}&mode=saveandsubmit';
		{rdelim}
		if(row == 0)
		location.href='pre_production.php?batch_id={$smarty.request.batch_id}&mode=saveandsubmit';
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