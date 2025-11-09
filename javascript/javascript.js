// JavaScript Document


/*var getLike = document.getElementById("likes").innerHTML;
var formula = "+";
var ans = eval(getLike + formula + 1)
$("#likes").click(function(){
		$(this).html(function(){
document.getElementById("likes").innerHTML = ans;
							  });				   
		});*/


//var getLikes = document.getElementById("likes") = initializeAll;

/*function initializeAll(){
	getLikes.onclick = ignoreLink;
	//addOneLike();
}*/

/*function addOneLike(){
var formula = "+";
var ans = eval(getLike + formula + 1)
		for(var i=getLike.length; i>getLike.length; i++){
			getLike[i];
			}
	}*/
	
/*function ignoreLink(){
	alert("Yes yes yes!");
	return false;
	}*/
/*$("#likes").click(function(){
		$(this).html(function(){
document.getElementById("likes").innerHTML = ans;
							  });				   
		});*/







$(document).ready(

function(){
$("#hide").click(
function(){
$("h3").hide(1000);
}
);
}

);

$(document).ready(

function(){
$("#show").click(
1000,function(){
$("h3").show(1000);
}
);
}

);





$(document).ready(

function(){
$("#loggedin_Box").click(
function(){
$(".user_Loggedin").slideToggle(5000);
}
);
}

);





$(document).ready(function(){
$(window).scroll(function(){
						  
if($(this).scrollTop()>500){
$('.scrollToTop').fadeIn(1000);
}else{
$('.scrollToTop').fadeOut(1000);
}

});

$('.scrollToTop').click(function(){
$('html, body').animate({scrollTop: 0},2000); return false;

});
});





$(document).ready(function(){
$(window).scroll(function(){
if($(this).scrollTop()>150){
$('#scroll_nav').fadeIn(500);
}
else{
$('#scroll_nav').fadeOut(500);;
}
});

});






$(document).ready(

function(){
$("#comment_BTN").click(
function(){
$("#div_Comment").stop().slideToggle(500);
}
);
}

);





$(document).ready(
function(){
$('.dropdown').hover(
function(){$(this).children('.sub-menu').stop(false, true).slideDown(500);},
function(){$(this).children('.sub-menu').stop(false, true).slideUp(500);}
);
}
);



/*THIS IS FOR THE ADMINISTRATION PAGE*/
$(document).ready(
function(){
$('.admin_Menu').hover(
function(){$(this).children('.slide-to-right').stop().animate({height:'350px', width:'toggle', display:'block'}, "slow");},
function(){$(this).children('.slide-to-right').stop().animate({height:'350px', width:'toggle', display:'block'}, "slow");}
);
}
);
/*//////////////////////////////////////*/





/*THIS IS FOR THE ADMIN SUB-MENU ICONS*/

$(document).ready(
function(){
$(".adminsub_Icon").hover(
function(){
  $(this).fadeTo(350,0.80);
},
function(){
  $(this).fadeTo(350,0.40);
}
);
}
);
/*//////////////////////////////////////*/






$(document).ready(
function(){
$("#sideBar").hover(
function(){
  $(this).stop().animate({right:'-2px'}, "fast");
},
function(){
  $(this).stop().animate({right:'-35'}, "fast");
}
);
}
);





$(document).ready(
function(){
$('.adminpro_Hover').hover(
function(){$(this).children('.admin_Profile').stop(false, true).slideDown(300);},
function(){$(this).children('.admin_Profile').stop(false, true).slideUp(300);}
);
}
);






$(document).ready(
function(){
$('.userpro_Hover').hover(
function(){$(this).children('.user_Profile').stop(false, true).slideDown(300);},
function(){$(this).children('.user_Profile').stop(false, true).slideUp(300);}
);
}
);




$(function(){
	$('#userprofile_Section_content ul li div:not([class=userP_input])').click(function(){
		show_Next = $(this).next();
		check_Class = $(this).next().find('input');
		check_Attr = check_Class.attr('id');
			show_Next.toggle('normal');
			$(this).toggleClass('clicked');
		//alert(check_Attr);	
	});/*	
	$('#userprofile_Section_content ul li div:not([class=userP_input])').on('mouseover mouseleave', function(){
		$(this).toggleClass('hover');
		$(this).css('cursor', 'pointer');
	});*/
});