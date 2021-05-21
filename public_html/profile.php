<?php
session_start();

if(!isset($_SESSION['FBID']))
{
header('location:index.php');
exit();
}

?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <script src="https://code.jquery.com/jquery-3.5.0.min.js" integrity="sha256-xNzN2a4ltkB44Mc/Jz3pT4iU1cmeR0FkXs4pru/JxaQ=" crossorigin="anonymous"></script>


    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=BioRhyme&family=Pacifico&family=Ubuntu&family=Vollkorn:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css js1/profile-page.css" >

    <link rel='manifest' href='manifest.json'>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="#3691d8">
    <meta name="apple-mobile-web-app-title" content="Metabif">
    <link rel="apple-touch-icon" href="icons/m-48.png" sizes="48x48">
    <link rel="apple-touch-icon" href="icons/m-96.png" sizes="96x96">
    <link rel="apple-touch-icon" href="icons/m-144.png" sizes="144x144">
    <link rel="apple-touch-icon" href="icons/m-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="icons/m-256.png" sizes="256x256">
    <link rel="apple-touch-icon" href="icons/m-512.png" sizes="512x512">



    <title> Metabif </title>

  </head>

  <body>

<?php

include('header.php');

?>
    <!-- COPY FROM HERE -->



            <!-- Masonry layout child divs -->

            <!-- php retreiving -->

                <?php

include 'config1.php';

$sql="select * from source where userid='".$_SESSION['FBID']."' ";
$result=$link->query($sql);

if($result->num_rows>0)
{
$a=1;
while($row=$result->fetch_assoc())
{


if($a==1)
{
$sql1="select sum(likes) as totallikes ,sum(views) as totalviews from source where userid='".$_SESSION['FBID']."'";
$result1=$link->query($sql1);
if($row1=$result1->fetch_assoc())
{
//	echo $row1['totallikes'];
}
echo'
<div class="container" style="background:#272727; color:#ffffff; padding-bottom:0px;" >

			<div>
					<h5 style="opacity:87%;"> '.$row['username'].' </h5>
			</div>
					<div>
				<p style="display:inline; font-size:14px; opacity:87%;">'.$row1['totallikes'].' <span style="display:inline; font-size:12px; opacity:60%;">Total likes </span></p>
				<p style="display:inline; margin-left:10px;  font-size:14px; opacity:87%;">'.$row1['totalviews'].' <span style="display:inline; font-size:12px; opacity:60%;">Total views </span></p>
			</div>


		</div>';
		echo '
		<div class="container" >
		<h4 style="color:#ffffff; opacity:87%;"> BIFS Uploaded: </h4>
		<!-- Masonry layout Wrapper div-->
		<div class="grid" >';


}







//idilooplone undali wait asec
	 echo '
								<div class="grid-item" >
								<i id="off"  class="fas fa-volume-mute"></i>
								<i id="on" class="fas fa-volume-up"></i>
				<!-- I USED ID FOR VIDEO TO NAVIGATE TO SHARE PAGE -->
								<video autoplay muted loop playsinline id="'.$row['link'].'">
									<source src="testtemplates/'.$row['link'].'">

								</a>
								<div>
									<span class="far fa-heart white like" style="margin-left:px; opacity:87%; font-size:18px;"></span><b> <p style="font-size:10px; color:white;  margin-top:0px; display:inline;">&nbsp;'.$row['likes'].'&nbsp;  </p></b>
									<span class="far fa-eye" style="margin-left:4px; color:white; opacity:87%;  font-size:18px;"></span><b> <p style="font-size:10px; color:white;  margin-top:0px; display:inline;">&nbsp;'.$row['views'].'&nbsp; views </p></b>

								</div>
								</div>';

$a+=1;



}


}

?>

					<!-- ECHO ENDS HERE -->






		</div>


	</div>


	<!-- Dummy buttin for appending a video and remove this while integrating PHP code-->







    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
	<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
	<script src="https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js"></script>


	<script>

    			$(document).on('click','video',function(){

				var id_val = $(this).attr('id') ;
				var url = "share1.php?src="+id_val ;
				window.location.href = url ;

			});



 var $boxes;
    var $grid;




$(document).ready(function(){


            $boxes = $('.grid-item');
            $boxes.hide();


                 $grid = $('.grid').masonry({

                    itemSelector: '.grid-item',
                    gutter:1

				});
				$('.grid').imagesLoaded( function() {
                  $boxes.fadeIn();
                    $grid.masonry('layout');
                    console.log("s");
             });





		// Audio mute and unmute code


			$('.grid').on('click','#off',function(){

					var vel = $(this).siblings('video');
					var on = $(this).siblings("#on");
					$(this).hide();
					on.show();

					if( vel.prop('muted') ){

						vel.prop('muted',!vel.prop('muted'));
					}

				});

				$('.grid').on('click','#on',function(){
					var vel = $(this).siblings('video');
					$(this).siblings("#off").show();
					$(this).hide();
					if(!vel.prop('muted')){
					vel.prop('muted',!vel.prop('muted'));
					}

				});




	// Dynamic search results
			$('.search-box input[type="text"]').on("keyup input", function(){
				/* Get input value on change */
				var inputVal = $(this).val();
				var resultDropdown = $(this).siblings(".result");
				if(inputVal.length){
					jQuery.get("backend-search.php", {term: inputVal}).done(function(data){
						// Display the returned data in browser
						$(".result").show();
						resultDropdown.html(data);
					});
				} else{
					resultDropdown.empty();
					$(".result").hide();
				}
			});

			// Set search input value on click of result item
			$(document).on("click", ".result p", function(){
				$(this).parents(".search-box").find('input[type="text"]').val($(this).text());
				$(this).parent(".result").empty();
				$(".result").hide();
				$('#search-form').submit();
			});

			$('.like').click(function() {
    $(this).toggleClass("far fas");
	$(this).toggleClass("white red");

			});

	});
	</script>
	<!-- Below code for not submitting form on refreshing the page-->
	<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }

	</script>



  </body>
</html>
