<?php

include('config1.php');

$page=$_POST['page'];


$popular=$_POST['popular'];

$g=1;
if($page==1 )
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 12";
}
if($page==2)
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 23";
}
if($page==3)
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 34";
}
if($page==4)
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 45";
}
if($page==5)
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 56";
}
if($page==6)
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 67";
}
if($page==7)
{
$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 77";
}
if($page==8)
{
$sql="SELECT link from source order by score DESC  LIMIT 20 OFFSET 88";
}


 $result = $link->query($sql);
 $i=0;
if ($result->num_rows > 0) {

while($row = $result->fetch_assoc())
{
$a[$i]=$row['link'];
$i++;
}
//var_dump($a);


}



echo json_encode($a);

//echo json_encode($popular);



//echo $page;
?>
