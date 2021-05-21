
        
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
						
						window.location.href='upload newest chandan.php';
					    }
						if(param=="profile")
						{
						window.location.href='profile.php';

						}
						

						
						//window.location.href='prof.php';
					  
					  }
					 else{
					  document.getElementById("logout").style.display = "none";
					 document.getElementById("myForm").style.display = "block";
					 }
				


			}
			
			function closeForm() {

			document.getElementById("myForm").style.display = "none";
			}
	
	
	 
	
	
	if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }

	

	