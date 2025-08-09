<?php
// db_config.php
// Database credentials
$host = 'localhost';       // Database host
$dbname = 'recipe'; // Database name
$username = 'root'; // Database username
$password = ''; // Database password
// DSN (Data Source Name)
// Create connection
//$conn = new mysqli($host, $username, $password, $dbname);
$con = mysqli_connect($host, $username, $password, $dbname);
// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
