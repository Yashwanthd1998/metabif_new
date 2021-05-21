

$('#button').click(function()
{
	
	
	var form= $("#dynamic");
	var arr=$('.tm-input').tagsManager('tags');
	var s=JSON.stringify(arr);
	
	//form.append("<input type='hidden' name='arr[]' value='" + JSON.stringify(arr) + " '/>");
   if(arr.length==0)
	{
	 alert("enter atleast one tag bruh");
	}
	else{
	$("<input>", {name: "arrai", value: JSON.stringify(arr) }).appendTo(form);
	form.submit();
	}
   console.log(arr.length);
	//console.log(s);
	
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
		maxTags:3,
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