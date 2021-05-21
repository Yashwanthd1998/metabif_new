<?php
 session_start();
  include("config1.php");
  $a="neither failure nor sucesss";
$b="";


if(isset($_SESSION["FBID"]))
{
if($_SERVER['REQUEST_METHOD']=="POST"){

$length=true;
      $maxsize = 20242880; // 20mb
       $tag=$_POST['tags'];
       $username=$_SESSION['FULLNAME'];
       $userid=$_SESSION["FBID"];



                  $result2=30;
                  $resultinsert=0;

        $path_parts = pathinfo($_FILES["file"]["name"]);
$name = uniqid().'.'.$path_parts['extension'];

      // $name = $_FILES['file']['name'];

       $name=str_replace(' ', '', $name);
$path_parts1 = pathinfo($name);
$logoname=$path_parts1['filename'];



     $name1='testtemplates/'.$name;
       $tempname='temporary/'.$name;
       $starttime=$_POST['lfront-time'];
        $endtime=$_POST['lback-time'];


        date_default_timezone_set('UTC');

$diff= strtotime($endtime) - strtotime($starttime);
$duration=$diff+1;

if($diff>16)
{
$length=false;
}
//$duration =date('H:i:s', $diff);


        //echo "duratio".$duration;

       //checkerror

      if(array_key_exists('file', $_FILES)){
    if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
     //  echo 'upload was successful';
    } else {
      // die("Upload failed with error code " . $_FILES['file']['error']);
    }
}


$mimebool=true;

       // Select file type
       $videoFileType = strtolower(pathinfo($name,PATHINFO_EXTENSION));


      $mimetype= mime_content_type($_FILES['file']['tmp_name']);
      if($mimetype!="video/mp4" && $mimetype!="video/3gpp" && $mimetype!="video/avi" && $length=true)
      {

       $mimebool=false;
      }


       // Valid file extensions
       $extensions_arr = array("mp4","avi","3gp","mov","mpeg");

       // Check extension
       if( in_array($videoFileType,$extensions_arr)  ){

          // Check file size
          if( ($_FILES["file"]["size"] == 0) ||($_FILES["file"]["size"] > 20242880)) {
                $b=$b."filesize>20mb";
          }
          else{
            // Upload
            if(move_uploaded_file($_FILES['file']['tmp_name'],$name1)){


            exec("ffprobe -v error -show_entries stream=width,height -of default=noprint_wrappers=1 \"$name1\" ",$a);
$tem = explode("=", $a[0]);
$width= $tem[1];
$logopath="logos/".$logoname.'.png';

exec("ffmpeg -i logo.png -y -v quiet -vf scale=\"$width\"*0.2:-1 \"$logopath\" ");


//shell_exec("ffmpeg -r 30 -y -ss $starttime -t $duration  -i \"$name1\" -i \"$logopath\" -filter_complex   \"overlay=x=main_w-overlay_w:y=main_h-overlay_h\" -map 0:a? -c:v libx264  \"$tempname\" -crf 27 -preset fast -async 1 -vsync 1  > /dev/null  2>&1");
shell_exec("ffmpeg  -y -ss $starttime -t $duration  -i \"$name1\" -i \"$logopath\" -filter_complex   \"overlay=x=main_w-overlay_w:y=main_h-overlay_h\" -map 0:a? -c:v libx264  \"$tempname\" -crf 10   > /dev/null 2>&1");

$poster="poster/".$logoname.'.jpg';
shell_exec("ffmpeg -i \"$tempname\" -qscale:v 6 -ss 00:00:00.50 -vframes 1 \"$poster\" > /dev/null 2>&1 ");



            //shell_exec("ffmpeg -y -ss $starttime -t $duration -i \"$name1\" -i logo.png -filter_complex   \"overlay=x=main_w-overlay_w:y=main_h-overlay_h\" -map 0:a? -c:v libx264  \"$tempname\"   > log.txt 2>&1");

                 $check=rename($tempname,$name1);

                 if($check)
                  {



$b= json_decode($_POST['arrai']);




    $count="";
 //$data=array("a","b");

   $sql="INSERT INTO source(userid,username,link) VALUES ('".$userid."','".$username."','".$name."')";
   // $sql="INSERT INTO source(userid,username,link) VALUES ('22','qqqq','yash')";


 $resultinsert= $link->query($sql);
 //echo "result status  ".$resultinsert;

     $sql="select max(videoid) as videoid from source";
      $result=$link->query($sql);

      if($result->num_rows>0)
      {
        $row = $result->fetch_array();
   $count= (int)$row["videoid"];
  // echo $count;


  }


 foreach($b as $d){
   // $dd=$link->real_escape_string($link,$d);
    $str=$d;
    $str=clean($str);
    //var_dump($str);
    if($resultinsert==1)
    {
    $sql = "INSERT into tags(tag,videoid) VALUES('".$str."','".$count."')";

    $result2 = $link->query($sql);
    //echo "tags".$result2;
    }
  }



                  }

                  else
                  {
                //  echo "file not moved error";
                  }


           //  echo "Upload successfully.";
            }
          }

       }else{
        //  echo "Invalid file extension.";
                      $b=$b."Invalid extension ";

}

     if($resultinsert==1&&$check&&$result2==1)
     {
      $a="successful";
     $a= json_encode($a);
     echo $a;
     }
     else{
     $b=$b." failed";
     $b= json_encode($b);
     echo $b;

     }

$link->close();

	}


}
else
{
echo "login to upload";
}




	   if(isset($_POST['ytupload'])){
			$start=escapeshellarg(  $_POST['youtube-st']);
			$end=escapeshellarg($_POST['youtube-end']);




	   }

	 function clean($string) {
  // $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   //$string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
 //$string = str_replace('-', ' ', $string);
   //return preg_replace('/ +/', ' ', $string); // Replaces multiple hyphens with single one.
   return preg_replace('/[^\da-z ]/i', '', $string);
}


	?>


