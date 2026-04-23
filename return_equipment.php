<?php
session_start();	

if (!IsSet($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "user") {	//check if user is a normal user
    header("Location: login.php?error=User access only");	//deny access if not user
    exit();													
}

include("dbconnection.php");	//database connection

if (IsSet($_GET["rental_id"])) {	//check if rental id was passed in URL
    $rentalID = intval($_GET["rental_id"]);	//get rental id and convert to integer
    $userID = $_SESSION["userID"];	//get logged in user id from session

    $sql = "SELECT * FROM rentals
            WHERE rental_id = $rentalID
            AND user_id = $userID
            AND return_date IS NULL";	//SQL query to find this user's active rental

    $result = mysqli_query($db, $sql);	//run rental query

    if ($result && mysqli_num_rows($result) == 1) {	//check if matching rental was found
        $row = $result->fetch_array();	//get rental record
        $equipmentID = $row["equipment_id"];	//get equipment id from rental record
        $returnDate = date("Y-m-d");	//set return date as today

        $updateRentalSql = "UPDATE rentals
                            SET return_date = '$returnDate',
                                status = 'returned'
                            WHERE rental_id = $rentalID";	//SQL query to mark rental as returned

        if (mysqli_query($db, $updateRentalSql)) {	//run rental update query
            $updateEquipmentSql = "UPDATE equipment
                                   SET quantity = quantity + 1
                                   WHERE equipment_id = $equipmentID";	//SQL query to increase equipment quantity

            mysqli_query($db, $updateEquipmentSql);	//run quantity update query
        }
    }
}

mysqli_close($db);	//close database connection
header("Location: my_rentals.php");	//redirect back to my rentals page
exit();
?>