<?php
 include("config1.php");


// Check connection
if($link === false){
    die("ERROR: Could not connect. " . $link->connect_error);
}

if(isset($_REQUEST["term"])){
    // Prepare a select statement
   //$sql = "SELECT * FROM tags WHERE tag LIKE ? LIMIT 5";
$sql = "SELECT DISTINCT tag FROM tags WHERE tag LIKE ? LIMIT 5";
    if($stmt = $link->prepare($sql)){
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("s", $param_term);

        // Set parameters
        $param_term = $_REQUEST["term"] . '%';

        // Attempt to execute the prepared statement
        if($stmt->execute()){
            $result = $stmt->get_result();

            // Check number of rows in the result set
            if($result->num_rows > 0){
                // Fetch result rows as an associative array
                while($row = $result->fetch_array(MYSQLI_ASSOC)){
                    echo "<p>" . $row["tag"] . "</p>";
                }
            } else{
    			echo '<script>$(".result").hide();</script>';
              //  echo "<p>No matches found</p>";
            }
        } else{
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
        }
    }

    // Close statement
    $stmt->close();
}

// Close connection
$link->close();
?>
