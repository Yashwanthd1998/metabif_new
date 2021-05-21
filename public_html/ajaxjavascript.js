
$('#dynamic').on('submit',function(e)
{
    e.preventDefault();


	var form= $("#dynamic");
	var arr=$('.tm-input').tagsManager('tags');
	var s=JSON.stringify(arr);
	//console.log(arr);
	//console.log(s);
	//form.append("<input type='hidden' name='arr[]' value='" + JSON.stringify(arr) + " '/>");



	//form.submit();
	if(arr.length==0)
	{
		alert("enter atleast one tag ");
	}
	else
	{
	 $("#loader-div").show();
    //$('html, body').animate({
    //    scrollTop: $("#dummyinput-span").offset().top
    //}, 2000);
     $("html, body").animate({ scrollTop: 0 }, "slow");
	$("<input>", {name: "arrai",type:"hidden", value: JSON.stringify(arr) }).appendTo(form);

	$.ajax({
		   beforeSend: function() {
        $("#loader-div").show();

    },


	type:"POST",
	url:"uploaddb.php",
	contentType:false,
	cache:false,
	processData:false,
	dataType:"JSON",
	data:new FormData(dynamic),


   success:function(data){
	console.log(data);
	//alert("pp");
	alert(data);
	   $("#loader").hide();
	$("#reset-btn").click();

	},

	  error: function(xhr) { // if error occured
       // alert("Error occured.please try again");
         alert(xhr.statusText + xhr.responseText);
        //$(placeholder).removeClass('loading');
            $("#reset-btn").click();

    },

});
	}
	});


/*
$('#button').click(function() {
  var arr=$('.tm-input').tagsManager('tags')

 console.log(arr.length);
var jsonString = JSON.stringify(arr);
   $.ajax({
        type: "POST",
        url: "script.php",
        data: {data : jsonString},
        cache: false,

        success: function(){
            alert("OK");
        }
    });

})
 */
$(document).ready(function() {

	var tagApi = $(".tm-input").tagsManager();


    jQuery(".typeahead").typeahead({
      name: 'tags',
      displayKey: 'name',
	    minLength: 2,
        autoSelect: false,
      source: function (query, process) {
        return $.get('ajaxpro.php', { query: query }, function (data) {
          data = $.parseJSON(data);
          return process(data);

        });
      },


	 afterSelect :function (item){
        tagApi.tagsManager("pushTag", item);
         console.log(item);
	  }

    });

  });


/*
$(document).ready(function() {
    var tagApi = $(".tm-input").tagsManager();


    jQuery(".typeahead").typeahead({
      name: 'tags',
      displayKey: 'name',
      source: function (query, process) {
        return $.get('ajaxpro.php', { query: query }, function (data) {
          data = $.parseJSON(data);
          return process(data);

        });
      },
      afterSelect :function (item){
        tagApi.tagsManager("pushTag", item);
      }
    });
  });
*/
