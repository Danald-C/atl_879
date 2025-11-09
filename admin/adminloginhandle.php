<?php
session_start();
include("../connection.php");
require_once("../functions.php");
if ( !isset($_SESSION['adminid']) ){
	header("location: index.php");
	}else{ 
	header("Refresh: 3; URL=http://localhost/atl_879/admin/adminpage.php");
	?>
    
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>ADMINISTRATORS PAGE</title>
<link href="../css_main/main.css" rel="stylesheet" type="text/css">
<link href="css_admin/css_admin.css" rel="stylesheet" type="text/css">
</head>

<body>

<header>
<article id="header_content">
<section id="logo_box">
<div style="background:orange; border:solid 3px #c8c8c8; width:150px; height:115px; border-radius:0 0 10px 10px;">
<img style="border-radius:0 0 10px 10px;" src="../images/atl_logo.png" title="Atlantis Radio">
</div>
</section>
<section id="search_box">
<h3>Administration Page</h3>
</section>
</article>
</header>
<br />
<br />
<br />
<article id="admin_Body">
<br />
<br />
<br />
<br />
<br />
<br />
<div id="admin_Login">
<h4>Enter your username and password.</h4>
<form method="post" action="<?=$_SERVER['PHP_SELF']?>">
<br />
<br />
<input disabled="disabled" name="admin_Uname" value="<? echo $_SESSION['adminun']; ?>" placeholder="Username" autocomplete="off" required autofocus>
<input type="password" name="password" value="<? echo $_SESSION['adminpw']; ?>" placeholder="Password" required>
<input disabled="disabled" id="login_BTN" name="adminlogin_BTN" class="login_Submit" onClick="login_BTN()" >
<span class="login_SubmitBG">
Log In
</span>
<?
preloader();
?>
</form>
</div>
</article>

</body>
</html>
    
<?    }

?>