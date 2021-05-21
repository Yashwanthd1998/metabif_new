<html>
<body>
<form action="" method="GET">
<input type="text" name="id">ID</input>
<button type="submit" name="submit">submit</button>

</form>

</body>



</html>

<?php

if(isset($_GET['submit']))
{
include('config1.php');
$id=$link->real_escape_string($_GET['id']);


$sql="delete from source where link='".$id."' ";
$result=$link->query($sql);

echo $result;
$i="testtemplates/".$id;
unlink($i);

}

?>
