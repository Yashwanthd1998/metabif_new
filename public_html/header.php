<?php
$loggedin=false;
if(isset($_SESSION['FBID']))
{
$loggedin=true;
}

if(isset($_POST['logout']))
           {
//session_start();
           session_unset();
           $_SESSION['FBID'] = NULL;
          $_SESSION['FULLNAME'] = NULL;
          $loggedin=false;

          }?>
        <style>
/*
        .swal-icon {
            width:200px !important;
            height:200px !important;

        }
        */
        .form-popup {

    /* some styles to position the modal at the center of the page */
    position: fixed;
    top: 50%;
    left: 50%;
    width: 300px;
    line-heigh: 200px;
    height: 240px;
    margin-left: -150px;
    margin-top: -100px;
    background-color:  ;
    text-align: center;
    display:none;
    border:none !important;
    paddin:10px 20px 25px 20px;


    z-index:10;
}


</style>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<img src="1.png" style="display:none">
<img src="2.jpeg" style="display:none">


<div class="modal-content form-popup " id="loginform" style="background:#323232 !important; color:#ffffff !important; text-align:center;">
      <div class="modal-header" style="text-align:center; border-bottom:0px !important;">
        <h5 class="modal-title" style="opacity:87%; margin:0 auto !important;" id="exampleModalLongTitle">Sign In to MetaBif</h5>

      </div>
      <div class="modal-body" >
      <form action="fbconfig.php" method="GET" >

        <button id="fb" type="submit" class="btn btn-primary" style="background:#5770A6 !important; margin:0 auto !important; color:white;">
          <span class="fab fa-facebook fa-fw"></span> Login with Facebook
        </button>
        </form>
      </div>
      <div class="modal-footer" style="text-align:center; border-top:0px #ffffff !important;">

        <button type="button" class="btn btn-danger cancel" onclick="closeForm()"  style="margin:0 auto !important;" data-dismiss="modal">Close</button>
        <p style="color:#ffffff; opacity:50%; margin-top:5px; font-size:12px;" >By Logging in you agree to our <a href="privacypolicy.php" >Privacy policy </a> and <a href="terms.php">Terms and Conditions</a> .</p>
      </div>
    </div>





  <nav class="navbar  navbar-light sticky-top"  style="background-color:#272727 !important;">
            <div class="container-sm" >
            <a class="navbar-brand" id="hype" ><h4>Metabif<h4></a>
            <div class="float-right" style="margin-left:auto;">

                <span type="button" class="btn btn-dark cgreen-color shadow" onclick="testing('upload')"  >UPLOAD</span>

                <!-- LOGIN MODAL BUTTON -->

                <span type="button" class="far fa-user fa-fw ic-size" onclick="testing('profile')"  ></span>


                <!-- LOGIN MODAL BUTTON ENDS -->




<!-- Modal -->


                <div class="btn-group dropleft">
    							<span type="button"  class="ic-size fa fa-angle-double-down" onclick="log()" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></span>
							<div class="dropdown-menu">
								<!-- Dropdown menu links -->
								<button class="dropdown-item" onclick="contact()" type="button">Contact us</button>
									<button class="dropdown-item" onclick="topcontributors()" type="button">Top Contributors</button>
                                         <form method="post" action="">
									    <button  class='dropdown-item' style='display:none' id="logout" name="logout" type='submit'>logout</button>
			                            </form>
								</div>
						</div>

			</div><br>
		</div>
	</nav>

<script>

function contact()
{
swal({
  title: "Hi!",
  text: "Email us at yash1998@wearehackerone.com",
  icon: "1.png",
  button: "Ok!",


});




}

function topcontributors()
{
swal({
  title: "!!!",
  text: "Mundu nv upload chey bro :P",
  icon: "2.jpeg",
  button: "Ok!",


});

/*
.then((value) => {

});
*/


}


//logout

		function log()
		{

		var complex = <?php echo json_encode($loggedin);?>;
		console.log(complex);
		if(complex)
		{

		document.getElementById("logout").style.display = "block";



		}
		else{

		        document.getElementById("logout").style.display = "none";


		}

		}




			function testing(param)
						 {


					//var complex=false;
					var complex = <?php echo json_encode($loggedin);?>;
				//	var complex = <?= !empty($_SESSION['FBID']) ? json_encode($_SESSION['FBID']) : '""' ?>;

					console.log(complex);


					  if(complex)
					  {

					   if(param=="upload")
						{

						window.location.href='uploadcopyajax1.php';
					    }
						if(param=="profile")
						{
						window.location.href='profile.php';

						}



						//window.location.href='prof.php';

					  }
					 else{
					  document.getElementById("logout").style.display = "none";

                                   $("#loginform").fadeIn(200);



					}



			}

			function closeForm() {


                                   $("#loginform").fadeOut(200);
			//document.getElementById("loginform").style.display = "none";
			}





	if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }




</script>

<script>

$("#hype").click(function(){
 var play=sessionStorage.getItem("autoplay");
if(play=="true")
{
 var url="index.php?popular=&check=on";
    $(this).attr("href", url);
}
else
{
 var url="index.php?popular=";
    $(this).attr("href", url);
}

});

$(document).ready(function(){
/*
 if (sessionStorage.getItem("autoplay") === null) {
            sessionStorage.setItem("autoplay",false);
            console.log("null");
        }
        */
    });

</script>
