<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<title>Log in page.</title>
<link href="css_main/main.css" rel="stylesheet" type="text/css">
<link href="css_main/css_login.css" rel="stylesheet" type="text/css">
<link href="css_main/main_extra_1.css" rel="stylesheet" type="text/css">


<script src="javascript/jquery-1.9.1.min.js"></script>
<script src="javascript/javascript.js"></script>



<!--THESE ARE FOR THE SLIDER-->
<link rel="stylesheet" type="text/css" href="slider/css/style6.css" />

<!--THIS IS THE JQUERY LIBRARY, THIS MAKES ALL JQUERYS PLAY-->
<!--<script language="javascript" type="text/javascript" src="slider/js/jquery.js"></script>-->


<script language="javascript" type="text/javascript" src="slider/js/jquery.easing.js"></script>
<script language="javascript" type="text/javascript" src="slider/js/script.js"></script>

<script type="text/javascript">
$(document).ready( function(){	
var buttons = { previous:$('#jslidernews3 .button-previous') ,
next:$('#jslidernews3 .button-next') };
var _complete = function(slider, index){ 
$('#jslidernews3 .slider-description').animate({height:0});
slider.find(".slider-description").animate({height:130})

};;
$('#jslidernews3').lofJSidernews( { 
interval : 10000,
direction: 'opacity',	
easing: 'easeOutBounce',
duration: 1200,
auto: true,
mainWidth:800,
buttons: buttons,
onComplete:_complete } );	
});
</script>




<script type="text/javascript">
function close_L_in_mess()
{
   var close_Link_ID = "close_L_in_mess";
   var close_Container_ID = "user_Loggedin";
   if( document.getElementById(close_Link_ID) ) {
	   document.getElementById(close_Container_ID).style.display = "none"; }
}
close_L_in_mess();
</script>


</head>

<body>
<?
include("connection.php");
require_once("functions.php");
require_once("functions_extra.php");
?>


<span class="scrollToTop">Top</span>
<?=goback_Home()?>

<header>
<article id="header_content">
<section id="logo_box">
<div style="background:orange; border:solid 3px #c8c8c8; width:150px; height:115px; border-radius:0 0 10px 10px;">
<img style="border-radius:0 0 10px 10px;" src="images/atl_logo.png" title="Atlantis Radio">
</div>
</section>
<? require_once("interacts.php"); ?>

</article>
</header>

<?=main_Nav();?>




<?=scroll_Nav();?>



<? include("slider.php");?>


<table id="login_Content_1"><tr><td>
<!--<article id="content_1">
--><section id="login_Left_Section">
<div id="login_Left_Section_Title">
<h3>Atlantis Radio.</h3>
</div>

<div id="login_Left_Section_Content">
<p>Members can login to have full access.<br /><br />Are you already a member?<br /><br />Then just enter valid details using the form on the right.<br /><br />or not yet a member? <a href="signup.php">sign up</a> here!</p>
</div>
</section>

<aside id="aside_Login_Section">
<div id="aside_Login_Section_Title">
<h3>Log in to have full access.</h3>
</div>

<div id="aside_Login_Section_Content">
<h4>Enter your email and password.</h4>
<form method="post" action="index.php">
<?

$sessionfor_NU_C_Array = @$_SESSION['sessionfor_NU_C_Array'];
if( isset($_REQUEST['L_doesnot_Exist']) && $sessionfor_NU_C_Array ){ 

$Uname = $sessionfor_NU_C_Array[0];
$Uemail = $sessionfor_NU_C_Array[1];
$Ucomment = $sessionfor_NU_C_Array[2];

?>
<div style="padding:10px; border:solid 1.5px red; background:#ccc;">
Dear <b><?=$Uname?></b> you need to log in to successfully comment.
<!--	There's a login that's already active. Would you like to login a new one?-->
    </div>
<?	}elseif( isset($_REQUEST['wrongdetails']) && $sessionfor_NU_C_Array ){

$Uname = $sessionfor_NU_C_Array[0];
$Uemail = $sessionfor_NU_C_Array[1];
$Ucomment = $sessionfor_NU_C_Array[2];

?>
<div style="padding:10px; border:solid 1.5px red; background:#ccc;">
You are trying to comment with details that do not match your log in. Please correct them below.
<!--	There's a login that's already active. Would you like to login a new one?-->
    </div>
<?	}

?>
<input type="email" name="login_Email" placeholder="Email" value="<?=@$Uemail?>" autocomplete="off" required autofocus>
<input type="password" name="login_Password" placeholder="Password" required>
<input type="submit" id="login_BTN" name="login_Submit" class="login_Submit" onClick="login_BTN()" >
<span class="login_SubmitBG">
Log In
</span>
</form>
</div>
</aside>

<!--</article>
-->
</td></tr></table>





<?=sidebar_ScialMdia();?>



<?php
require_once("footer.php");
?>



</body>

</html>