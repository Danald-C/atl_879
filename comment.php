<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<link href="css_main/css_login.css" rel="stylesheet" type="text/css">

<script type="text/javascript">
function show_Reply()
{
   var show_Reply = document.getElementById("show_Reply");
   var type_Reply = document.getElementById("type_Reply");
   var users_ID = document.getElementById("users_ID");
   if( show_Reply && type_Reply.style.display == "none" ) { alert("Oops...", "<input type='text'>", "error");/*type_Reply.style.display = "block"*/; }
   else { type_Reply.style.display = "none"; }
}
</script>


</head>

<body>



<article id="content_2">
<section id="comment_Form" style="height:auto; padding:0;">
<table><tr><td>
<form method="post" action="functions_extra.php"  id="leave_Comment">
<input type="submit" id="comment_BTN" name="comment_Submit" class="comment_Submit" onClick="comment_BTN()" >
<span class="comment_SubmitBG">
Leave a Comment...
</span>
<div id="div_Comment" style='width:485px; height:155px; position:relative; top:-40px; display:none;'>
<input type="text" name="username" placeholder="Username" maxlength="20" autofocus required>
<input type="email" name="email" placeholder="Email" autocomplete="off" required>
  <textarea id="comment" name="user_Comment" placeholder="Comment" class="comment" required></textarea>
  </div>
</form>
</td></tr></table>
</section>
<section id="display_Comment">

<div style="border-bottom:solid 1px orange; font:1.5em 'lucida sans', 'trebuchet MS', 'Tahoma', 'helvetica', 'verdena'; color:orange; text-align:right; padding:0 70px 0 0;">
<? count_CommentInDb(); ?>
</div>

<table>
<tr><td>
<?
comment_inDB();

$vm_comment = 1;
		if(isset($_REQUEST['V_M_Comment'])){ ?>
        <input type="text" style="width:0px; outline:0; border:2px solid #fff;" autofocus />
		<?	 $viewMplusOne = $_REQUEST['V_M_Comment'] + 1; ?>
<a href="<?=$_SERVER['PHP_SELF']?>?V_M_Comment=<?=$viewMplusOne?>" id="viewmore_Comment">View more comments..</a>
<? }else{ ?>
<a href="<?=$_SERVER['PHP_SELF']?>?V_M_Comment=<?=$vm_comment?>" id="viewmore_Comment">View more comments..</a>
<?	} ?>


</td></tr></table>

</section>
</article>






</body>

</html>