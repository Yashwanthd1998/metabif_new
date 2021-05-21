<?php

include('config1.php');

$page=$_POST['page'];


$popular=$_POST['popular'];

$g=1;
$rate=$page.'0';

$sql="SELECT link from source order by score DESC  LIMIT 10 OFFSET 10 ";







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
