<?php
header('Content-type: text/html');
session_start();
?>

<?php





$path=$_GET['src'];

//$path=preg_replace('/[^a-zA-z0-9]/',"",$path);
$path = preg_replace('/[^A-Za-z0-9\. ]/', "", $path);

//echo $path;

            $path1="testtemplates/".$path;


           $unique=time();
                $outputpath="memes/".$unique.$path;

        if(isset($_POST['sub']))
        {
             header('Content-type: video/mp4');
             header("Cache-Control: no-cache, no-store, must-revalidate");
          $fontsize=preg_replace('/[^0-9 ]/', "", $_POST['fontsize']);
          $color=preg_replace('/[^A-Za-z0-9\# ]/', "", $_POST['color']);

          $bgcolor=preg_replace('/[^A-Za-z ]/', "", $_POST['bg-select']);

          $aspectratio=$_POST['aspect'];

          $width=preg_replace('/[^0-9\. ]/', "", $_POST['width']);


          $textarea=$_POST['textarea'];
         // $textarea=escapeshellarg($_POST['textarea']);

          $padding=(int)$_POST['padding'];
          $padding=preg_replace('/[^0-9\ ]/', "",$padding);


          $font_select=preg_replace('/[^A-Za-z ]/', "",$_POST['font-select']);

          $font_select=$font_select.".ttf";
          //echo $font_select;

          //making even
          if($width%2!=0)
          {
          $width+=1;
          }
          if($padding%2!=0)
          {
           $padding+=1;
          }



       //height

        if($aspectratio=="3:2")
        {
        //$fontsize=$fontsize*2;
          // $padding+=10;
         //$width*=2;


          $height=(int) $width*0.6;

           if($height%2!=0)
           {
           $height+=1;
           }
          $paddingappend=$height-$padding;

        }


    if($aspectratio=="4:5")
        {

          //         $width*=2;

                //  $fontsize=$fontsize*2;


                $height=(int) $width*1.25;
                 $padding+=2;

           if($height%2!=0)
           {
           $height+=1;
           }
                  $paddingappend=$width*0.56;
                 $padding=($height/2)- ($paddingappend/2);

           //$paddingappend=$height-$padding;
            if($paddingappend%2!=0)
           {
           $paddingappend+=1;
           }
        }




          $color=str_replace('#','',$color);

        $filepath="writefiles/".$unique;
         $myfile = fopen($filepath, "w") or die("Unable to open file!");
         fwrite($myfile, $textarea);



        fclose($myfile);
       shell_exec("ffmpeg -y -i \"$path1\" -vf \"scale=w=\"$width\":\"$paddingappend\", pad=\"$width\":\"$height\":0:\"$padding\":\"$bgcolor\",drawtext=textfile=\"$filepath\":fontfile=\"$font_select\":fontsize=\"$fontsize\":fontcolor_expr=\"$color\":x=0:y=4\":line_spacing=14 -crf 4 \"$outputpath\" >/dev/null 2>&1 ");




        while (ob_get_level()) {
                   ob_end_clean();
                   }

                if(file_exists($outputpath))
                {
              header('Content-disposition: attachment; filename="memes.mp4"');
         $size=filesize($outputpath);
         header("Content-length: $size");
             readfile($outputpath);
            exit();

         unlink($outputpath);

}
         unlink($filepath);


}



        ?>




<!DOCTYPE html>
<html lang="en">
  <head>
  <script data-ad-client="ca-pub-8499191730521921" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">



   <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=BioRhyme&family=Pacifico&family=Ubuntu&family=Vollkorn:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css js1/profile-page.css" >

<link href="https://fonts.googleapis.com/css2?family=Baloo+Tamma+2:wght@600&display=swap" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.5.0.min.js" integrity="sha256-xNzN2a4ltkB44Mc/Jz3pT4iU1cmeR0FkXs4pru/JxaQ=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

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

  <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-178028510-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-178028510-1');
</script>


    <title> Metabif meme generator </title>

    <style>





       .text-box{

         font-family:'Roboto';



        }

        #top-tx {
            width:100%;
            margin-bottom:0px !important;
            height:20px;


        }

        #vd {
            min-width:100%;
            margin-top:-5px !important;
            margin-bottom:0px !important;


        }

        #bottom-tx {
            width:100%;
            margin-top:-5px !important;
            display:none;
        }

        .dropdown-item:hover {
            color:black !important;
        }





    </style>

</head>
<body>
<?php
include('header.php');

?>

 <div class="loading" >
    <img src="loading.gif" style="align:center;" id="loader"></img>

    </div>
    <style>

    .loading{

        text-align:center;
        }
    </style>
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- makememe -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-8499191730521921"
     data-ad-slot="4918671680"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>






   <div class="container" >
            <h4 style="color:#ffffff; opacity:87%;"> MetaBif Meme Generator </h4>
        </div>


    <div class="container" style="background:#272727;" >
    <div class="row" >



    <div class="col-sm-6" style="padding-top:15px; overflow:hidden;">
    <textarea id="top-tx" name="textarea" required form="myform" wrap="hard" class="text-box" placeholder="Enter the caption here..."></textarea>

    <?php
    include('config1.php');
    $path=$link->real_escape_string($_GET['src']);


    echo'
    <video id="vd" style="height:700;" controls >
        <source src="testtemplates/'.$path.'" />
    </video>';

    ?>

    <textarea id="bottom-tx" required class="text-box" placeholder="Enter the caption here..."></textarea>


    </div>



    <div class="col-sm-6" style="padding-top:15px; color:#ffffff; opacity:87%;">

    <p> Note : Download will start after encoding..please wait..
    <!--<button type="button" id="bot-bt" class="btn btn-info" style="margin-top:8px; display:block;">Add bottom padding</button>-->

    <div class="btn-group" style="display:inline-block; margin-bottom:10px;">
      <button type="button" class="btn btn-info dropdown-toggle" style="color:#ffffff; opacity:67%; background:#121212 !important;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Background color
      </button>
      <div class="dropdown-menu" style="background:#121212; ">
        <a class="dropdown-item" id="wt-bg" href="#" style="color:#ffffff;">white</a>
        <a class="dropdown-item" id="bl-bg" href="#" style="color:#ffffff;">Black</a>

      </div>
    </div>

    <div class="btn-group" style="display:inline-block; margin-bottom:10px; margin-left:8px;">
      <button type="button" class="btn btn-info dropdown-toggle" style="color:#ffffff; opacity:67%; background:#121212 !important;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Font-Style
      </button>
      <div class="dropdown-menu" style="background:#121212; ">
        <a class="dropdown-item" id="font1" href="#" style="color:#ffffff;">Roboto</a>
        <a class="dropdown-item" id="font2" href="#" style="color:#ffffff;">BalooTama</a>
    <a class="dropdown-item" id="font3" href="#" style="color:#ffffff;">BreeSerif</a>

      </div>
    </div>
<div>
    <label for="fontcolor">Font Color</label>
    <input type="color" name="color" id="fontcolor" name="favcolor" form="myform" value="#000000">

        <div class="slidecontainer" >
            <label for="fontsize">Font size</label>
            <input type="range" id="fontsize" min="14" max="30" value="14" name="fontsize" form="myform" >
        </div>
        <div>

            <label for="fontsize">padding</label>
            <input type="range" id="paddingsize" min="30" max="100" value="50" form="myform" name="padding" >
        </div>


 <label>
    <input type="radio" name="aspect" id="3to2" form="myform" value="3:2" checked>
    <span class="design"></span>
    <span class="text">3:2</span>
  </label>

  <label>
    <input type="radio" name="aspect" id="4to5" form="myform" value="4:5">
    <span class="design"></span>
    <span class="text">4:5</span>
  </label>




        <form action="" id="myform" method="POST">
            <button type="submit"  class="btn btn-primary" style="color:#ffffff; opacity:67%; background:#121212 !important;" id="go" name="sub">Generate meme</button>

    </form>
</div>

    </div>

    <input type="text" form="myform" style="display:none" id="bg-select" name="bg-select" value="white">
         <input type="text" form="myform" style="display:none" id="font-select" name="font-select" value="Roboto">

    </div>
    </div>






<script>
 $(window).on('load', function () {
    $('.loading').hide();
    alert("");
});
$('#myform').submit(function() {
    $('.loading').show();

    return true;
});
$(document).ready(function() {
    alert("docu");

 if (sessionStorage.getItem("autoplay") === null) {
            sessionStorage.setItem("autoplay",false);
            console.log("null");
 }

    var wd = $("#vd").width();

    	$(".text-box").css("font-size",$("#fontsize").val()+"px");
			$("#top-tx").css("height",$("#paddingsize").val()+"px");
		$(".text-box").css("color",$("#fontcolor").val());


			//console.log(w);



$("#go").on('submit',function(){

			$('#myform').submit()




});

	//	$("#vd").css("height",(wd*1.25)+"px");
	 $("<input>").attr({
                name: "width",
                id: "hiddenId",
                type: "hidden",
                value:+wd
            }).appendTo("#myform");


		 $('#bot-bt').click(function() {
			$("#bottom-tx").toggle();
		  });


		$(function(){
		   $("#bot-bt").click(function () {
			  $(this).text(function(i, text){
				  return text === "Add bottom padding" ? "Remove bottom padding" : "Add bottom padding";
			  })
		   });
		})

		$("#wt-bg").click(function(){

			$(".text-box").css("background",$(this).text());
			//$(".text-box").css("color","black");
			$("#bg-select").val($(this).text());


		});

		$("#bl-bg").click(function(){

			$(".text-box").css("background",$(this).text());
			//$(".text-box").css("color","white");
			$("#bg-select").val($(this).text());

		});



        $("#font1").click(function(){
			$(".text-box").css("font-family","\'Roboto\'");
                		$("#font-select").val('Roboto');


		});
              $("#font2").click(function(){
    		$(".text-box").css("font-family","\'Baloo Tamma 2\'");
                		$("#font-select").val('BalooTamma');


		});
              $("#font3").click(function(){
    		$(".text-box").css("font-family","\'Bree Serif\'");
                		$("#font-select").val('BreeSerif');


		});



		$("#fontcolor").on('input',function(){
			$(".text-box").css("color",$(this).val());
		});

		$("#fontsize").on('input',function(){
			$(".text-box").css("font-size",$(this).val()+"px");
		});

	     $("#paddingsize").on('input',function(){
			$("#top-tx").css("height",$(this).val()+"px");
		});


		 $("#cars").change(function(){

			$("#d").css("padding-top",$("#cars option:selected").text());
		});

		$("#in").on('input',function(){

			$("#top").text($(this).val());

		});

		$("#fon").change(function(){

			$('#top').css("font-size",$("#fon option:selected").text());

		});

		function myFunc(){
		$("#h").text($("#tx").css("height"));
		}


        $("#4to5").click(function(){
            var textbox_height = $(".text-box").height();

            var v= ($("#vd").width()*1.25);
            v=Math.floor(v);
            console.log(v);
        	$("#vd").css("height",v+"px");
           // $("#vd").css("object-fit","none");
           $("#vd").css("background-color","white");

                 });

});
</script>


<script>

	if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }
</script>





</body>
</html>
