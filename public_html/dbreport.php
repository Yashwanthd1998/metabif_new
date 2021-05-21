<?php
session_start();
include("config1.php");
$data=$_POST['item1'];

//$data=0;
//$path='final_5ece17baa087a1001419cc04_526264_1594452790.mp4';
$path=$_POST['link'];
$id=$_SESSION['FBID'] ;




$sql="select videoid from source where link ='".$path."'   ";
$result=$link->query($sql);


						if($result->num_rows>0)
						{
						$row=$result->fetch_assoc();
							 
							$videoid=$row['videoid'];
							//echo "ASs";
						}




$result=9;
if($data==0)
{
   $sql="INSERT INTO reportedby(userid,videoid) VALUES('".$id."','".$videoid."')";
    $result=$link->query($sql);
	if($result==1)
	{
	
	
	//echo "s";
	
	
	$sql1="update  source set reports=(select count(*) from reportedby where videoid='".$videoid."') WHERE videoid='".$videoid."' ";
       $result1=$link->query($sql1);
	   if($result1==1)
	   {
      echo "reported";
	   }
 
	}
}

if($data==1)
{
$sql1="delete from reportedby where userid='".$id."'" ;
    $result=$link->query($sql1);
if($result==1)
{
$sql1="update source set reports=(select count(*)  from reportedby where videoid='".$videoid."') WHERE videoid='".$videoid."'";
       $result1=$link->query($sql1);
	   
if($result1==1)
{
echo "unreported";
}
}






}


?>