<?php /* Smarty version 2.6.18, created on 2016-06-06 13:57:14
         compiled from login.tpl */ ?>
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
    <?php if ($this->_tpl_vars['logout'] == 1): ?>
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="50%" align="left" valign="middle">You are logged in</td>
        <td width="50%" align="right" valign="middle"><a href="admin/logout.php">LogOut</a></td>
      </tr>
    </table>
   <?php else: ?>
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
        <td width="67%" align="left" valign="top"><input type="text" name="username" size="28" id="username" value="<?php echo $_POST['username']; ?>
"><span class="errLogin"><br />
<?php echo $this->_tpl_vars['name']; ?>
</span></td>
      </tr>
      <tr>
        <td align="left" valign="top" class="txtAll">Password</td>
        <td valign="top">:</td>
        <td align="left" valign="top"><input type="password" name="pass" id="pass" size="28" value="<?php echo $_POST['pass']; ?>
"><span  class="errLogin"><br />
<?php echo $this->_tpl_vars['pass']; ?>
</span></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td align="left" valign="top"><input type="submit" name="btnLogin" value="Login"></td>
      </tr>
      <tr><td colspan="3"></td></tr>
    </table>
    </form>
<?php endif; ?>
    </td>
  </tr>
</table>
    </td>
  </tr>
  <tr>
    <td align="center" valign="top">
      <?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => "customer/footer.tpl", 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
    </td>
  </tr>
</table>
</body>
</html>





