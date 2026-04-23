<?php
session_start();	

if (!IsSet($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "admin") {	//check if admin
    header("Location: login.php?error=Admin access only");	//deny access if not admin
    exit();													
}

include("dbconnection.php");	//database connection

if (IsSet($_GET["user_id"])) {	//check if user id was passed in URL
    $userID = intval($_GET["user_id"]);	//get user id and convert to integer

    

    $sql = "DELETE FROM users WHERE user_id = $userID";	//SQL query to delete selected user
    mysqli_query($db, $sql);	//run delete query
}

mysqli_close($db);	//close database connection
header("Location: show_users.php");	//redirect back to users list
exit();	//stop script
?>