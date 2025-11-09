<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<title>Welcome to 87.9 fm</title>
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
var buttons = { previous: $('#jslidernews3 .button-previous'), next: $('#jslidernews3 .button-next') };
var _complete = function(slider, index){
	$('#jslidernews3 .slider-description').animate({height:0});
	slider.find(".slider-description").animate( {height: 130} )
};
$('#jslidernews3').lofJSidernews( { 
	interval : 10000,
	direction: 'opacity',	
	easing: 'easeOutBounce',
	duration: 1200,
	auto: true,
	mainWidth:800,
	buttons: buttons,
	onComplete:_complete
} );
	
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
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;">CONTENT 1</h3>
</div>

</section>

<aside style="height:300px; float:right; width:300px; border-left:solid 1px #c8c8c8;">
<div style="width:265px; height:50px; margin:0 0 15px 15px; border-bottom:solid 3px orange; background:url('images/contenttitle_BG.png');">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;">SIDE BAR 1</h3>
</div>

</aside>

</article>



<article id="content_1">
<section style="height:300px; float:left; width:499px;;">
<div style="width:499px; height:50px; border-bottom:solid 3px orange; background:url('images/contenttitle_BG.png');">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;">CONTENT 2</h3>
</div>

</section>

<aside style="height:300px; float:right; width:300px; border-left:solid 1px #c8c8c8;">
<div style="width:265px; height:50px; margin:0 0 15px 15px; border-bottom:solid 3px orange; background:url('images/contenttitle_BG.png');">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;">SIDE BAR 2</h3>
</div>

</aside>

</article>




<?php
require_once("comment.php");
?>





<?=sidebar_ScialMdia();?>




<?php
require_once("footer.php");
?>



</body>

</html>