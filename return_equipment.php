<?php
session_start();

if (!IsSet($_SESSION["userID"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] !== "user") {
    header("Location: login.php?error=User access only");
    exit();
}

include("dbconnection.php");

if (IsSet($_GET["rental_id"])) {
    $rentalID = intval($_GET["rental_id"]);
    $userID = $_SESSION["userID"];

    $sql = "SELECT * FROM rentals
            WHERE rental_id = $rentalID
            AND user_id = $userID
            AND return_date IS NULL";

    $result = mysqli_query($db, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = $result->fetch_array();
        $equipmentID = $row["equipment_id"];
        $returnDate = date("Y-m-d");

        $updateRentalSql = "UPDATE rentals
                            SET return_date = '$returnDate',
                                status = 'returned'
                            WHERE rental_id = $rentalID";

        if (mysqli_query($db, $updateRentalSql)) {
            $updateEquipmentSql = "UPDATE equipment
                                   SET quantity = quantity + 1
                                   WHERE equipment_id = $equipmentID";

            mysqli_query($db, $updateEquipmentSql);
        }
    }
}

mysqli_close($db);
header("Location: my_rentals.php");
exit();
?>