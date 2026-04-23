<?php
define('DB_SERVER', 'localhost');	//defines db details
define('DB_USERNAME', 'root');	
define('DB_PASSWORD', '');	
define('DB_DATABASE', 'paterson_tools');	

$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);	//connect using these details

if (!$db) {	//checks if database connection failed
    die("Database connection failed: " . mysqli_connect_error());	//show connection error if failed
}
?>