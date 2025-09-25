<html>
<head>
<title>
    Weeks &amp; Leo
</title>
<link href="templates/css/main.css" rel="stylesheet" type="text/css" />
</head>
<body>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="55" align="center" valign="top"><br />
<br />
<img src="templates/weks_logo.gif" border="0" alt="Weeks&Leo" /><br />
<br />
<br />
<br />
</td>
  </tr>
  <tr>
    <td height="600" align="center" valign="top">
      <table width="300" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td align="left" valign="top">
    {if $logout eq 1}
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="50%" align="left" valign="middle">You are logged in</td>
        <td width="50%" align="right" valign="middle"><a href="admin/logout.php">LogOut</a></td>
      </tr>
    </table>
   {else}
    </td>
  </tr>
  <tr>
    <td align="left" valign="top">
    <form name="frmLogin" method="post" action="login.php">
    <table width="100%" border="0" cellspacing="2" cellpadding="4" class="bodLogin">
      <tr><td colspan="3"></td></tr>
      <tr>
        <td width="23%" align="left" valign="top" class="txtAll">User Name</td>
        <td width="3%" valign="top">:</td>
        <td width="67%" align="left" valign="top"><input type="text" name="username" size="28" id="username" value="{$smarty.post.username}"><span class="errLogin"><br />
{$name}</span></td>
      </tr>
      <tr>
        <td align="left" valign="top" class="txtAll">Password</td>
        <td valign="top">:</td>
        <td align="left" valign="top"><input type="password" name="pass" id="pass" size="28" value="{$smarty.post.pass}"><span  class="errLogin"><br />
{$pass}</span></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td align="left" valign="top"><input type="submit" name="btnLogin" value="Login"></td>
      </tr>
      <tr><td colspan="3"></td></tr>
    </table>
    </form>
{/if}
    </td>
  </tr>
</table>
    </td>
  </tr>
  <tr>
    <td align="center" valign="top">
      {include file=customer/footer.tpl}
    </td>
  </tr>
</table>
</body>
</html>






