<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'xx');
define('DB_USERNAME', 'xx');
define('DB_PASSWORD', 'xx');
define('DB_NAME', 'xx');
 define('port',NULL);
/* Attempt to connect to MySQL database */
$link = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME,port);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . $mysqli->connect_error);
}
?>
