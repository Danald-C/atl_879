<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<title>Welcome to 87.9 fm</title>

</head>
<body>
<?
include("connection.php");
require_once("functions.php");
?>

<section id="search_box">
<nav>
<? 
$loggedin_id = @$_SESSION['log_id'];
$loggedin_User = @$_SESSION['log_Uname'];
$loggedin_Pimage_1 = @$_SESSION['log_Pimage_1'];
$loggedin_Pimage_2 = @$_SESSION['log_Pimage_2'];
					

if($loggedin_User && $loggedin_id){ ?>
<ul id="top_Links">

<li class="userpro_Hover">
<a href="#" title="Your profile"><? echo $loggedin_User; ?></a>

<ul class="user_Profile"><li>
<div style="background:url('userprofileimages/<?=$loggedin_Pimage_1?>') no-repeat orange; background-size:100% 100%">
<a href="userprofile.php?user_id=<?=$loggedin_id?>">Profile picture</a>
</div>
</li></ul>
</li> &nbsp;&nbsp;|&nbsp;&nbsp;

<li>
<a href="contact.php" title="Personally find us">Contact Us</a>
</li> &nbsp;&nbsp;|&nbsp;&nbsp;
<li>
<a href="<?=$_SERVER['PHP_SELF']?>?logout" title="Logout">Log Out</a>
</li>
</ul>

<?	}else{ ?>
<ul id="top_Links">
<li>
<a href="signup.php" title="Join Us">Sign Up</a>
</li> &nbsp;&nbsp;|&nbsp;&nbsp;
<li>
<a href="contact.php" title="Personally find us">Contact Us</a>
</li> &nbsp;&nbsp;|
<li>
<a href="login.php" title="Already a member?">Log In&nbsp;&nbsp;</a>
</li>
</ul>
<? } ?>
</nav>
<form class="form-wrapper">
        <div id="searchfeild">
		<input type="text" placeholder="Search here..." required>
		</div>
		<div id="searchBTN">
        <input type="submit" class="sb-search-submit" value="">
		<span class="BTNleftarrow"></span>
		<span class="sb-icon-search"></span>
		</div>
</form>
</section>
</body>
</html>