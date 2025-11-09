<?php
session_start();
include("../connection.php");
require_once("../functions.php");
if (!isset($_SESSION['adminid'])){
header("location: index.php");
unset($_SESSION['adminid']);
	
	}else{	
	$adminid = $_SESSION['adminid'];
	$sql = @" SELECT firstname, lastname FROM administrator WHERE id = '$adminid' ";
$result = @mysql_query($sql);
if (!$result)
die('Database error: ' . mysql_error());
$admin_Details = mysql_fetch_array($result);
$idmin_Fname = $admin_Details['firstname'];
$idmin_Lname = $admin_Details['lastname'];
	?>
	
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>ADMINISTRATORS PAGE</title>
<link href="../css_main/main.css" rel="stylesheet" type="text/css">
<link href="css_admin/css_admin.css" rel="stylesheet" type="text/css">
<script src="../javascript/jquery-1.9.1.min.js"></script>
<script src="../javascript/javascript.js"></script>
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
<section id="admin_Profilebar">
<h4 style="background:url('../images/valid.png')no-repeat 5px 5px #9F9; font-size:1em;">You have successfully logged in as administrator.</h4><br />
<h4 style="float:left; font-size:1.2em; color:#ffffff;">
Welcome to the administration page</h4>

<h3 class="adminpro_Hover" style="float:left; font-size:1.5em; border-bottom:solid 1px #ffffff; border-top:solid 1px #ffffff; color:orange;">
<? echo ("$idmin_Fname $idmin_Lname"); ?>
<div class="admin_Profile">
<ul>
<li>
<a href="<?=$_SERVER['PHP_SELF']?>?logout">Log Out</a>
</li>
<li>Edit Profile</li>
<li>New Profile</li>
<li>Deactivate</li>
</ul>
</div>
</h3>

</section>
<section id="admin__Pcont">
<div id="admin__Pcont_Mbar">
<ul>

<li class="admin_Menu">Manage Content &nbsp;&nbsp;&nbsp;&nbsp;>>
<ul class="slide-to-right">
<div style="width:180px; height:300px; margin:35px 0 0 10px; padding:0;">
<li class="adminsub_Icon">
<img src="../images/adminsub_Icom.png" />
</li>
<li class="adminsub_Icon">
<img src="../images/adminsub_Icom.png" />
</li>
<li class="adminsub_Icon">
<img src="../images/adminsub_Icom.png" />
</li>
<li class="adminsub_Icon">
<img src="../images/adminsub_Icom.png" />
</li>
<li class="adminsub_Icon">
<img src="../images/adminsub_Icom.png" />
</li>
<li class="adminsub_Icon">
<img src="../images/adminsub_Icom.png" />
</li>
</div>
</ul>
</li>

<li>Accessories</li>
<li>Messages</li>
<li>Instructions</li>
<li>Last Menu</li>
</ul>
</div>

<div id="admin__Pcont_Rside">
<?
adminmain_Cont();
?>
</div>
</section>

<p style="margin:0 auto; display:block; width:780px;">Copyright<b>&copy;</b> Atlantis Radio<b>&reg;</b>.  All rights reserved 2016.</p>

</article>


</body>
</html>

    
<?	}	?>