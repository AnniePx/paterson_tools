<?php
session_start();

if (!isset($_SESSION["userID"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] !== "user") {
    header("Location: login.php?error=User access only");
    exit();
}

include("dbconnection.php");

$rentalLimit = 3;
$dueDate = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $equipmentID = intval($_POST["equipment_id"]);
    $dueDate = $_POST["due_date"];
    $userID = $_SESSION["userID"];

    if ($dueDate == "") {
        $errorMessage = "Please select a due date.";
    }
    elseif ($dueDate < date("Y-m-d")) {
        $errorMessage = "Due date cannot be in the past.";
    }
    else {
        /* Count active rentals for this user */
        $countSql = "SELECT COUNT(*) AS active_count
                     FROM rentals
                     WHERE user_id = $userID
                     AND return_date IS NULL";

        $countResult = mysqli_query($db, $countSql);

        if ($countResult) {
            $countRow = $countResult->fetch_array();
            $activeCount = $countRow["active_count"];
        } else {
            $activeCount = 0;
        }

        if ($activeCount >= $rentalLimit) {
            $errorMessage = "You have reached the rental limit of $rentalLimit items.";
        }
        else {
            $checkSql = "SELECT * FROM equipment WHERE equipment_id = $equipmentID";
            $checkResult = mysqli_query($db, $checkSql);

            if ($checkResult && mysqli_num_rows($checkResult) == 1) {
                $equipmentRow = $checkResult->fetch_array();

                if ($equipmentRow["quantity"] > 0) {
                    $rentDate = date("Y-m-d");

                    $insertSql = "INSERT INTO rentals (user_id, equipment_id, rent_date, due_date, return_date, status)
                                  VALUES ($userID, $equipmentID, '$rentDate', '$dueDate', NULL, 'rented')";

                    if (mysqli_query($db, $insertSql)) {
                        $updateSql = "UPDATE equipment
                                      SET quantity = quantity - 1
                                      WHERE equipment_id = $equipmentID";

                        mysqli_query($db, $updateSql);
                        mysqli_close($db);

                        header("Location: my_rentals.php");
                        exit();
                    }
                    else {
                        $errorMessage = "Problem creating rental record.";
                    }
                }
                else {
                    $errorMessage = "This item is not currently available.";
                }
            }
            else {
                $errorMessage = "Equipment not found.";
            }
        }
    }
}

if (!isset($_GET["equipment_id"]) && $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: browse_equipment.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $equipmentID = intval($_GET["equipment_id"]);
}
else {
    $equipmentID = intval($_POST["equipment_id"]);
}

$sql = "SELECT * FROM equipment WHERE equipment_id = $equipmentID";
$result = mysqli_query($db, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    mysqli_close($db);
    header("Location: browse_equipment.php");
    exit();
}

$row = $result->fetch_array();

$name = $row["name"];
$category = $row["category"];
$serialNumber = $row["serial_number"];
$condition = $row["equipment_condition"];
$quantity = $row["quantity"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Equipment - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="page-shell grid-container">

    <header>
        <a href="user_dashboard.php" class="pt-brand">
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">
                <li><a href="user_dashboard.php">Dashboard</a></li>
                <li><a href="browse_equipment.php">Browse Equipment</a></li>
                <li><a href="my_rentals.php">My Rentals</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">
            <h1>Rent Equipment</h1>

            <?php
            if (isset($errorMessage)) {
                echo "<p class='message-error'>" . htmlspecialchars($errorMessage) . "</p>";
            }
            ?>

            <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Category:</strong> <?php echo htmlspecialchars($category); ?></p>
            <p><strong>Serial Number:</strong> <?php echo htmlspecialchars($serialNumber); ?></p>
            <p><strong>Condition:</strong> <?php echo htmlspecialchars($condition); ?></p>
            <p><strong>Available Quantity:</strong> <?php echo htmlspecialchars($quantity); ?></p>
            <p><strong>Rental Limit:</strong> <?php echo $rentalLimit; ?> active items per user</p>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="hidden" name="equipment_id" value="<?php echo htmlspecialchars($equipmentID); ?>">

                <p>
                    <label for="due_date">Due Date</label><br>
                    <input type="date" name="due_date" id="due_date" value="<?php echo htmlspecialchars($dueDate); ?>" required>
                </p>

                <p>
                    <button type="submit">Confirm Rental</button>
                </p>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>
    </footer>

</div>

</body>
</html>