<?php


    include("config1.php");

         $suggest=$link->real_escape_string($_GET['query']);
    $sql = "SELECT DISTINCT tag FROM tags WHERE tag LIKE '%".$suggest."%' LIMIT 10";




    $result = $link->query($sql);


    $json = [];

           if($result->num_rows>0)
						{
					 while($row = $result->fetch_assoc()) {




	        $json[] = $row['tag'];

					 }
	}


	echo json_encode($json);
?>
