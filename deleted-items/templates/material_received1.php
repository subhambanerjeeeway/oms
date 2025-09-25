<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
<title>Receiving Report </title>
<link href="../skin.css" rel="stylesheet" type="text/css" />
<link href="../images/main.css" rel="stylesheet" type="text/css" />
</head>
<link rel=stylesheet href="../cal_en/css/xc2_default.css" type="text/css">
<style type="text/css">
.foot, .foot_over, .foot_down { width:56px; margin:0px; }
.style1 {
	font-size: 14px;
	font-weight: bold;
}
.style2 {
	font-size: 12px;
	font-weight: bold;
}
</style>

<script language="javascript" src="../cal_en/config/xc2_default.js"></script>
<script language="javascript">
xcMods[1].order=1;

function setPrev(targetField, refField, defaultDate, lastDate) {
  targetField.value = dayOffset(lastDate,-7);
}

function setNext(targetField, refField, defaultDate, lastDate) {
  targetField.value = dayOffset(lastDate,7);
}

xcCSSFootOther=[["foot", "foot_over", "foot_down"],["foot", "foot_over", "foot_down"]];

xcFootTagSwitch=[2, 2, 0, 2, 0, 0, 0, 0];
//xcFootButtons=["&#171; 7 days", "7 days &#187;"];
//xcFootButtonSwitch=[1, 3];
xcFootButtonLinks=[setPrev, setNext]
</script>

<script language="javascript" src="../cal_en/script/xc2_inpage.js"></script>
<script language="javascript">
function new_po()
{
//alert("kunal");
window.location.href="new_po.php";
}

</script>
<body>
<form name="frmPoreport" action="#" method="post">
<table border="0" cellspacing="0" cellpadding="0" width="100%">
  <tr>
    <td style="padding-left:20px;padding-right:5px;">
		<table width="100%" border="0" cellspacing="2" cellpadding="2">
  <tr>
    <td width="98%" align="center" class="txtBlackbold">Material Receiver Report </td>
    <td width="2%">&nbsp;</td>
  </tr>
   <tr>
    <td width="98%" align="left" class="txtBlackbold" style="padding-left:100px"><!--<input type="button" value="  NEW  " name="btnNew" onclick="javascript: new_po();" />&nbsp;<input type="button" value="  VIEW ALL  " />--></td>
    <td width="2%">&nbsp;</td>
  </tr>
</table>
</td></tr></table>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" style="padding-top:15px">
		
		<fieldset>
		<legend>FIND Material  </legend><table width="66%" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="28%">&nbsp;</td>
            <td width="21%">&nbsp;</td>
            <td width="51%">&nbsp;</td>
          </tr>
          <tr>
            <td align="right"><span class="style1">By</span></td>
            <td align="center">Material Code </td>
            <td><input name="textarea22" type="text" value="" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="center">PO Number </td>
            <td><input name="textarea2" type="text" value="" /></td>
          </tr>
          <tr>
            <td>&nbsp;</td>
            <td align="center">Material Name </td>
            <td><input name="textarea" type="text" value="" /></td>
          </tr>
		  <tr>
            <td>&nbsp;</td>
            <td align="center">Received Date </td>
            <td><input name="txtPodate2" onclick="hideCalendars();" type="text" class="textarea_text" value="" size="15" />
            <img src="../images/cal.gif" align="absmiddle" onclick="showCalendar('',document.frmPoreport.txtPodate,this,'','holder',0,0,1)" width="14" height="14" border="0" alt="Click Here to Pick up the date" /></td>
          </tr>
          <tr>
            <td align="center" colspan="3">
			<fieldset><legend>Status</legend>
                <table width="98%" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="4%"><input type="checkbox" name="checkbox" value="checkbox" /></td>
                    <td width="4%">New</td>
                    <td width="4%"><input type="checkbox" name="checkbox2" value="checkbox" /></td>
                    <td width="12%">Quarantined</td>
                    <td width="4%"><input type="checkbox" name="checkbox22" value="checkbox" /></td>
                    <td width="9%">Rejected</td>
                    <td width="4%"><input type="checkbox" name="checkbox223" value="checkbox" /></td>
                    <td width="15%">Quality Check </td>
                    <td width="5%"><input type="checkbox" name="checkbox222" value="checkbox" /></td>
                    <td width="17%">In Production </td>
					<td width="5%"><input type="checkbox" name="checkbox222" value="checkbox" /></td>
                    <td width="17%">Consumed</td>
                  </tr>
                </table>
            </fieldset>			</td>
          </tr>
         
          <tr>
            <td colspan="3" align="center" style="padding-top:3px"><input type="submit" name="Submit" value="SEARCH" /></td>
          </tr>
        </table>
		</fieldset>
		
		</td>
      </tr>
	  <tr>
        <td align="center" style="padding-top:15px"><p>&nbsp;</p>
          </td>
	  </tr>
      <tr>
        <td align="center"  style="padding-top:15px" ><fieldset><legend>List View</legend>
          <table width="90%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="14%" class="text-special-black">Material Code </td>
              <td width="19%" class="text-special-black">PO Number </td>
              <td width="25%" class="text-special-black">Material Name </td>
              <td width="23%" class="text-special-black">Received Date </td>
              <td width="19%" class="text-special-black">Status</td>
            </tr>
            <tr>
              <td><a href="material_received2.php">123</a></td>
              <td>08111</td>
              <td>Acetaminophen Tablet </td>
              <td>02-11-2008</td>
			  <td>New</td>
            </tr>
            <tr>
              <td><a href="material_received2.php">123</a></td>
              <td>08111</td>
              <td>Acetaminophen Tablet</td>
              <td>02-11-2008</td>
			  <td>Consumed</td>
            </tr>
            <tr>
               <td><a href="material_received2.php">123</a></td>
              <td>08111</td>
              <td>Acetaminophen Tablet</td>
              <td>02-11-2008</td>
			  <td>QC</td>
            </tr>
			
          </table>
        </fieldset></td>
      </tr>
	  
	 
    </table></td>
  </tr>
</table>
</form>
        
          
          </body>
</html>
