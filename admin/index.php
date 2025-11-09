<?php
session_start();
include("../connection.php");
require_once("../functions.php");
if ( !isset($_POST['adminlogin_BTN']) ){ ?>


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
<input type="text" name="admin_Uname" placeholder="Username" autocomplete="off" required autofocus>
<input type="password" name="password" placeholder="Password" required>
<input type="submit" id="login_BTN" name="adminlogin_BTN" class="login_Submit" onClick="login_BTN()" >
<span class="login_SubmitBG">
Log In
</span>
</form>
</div>

</article>

</body>
</html>
<?
}else{
$admin_Uname = @$_POST['admin_Uname'];
$admin_Pword = @$_POST['password'];
$sql = @" select * from adminlogin left join administrator on adminlogin.adminid = administrator.id where adminlogin.username = '$admin_Uname' and adminlogin.password = '$admin_Pword' ";
$result = @mysql_query($sql);
if (!$result)
die('Database error: ' . mysql_error());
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
<input type="text" name="admin_Uname" value="<? echo ("$admin_Uname"); ?>" placeholder="Username" autocomplete="off" required autofocus>
<input type="password" name="password" value="<? echo ("$admin_Pword"); ?>" placeholder="Password" required>
<input type="submit" id="login_BTN" name="adminlogin_BTN" class="login_Submit" onClick="login_BTN()" >
<span class="login_SubmitBG">
Log In
</span>

<?
$admin_Details = mysql_fetch_array($result);
if (!$admin_Details){
die("<img src='../images/invalid.png' />Administrator's given info is incorrect!");
}else{
$idmin_Id = $admin_Details['id'];
$idmin_Fname = $admin_Details['username'];
$idmin_Pword = $admin_Details['password'];
header("location: adminloginhandle.php");
$_SESSION['adminid'] = $idmin_Id;
$_SESSION['adminun'] = $admin_Uname;
$_SESSION['adminpw'] = $admin_Pword;
}
?>

</form>
</div>

</article>

</body>
</html>

<?
}	?>