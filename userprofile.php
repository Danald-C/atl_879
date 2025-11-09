<!DOCTYPE html>
<html lang="en">
<head>
<meta Charset="UTF-8"></meta>
<title>Welcome to 87.9 fm</title>
<link href="css_main/main.css" rel="stylesheet" type="text/css">
<!--<link href="css_main/css_login.css" rel="stylesheet" type="text/css">
--><link href="css_main/main_extra_1.css" rel="stylesheet" type="text/css">

<!--[if lt IE 9]>
	<script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<link rel="stylesheet" type="text/css" href="css_main/main_ie.css" />
<![endif]-->

<script src="javascript/jquery-1.9.1.min.js"></script>
<script src="javascript/javascript.js"></script>

<style>
#uprofile_selectimg{
	/*display:none;*/
	position:relative;
	top:40;
	border:1px solid #333;
	background-color:#ffffff;
	border-radius:5px;
	padding:10px;
	color:#000;
	font-family: Bitter, Georgia, Times, "Times New Roman", serif;
	font-size: 1em;
-moz-box-shadow: 0px 1px 5px #000;
-webkit-box-shadow: 0px 1px 5px #000;
box-shadow: 0px 1px 5px #000;
	}
	
	
.tooltip {
	display:none;
	position:absolute;
	border:1px solid #333;
	background-color:#ffffff;
	border-radius:5px;
	padding:10px;
	color:#000;
	font-family: Bitter, Georgia, Times, "Times New Roman", serif;
	font-size: 1em;
-moz-box-shadow: 0px 1px 5px #000;
-webkit-box-shadow: 0px 1px 5px #000;
box-shadow: 0px 1px 5px #000;
}
</style>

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




<?=scroll_Nav();

	$loggedin_id = @$_SESSION['log_id'];
	if(!$loggedin_id)
	header("location: index.php");
 
 
$Profile_Pic = @$_REQUEST['userprofile'];
	
if($Profile_Pic == "P_pic"){
	
	 
	 if (@$_FILES["alt_Uploadfile"]["error"] > 0){ ?>
     Choose a picture
<?  }else{
	  //echo "No error..";
	  }
 
$allowedExts = array("gif", "jpeg", "jpg", "png");
$temp = explode(".", @$_FILES["alt_Uploadfile"]["name"]);
$extension = end($temp);
 		if (((@$_FILES["alt_Uploadfile"]["type"] == "image/gif") || (@$_FILES["alt_Uploadfile"]["type"] == "image/jpeg") || (@$_FILES["alt_Uploadfile"]["type"] == "image/jpg") || (@$_FILES["alt_Uploadfile"]["type"] == "image/pjpeg") || (@$_FILES["alt_Uploadfile"]["type"] == "image/x-png") || (@$_FILES["alt_Uploadfile"]["type"] == "image/png")) && (@$_FILES["alt_Uploadfile"]["size"] *50048576) && in_array($extension, $allowedExts)){
	 
	 
$uploadfile = $_FILES['alt_Uploadfile']['tmp_name'];
$uploadname = $_FILES['alt_Uploadfile']['name'];
$uploadtype = $_FILES['alt_Uploadfile']['type'];

// Open file for binary reading ('rb')
$tempfile = fopen($uploadfile,'rb');
// Read the entire file into memory using PHP's
// filesize function to get the file size.
$filedata = fread($tempfile,filesize($uploadfile));
// Prepare for database insert by adding backslashes
// before special characters.
$filedata = addslashes($filedata);



$sql = "select filename from users where id='$loggedin_id'";
$query = mysql_query($sql);
$Farray = mysql_fetch_array($query);
$old_Img = $Farray['filename'];
/////////////   THIS CLEARS THE FOLDER FOR A NEW ONE TO BE UPLOADED    //////////////////
 $files = "userprofileimages/".$old_Img; // get all file names
	if(unlink($files)){
		//echo "It's gone.";
		}else{
			echo "Still exists.".mysql_error();
			}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////




	 //This assigns the subdirectory you want to save into... make sure it exists!
 $target = "userprofileimages/";
 //This combines the directory, the random file name, and the extension
 $target = $target .$uploadname;
 			//////////////////////////////////////////////
 			if(move_uploaded_file($_FILES['alt_Uploadfile']['tmp_name'], $target)){
			$add_Image = @mysql_query( "UPDATE users SET filename='$uploadname', mimetype='$uploadtype' where id='$loggedin_id' " );
					/////////////////////////////////
					if($add_Image){				
			$_SESSION['log_Pimage_1'] = $uploadname;
				header("location: index.php");	//header('location:'.$_SERVER['PHP_SELF']."?userprofile=$uploadname");
					}else{
				echo "Something is wrong with the query..".mysql_error();
					}
					/////////////////////////////////
			
				}
				///////////////////////////////////////////
			
	 		}
			
	 
}elseif($Profile_Pic == "no_P_pic"){
$sql = "select filename from users where id='$loggedin_id'";
$query = mysql_query($sql);
$Farray = mysql_fetch_array($query);
$old_Img = $Farray['filename'];
/////////////   THIS CLEARS THE FOLDER FOR A NEW ONE TO BE UPLOADED    //////////////////
 $files = "userprofileimages/".$old_Img; // get all file names
	if(unlink($files)){
		//echo "It's gone.";
		}else{
			echo "Still exists.".mysql_error();
			}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	if(@mysql_query( "UPDATE users SET filename='', mimetype='' where id='$loggedin_id' " ))
				$_SESSION['log_Pimage_1'] = "";
				header("location: index.php");
				
	}
?>
	
	
	
<table id="userprofile_Content_1"><tr><td>
<!--<article id="content_1">-->
<section id="userprofile_section">
<div id="userprofile_Section_Title">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;">CONTENT 1</h3>
</div>

<div id="userprofile_Section_content">
<form action="<?=$_SERVER['PHP_SELF']?>?userprofile=P_pic" method="post" enctype="multipart/form-data">
<ul>
<li class="P_pic_container">

<div>
<script type="text/javascript">
function show_imgerror_msg(){
	//var imgfile = document.getElementById("notinterested").onclick;
		document.getElementById("uprofile_selectimg").style.display = "block";
		return false;
	
}

function checkFile(){
var File = document.getElementById("P_pic").value;
var btnFile = document.getElementById("upimg");
if(File == 0){
	//alert("Please choose an image.");
	btnFile.style.display = "none";
}else{
alert("Yes, selected!");
return true;
}
}



document.getElementById("fullname_Input").style.display = "block";
</script>

<!--<span id="uprofile_selectimg">
You need to select an image.
</span>-->

<input type="file" id="P_pic" class="P_pic" name="alt_Uploadfile" title="Select or change a picture." style="background:green; height:200px; width: 200px; position:relative; left:-20px;" />
<!--<input type="submit" id="upimg" name="go" value="Upload" title="Upload." onClick="checkFile()" style="display:none;" />
<span class="upimgBG">
Log In
</span>-->
<a href="<?=$_SERVER['PHP_SELF']?>?userprofile=no_P_pic" id="notinterested" title="Unuse a profile image." style="display:block; background:red; height:50px;">Use <b>NO Image</b>.</a>
</div>
</li>

<li>
<!--<span id="U_Profile_Name" style="display:block; cursor:pointer;"></span>
--><div title="Click here.">Your Name:</div>
<div class="userP_input">
<input type="text" id="fullname_Input" placeholder="Name" />
</div>
</li>

<li>
<!--<span id="U_Profile_Uname" style="display:block; cursor:pointer;"></span>
--><div title="Click here.">Your Username:</div>
<div class="userP_input">
<input type="text" id="username_Input" placeholder="Username" />
</div>
</li>

<li>
<!--<span id="U_Profile_Email" style="display:block; cursor:pointer;"></span>
--><div title="Click here.">Your Email:</div>
<div class="userP_input">
<input type="text" id="email_Input" placeholder="Email" />
</div>
</li>

<li>
<!--<span id="U_Profile_Number" style="display:block; cursor:pointer;"></span>
--><div title="Click here.">Your Number:</div>
<div class="userP_input">
<input type="text" id="number_Input" placeholder="Number" />
</div>
</li>

<li>
<!--<span id="U_Profile_Password" style="display:block; cursor:pointer;"></span>
--><div title="Click here.">Your Password:</div>
<div class="userP_input">
<input type="text" id="password_Input" placeholder="Password" />&nbsp;&nbsp;&nbsp;
<input type="text" id="C_Password_Input" placeholder="Comfirm password" />
</div>
</li>
</ul>
</form>
</div>

</section>

<!--<aside id="aside_Section">
<div id="aside_Section_Title">
<h3 style="color:#666; padding:15px 0 0 15px; margin:0px;">SIDE BAR 1</h3>
</div>

<div id="aside_Section_Content"></div>
</aside>-->

<!--</article>
-->
</td></tr></table>



<?php
require_once("comment.php");
?>





<?=sidebar_ScialMdia();?>




<?php
require_once("footer.php");
?>



<?
/*if(isset($_POST['go'])){
				
$bgcolor1 = "#000;";
$bgcolor2 = "lavender;";
  if(!$_REQUEST['later'] == "skip"){
	  
	  if ($_FILES["bg_image"]["error"] > 0)
  {
  echo "Error: " . $_FILES["bg_image"]["error"] . "<br>";
  }
else
  {
 
 /////////////   THIS CLEARS THE FOLDER FOR A NEW ONE TO BE UPLOADED    //////////////////
 $files = glob('bg_images/*'); // get all file names
foreach($files as $file){ // iterate files
  if(is_file($file))
    unlink($file); // delete file
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
 
$allowedExts = array("gif", "jpeg", "jpg", "png");
$temp = explode(".", $_FILES["bg_image"]["name"]);
$extension = end($temp);
 if ((($_FILES["bg_image"]["type"] == "image/gif")
|| ($_FILES["bg_image"]["type"] == "image/jpeg")
|| ($_FILES["bg_image"]["type"] == "image/jpg")
|| ($_FILES["bg_image"]["type"] == "image/pjpeg")
|| ($_FILES["bg_image"]["type"] == "image/x-png")
|| ($_FILES["bg_image"]["type"] == "image/png"))
&& ($_FILES["bg_image"]["size"] *1048576)
&& in_array($extension, $allowedExts)){
	  
	  //This function separates the extension from the rest of the file name and returns it 
 function findexts ($filename){ 
 $filename = strtolower($filename) ; 
 $exts = @split("[/\\.]", $filename) ; 
 $n = count($exts)-1; 
 $exts = $exts[$n]; 
 return $exts; 
 } 

      //This applies the function to our file  
 $ext = findexts ($_FILES['bg_image']['name']) ;
 
 //This line assigns a random number to a variable. You could also use a timestamp here if you prefer. 
 $ran = rand () ;

 //This takes the random number (or timestamp) you generated and adds a . on the end, so it is ready of the file extension to be appended.
 $ran2 = $ran.".";

 //This assigns the subdirectory you want to save into... make sure it exists!
 $target = "bg_images/";
 //This combines the directory, the random file name, and the extension
 $target = $target . $ran2.$ext; 
 $extensh = $ran2.$ext;
 
 if(move_uploaded_file($_FILES['bg_image']['tmp_name'], $target)) 
 {
 echo "The file has been uploaded as ".$ran2.$ext;
 /*?>header("Refresh: 3; URL=http://localhost/churchofpentecost/adminenglishservicepage.php"); <?php 
 
 if( mysql_query( "UPDATE backgroundimage SET id='1' ") ){mysql_query( "UPDATE backgroundimage SET bgimage='$extensh' " );}
 
 $bg = $ran2.$ext;
 
	 header("location: CSS/css.php");
	 $_SESSION['changebg'] = $bg;
 
 } 
 else
 {
 echo "Sorry, there was a problem uploading your file.";
 }

      }else{ echo "Not a valid image file."; }
    };
	  
	 
	 
	}	*/
?>




</body>

</html>