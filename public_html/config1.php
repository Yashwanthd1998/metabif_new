<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', '45.130.229.245');
define('DB_USERNAME', 'admin_yash');
define('DB_PASSWORD', 'Yashsaibablu@321');
define('DB_NAME', 'admin_default');
 define('port',NULL);
/* Attempt to connect to MySQL database */
$link = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME,port);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . $mysqli->connect_error);
}
?>
