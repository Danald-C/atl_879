<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<title>Contact us page.</title>
<link href="css_main/main.css" rel="stylesheet" type="text/css">
<link href="css_main/css_contact.css" rel="stylesheet" type="text/css">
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


<article id="content_1">
<section style="height:300px; float:left; width:499px;;">
<div style="width:499px; height:50px; border-bottom:solid 3px orange; background:url('images/contenttitle_BG.png');">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;
font:1.5em Bitter, 'Helvetica', Georgia, Times, Times New Roman, serif;">Finding us is just a click away.</h3>
</div>
<div style="color:#666; font:1.3em Bitter, 'Helvetica', Georgia, Times, Times New Roman, serif; padding:0 20px;">
<h4>Three things you must know <a href="#">about us</a>:</h4>
<p style="margin:1px 0;">You are assured of a complete confidentiallity of information.</p><br /><p style="margin:1px 0;">Our rapid response group are always available for your service.</p><br /><p style="margin:1px 0;">Easy access.....No long things!</p>
</div>
</section>

<aside style="height:300px; float:right; width:300px; border-left:solid 1px #c8c8c8;">
<div style="width:265px; height:50px; margin:0 0 15px 15px; border-bottom:solid 3px orange; background:url('images/contenttitle_BG.png');">
<h3 style="color:#666; font:1.3em Bitter, 'Helvetica', Georgia, Times, Times New Roman, serif; padding:0 20px; padding:15px 0 0 15px; margin:0px;">Aside 1</h3>
</div>

</aside>

</article>



<article id="contact_Us">
<section style="height:300px; float:left; width:799px;">
<div style="width:799px; height:50px; border-bottom:solid 3px orange; background:url('images/contenttitle_BG.png');">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px; font:1.5em Bitter, 'Helvetica', Georgia, Times, Times New Roman, serif;">Fill in with valid details below.</h3>
</div>

<div style="width:799px; height:245px;">
<form action="" method="post">
<input type="text" name="fullname" placeholder="Fullname" required autofocus>
<input type="text" name="contactUS_Country" placeholder="Country" required>
<br />
<input type="tel" name="contactUS_Tel" placeholder="Number" required>
<input type="email" name="contactUS_Email" placeholder="Email" autocomplete="off" required>
<br />
<textarea name="contact_Comment" placeholder="Request" cols="20" rows="2" required wrap></textarea>
<br />
<input type="submit" name="contactUS_Submit" class="contactUS_Submit">
<span class="contactUS_SubmitBG"><b>Send</b> Request</span>
</form>
</div>
</section>

</article>





<?=sidebar_ScialMdia();?>



<?php
require_once("footer.php");
?>



</body>

</html>