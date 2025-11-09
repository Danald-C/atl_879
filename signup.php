<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<title>Sign up page.</title>
<link href="css_main/main.css" rel="stylesheet" type="text/css">
<link href="css_main/css_signup.css" rel="stylesheet" type="text/css">
<link href="css_main/main_extra_1.css" rel="stylesheet" type="text/css">


<script type="text/javascript">
function signup_Checked()
{
   var CheckboxID = "signup_Checkbox";
   var SubmitButtonContainerID = "signupBTN_Container";
   if( document.getElementById(CheckboxID).checked ) { document.getElementById(SubmitButtonContainerID).style.display = "block"; }
   else { document.getElementById(SubmitButtonContainerID).style.display = "none"; }
}
signup_Checked();
</script>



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


<table id="signup_Content_1"><tr><td>
<!--<article>
-->
<section id="signup_Section">
<div id="signup_Section_Title">
<h3>Join us by signing up below.</h3>
</div>

<div id="signup_Section_content">
<form action="function_extra.php" method="post">
<h4>Enter your sign up details.</h4>
<?
$add_NU_C_Array = @$_SESSION['Add_NU_C_Array'];
$Uname = $add_NU_C_Array[0];
$Uemail = $add_NU_C_Array[1];
$Ucomment = $add_NU_C_Array[2];


if( isset($_REQUEST['userntfound']) || $add_NU_C_Array ){ ?>
<div style="padding:10px; border:solid 1.5px red; background:#ccc;">
	Enter details below to signup and to successfully leave a comment.
    </div>
<?	}

?>
<input type="text" name="signup_fullname" placeholder="Fullname" required autofocus>
<input type="text" name="signup_username" value="<?=$Uname?>" placeholder="Username" required>
<input type="text" name="signup_Country" placeholder="Country" required>
<br />
<input type="tel" name="signup_Tel" placeholder="Number" required>
<input type="email" name="signup_Email" value="<?=$Uemail?>" placeholder="Email" autocomplete="off" required>
<br />
<input type="password" name="signup_Password" placeholder="Password" autocomplete="off" required>
<br />
<label for="signup_Checkbox" title="Please check this box in order to complete the signup process." style="cursor:pointer; margin:0; display:block; padding:0;">
<p style="color:#000; font-weight:bold; margin:0; padding:0;">
I agree<input type="checkbox" name="signup_Checkbox" id="signup_Checkbox" class="signup_Checkbox" onClick="signup_Checked()"  required/>
</p><br /><i>to the terms and conditions of this entity. See <a href="#" title="See Terms & Agreement."><b>terms</b></a></i>
</label>
<br />
<div id="signupBTN_Container" style="display:none;">
<input type="submit" name="signup_Submit" class="signup_Submit">
<span class="signup_SubmitBG">Sign Up</span>
</div>
</form>
</div>

</section>


<aside id="aside_Section">
<div id="aside_Section_Title">
<h3>Get to know what's playing.</h3>
</div>

<div id="aside_Section_Content">
<ul>
<li><img src="" />This is what's playing.This is what's playing.This is what's playing.</li>
</ul>
<ul>
<li><img src="" />This is what's playing.This is what's playing.This is what's playing.</li>
</ul>
<ul>
<li><img src="" />This is what's playing.This is what's playing.This is what's playing.</li>
</ul>
<ul>
<li><img src="" />This is what's playing.This is what's playing.This is what's playing.</li>
</ul>
<ul>
<li><img src="" />This is what's playing.This is what's playing.This is what's playing.</li>
</ul>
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