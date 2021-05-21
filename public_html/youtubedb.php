<?php
session_start();
if(isset($_SESSION["FBID"]))
{
include('config1.php');

$start=$_POST['youtube-st'];

$url=$_POST['yt-id'];
$end=$_POST['youtube-end'];
$tags=json_decode($_POST['arrai1']);


$url= $link->real_escape_string($url);


$duration=strtotime($end)-strtotime($start);
$length=true;
if($duration>30)
{
$length=false;
}

if($length)
{
exec(" youtube-dl -f 'best[ext=mp4]+best[height<=480]' -g \"$url\" ",$a);

$feel = uniqid();
$actualname=$feel;
$feel=$feel.".mp4";

$filename="testtemplates/".$feel;

shell_exec("ffmpeg -y -ss \"$start\" -i \"$a[0]\" -ss \"$start\" -i \"$a[1]\" -map 0:v -map 1:a -ss 0 -t \"$duration\" -c:v libx264 -c:a aac -crf 30 \"$filename\" >   yt.txt  2>&1");
//shell_exec("ffmpeg -y -ss \"$start\" -i \"$a[0]\" -t \"$duration\"   -c copy \"$filename\" > yt1.txt 2>&1");

/*
//logo
exec("ffprobe -v error -show_entries stream=width,height -of default=noprint_wrappers=1 \"$filename\" ",$b);
$tem = explode("=", $b[0]);
$width= $tem[1];
//echo $width;
$logopath="logos/".$actualname.'.png';

exec("ffmpeg -i logo.png -y -v quiet -vf scale=\"$width\"*0.3:-1 \"$logopath\" ");
$actualname=$actualname.'1';
$filename1='testtemplates/'.$actualname.'.mp4';
shell_exec("ffmpeg -y -i \"$filename\" -i \"$logopath\" -filter_complex   \"overlay=x=main_w-overlay_w:y=main_h-overlay_h\" \"$filename1\" > /dev/null 2>&1 ");

$feel=$actualname.'.mp4';
//logoendmaybe
*/

//poster
$poster="poster/".$actualname.'.jpg';
//change filename1 if add logo

shell_exec("ffmpeg -i \"$filename\" -qscale:v 6 -ss 00:00:01.000 -vframes 1 \"$poster\" ");

$resultinsert=0;
$result2=0;
$count="";


//deleting file without watermark and watermark
/*
if(file_exists($filename))
{
unlink($filename);
unlink($logopath);
}
*/

//change to filename1
if(file_exists($filename))
{


 $username=$_SESSION['FULLNAME'];
       $userid=$_SESSION["FBID"];

     $sql="INSERT INTO source(userid,username,link,youtube) VALUES ('".$userid."','".$username."','".$feel."','".$url."')";



 $resultinsert= $link->query($sql);
echo "result".$resultinsert;


     if($resultinsert==1)
     {
     $sql="select max(videoid) as videoid from source";
      $result=$link->query($sql);

      if($result->num_rows>0)
      {
        $row = $result->fetch_array();
       $count= (int)$row["videoid"];
     }
}

 foreach($tags as $d){
    $str=$d;
    $str=clean($str);
    if($resultinsert==1)
    {
    $sql = "INSERT into tags(tag,videoid) VALUES('".$str."','".$count."')";

    $result2 = $link->query($sql);
    }
  }


}
if($resultinsert==1&&$result2==1 )
{
echo "success";

}



else
{
echo "failed";
}


}

else
{
 echo "high duration";

}

}

else
{
echo "login to upload";

}



function clean($string) {

   return preg_replace('/[^\da-z ]/i', '', $string);
}


?>
