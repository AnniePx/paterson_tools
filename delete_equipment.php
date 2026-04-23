<?php
session_start();	

if (!IsSet($_SESSION["userID"])) {	//if not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "admin") {	//check if admin
    header("Location: login.php?error=Admin access only");	//deny access if not admin
    exit();													
}

include("dbconnection.php");	//database connection

if (IsSet($_GET["equipment_id"])) {	//check if equipment id was passed in URL
    $equipmentID = intval($_GET["equipment_id"]);	//gets equipment id and convert to integer

    $sql = "DELETE FROM equipment WHERE equipment_id = $equipmentID";	//SQL query to delete selected equipment
    mysqli_query($db, $sql);	//run delete query
}

mysqli_close($db);	//close database connection

header("Location: show_equipment.php");	//redirect to equipment list
exit();	
?>