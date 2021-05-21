<?php
session_start();
if(isset($_SESSION['FBID']))
{
include("config1.php");
$data=$_POST['item'];
$path=$_POST['link'];
$id=$_SESSION['FBID'] ;




$sql="select videoid from source where link ='".$path."'   ";
$result=$link->query($sql);


        				if($result->num_rows>0)
						{
						$row=$result->fetch_assoc();

							$videoid=$row['videoid'];
						}




$result=9;
if($data==0)
{
   $sql="INSERT INTO likedby(userid,videoid) VALUES('".$id."','".$videoid."')";
    $result=$link->query($sql);
	if($result==1)
	{





	$sql1="update  source set likes=(select count(*) from likedby where videoid='".$videoid."') WHERE videoid='".$videoid."' ";
       $result1=$link->query($sql1);
	   if($result1==1)
	   {
      echo "liked";
	   }

	}
}

if($data==1)
{
$sql1="delete from likedby where userid='".$id."'" ;
    $result=$link->query($sql1);
if($result==1)
{
$sql1="update source set likes=(select count(*)  from likedby where videoid='".$videoid."') WHERE videoid='".$videoid."'";
       $result1=$link->query($sql1);


echo "unliked";

}

}
$link->close();

}

else
{
echo "login to like";
}




?>
