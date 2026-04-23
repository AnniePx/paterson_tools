<?php
session_start();	
session_destroy();	//destroy session and log user out)
header("Location: login.php");	//return to login
exit();	
?>