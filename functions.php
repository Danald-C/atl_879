 <?php
ob_start();
@session_start();
include("connection.php");

	
			$log_email = @$_POST['login_Email'];
	$log_pass = @$_POST['login_Password'];
	
	$sql1 = "select id, username, filename, filedata from users where password='$log_pass' and email='$log_email'";
	$query_Sql_1 = mysql_query($sql1);
	$getlog_Dtails = mysql_fetch_array($query_Sql_1);
					$login_id = $getlog_Dtails['id'];
					$login_Uname = htmlspecialchars($getlog_Dtails['username']);
					$login_Pimage_1 = htmlspecialchars($getlog_Dtails['filename']);
					$login_Pimage_2 = $getlog_Dtails['filedata'];
					
	
	@$_SESSION['log_id'];
	$insert_R_after_L = @$_SESSION['insert_R_after_L'];
	$insert_Cid_after_L = @$_SESSION['insert_Cid_after_L'];
	
	/// THIS IS HOLDING THE ID TO THE COMMENT ///
	$insert_Rid_after_L = @$_SESSION['insert_Rid_after_L'];

	if(!isset($insert_Rid_after_L) && isset($_REQUEST['login_Submit']) && mysql_num_rows($query_Sql_1)>0){
			
				if($getlog_Dtails){
					
					///////////////////////////////////////////////
					// THIS ONE IS FOR COMMENT WHEN LOGIN EXISTS //
					$sessionfor_NU_C_Array = @$_SESSION['sessionfor_NU_C_Array'];
					$Ucomment = addslashes($sessionfor_NU_C_Array[2]);
					$date = date('y-m-d');
					if($_SESSION['sessionfor_NU_C_Array']){
				mysql_query("LOCK TABLES comment WRITE");
						$checkmysql = mysql_query("insert into comment set user_id='$login_id', comment='$Ucomment', date='$date'");	
				mysql_query("UNLOCK TABLES");
						}
					///////////////////////////////////////
					///////////////////////////////////////
					
					session_destroy($_SESSION['sessionfor_NU_C_Array']);
					$_SESSION['log_id'] = $login_id;
					$_SESSION['log_Uname'] = $login_Uname;
					$_SESSION['log_Pimage_1'] = $login_Pimage_1;
					$_SESSION['log_Pimage_2'] = $login_Pimage_2;
					$var_Userspage = $login_Uname."'s page!";
							if($checkmysql){
					header("location: index.php?comment=wrongdetails");
					}else{
					header("location: index.php?loggedin=".$var_Userspage);
									}
									
					}
					
					
			}elseif(isset($insert_Rid_after_L) && mysql_num_rows($query_Sql_1)>0){
				
				
				mysql_query("LOCK TABLES reply, joincandr WRITE");
				
	$sql_insertReply = "insert into reply(reply, id4comment_tb, guest_id) value('$insert_R_after_L', '$insert_Cid_after_L', '$login_id')";
	$query_reply = mysql_query($sql_insertReply);
	
	
	
	////////////////////////////////////////////////////////////
	////// THIS IS JOINING COMMENT AND REPLY TOGETHER //////////
					if($query_reply){
						$getreplyid = mysql_query("select id from reply where id4comment_tb='$insert_Cid_after_L' and guest_id='$login_id' order by id desc limit 5");
				$getreplyid_Array = mysql_fetch_array($getreplyid);
						$replyid = $getreplyid_Array['id'];
						
						$insertRid = mysql_query("insert into joincandr(comment_id, reply_id) value('$insert_Cid_after_L', '$replyid')");
						
						
				unset($_SESSION['insert_R_after_L']);
				unset($_SESSION['insert_Cid_after_L']);
				unset($_SESSION['insert_Rid_after_L']);
					$_SESSION['log_id'] = $login_id;
					$_SESSION['log_Uname'] = $login_Uname;
					$_SESSION['log_Pimage_1'] = $login_Pimage_1;
				$var_Userspage = $login_Uname."'s page!";
				header("location: index.php?loggedin=".$var_Userspage);
				
				
	$var_Reply = "home";
//header("location: index.php?reply=".$var_Userspage);

						}
						/////////////////////////////////////////
						////////////////////////////////////////
	
	mysql_query("UNLOCK TABLES");

				
				}elseif(isset($_REQUEST['loggedin']) == "$login_Uname's page!"){
					
					if(@$_REQUEST['comment'] == "wrongdetails"){
						
						}else{
					$username = @$_SESSION['log_Uname']; ?>
            <section id="user_Loggedin">
            
            <span style="float:right; display:block; width:100px; padding:5px;">
            <a href="#" style="display:block; color:red; text-decoration:none; background:url('images/invalid.png')no-repeat right; text-align:left;" id="close_L_in_mess" onClick="close_L_in_mess()">Close this
            </a>
            </span>
            
            <div style="width:auto; height:auto; background:#ffd395; margin:10px; padding:10px; text-align:justify; float:left;">
            You have <b style="color:green; font-style:italic;">successfully</b> logged in..&nbsp;&nbsp;
			<b><?	echo $username; ?>.</b>&nbsp;&nbsp;
            Please make sure you log out when done for security reasons. Don't hesitate to <a href="contact.php">contact</a> us for your enquiries &amp; suggestions. Thank you.</div>
            
            </section>
			<?	}
						
						
					}else{ 
			
					if(isset($_REQUEST['login_Submit']) && !mysql_num_rows($query_Sql_1)>0){?>
            <section id="user_Loggedin">
            
            <span style="float:right; display:block; width:100px; padding:5px;">
            <a href="#" style="display:block; color:red; text-decoration:none; background:url('images/invalid.png')no-repeat right; text-align:left;" id="close_L_in_mess" onClick="close_L_in_mess()">Close this
            </a>
            </span>
            
            <div style="width:auto; height:auto; background:#ffd395; margin:10px; padding:10px; text-align:justify; float:left;">
            Sorry, this user does not exist.<br />
            Please <a href="report.php" title="Report this">report</a> this or <a href="signup.php" title="Sign up">sign up</a>.
            </div>
            
            </section>
			<? }
			
			}
			
			
			
			
			
$user_Logout = @$_REQUEST['logout'];
if(isset($user_Logout)){
	session_destroy(); ?>
    <div id="loader_Logout"><br /><br />
	<? preloader_Logout(); ?>
    </div>
<?	header("Refresh: 3; URL=http://localhost/atl_879/index.php");
	}
	
	



function comment_inDB(){
	
	//@$_SESSION['V_M_Comment_ses'] = $_REQUEST['V_M_Comment'] + 1;
	//count($_SESSION['cart']);
	$vmc_link = @$_REQUEST['V_M_Comment'];
//$_SESSION['V_M_Comment'] = array();
	switch($vmc_link){
			default;
			$sql = mysql_query("select users.id, users.username, users.filename, comment.c_id, comment.comment, comment.date, comment.likes from users, comment where users.id=comment.user_id order by comment.c_id desc limit 10");
			break;
			case"1";
			$sql = mysql_query("select users.id, users.username, users.filename, comment.c_id, comment.comment, comment.date, comment.likes from users, comment where users.id=comment.user_id order by comment.c_id desc limit 20");
			break;
			case"2";
			$sql = mysql_query("select users.id, users.username, users.filename, comment.c_id, comment.comment, comment.date, comment.likes from users, comment where users.id=comment.user_id order by comment.c_id desc limit 30");
			break;
			case"3";
			$sql = mysql_query("select users.id, users.username, users.filename, comment.c_id, comment.comment, comment.date, comment.likes from users, comment where users.id=comment.user_id order by comment.c_id desc limit 40");
			break;
			}
	
//$_SESSION['viewmore'][] = $_GET['V_M_Comment'];
    

//The htmlspecialchars function is used to escape any special character included in all strings
//	This works only for HTML which automatically converts each special character to print as they are
	while( $view_UserandComment = mysql_fetch_array($sql) ){
		$user = htmlspecialchars($view_UserandComment['username']);
  		//$email = htmlspecialchars($view_UserandComment['email']);
  		$user_Pimage = htmlspecialchars($view_UserandComment['filename']);
  		$comment = htmlspecialchars($view_UserandComment['comment']);
  		$likes = htmlspecialchars($view_UserandComment['likes']);
  		$date = $view_UserandComment['date'];


@$datetime1 = new DateTime(date());
$datetime2 = new DateTime($date);
$difference = $datetime1->diff($datetime2);

	 
  		$usersid = $view_UserandComment['id'];
  		$comment_id = $view_UserandComment['c_id'];
		?>
		   
<ul>
<li>
<section style="float:left; width:45px; height:50px; margin-right:10px; background:#915a0b;">
<?
if($user_Pimage != ""){ ?>
	<img src="userprofileimages/<?=$user_Pimage?>" style="height:40px; width:45px;" />
<?	}else{ ?>
	<img src="images/comment_icon.png" style="height:40px; width:45px;" />
<?	}
?>
</section>
<section style="float:left; width:500px; height:auto;">
<div style="float:left; width:500px;">
<h3 style="margin:0; padding:0; color:#000; float:left;"><?=$user?></h3>&nbsp; posted this :&nbsp;

<?
$datetime2->format('y');
if($datetime2 != date('y')){
	if($difference->y == "1"){
		echo $difference->y.' year, ';
		}elseif($difference->y == "0"){
			}else{
		echo $difference->y.' years, ';
			}
	}
	
	
if($difference->m == "01"){
		echo $difference->m.' month, ';
	}elseif($difference->m == "00"){
			}else{
		echo $difference->m.' months, ';
			}
	
	
if($difference->d == "01"){
		echo $difference->d.' day ago.';
	}elseif($difference->d == "00"){
				echo "Moments ago.";
			}else{
		echo $difference->d.' days ago.';
			}
?>
</div>
<div id="comment_id<?=$comment_id?>" style="float:left; width:500px; margin-top:5px;">
<? echo ($comment); ?>
</div>
<div style="float:left; width:450px; padding:10px 0 10px 40px;">
<?
$replyto_id = @$_REQUEST['reply'];
$replylink = @$_REQUEST['replylink'];
if(isset($replyto_id) && $replylink == $comment_id && $replyto_id == $usersid){ 

/// ALL JOINS ARE IMPORTANT EXCEPT COMMENT.USER_ID='$usersid' ///
$sql_ShowReply = mysql_query(" select * from reply, users, joincandr, comment where reply.id=joincandr.reply_id and reply.id4comment_tb=comment.c_id and reply.id4comment_tb='$comment_id' and comment.user_id='$usersid' and reply.guest_id=users.id order by reply.id desc limit 5 ");
//if(!$sql_ShowReply)die("Query not ok.".mysql_error());
while($show_Reply = mysql_fetch_array($sql_ShowReply)){
			$all_Replies_reply = $show_Reply['reply'];
			$all_Replies_Gid = htmlspecialchars($show_Reply['guest_id']);
			$all_Replies_Uid = htmlspecialchars($show_Reply['id']);
			$all_Replies_Uname = htmlspecialchars($show_Reply['username']);
			$all_Replies_UprofileN = htmlspecialchars($show_Reply['filename']); ?>
            <ul><li>
            <section style="float:left; width:30px; height:35px; margin-right:10px; background:#915a0b;">
            <?
            if($all_Replies_UprofileN != ""){ ?>
				<img src="userprofileimages/<?=$all_Replies_UprofileN?>" style="height:25px; width:30px;" />
			<?	}else{ ?>
				<img src="images/comment_icon.png" style="height:25px; width:30px;" />
			<?	}
			?>
            
            </section>
<section style="float:left; width:auto; height:auto;">
			
            <div style="margin-top:2px; font-weight:bold;">
			<? echo $all_Replies_Uname;?>
			</div>
			<div>
			<? echo $all_Replies_reply; ?>
            </div>
            
            </section>
            </li></ul>
			<?	}
?>
	<form id="reply" method="post" action="<?=$_SERVER['PHP_SELF']?>?reply=yes_Reply">
	<input type="text" name="type_Reply" placeholder="Type here..." required autofocus />
    <input type="hidden" name="type_comment_id" value="<?=$comment_id?>" />
	<input type="hidden" name="type_Reply_id" value="<?=$replyto_id?>" />
    </form>
<?	}elseif(isset($_REQUEST['type_Reply']) && $_REQUEST['type_Reply_id'] == $usersid && $_REQUEST['type_comment_id'] == $comment_id){
	$loggedin_id = @$_SESSION['log_id'];

	$type_Reply = @addslashes($_REQUEST['type_Reply']);
	$type_comment_id = @$_REQUEST['type_comment_id'];
	$typetothis_comment_id = @$_REQUEST['type_Reply_id'];
	
		if(!$loggedin_id){ 
/// ALL JOINS ARE IMPORTANT EXCEPT COMMENT.USER_ID='$usersid' ///
// It's just to make returned username true/correct
	$sql_ShowReply = mysql_query(" select * from reply, users, joincandr, comment where reply.id=joincandr.reply_id and reply.id4comment_tb=comment.c_id and reply.id4comment_tb='$comment_id' and comment.user_id='$usersid' and reply.guest_id=users.id order by reply.id desc limit 5 ");
//if(!$sql_ShowReply)die("Query not ok.".mysql_error());
				while($show_Reply = mysql_fetch_array($sql_ShowReply)){
			$all_Replies_reply = htmlspecialchars($show_Reply['reply']);
			$all_Replies_Gid = htmlspecialchars($show_Reply['guest_id']);
			$all_Replies_Uid = htmlspecialchars($show_Reply['id']);
			$all_Replies_Uname = htmlspecialchars($show_Reply['username']);
			$all_Replies_UprofileN = htmlspecialchars($show_Reply['filename']); ?>
            <ul><li>
            <section style="float:left; width:30px; height:35px; margin-right:10px; background:#915a0b;">
            <?
            if($all_Replies_UprofileN != ""){ ?>
				<img src="userprofileimages/<?=$all_Replies_UprofileN?>" style="height:25px; width:30px;" />
			<?	}else{ ?>
				<img src="images/comment_icon.png" style="height:25px; width:30px;" />
			<?	}
			?>
            
            </section>
<section style="float:left; width:auto; height:auto;">
			
            <div style="margin-top:2px; font-weight:bold;">
			<? echo $all_Replies_Uname;?>
			</div>
			<div>
			<? echo $all_Replies_reply; ?>
            </div>
            
            </section>
            </li></ul>
			<?	}?>

<div id="reply_Login">
<h4>Enter your email and password.</h4>
<form method="post" action="index.php">
<input type="email" name="login_Email" placeholder="Email" autocomplete="off" required autofocus><br />
<input type="password" name="login_Password" placeholder="Password" required><br />
<input type="submit" id="login_BTN" name="login_Submit" class="login_Submit" onClick="login_BTN()" >
<span class="login_SubmitBG">
Log In
</span>
</form><br />
 or <a href="signup.php" title="Click here to sign up.">Sign Up</a>.
</div>

		<?
	$_SESSION['insert_R_after_L'] = $type_Reply;
	$_SESSION['insert_Cid_after_L'] = $type_comment_id;
	$_SESSION['insert_Rid_after_L'] = $typetothis_comment_id;
	
			}elseif($type_Reply == ""){
	$var_Reply = "home";
header("location: index.php?reply=".$var_Reply);

			}elseif($typetothis_comment_id == $usersid && $type_comment_id == $comment_id){
				
				mysql_query("LOCK TABLES reply, joincandr WRITE");
	$sql_insertReply = "insert into reply(id4comment_tb, reply, guest_id) value('$comment_id', '$type_Reply', '$loggedin_id')";
	$query_reply = mysql_query($sql_insertReply);
	
	////////////////////////////////////////////////////////////
	////// THIS IS JOINING COMMENT AND REPLY TOGETHER //////////
					if( $query_reply ){
						$getreplyid = mysql_query("select id from reply where id4comment_tb='$comment_id' and guest_id='$loggedin_id' order by id desc limit 5");
						
						////////////////////////////////////
						 //// order by id desc limit 5 /////
						 //////////////////////////////////
						 
				$getreplyid_Array = mysql_fetch_array($getreplyid);
						$replyid = $getreplyid_Array['id'];
						//echo "Reply id ".$replyid." . Comment id ".$comment_id;
						
						$insertRid = mysql_query("insert into joincandr(comment_id, reply_id) value('$comment_id', '$replyid')");
						
	$var_Reply = "home";
header("location: index.php?reply=".$var_Reply);
						}
						//////////////////////////////
						
	mysql_query("UNLOCK TABLES");
	
				
			
	}
	
	}else{
		
		
/// ALL JOINS ARE IMPORTANT EXCEPT COMMENT.USER_ID='$usersid' ///
// It's just to make returned username true/correct
	$sql_ShowReply = mysql_query(" select * from reply, users, joincandr, comment where reply.id=joincandr.reply_id and reply.id4comment_tb=comment.c_id and reply.id4comment_tb='$comment_id' and comment.user_id='$usersid' and reply.guest_id=users.id order by reply.id desc limit 5 ");

			if(isset($_REQUEST['reply']) == "home"){
				while($show_Reply = mysql_fetch_array($sql_ShowReply)){
			$all_Replies_reply = htmlspecialchars($show_Reply['reply']);
			$all_Replies_Gid = htmlspecialchars($show_Reply['guest_id']);
			$all_Replies_Uid = htmlspecialchars($show_Reply['id']);
			$all_Replies_Uname = htmlspecialchars($show_Reply['username']);
			$all_Replies_UprofileN = htmlspecialchars($show_Reply['filename']); ?>
            <ul><li>
            <section style="float:left; width:30px; height:35px; margin-right:10px; background:#915a0b;">
            <?
            if($all_Replies_UprofileN != ""){ ?>
				<img src="userprofileimages/<?=$all_Replies_UprofileN?>" style="height:25px; width:30px;" />
			<?	}else{ ?>
				<img src="images/comment_icon.png" style="height:25px; width:30px;" />
			<?	}
			?>
            
            </section>
<section style="float:left; width:auto; height:auto;">
			
            <div style="margin-top:2px; font-weight:bold;">
			<? echo $all_Replies_Uname;?>
			</div>
			<div>
			<? echo $all_Replies_reply; ?>
            </div>
            
            </section>
            </li></ul>
			<?	} $replylink = "0";
	?><a href="<?=$_SERVER['PHP_SELF']?>?reply=<?=$usersid?>&replylink=<?=$comment_id?>" title="Reply to this comment..">Reply...</a>
    
    
<?			}else{
				while($show_Reply = mysql_fetch_array($sql_ShowReply)){
			$all_Replies_reply = htmlspecialchars($show_Reply['reply']);
			$all_Replies_Gid = htmlspecialchars($show_Reply['guest_id']);
			$all_Replies_Uid = htmlspecialchars($show_Reply['id']);
			$all_Replies_Uname = htmlspecialchars($show_Reply['username']);
			$all_Replies_UprofileN = htmlspecialchars($show_Reply['filename']); ?>
            <ul><li>
            <section style="float:left; width:30px; height:35px; margin-right:10px; background:#915a0b;">
            <?
            if($all_Replies_UprofileN != ""){ ?>
				<img src="userprofileimages/<?=$all_Replies_UprofileN?>" style="height:25px; width:30px;" />
			<?	}else{ ?>
				<img src="images/comment_icon.png" style="height:25px; width:30px;" />
			<?	}
			?>
            
            </section>
<section style="float:left; width:auto; height:auto;">
			
            <div style="margin-top:2px; font-weight:bold;">
			<? echo $all_Replies_Uname;?>
			</div>
			<div>
			<? echo $all_Replies_reply; ?>
            </div>
            
            </section>
            </li></ul>
			<?	} $replylink = "0";
	?><a href="<?=$_SERVER['PHP_SELF']?>?reply=<?=$usersid?>&replylink=<?=$comment_id?>" title="Reply to this comment..">Reply...</a>
			<?	}
			

}	?>
</div>
</section>

<section style="float:left; width:80px; height:100%;">
<span id="likes<?=$comment_id?>"><?=$likes?></span> likes
<script type="text/javascript">
document.getElementById("likes").onclick = loopcomm_likes;

function clickHandler() {
	var addLikes = document.getElementById("likes").innerHTML;
var formula = "+";
var ans = eval(addLikes + formula + 1)

if(document.getElementById("likes").onclick){
	document.getElementById("likes").innerHTML = ans;
	}
	
		return false;
}


function loopcomm_likes(){
		/*for(var i=1; i<500; i++){
			alert(i);
			}*/
		if(document.getElementById("likes").onclick){
			for(var i=1; i<500; i++){
			commid_like(i);
			}
		}
		return false;
	}
	
function commid_like(forloop){//comment_id
	//var commid = document.getElementById("comment_id" + forloop).innerHTML;
	document.getElementById("likes").innerHTML = commid;
}
</script>



<script type="text/javascript">
$(document).ready(//a[href$=.pdf
	//var comment_length = $("section span[id^=likes]").get();
function(){
		for(var i=0; i<500; i++){
		getcomment_id(i);
		}
	}				  
);

function getcomment_id(forloop){
		var anchorCount = 0;
	var comment_length = $("section span[id^=likes]").get();
		
		$("section span[id=likes" + forloop +"]").each(function(){
				$(this).click(function(){
									   $(this).css({"color":"red"});
									   });											
			});
	}

/*function getcomment_id(forloop){
		var anchorCount = 0;
		
		$("div[id=comment_id" + forloop +"]").each(function(){
				$(this).css({"color":"red"});												
			});
	}*/
</script>
</section>

<section style="float:left; width:80px; height:100%;"></section>
</li>
</ul>
<? 
		} 
		
		
     
 } 









function count_CommentInDb(){
	$sql = mysql_query("SELECT COUNT(comment) FROM comment");
	
	$count_AllComment = mysql_fetch_array($sql);
	for($i = 0; $i < count($sql); $i++) {
		
		if($count_AllComment[$i] == "1"){
			echo $count_AllComment[$i]." comment";
			}else{
			echo $count_AllComment[$i]." comments";
				}
				
		}
		 /*?>SELECT DATE_FORMAT(
DATE_ADD(CURDATE(),INTERVAL 1 MONTH),'%M %D, %Y')
	<?php */
	}
	
	
	
	
	
	
function preloader(){ 
echo "<table><tr><td width='60px'>&nbsp;</td>
             <td width='200px'>
             <div id='facebook' >
             <div id='block_1' class='facebook_block'></div>
             <div id='block_2' class='facebook_block'></div>
             <div id='block_3' class='facebook_block'></div>
			 &nbsp;&nbsp;&nbsp;Loading...
			</div>
            <p>&nbsp;</p></td>
            </tr></table>";

}
	
	
function preloader_Logout(){ 
echo "<table><tr><td width='60px'>&nbsp;</td>
             <td width='200px'>
             <div id='facebook' >
             <div id='block_1' class='facebook_block'></div>
             <div id='block_2' class='facebook_block'></div>
             <div id='block_3' class='facebook_block'></div>
			 &nbsp;&nbsp;&nbsp;Logging you out...
			</div>
            <p>&nbsp;</p></td>
            </tr></table>";

}







function adminmain_Cont(){
	
if(isset($_GET['logout'])){ ?>
<br /><br /><br /><br />
<br /><br /><br /><br />
<span style="margin:0 auto; padding:20px 0 0 0; display:block; background:#ccc; width:300px; height:50px;">
<?
preloader_Logout();
	header("Refresh: 3; URL=http://localhost/atl_879/admin/index.php");
	session_destroy(); ?>
    </span>
<?	}
	
	}







	
if( isset($_REQUEST['']) ){
	
	//The addslashes function is used to escape any special character included in all post
//	This works only for PHP which automatically adds \ to each special character before inserting into mysql
	$username = addslashes($_POST['username']);
	$user_Email = addslashes($_POST['email']);
	$user_Comment = addslashes($_POST['user_Comment']);
	$date = date('y-m-d');
	
	//This query locks the table for one user at a time
	mysql_query("LOCK TABLES users, comment WRITE");
	
	if(isset($_REQUEST['signup_Submit'])){
	unset($_SESSION['Add_NU_C_Array']);
	
	if($username == "" && $user_Comment == "" || $username == "" && $user_Comment != "" || $username != "" && $user_Comment == ""){
		header("location: index.php");
		}elseif( mysql_query("insert into users set username='$username', email='$user_Email'") ){
		if( $getuserid = mysql_query("select id, username, email from users where username='$username' and email='$user_Email'") ){
			$usersid = mysql_fetch_array($getuserid);
			$useuserid = $usersid['id'];
			$checkmysql = mysql_query("insert into comment set user_id='$useuserid', comment='$user_Comment', date='$date'");
					if($checkmysql){ echo "Inserted successfully";}
		header("location: index.php");
			}
		}else{ require_once("index.php"); ?>
        <section id="user_Loggedin">
        
        <span style="float:right; display:block; width:100px; 
padding:5px;">
<a href="#" style="display:block; color:red; text-decoration:none; background:url('images/invalid.png')no-repeat right; text-align:left;" id="close_L_in_mess" onClick="close_L_in_mess()">Close this</a>
</span>

<div style="width:auto; height:auto; background:#ffd395; 
margin:10px; padding:10px; text-align:justify; float:left;">
		<?	echo "Sorry, failed to post your comment..".mysql_error(); ?>
        Simply send a <a href="report.php" title="Send a report">report</a> or <a href="contact.php" title="Contact us">contact</a> us.
			
        </div>
        
        </section>	
		<?	}
			mysql_query("UNLOCK TABLES");
	}


}
	
	
	

ob_flush();
?>