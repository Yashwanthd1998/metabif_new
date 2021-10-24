/*
<html>
<body>
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<style>
.center {
  margin: auto;
  width: 50%;
  border: 3px solid green;
  padding: 10px;
}
</style>
</head>
<div class="center">
<form method="post" action="">
<div class="form-group" >
programid<input type="text" class="form-control" name="programid"><br>
</div>
<div class="form-group" >
programname<input type="text" class="form-control" name="programname"><br>
</div>
<textarea name="program" rows="10" cols="90"></textarea><br>

<button type="submit"  class="btn btn-danger" name="sub">submit</button>
</form>
</div>

</body>
</html>



<?php
if(isset($_POST['sub']))
{

echo "hi";
$pid=$_POST['programid'];
$pname=$_POST['programname'];
$program=json_encode($_POST['program']);
echo $program;

$url="https://accenturelearning.tekstac.com/mod/vpl/forms/edit.json.php?id=".$pid."&userid=18049&action=save&web1=4&web2=1&web3=0";


$content ='{"files":[{"name":"'.$pname.'","contents":"'.$program.'","encoding":0}],"comments":""}';
//$content='{"files":[{"name":"Customer.java","contents":"synchronizeds ","encoding":0},{"name":"Main.java","contents":"public class Main{\n    \n}","encoding":0}],"comments":""}'
$curl = curl_init($url);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER,
        array("Content-type: application/json"));
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
curl_setopt($curl, CURLOPT_COOKIE, "MoodleSAMLIDPSessionID=76c609f1d171a50ee276ef95c6f3bca5f667fd94%3A18049; MoodleSession=plibd7a8ui3llk7j8sfe9v5fqd; SimpleSAMLSessionID=0bfc71dc5653008dae124d835f9cecb9;");





$json_response = curl_exec($curl);
echo $json_response;

$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ( $status != 201 && $status!=200) {
    die("Error: call to URL $url failed with status $status, response $json_response, curl_error " . curl_error($curl) . ", curl_errno " . curl_errno($curl));
}


curl_close($curl);

$response = json_decode($json_response, true);
}
else
{
echo "no";
}

?>*/
