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
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/tagmanager/3.0.2/tagmanager.min.css">
    <link rel="stylesheet" href="css js1/local-input.css">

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


    <title>Metabif</title>


    <style>

            .form-popup {
  display:none;
  position: fixed;
  bottom: 50%;
  right: 50%;
  border: 3px solid #f1f1f1;
  z-index: 9;
  color:white;
  background:#272727;
}

    body{ background-color:#121212;}
    h4 {
    color: #ffffff;
    opacity: 87%;
}
    .navbar-brand h2{ font-family: 'Pacifico', cursive !important; }

    *{ font-family: 'Ubuntu', sans-serif; }

    .true-color { background:color:#121212 !important;}

    .cgreen-color { background-color:#4DB6AC !important;  color:black;}

    .navbar { background-color:#121212 !important; border-bottom:10px solid #121212; }

    .ic-size{ font-size:25px; color:#ffffff; opacity:60%;}
    .ic-size:hover { color:#4db6ac ; opacity:100%; }

    h3 { color:#ffffff;}







    .container { margin-top:20px; padding:10px; background-color:#121212; text-align:center; border-top:5px solid #121212;}

    .container h4{ letter-spacing:1px; color:#4db6ac;  margin-left:10px !important; font-family: 'Ubuntu', sans-serif; }

    .container p { color:#ffffff; opacity:87%; margin-left:10px !important; font-family: 'Ubuntu', sans-serif;}


    .navbar-brand h2{ letter-spacing:3px; color:white; opacity:90%; }

    i { color:white; z-index:1; position:absolute; top:2%; left:85%; }

    #on{ display:none; }

    #search-box-wrapper { margin:0px 20px 20px 20px; background-color:#121212 !important; padding-bottom:10px; text-align:center; }


    #search-box-border{ margin:10px 20%; border:2px dashed black;}



    .ic-size{ font-size:25px;}


    /* search box stlying
    /* Formatting search box */

.navbar-brand h4{ font-family: 'Pacifico', cursive !important; opacity:87% !important;}

  .search-box{

                 width:400px;
                 padding:10px 20px;
                position: relative;
                display: inline-block;
                font-size: 14px;
                margin:10px 10px;
                background-color:#121212;





            }

    #local-input-wrapper {  }


    .search-box input[type="text"]{
                                    text-align:left;
                                    margin:0px 6px;
                                    height: ;
                                    padding: 5px 5px;

                    				font-size: 16px;
									letter-spacing:0.5px;
								}
    .result {
				 max-height:100px;
				z-index: 999;
				top: 100%;
				left: 10px;
				overflow-y:scroll;



			}

    .search-box input[type="text"], .result{
												width: 100%;
												box-sizing: border-box;
												color:#ffffff;
												opacity:87%;


											}

	#vid-div {
				max-width:100%;
				overflow:hidden;
				margin:10px 6px;
			}
	#vid-div video { max-width:100%;}

    /* Formatting result items */
    .result p {
				margin: 0;
				padding: 5px 2px !important;
				cursor: pointer;

				font-size: 14px;
				letter-spacing:0.8px;
			  }

    .result p:hover{ background: #272727; color:#ffffff; }

	.result { border:1px solid #E3E7EA; display:none; background-color:#121212 !important;}

	#tag1,#tag2,#tag3,#youtube-id,#start,#end,#localtag { margin-top:15px; border-radius:0px; background-color:#121212 !important; border-bottom:2px solid #4db6ac !important; border:1px solid #121212; outline-color:#4db6ac !important;}

	#result1,#result2,#result3{ margin-left:6px;}


	.btn-lg{ background-color:gray; font-weight:bold; color:black;}



	.but_upload{ top:-2px !important; background-color:#121212 !important; color:#ffffff; opacity}

	@media ( max-width: 381px) {

		.search-box { width: 100% !important; margin-left:-1%; }

		.fa-upload { font-size:100px;}
	}

	@media ( max-width: 625px ){

		#youtube-id { width:70% !important;}
	}

	@media ( max-width: 625px ){

		#youtube-id { width:90% !important;}
	}

	@media only screen and (max-width: 470px) and (min-width: 380px) {

		.search-box { width: 100% !important; margin-left:-1%; }
	}

	#youtube-input-wrapper { margin:0 auto !important;}

	#MZVwy_2 {

	}

	.tm-tag{
		color:black !important;
		background:gray !important;
		border:1px solid black;
		font-size:14px;


	}
	.tm-tag-info {
		border:1px solid black !important;
	}
	.tm-tag-remove {
		color:black !important;
		font-size:14px;
		opacity:87% !important;
		margin-left:7px !important;
	}
	.local-form-grp {

		margin-bottom:0px !important;
		position:absolute;
		top:380px !important;
		padding:10px !important;
		overflow:auto;

	}

	#tag1 {
		outline-color:2px solid #4db6ac; !important;
		margin:10px !important;
	}

        #localtag {
		outline-color:2px solid #4db6ac; !important;
		margin:10px !important;
	}

	.yt-form-grp {

		margin-bottom:0px !important;

		padding:10px !important;
		overflow:auto;
	}

	#loader-div{
		  /* some styles to position the modal at the center of the page */
    position: fixed;
    top: 40%;
    left: 50%;
    width: 300px;
	display:none;
    line-height: 200px;
    height: 200px;
    margin-left: -150px;
    margin-top: -100px;

        text-align: center;

	padding:10px 20px 25px 20px;

    /* needed styles for the overlay */
    z-index: 10; /* keep on top of other elements on the page */


	}

	</style>
  </head>

<body>

 <?php
  include('header.php');?>

	<div id="search-bar-container"></div>
	<div id="loader-div">
		<img src="brahmi.gif" width="70" height="140" style="" id="loader"></img>
		</div>


	<div class= "container ">

		<h4> Metabif's BIF maker</h4>


		<p> Upload and Share Everywhere</p>
		<div id="search-box-wrapper" >

		<div>

				<div><span type="button" id="dummyinput-span" class="fa fa-folder-open fa-6x  dummyinput"  aria-hidden="true" style="color:#4db6ac; "></span></div>
					<button type="button" id="dummyinput-btn" class="btn btn-dark  dummyinput" style="background-color:#4db6ac; color:black; margin-top:10px; border-radius:40px; padding-left:20px; padding-right:20px;">Upload From Your Gallery</button>


				<div id="youtube-id-input-wrapper">
				<h5 style="margin-top:10px; color:white; opacity:70%;"> OR </h5>
				<h5 style="margin-top:10px; color:white; opacity:70%;"> Paste a YOUTUBE Video link here and Trim  </h5>
				<input id="youtube-id" type="text" class="js-youtube-vid" style="width:50%; margin:0 auto; color:white; opacity:87%;" placeholder="https://youtu.be/PJ-mIEZMJes" autocomplete="off">
				</div>


		</div>


		<!-- THIS DIV CONTAINS FORM FOR LOCAL VIDEO INPUT -->

		<div id="local-input-wrapper" class="search-box " style=" padding-bottom:10px; display:none; position:relative !important;">

				<form method="post" name="local-input-form" id="dynamic" action="" enctype='multipart/form-data'>

						<!-- ACTUAL FILE INPUT FIELD -->  		<input type="file"  name='file' id="file-input" style="display:none;" accept="video/*" >
						<!-- START TIME TRIM VALUE HERE -->		<input type="text" name="lfront-time"  value="00:00:00" id="ft" style="display:none;">
						<!-- END TIME TRIM VALUE HERE -->		<input type="text" name="lback-time" id="bt" style="display:none;">


						<!-- RESERT BUTTON WHICH RELOADS ENTIRE PAGE-->	<button type="reset" id="reset-btn" class="btn" style="color:black; background-color:#4db6ac; margin:10px 10px;">RESET</button>






								<div class="wrapper">
									  <video class="video" width="640" autoload="metadata" controls>
									  </video>
									  <!--<p style="color:#ffffff; opacity:60% margin-bottom:2px !important;"> NOTE : use below slider to trim </p>-->
									<!--  <span id="ft-disp" style="float:left; color:#ffffff; opacity:87%;"></span>
									  <span id="bt-disp" style="float:right; color:#ffffff; opacity:87%;"></span> -->

									  <div class="playback">
										<div class="grabber start">
										  <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" width="10" height="14" viewBox="0 0 10 14" xml:space="preserve">
											<style type="text/css">
											  .st0 {
												fill: rgba(0, 0, 0, .2);
											  }
											</style>
											<path class="st0" d="M1 14L1 14c-0.6 0-1-0.4-1-1V1c0-0.6 0.4-1 1-1h0c0.6 0 1 0.4 1 1v12C2 13.6 1.6 14 1 14zM5 14L5 14c-0.6 0-1-0.4-1-1V1c0-0.6 0.4-1 1-1h0c0.6 0 1 0.4 1 1v12C6 13.6 5.6 14 5 14zM9 14L9 14c-0.6 0-1-0.4-1-1V1c0-0.6 0.4-1 1-1h0c0.6 0 1 0.4 1 1v12C10 13.6 9.6 14 9 14z" />
										  </svg>
										</div>
										<div class="grabber end">
										  <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0" y="0" width="10" height="14" viewBox="0 0 10 14" xml:space="preserve">
											<style type="text/css">
											  .st0 {
												fill: rgba(0, 0, 0, .2);
											  }
											</style>
											<path class="st0" d="M1 14L1 14c-0.6 0-1-0.4-1-1V1c0-0.6 0.4-1 1-1h0c0.6 0 1 0.4 1 1v12C2 13.6 1.6 14 1 14zM5 14L5 14c-0.6 0-1-0.4-1-1V1c0-0.6 0.4-1 1-1h0c0.6 0 1 0.4 1 1v12C6 13.6 5.6 14 5 14zM9 14L9 14c-0.6 0-1-0.4-1-1V1c0-0.6 0.4-1 1-1h0c0.6 0 1 0.4 1 1v12C10 13.6 9.6 14 9 14z" />
										  </svg>
										</div>
										<div class="seekable">
										</div>
										<div class="progress">
										</div>
									  </div>

									  <div class="controls">
										<div>
										  <button type="button" class="reset-control fas fa-redo-alt" title="Reset Video" style="display:none;"></button>
										</div>
										<div class="player-controls">
										  <button type="button" class="seek-start fa fa-step-backward" title="Skip to Start"></button>
										  <button type="button" class="play-control fa fa-play" title="Play/Pause"></button>
										  <button type="button" class="seek-end fa fa-step-forward" title="Skip to End"></button>
										</div>
										<div>



										</div>
									  </div>
									</div>



									<!-- Multiple tags input field -->

									<div class="form-group local-form-grp">
										<label style="color:#ffffff; opacity:87%; border-bottom:2px solid gray;">Add Tags:</label><br/>
                                         <p style="color:#ffffff; opacity:87%; margin:0 !important" >NOTE: Type a TAG and press ENTER in your keyboard.You can add multiple tags </p><br/>
										<input id="localtag" type="text" name="tags" style="max-width:90%;" placeholder="Type a tag and press enter" class="typeahead tm-input form-control tm-input-info"/>

										<!-- SUBMIT BUTTON -->
										<button class="trim-control" id="button" form="dynamic" name="button" type="submit">Upload</button>
									</div>







				</form>

		</div>

		</div>

		<!-- THIS DIV CONTAINS FORM FOR YOUTUBE VIDEO INPUT -->

		<div id="youtube-input-wrapper" class="search-box " style="overflow:hidden; display:none; ">

		<form  id="ytform"  method="post"  name="yt-input-form"  enctype='multipart/form-data'>

					<!-- RESERT BUTTON WHICH RELOADS ENTIRE PAGE-->
					<button type="reset" id="reset-btn" class="btn" style="color:black; background-color:#4db6ac;">RESET</button>

					<!-- TAG 1 INPUT -->



					<!-- THIS INPUT FIELD CONSISTS OF YOUTUBE URL -->
					<input id="youtube-url" name="yt-id" type="text" placeholder="" style="display:none;">


					<div id="player" style="max-width:100%; max-height:220px !important; margin-top:7px; margin-left:7px !important;"></div>
					<div>
						<!-- START TIME TRIM VALUE HERE -->
						<input id="start" name="youtube-st" type="text" placeholder="00:00:00 (start Time)" oninput="xy()" autocomplete="on">
						<!-- END TIME TRIM VALUE HERE -->
						<input id="end" type="text" name="youtube-end" placeholder="00:00:00 (end Time)"  oninput="xy()" autocomplete="on">

					</div>
                        <div class="form-group yt-form-grp">

										<label style="color:#ffffff; opacity:87%; border-bottom:2px solid gray">Add Tags:</label><br/>
                                        <p style="color:#ffffff; opacity:87%; margin:0 !important" >NOTE: Type a TAG and press ENTER in your keyboard.You can add multiple tags </p><br/>
										<input id="tag1" type="text" name="tag" style="max-width:90%;" placeholder="Type a tag and press ENTER" class="typeahead tm-input form-control tm-input-info"/>
					</div>
					<!-- SUBMIT BUTTON -->
					<button type="button" id="youtube" name="ytupload" class="btn" style="color:black; background-color:#4db6ac; margin-top:10px;" > UPLOAD </button>
		</form>

		</div>

	</div>



<!--	<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> -->


<!--	<script type="text/javascript" src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->





    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
	<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tagmanager/3.0.2/tagmanager.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>
    <script src="css js1/utub-dummy.js?v=2">
<!--	<script src="ajaxjavascript.js" >-->



	<script>
	$(document).ready(function(){






		$(document).on("click", ".search-box #cancel", function(){
			$(this).parent().empty();
			$(".search-box").hide();
		});










	});
	</script>
	<script>

    var ipads=navigator.userAgent.match(/(iPad)|(iPhone)|(iPod)|(android)|(webOS)/i);


if($(window).width()>900)
	{


$.getScript("css js1/local-vid-trim1.js?version=1", function(){
});
	}
		if($(window).width()<900 || ipads)
	{

    $.getScript("css js1/touch1.js", function(){
});
	}



    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
}




	</script>







</body>
</html>
