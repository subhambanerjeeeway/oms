<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
<title>Untitled Document</title>
</head>
<body>
{include file="header.tpl"}
<form name="frmLogin" action="validate_login.php" method="post">
<table width="50%" height="42" border="0" align="center" cellpadding="4" cellspacing="1">
{if $hello_world }
<tr>
    <td colspan="3" align="center">{$hello_world} </td>
  </tr>
{else}
<tr>

    <td colspan="3" align="center">Welcome, <font color="{#fontColor#}">Kunal!</font></td>
  </tr>
	
{/if}
  <tr>
    <td width="154" align="center">User Name </td>
    <td width="205">
      <input type="text" name="txtName" />
    </td>
  </tr>
  <tr>
    <td  align="center">Password</td>
    <td><input type="password" name="txtPassword" /></td>
  </tr>
   <tr>
    <td colspan="3" align="center"><input type="submit" name="Submit" value="Submit" /></td>
  </tr>
</table>
</form>
</body>
</html>
