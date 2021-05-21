 $(window).on('load', function () {
        $(".loading").hide();
       // setTimeout(() => { console.log("World!"); }, 200);

$('.grid').imagesLoaded( function() {
                  $boxes.fadeIn();
                    $grid.masonry('layout');
                    console.log("s");
                    //alerr()
              });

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






        // Audio mute and unmute code

            //TOO MANY okate obj ra DANTLO UNDI KADA INKOTI APPEND CHESINDI no look here ill sow
            $grid.on('click','#off',function(){

    				var vel = $(this).siblings('video');
					var on = $(this).siblings("#on");
					$(this).hide();
					on.show();

					if( vel.prop('muted') ){

						vel.prop('muted',!vel.prop('muted'));
					}

				});

				$grid.on('click','#on',function(){
					var vel = $(this).siblings('video');
					$(this).siblings("#off").show();
					$(this).hide();
					if(!vel.prop('muted')){
					vel.prop('muted',!vel.prop('muted'));
					}

				});




				$(document).on('click','video',function(){

				var id_val = $(this).attr('id') ;
			    var url = "share1.php?src="+id_val ;
				window.location.href = url ;

			});


	// Dynamic search results
			$('.search-box input[type="text"]').on("keyup input", function(){
				/* Get input value on change */
				var inputVal = $(this).val();
				var resultDropdown = $(this).siblings(".result");
				if(inputVal.length)
				{
					jQuery.get("backend-search.php", {term: inputVal}).done(function(data){
						// Display the returned data in browser
						$(".result").show();
						resultDropdown.html(data);
					});
				}
				else
				{
					resultDropdown.empty();
					$(".result").hide();
				}
			});

			// Set search input value on click of result item
			$(document).on("click", ".result p", function(){
				$(this).parents(".search-box").find('input[type="text"]').val($(this).text());
				$(this).parent(".result").empty();
				$(".result").hide();
				$("#searchsubmit").click();
				$("#myForm").submit();
			});



	});

