$('#dynamic').on('submit',function(e)
{
    e.preventDefault();


    var form= $("#dynamic");
    var arr=$('.tm-input').tagsManager('tags');
    var s=JSON.stringify(arr);

   var b=Seconds(back_trim);
    var a=Seconds(front_trim);
    var diff=b-a;

    console.log("backtrim"+back_trim);
  //  console.log(b);
    //console.log(a);
    //console.log(s);
    //console.log(canPlay);

if(arr.length==0)
    {
        alert("enter atleast one tag ");

    }

    else if(diff>=11)
    {

      alert("bif must be under 10 seconds");
    }

  else if(filesize>15971520)
    {
    alert("file size greater than 15mb");

    }
    else if(canPlay=='no' || canPlay=='')
    {
     alert("invalid file type");

    }


    else
    {
    // $("#loader-div").show();
    $("html, body").animate({ scrollTop: 0 }, "slow");
    $("<input>", {name: "arrai", value: JSON.stringify(arr) }).appendTo(form);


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
    //alert(data);
$("#loader").hide();
swal(data, "good job", "success", {
  button: "Ok!",
})
 .then((value) => {
  $("#reset-btn").click();
});


},

      error: function(xhr) { // if error occured
       // alert("Error occured.please try again");
        // alert(xhr.statusText + xhr.responseText);
        //$(placeholder).removeClass('loading');
       // alert("error");
   $("#loader").hide();


   swal("sorry", "failed!", "error", {
  button: "Ok!",
})
 .then((value) => {
  $("#reset-btn").click();
});


    },

});

  }


  });


//tagmanager1
$(document).ready(function() {

/*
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
         //console.log(item);
      }

    });

*/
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









if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }

    $(".dummyinput").click(function(){

            $("#file-input").click();

        });
var filesize;
var canPlay;
     $(document).on("change", 'input[type="file"]', function(e){
            var fileName = e.target.files[0].name;
            // $("<p id='p-note' style='color:#ffffff; opacity:30%; margin:10px 10px;'> Enter minimum one Tag for -> "+fileName+"</p>").insertAfter("#dummyinput-btn");
            // $("#dummyinput-span").css("pointer-events", "none");
            // $("#dummyinput-span").css("opacity","60%");
            // $("#dummyinput-btn").attr('disabled','disabled');
             $("#youtube-id-input-wrapper").hide();
             $("#local-input-wrapper").show();
              var type=e.target.files[0].type;
              filesize=e.target.files[0].size;
          var video = document.getElementsByTagName('video')[0];
          video.preload = 'metadata';
          video.onloadedmetadata = function() {
            back_trim=video.duration;
            }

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
         //console.log(item);
      }

    });




});






    $(document).on("click","#reset-btn",function(){

            /* $("#dummyinput-span").css("pointer-events", "auto");
             $("#dummyinput-span").css("color", "#4db6ac");
             $("#dummyinput-btn").removeAttr('disabled','');
             $("#vid-div").hide();

             $("#p-note").empty();
            */
            location.reload(true);
        });

    (function localFileVideoPlayer() {
    'use strict'
  var URL = window.URL || window.webkitURL

  var playSelectedFile = function (event) {
    var file = this.files[0]
    var type = file.type
    var videoNode = document.querySelector('video')
     canPlay = videoNode.canPlayType(type)
    if (canPlay === '') canPlay = 'no'
    var message = 'Can play type "' + type + '": ' + canPlay
    var isError = canPlay === 'no'
     player.controls.play.classList.remove("fa-play");
    player.controls.play.classList.add("fa-pause");


    if (isError) {
      return
    }

    var fileURL = URL.createObjectURL(file)
    videoNode.src = fileURL


  }
  var inputNode = document.getElementById('file-input');
  inputNode.addEventListener('change', playSelectedFile, false)
})();



var video = document.getElementsByClassName("video")[0],
  playbackBar = document.getElementsByClassName("playback")[0],
  playbackRect = null,
  seekableBar = document.getElementsByClassName("seekable")[0],
  seekableRect = null,
  seekRatio = null,
  progressBar = document.getElementsByClassName("progress")[0],
  startGrabber = document.getElementsByClassName("start")[0],
  endGrabber = document.getElementsByClassName("end")[0],
  frontTrimmedRatio = 0,
  endTrimmedRatio = 1;
  var front_trim = 0;
  var back_trim = 0;



var player = {
  video: document.getElementsByClassName("video")[0],
  start: 0,
  end :  document.getElementsByClassName("video")[0].duration,
  controls: {
    play: document.getElementsByClassName("play-control")[0],
    seekToStart: document.getElementsByClassName("seek-start")[0],
    seekToEnd: document.getElementsByClassName("seek-end")[0],
    reset: document.getElementsByClassName("reset-control")[0]
  }


};




var playVideo = function () {
  if (player.video.paused) {
    player.video.play();

    player.controls.play.classList.remove("fa-play");
    player.controls.play.classList.add("fa-pause");
    console.log("play video");
  } else {
    pauseVideo();
  }
  if (player.video.currentTime >= player.end) {
    player.video.currentTime = player.start;
    player.controls.play.classList.remove("fa-play");
    player.controls.play.classList.add("fa-pause");
    console.log("start from beginning");
  }
};

var pauseVideo = function () {
  if(document.getElementById("localtag")!==null)
  {
  player.video.pause();
  player.controls.play.classList.remove("fa-pause");
  player.controls.play.classList.add("fa-play");
  console.log("pause video");
  video.classList.remove("paused");
  }
};

var resetVideo = function () {
  player.start = 0;
  player.end = player.video.duration;
  player.video.currentTime = 0;
  startGrabber.style.left = "0";
  endGrabber.style.left = "100%";
  seekableBar.style.left = "0";
  seekableBar.style.right = "0";
  endGrabber.style.left = "100%";
  startGrabber.style.left = "0";
  frontTrimmedRatio = 0;
  endTrimmedRatio = 0;
  progressBar.style.right = 0;
  progressBar.style.left = 0;
  console.log("reset video");
};



var seekVideo = function (seekRatio) {

  video.currentTime = video.duration * seekRatio;
};

var updateProgressBar = function () {
  progressBar.style.width = (seekRatio - frontTrimmedRatio) * 100 + "%";
};

var updateProgressBarWidth = function () {
  progressBar.style.left = frontTrimmedRatio * 100 + "%";
  progressBar.style.right = (1 - endTrimmedRatio) * 100 + "%";
};

var updateSeekableStart = function () {
  player.start = player.video.duration * frontTrimmedRatio;
  seekableBar.style.left = frontTrimmedRatio * 100 + "%";
  startGrabber.style.left = frontTrimmedRatio * 100 + "%";
  updateProgressBar();
  console.log("front trimmed: " + frontTrimmedRatio);
  console.log("front : " + front_trim);
};

var updateSeekableEnd = function (event) {
  player.end = player.video.duration * endTrimmedRatio;
  seekableBar.style.right = (1 - endTrimmedRatio) * 100 + "%";
  endGrabber.style.left = endTrimmedRatio * 100 + "%";

  console.log("end seek ratio: " + endTrimmedRatio);
  console.log("back : " + back_trim);
};

var playheadMove = function (event) {
  var seekAmount = (event.clientX - playbackRect.left) / playbackRect.width;
  seekVideo(seekAmount);
  window.addEventListener("mouseup", playheadDrop);
  console.log(seekAmount);
};

var playheadDrop = function () {
  window.removeEventListener("mousemove", playheadMove);
  window.removeEventListener("mouseup", playheadDrop);
};

var startGrabberMove = function (event) {
  var ratio = (event.clientX - playbackRect.left) / playbackRect.width;
  if (ratio <= 0) {
    frontTrimmedRatio = 0;
  } else if (ratio >= endTrimmedRatio) {
    frontTrimmedRatio = endTrimmedRatio;
  } else {
    frontTrimmedRatio = ratio;
	front_trim = new Date(video.currentTime.toPrecision(4) * 1000).toISOString().substr(11,8);
	document.getElementById('ft').value = front_trim;
	//document.getElementById('ft-disp').innerHTML = front_trim;
  }
  updateSeekableStart();
  updateProgressBarWidth();
  seekVideo(frontTrimmedRatio);
};

var startGrabberDrop = function () {
  window.removeEventListener("mousemove", startGrabberMove);
  window.removeEventListener("mouseup", startGrabberDrop);
  console.log("start grabber dropped");
};

var endGrabberMove = function (event) {
  var ratio = (event.clientX - playbackRect.left) / playbackRect.width;
  if (ratio >= 1) {
    endTrimmedRatio = 1;
  } else if (ratio <= frontTrimmedRatio) {
    endTrimmedRatio = frontTrimmedRatio;
  } else {
    endTrimmedRatio = ratio;
	back_trim = new Date(video.currentTime.toPrecision(4) * 1000).toISOString().substr(11,8);
	document.getElementById('bt').value = back_trim;
	// document.getElementById('bt-disp').innerHTML = back_trim;
  }
  seekVideo(endTrimmedRatio);
  updateSeekableEnd();
};

var endGrabberDrop = function () {
  window.removeEventListener("mousemove", endGrabberMove);
  window.removeEventListener("mouseup", endGrabberDrop);
};

seekableBar.addEventListener("mousedown", function (event) {
  pauseVideo();
  playbackRect = playbackBar.getBoundingClientRect();
  var seekAmount = (event.clientX - playbackRect.left) / playbackRect.width;
  seekVideo(seekAmount);
  window.addEventListener("mousemove", playheadMove);
  console.log("seekable bar mousedown");
});

seekableBar.addEventListener("click", function (event) {
  pauseVideo();
  playbackRect = playbackBar.getBoundingClientRect();
  var seekAmount = (event.clientX - playbackRect.left) / playbackRect.width;
  seekVideo(seekAmount);
  console.log("seek clicked");
  window.removeEventListener("mousemove", playheadMove);
});

startGrabber.addEventListener("mousedown", function (event) {
  playbackRect = playbackBar.getBoundingClientRect();
  console.log("start grabber clicked");
  window.addEventListener("mousemove", startGrabberMove);
  window.addEventListener("mouseup", startGrabberDrop);
});

endGrabber.addEventListener("mousedown", function (event) {
  playbackRect = playbackBar.getBoundingClientRect();
  window.addEventListener("mousemove", endGrabberMove);
  window.addEventListener("mouseup", endGrabberDrop);
});

video.addEventListener("click", playVideo);

video.addEventListener("loadeddata", function () {
  player.end = player.video.duration;
  document.getElementById('bt').value = new Date(player.end.toPrecision(4) * 1000).toISOString().substr(11,8);
});

video.addEventListener("timeupdate", function () {
  seekRatio = video.currentTime / video.duration;
  updateProgressBar();
  if (player.video.currentTime >= player.end) {
    pauseVideo();
  }
});

player.controls.play.addEventListener("click", playVideo);

player.controls.seekToStart.addEventListener("click", function () {
  seekVideo(player.start / player.video.duration);
});

player.controls.seekToEnd.addEventListener("click", function () {
  seekVideo(player.end / player.video.duration);
});

player.controls.reset.addEventListener("click", resetVideo);

window.addEventListener("keypress", function (event) {
  if (event.charCode === 32) {
    // playVideo();
    console.log("space pressed");
  }
});


