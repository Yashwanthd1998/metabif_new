<?php session_start();
header("Content-type:text/html");
?>
<?php
$path=$_GET['src'];
$path = preg_replace('/[^A-Za-z0-9\. ]/', "", $path);

function headers($filename)
{
 if(file_exists($filename))
 {
 header('Content-disposition: attachment; filename="Metabif.mp4"');
    while (ob_get_level()) {
                   ob_end_clean();
                   }
           $size=filesize($filename);

      header("Content-length: $size");
           readfile($filename);
            exit();
}
}


if($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['logout'])){
  header('Content-type: video/mp4');

 header("Cache-Control: no-cache, must-revalidate");


           $vfilter=(int)$_POST['filter'];
           $afilter=(int)$_POST['filter1'];
           //$path=escapeshellarg($path);
            $path1="testtemplates/".$path ;
            $outputpath="downloads/".$path;

          if($vfilter==0 && $afilter==0)
          {

          headers($path1);

          }
           if($vfilter==0 && $afilter==1)
          {
           shell_exec("ffmpeg -y -i  \"$path1\" -af asetrate=44100*4/3,atempo=3/4 -acodec libmp3lame  -c:v libx264  \"$outputpath\"  ");
           headers($outputpath);
          unlink($outputpath);


          }
           if($vfilter==0 && $afilter==2)
          {

          shell_exec("ffmpeg -y -i  \"$path1\" -af asetrate=44100*3/4,atempo=4/3 -acodec libmp3lame  -c:v libx264 \"$outputpath\" ");
                     headers($outputpath);
                   unlink($outputpath);


          }
           if($vfilter==0 && $afilter==3)
          {

           shell_exec("ffmpeg -y -i \"$path1\" -af afftfilt=\"real='hypot(re,im)*sin(0)':imag='hypot(re,im)*cos(0)':win_size=10:overlap=0.75\" -acodec libmp3lame  -c:v libx264 \"$outputpath\" ");
           headers($outputpath);
                   unlink($outputpath);

          }
          //0909

          if($vfilter==1 && $afilter==0)
          {
            shell_exec("ffmpeg -y -i \"$path1\" -vf \"hue=h=0:s=0\" -acodec libmp3lame  -c:v libx264 \"$outputpath\" ")    ;

                   headers($outputpath);

                       unlink($outputpath);

          }
           if($vfilter==1 && $afilter==1)
          {
           shell_exec("ffmpeg -y -i \"$path1\" -af \"asetrate=44100*4/3,atempo=1*3/4 \" -vf \"hue=h=0:s=0\" -acodec libmp3lame  -c:v libx264   \"$outputpath\" ");
                    headers($outputpath);
                        unlink($outputpath);


          }
           if($vfilter==1 && $afilter==2)
          {
           shell_exec("ffmpeg -y -i \"$path1\" -af \"asetrate=44100*3/4,atempo=1*4/3 \" -vf \"hue=h=0:s=0\" -acodec libmp3lame  -c:v libx264   \"$outputpath\" ") ;

           		 headers($outputpath);

                         unlink($outputpath);

		  }

		   if($vfilter==1 && $afilter==3)
		  {
           shell_exec("ffmpeg -y -i \"$path1\" -af afftfilt=\"real='hypot(re,im)*sin(0)':imag='hypot(re,im)*cos(0)':win_size=512:overlap=0.75\" -vf \"format=gray\"  -acodec libmp3lame  -c:v libx264 \"$outputpath\"") ;

		 headers($outputpath);
                    unlink($outputpath);


		  }



	  if($vfilter==2 && $afilter==0)
		  {
          shell_exec("ffmpeg -y -i \"$path1\" -vf \"hue=h=90:s=1\" \"$outputpath\" ");
		  		  headers($outputpath);
                     unlink($outputpath);
                   // echo "ss";

		  }
		   if($vfilter==2 && $afilter==1)
		  {
                     shell_exec("ffmpeg -y -i \"$path1\" -vf \"hue=h=90:s=1\" -af \"asetrate=44100*4/3,atempo=1*3/4 \" \"$outputpath\" ");
                     headers($outputpath);
                         unlink($outputpath);


		  }
		   if($vfilter==2 && $afilter==2)
		  {
                     shell_exec("ffmpeg -y -i \"$path1\" -vf \"hue=h=90:s=1\" -af \"asetrate=44100*3/4,atempo=1*4/3 \"  \"$outputpath\"");

		   headers($outputpath);
                     unlink($outputpath);

		  }

		   if($vfilter==2 && $afilter==3)
		  {
                      shell_exec("ffmpeg -y -i \"$path1\" -af afftfilt=\"real='hypot(re,im)*sin(0)':imag='hypot(re,im)*cos(0)':win_size=512:overlap=0.75\" -vf \"hue=h=90:s=1\"  -acodec libmp3lame  -c:v libx264 \"$outputpath\"");

		   headers($outputpath);
                    unlink($outputpath);

		  }

		}



?>

<!doctype html>
<html>
<head>
<link href="https://vjs.zencdn.net/7.8.4/video-js.css" rel="stylesheet" />

  <!-- If you'd like to support IE8 (for Video.js versions prior to v7) -->
   <script src="https://vjs.zencdn.net/7.8.4/video.js"></script>
    <script data-ad-client="ca-pub-8499191730521921" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css" integrity="sha384-mzrmE5qonljUremFsqc01SB46JvROS7bZs3IO2EmfFsd15uHvIt+Y8vEf7N7fWAU" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=BioRhyme&family=Pacifico&family=Ubuntu&family=Vollkorn:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css js1/xx1.css">
        <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-178028510-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-178028510-1');
</script>



<title>Metabif</title>
<meta name="theme-color" content="#4db6ac">
</head>

<body>
<?php
include("header.php");

?>

<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

<ins class="adsbygoogle"
     style="display:inline-block;width:360px;height:60px"
     data-ad-client="ca-pub-8499191730521921"
     data-ad-slot="9455509035"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>



</div>
</div>
</nav>





    <!-- Search Bar Navigation -->


        <div class="container" >
            <div class="row">
                <div class="col-sm-12" style="margin:auto; top:8px;" >
                <!--    <form action="<?php $_SERVER["PHP_SELF"];?>" method="POST">-->
                        <div  class="input-group mb-3 search-box">
                            <input type="text" name="search" id="search" value="" placeholder="Search For Vids" class="form-control" autocomplete="off" style="color:white; opacity:87%;">
                                <div class="input-group-append" >

                                <button class="btn go " onclick="changeurl()"  style="background-color:#121212 !important; border:2px solid #38a1f3;" type="submit" id="button-addon2"><span class="fa fa-search ic-size" style="font-size:14px;" ></span></button>

                                 </div>
                                <!--<span class="input-group-btn" >
                                    <button type="submit" name="commit"  value="" class="btn go btn-light" data-disable-with="Search"  >

                                    </button>
                                </span>-->
                                <div class="result shadow p-3 mb-5 bg-white ">
                                </div>
                        </div>
                    <!--</form>-->
                </div>
            </div>
        </div>



    <!-- bootstrap container class to make everything centre
    <! -- should be modified to display related vids -->
    <div class="container" style="text-align:centre;  ">
    <div class="row">
    <div class='col-sm-6' style="overflow:hidden;">
		<!-- Masonry layout Wrapper div-->

		<!-- php retreiving -->
				<?php
              $youtube="";
					$loggedin=false;
if(isset($_SESSION['FBID']))
{
$idd=$_SESSION["FBID"];
$loggedin=true;
}

                    include 'config1.php';
                       $path=$_GET['src'];




						$path= $link->real_escape_string($path);
                       //echo $path;
						$query="select * FROM source where link='$path'";


						$result=$link->query($query);

						if($result->num_rows>0)
						{
						$row=$result->fetch_assoc();

							$views=(int)$row['views'];
							$views+=1;
                            $score=$row['views']+($row['likes'])*6;
                            //echo $score;

							$query2="UPDATE source SET views='$views',score='$score' WHERE link='$path'";
						$link->query($query2);


							// use suitable $row variable for below title
							$profilepiclink="profilepic/".$row['userid'].".png";
							//echo $profilepiclink;

						echo ' <h7><img src="'.$profilepiclink.'" id="dp" onerror="imageerror()">'.$row['username'].'</h7>        ';

						echo "<video id='gray' class='video-js' data-setup='{}' controls autoplay >";
						echo "<source src='testtemplates/" . $row['link'] . "'> ";
						echo "</video>";



                             $youtube=$row['youtube'];

                            echo '<div class="rounded-pill" style="color:white; opacity:60%; margin-bottom:0px;" >

							<span value=0 id="like" class="far fa-heart white like" style="margin-left:px; opacity:87%; font-size:18px;">&nbsp;'.$row['likes'].'&nbsp;</span><b> <p style="font-size:10px; color:white;  margin-top:0px; display:inline;">&nbsp;&nbsp;  </p></b>
							<span class="far fa-eye" style="margin-left:px;"></span> <p style="font-size:14px; opacity:60%;">&nbsp;'.$row['views'].'&nbsp; views </p>
							<span  id="flag" value="0" data-toggle="tooltip" data-placement="left" title="Report" class="fa fa-flag" style="float:right; margin-top:5px; border:1px solid white; padding:2px;"></span>

							</div>
							</div>

									<div id="sh-dn" class="col-sm-6">
								' ;

							if($loggedin)
							{
						$likequery="select distinct userid from likedby where videoid='".$row['videoid']."' AND userid='".$_SESSION['FBID']."'";
						$result=$link->query($likequery);
						if($result->num_rows>0)
							{



						echo '<script>



	                     $(".like").removeClass("far");
	                 $(".like").addClass("fas");

	                    $(".like").removeClass("white");
	                  $(".like").addClass("red");
                        $("#flag").val("1");



						</script>';



							}
					//report

    					$reportquery="select userid from reportedby where videoid='".$row['videoid']."' AND userid='".$_SESSION['FBID']."'";

                    $result1=$link->query($reportquery);
						if($result1->num_rows==1)
							{
						echo '<script>



	                       $("#flag").css("color", "red");

                          $("#flag").val("1");






						</script>';

									//report

							}


						}
						}
					$query1="select tag from tags where videoid in(select videoid from source where link='$path')";
					$result=$link->query($query1);

					if($result->num_rows>0)
						{

						 '</div>

									<div id="sh-dn" class="col-sm-6"> ';

						while($row=$result->fetch_assoc())
						{



							echo '

							<a href="index.php?search='.$row['tag'].'&submit=" target="_self"	>	<span class="span-tag" > '.$row['tag'].' </span> </a>

									';

						}

						}
				$link->close();







				?>
                
                  <div class="loading">
    <img src="loading.gif" style="display:none; align:center;" id="loader"></img>

<!--javascript-->
	<script>
function imageerror()
{
document.getElementById("dp").src="offline.jpg";

}
    $(document).ready(function(){
 $("#loader").show();
 if (sessionStorage.getItem("autoplay") === null) {
            sessionStorage.setItem("autoplay",false);
            console.log("null");
        }

    });


    function changeurl()
	{
	var sea=document.getElementById("search").value;
	console.log(sea);
	location.href="index.php?search="+sea+"&submit=";
	}
	</script>

<script>

  $(window).on('scroll', function() {
  $("#loader").hide();
  });



	if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }


	</script>
<script>
$("document").ready(function(){
	//like functionality
$("#like").click(function(){


	var v=$("#like").val();
	var ink="<?php echo $path;?>"
		var loggedin="<?php echo $loggedin;?>" ;

	if(loggedin)
	{

	if(v==0)
	{
	$(this).prop("value","1");

	//$(this).text("liked");
	}
	if(v==1)
	{
		$(this).prop("value","0");

	//$(this).text("nolike");
	}

	$.ajax({

	type:"POST",
	url:"dblike.php",
	cache:false,
	data:{item:v,link:ink},

	success:function(data){


	if(data=="liked")
	{
	//$("#like").text("liked");
	$(".like").removeClass("far");
	$(".like").addClass("fas");

	$(".like").removeClass("white");
	$(".like").addClass("red");
	}
	if(data=="unliked")
	{
      	//$("#like").text("nolike");
    $(".like").removeClass("fas");
	$(".like").addClass("far");

	$(".like").removeClass("red");
	$(".like").addClass("white");
	}


	}

});
	}

	else
	{
	alert("login to like");
	}
});

$("#flag").click(function(){

//link pettu iga .. adi lepotey red color adi rad arei jadda chey

	var v=$("#flag").val();
	var ink="<?php echo $path;?>"
		var loggedin="<?php echo $loggedin;?>" ;

	if(loggedin)
	{

	if(v==0)
	{
	$(this).prop("value","1");

	//$(this).text("liked");
	}
	if(v==1)
	{
		$(this).prop("value","0");

	//$(this).text("nolike");
	}

	$.ajax({

	type:"POST",
	url:"dbreport.php",
	cache:false,
	data:{item1:v,link:ink},

	success:function(data){


	if(data=="reported")
	{
    $("#flag").css("color", "red");

	}
	if(data=="unreported")
	{
      $("#flag").css("color", "white");

	}


	}

});
	}

	else
	{
	alert("login to report");
	}
});

});
</script>








    	<script>

		function redirect(link)
		{
		var current=window.location.href;
		if(link=="whatsapp")
		{
		window.open('https://api.whatsapp.com/send?text=For more bifs visit out site '+current+'','_blank');
		}
		if(link=="fb")
		{
		window.open('https://www.facebook.com/sharer/sharer.php?u= '+current+'&t=TITLE','_blank');
         }
		 if(link=="twitter")
		 {
		 window.open('https://twitter.com/share?url= '+current+'&via=TWITTER_HANDLE&text=check out this awesome bif','_blank');
		 }
		if(link=="instagram")
		{
		}
		}

		</script>


              <?php
              $youtube= htmlspecialchars($youtube);

             if($youtube!="")
             {
             echo
              '
              <div style="margin:10px 0px !important;">

                                <a href="'.$youtube.'" target="_blank">

                  <span type="button" class="fab fa-youtube spin" style="font-size:30px;color:#ff3333 !important;"></span>
                </div>
               </a>';

             }
              ?>


            <p style="opacity:87%; color:#ffffff; margin-bottom:5px !important;">  </p>

     		<span type="button" id="webshare" class="fa fa-share-alt  spin" style="font-size:30px; color:#a7d129;  "></span>




			<span onclick="redirect('fb')"type="button" class="fab fa-facebook-square  pc spin" style="color:#00acee; opacity:80%; font-size:30px !important;  " ></span>


		<!--	<a href="" target="_blanck" data-action="share/whatsapp/share"> -->
			<span type="button" onclick="redirect('whatsapp')" class="fab fa-whatsapp  pc spin" style="color:#20c997; opacity:80%; font-size:30px !important;  " ></span>
		<!--	</a>-->


			<span type="button" onclick="redirect('twitter')" class="fab fa-twitter pc spin" style="color:#00acee;  opacity:80%; font-size:30px !important;  " ></span>


			<span type="button" class="fab fa-instagram pc spin" style="color: #ff6b6b; opacity:80%; font-size:30px !important;  " ></span>




            <br/>
                <p style="color:#fff; opacity:87%; margin-bottom:0px !important;"> Note: Filters will be applied when you download </p>
            <br/>





<form method="POST" action="" name="myform" id="dn-form">
			<input type="hidden" value="0" name="filter" id="count">
				<input type="hidden" value="0" name="filter1" id="count1">
            </input>



		    <span type="button" class="fas fa-download download-btn btn-style" style="color:#3DD681; background-color:#121212; padding:10px 15px; border-radius:45px; border:1px solid #3DD681; display:inline-block; opacity:80%; font-size:16px !important;  " >
              Download

             </span>





            <span type="button" id="afilter" onclick="audiochange()" class="fas fa-music btn-music" style="color:#BB86FC; display:inline-block; background-color:#121212; padding:10px 15px; border-radius:45px; display:inline-block; opacity:80%; font-size:16px !important; margin:10px 5px;  " >
						 filter</span>

			 <span type="button" id="vfilter" onclick="videochange()" class="fas fa-video btn-video" style="display:inline-block; color:#87DDE3; background-color:#121212; padding:10px 15px; border-radius:45px; display:inline-block; opacity:80%; font-size:16px !important; margin:10px 5px; " >
						 filter
			</span>


<span type="button" class= "fas fa-highlighter btn-meme" style="color:#F0B6AA; display:inline-block; background-color:#121212; padding:10px 15px; border-radius:45px; display:inline-block; opacity:80%; font-size:16px !important; margin:10px 3px;  "  onclick='makememe()'>makememe</span>
	</form>



		</div>

		</div>
		</div>

	<script>
        function makememe()
		{
	  			var src = <?php echo json_encode($path)?>;
				window.location.href="makememe.php?src="+src+"";

		}

	</script>



	<script src="https://code.jquery.com/jquery-3.5.0.min.js" integrity="sha256-xNzN2a4ltkB44Mc/Jz3pT4iU1cmeR0FkXs4pru/JxaQ=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
	<script src="https://unpkg.com/masonry-layout@4/dist/masonry.pkgd.min.js"></script>

	<script>


		$(document).ready(function(){



				//let params = (new URL(document.location)).searchParams;
				//let name = params.get('id');

        $("[rel='tooltip']").tooltip();



		/*	//Appending Code
			$('.bt').on( 'click', function() {
			  // create new item elements
			  var $items = $(' <div class="grid-item"><i id="off"  class="fas fa-volume-mute"></i><i id="on" class="fas fa-volume-up"></i><video autoplay muted loop playsinline> <source src="videos/7.mp4" type="video/mp4"></video></div>');
			  // append items to grid
			  $('.grid').append( $items )
				// add and lay out newly appended items
				.masonry( 'appended', $items );
})		*/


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
				var h=$(this).text();
				var url="index.php?search="+h+"&submit=";
				$(location).attr('href',url);

			});


  $("#webshare").click(function()
  {

/*
  if (navigator.share) {
         var ur=window.location.href;
            navigator.share({
                    title: "Metabif",
                    text: "Check out this bif ",
                    url:ur
                })
                .then(() => console.log('Successful share'))
                .catch((error) => console.log('Error sharing', error));

  }
*/
 var blog = getUrlParameter('src');
blog="testtemplates/"+blog;
        fetch(blog)
  .then(function(response) {
    return response.blob()
  })
  .then(function(blob) {

    var file = new File([blob], "meme.mp4", {type: 'video/mp4'});
    var filesArray = [file];
    if(file)
    {

    if(navigator.canShare && navigator.canShare({ files: filesArray })) {
        var u=window.location.href;
      navigator.share({
        text: 'check out this bif',
        files: filesArray,
        title: 'some_title',
        url:u
      });
    }

        else {

    			$(".share").hide();
				$(".pc").show();
              console.log("Web Share API is not supported in your browser.");
        }


}

else
{
alert("no file");

}
  });

/*


*/

});

    var getUrlParameter = function getUrlParameter(sParam) {
    var sPageURL = window.location.search.substring(1),
        sURLVariables = sPageURL.split('&'),
        sParameterName,
        i;

    for (i = 0; i < sURLVariables.length; i++) {
        sParameterName = sURLVariables[i].split('=');

        if (sParameterName[0] === sParam) {
            return sParameterName[1] === undefined ? true : decodeURIComponent(sParameterName[1]);
        }
    }
};





    $(".download-btn").click(function(){
			$("#dn-form").submit();
		})

	});
	</script>
	<!-- Below code for not submitting form on refreshing the page-->
	<script>
    if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }

	// web share api


	</script>



<script src='css js1/filters.js'>



</script>





</body>

</html>
