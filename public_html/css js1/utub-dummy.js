function IsValidTime(timeString)
{
    var pattern =/([01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]/g ;

    if (!timeString.match(pattern))
    {
        return false;
    }
    else
    {
     return true;
    }

}



$.fn.alertme = function() {
 setInterval(function () {
        $.ajax({
            url:'get-progress.php',
            success: function (data) {
                console.log(data);
            },

            error:function(xhr)
            {
            //console.log(xhr.statusText + xhr.responseText);
            }
        });
    }, 1000);
}

$(document).ready(function() {


var tagApi = $(".tm-input").tagsManager();


    jQuery(".typeahead").typeahead({
      name: 'tag',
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
         //console.log(item);
      }

    });

  });


$('#youtube').on('click',function(e)
{
e.preventDefault();

  var form= $("#ytform");
    var arra=$('.tm-input').tagsManager('tags');
    var s=JSON.stringify(arra);
var a=Seconds(front);
var b =Seconds(endl);


var c=b-a;


console.log(c);

    var start=IsValidTime(front);
    var en=IsValidTime(endl);
    if(arra.length==0)
    {
        alert("enter atleast one tag ");

    }
    
    if(!start )
    {
    alert("Invalid start time");

    }
    else if(!en)
    {
    alert("Invalid end time")
    }
    else if(c>30)
    {
    alert("bif must be under 10 seconds");

    }

    else
    {

       $("<input>", {name: "arrai1", value: JSON.stringify(arra) }).appendTo(form);


$.ajax({
 beforeSend: function() {
    $("#loader-div").show();
    console.log("b");
    },

    type:'POST',
    url:"youtubedb.php",

    data: form.serialize(),

 success:function(data){
alert("success");
   $("#reset-btn").click();

},

      error: function(xhr) { // if error occured

        // alert(xhr.statusText + xhr.responseText);
        alert("error occured");
   $("#reset-btn").click();

    },

});

}
});


function Seconds(str) {
    var p = str.toString().split(':'),
        s = 0, m = 1;

    while (p.length > 0) {
        s += m * parseInt(p.pop(), 10);
        m *= 60;
    }

    return s;
}




var id;
var frame;
        var front;
        var endl;
         var stopPlayAt, // Stop play at time in seconds
      stopPlayTimer;
// 2. This code loads the IFrame Player API code asynchronously.
 $(document).on('change','#youtube-id',function(){

$("#localtag").remove();

/*    var head = document.getElementsByTagName('head')[0];
        var js = document.createElement("script");

        js.type = "text/javascript";

        js.src= "css js1/youtube-vid-trim.js";

        head.appendChild(js);
        */

        var tag = document.createElement('script');

        tag.src = "https://www.youtube.com/iframe_api";

        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

         $("#dummyinput-span").hide();
          $("#dummyinput-btn").hide();
          $("#local-input-wrapper").hide();
          $("#youtube-input-wrapper").show();
          $("#youtube-id-input-wrapper h5").hide();

          document.getElementById("youtube-url").value = $(this).val();
          let xx = $("#youtube-url").val();
          console.log(xx);

        var newval = '',
            $this = $(this);

        if (newval = $this.val().match(/(\?|&)v=([^&#]+)/)) {

            $this.val(newval.pop());

            console.log($this.val());



            id = $(this).val();

        } else if (newval = $this.val().match(/(\.be\/)+([^\/]+)/)) {

            $this.val(newval.pop());
        	console.log($this.val());


			 // player.loadVideoById($this.val());
			id = $(this).val();

        } else if (newval = $this.val().match(/(\embed\/)+([^\/]+)/)) {

            $this.val(newval.pop().replace('?rel=0',''));
			console.log($this.val());
			id = $(this).val();
        }
        else {
            alert("enter valid url");
            $("#reset-btn").click();

        }

    frame = document.getElementsByTagName("iframe");
    console.log(frame + "s");



	/*	$('html,body').animate({
			scrollTop: $("#player").offset().top},
			'slow');
            */

	});




      // 3. This function creates an <iframe> (and YouTube player)
      //    after the API code downloads.

      var pl;
      function onYouTubeIframeAPIReady() {
        pl = new YT.Player('player', {
          height: '390',
          width: '640',
            playerVars: { autoplay: 1, loop: 1, start: 0, enablejsapi: 1, origin: 'https://www.metabif.com'},
          videoId: '',
          events: {
            'onReady': onPlayerReady,
            'onStateChange': onPlayerStateChange
          }
        });
      }









    function xy(){

         front = document.getElementById('start').value;
       endl= document.getElementById('end').value;

        let a = front.split(':');
         var sec = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);

        pl.seekTo(sec,true);

         if(pl.getCurrentTime() == endl){
             frame.stopVideo();
         // alert("");
         }
    }


      // 4. The API will call this function when the video player is ready.
      function onPlayerReady(event) {
        event.target.playVideo();


      pl.loadVideoById(id);



      }
      //idi eppudu call atadi players tate change like play pause may b

      // 5. The API calls this function when the player's state changes.
      //    The function indicates that when playing a video (state=1),
      //    the player should play for six seconds and then stop.
      var done = false;
      function onPlayerStateChange(event) {
        var time, rate, remainingTime;
         endl = document.getElementById('end').value;
        let a = endl.split(':');
        stopPlayAt = (+a[0]) * 60 * 60 + (+a[1]) * 60 + (+a[2]);


    clearTimeout(stopPlayTimer);
    if (event.data == YT.PlayerState.PLAYING) {
      time = pl.getCurrentTime();
      // Add .4 of a second to the time in case it's close to the current time
      // (The API kept returning ~9.7 when hitting play after stopping at 10s)
      if (time + .4 < stopPlayAt) {
        rate = pl.getPlaybackRate();
        remainingTime = (stopPlayAt - time) / rate;
        stopPlayTimer = setTimeout(pauseVideo, remainingTime * 1000);

      }
    }
      }
      function stopVideo() {
        pl.stopVideo();
      }
       function pauseVideo() {
    pl.pauseVideo();
  }



//direct script src pettu
