<?php 
ob_start();
@session_start();
include("connection.php");


function main_Nav(){ ?>

<nav id="nav">
<ul class="nav">
<li><a href="#" class="current">Option 1</a></li>
<li><a href="#">Option 2</a></li>
<li class="dropdown"><a href="#">Option 3</a>
<ul class="sub-menu">
<li><a href="#">sub Option 1</a></li>
<li><a href="#">sub Option 2</a></li>
<li><a href="#">sub Option 3</a></li>
<li><a href="#">sub Option 4</a></li>
<li><a href="#">sub Option 5</a></li>
</ul></li>
<li><a href="#">Option 4</a></li>
<li class="dropdown"><a href="#">Option 5</a>
<ul class="sub-menu">
<li><a href="#">sub Option 1</a></li>
<li><a href="#">sub Option 2</a></li>
<li><a href="#">sub Option 3</a></li>
<li><a href="#">sub Option 4</a></li>
<li><a href="#">sub Option 5</a></li>
</ul>
</li>
</ul>
</nav>

<?	}







function scroll_Nav(){ ?>


<nav id="scroll_nav">
<ul>
<li><a href="#" class="current">Option 1</a></li>
<li><a href="#">Option 2</a></li>
<li class="dropdown"><a href="#">Option 3</a>
<ul class="sub-menu">
<li><a href="#">sub Option 1</a></li>
<li><a href="#">sub Option 2</a></li>
<li><a href="#">sub Option 3</a></li>
<li><a href="#">sub Option 4</a></li>
<li><a href="#">sub Option 5</a></li>
</ul></li>
<li><a href="#">Option 4</a></li>
<li class="dropdown"><a href="#">Option 5</a>
<ul class="sub-menu">
<li><a href="#">sub Option 1</a></li>
<li><a href="#">sub Option 2</a></li>
<li><a href="#">sub Option 3</a></li>
<li><a href="#">sub Option 4</a></li>
<li><a href="#">sub Option 5</a></li>
</ul>
</li>
</ul>
</nav>


<?	}







function sidebar_ScialMdia(){ ?>


<aside id="sideBar">
<article style="background:url('images/socialmedia.png') no-repeat; float:left; width:35px; height:155px; border-left:solid 2px orange;"></article>
<article style="float:left; width:35px; height:155px;">
<ul>
<li>
<a href="https://web.facebook.com/?_rdr" title="facebook">
<img src="images/icon_facebook.png" height="30px" width="30px" align="left">
</a>
</li>
<li>
<a href="#" title="twitter">
<img src="images/icon_twitter.png" height="30px" width="30px" align="left">
</a>
</li>
<li>
<a href="#" title="linked in">
<img src="images/icon_linked.png" height="30px" width="30px" align="left">
</a>
</li>
<li>
<a href="#" title="google plus">
<img src="images/icon_google.png" height="30px" width="30px" align="left">
</a>
</li>
<li>
<a href="#" title="instagram">
<img src="images/icon_instagram.png" height="30px" width="30px" align="left">
</a>
</li>
</ul>
</article>
</aside>


<?	}






function goback_Home(){
	?>
    <span style="position:fixed; bottom:10px; left:45%; text-align:center; width:100px; height:30px; background:#000; z-index:999;">
    <a href="index.php" style="color:#fff; line-height:30px;" title="Go back to the homepage.">Go <b>back</b></a>
    </span>
	
	<? }
	
	
	
	
	





if(isset($_REQUEST['comment_Submit'])){
	$Uname = addslashes($_REQUEST['username']);
	$Uemail = addslashes($_REQUEST['email']);
	$date = date('y-m-d');
	$Ucomment = addslashes($_REQUEST['user_Comment']);
	$sql = "select id, username, email from users where username='$Uname' and email='$Uemail'";
	$query = mysql_query($sql);
	$fetch_A = mysql_fetch_array($query);
	$Uid = $fetch_A['id'];
	
		if( mysql_num_rows($query) > 0 && $_SESSION['log_id'] ){
				mysql_query("LOCK TABLES comment WRITE");
			$add_Comment = mysql_query("insert into comment set comment='$Ucomment', date='$date', user_id='$Uid'");
				mysql_query("UNLOCK TABLES");
				header("location: index.php");
			
			}elseif( mysql_num_rows($query) > 0 && !$_SESSION['log_id'] ){
				$L_doesnot_Exist_NU_C_Array = array($Uname,
$Uemail, $Ucomment);
				$_SESSION['sessionfor_NU_C_Array'] = $L_doesnot_Exist_NU_C_Array;
				$L_doesnot_Exist = "L_doesnot_Exist";
				header("location: login.php?L_doesnot_Exist=".$L_doesnot_Exist);
				}elseif( !mysql_num_rows($query) > 0 && @$_SESSION['log_id'] ){
				$wrongdetails_NU_C_Array = array($Uname,
$Uemail, $Ucomment);
				$_SESSION['sessionfor_NU_C_Array'] = $wrongdetails_NU_C_Array;
				$wrongdetails = "wrongdetails";
				header("location: login.php?wrongdetails=".$wrongdetails);
				}else{
				$Add_NU_C_Array = array($Uname, $Uemail, $Ucomment);
				$_SESSION['Add_NU_C_Array'] = $Add_NU_C_Array;
				$unexist_User = "nonexisting_User";
				header("location: signup.php?userntfound=".$unexist_User);
				}
				
	
	}
	
	



	
	
ob_flush();
?>