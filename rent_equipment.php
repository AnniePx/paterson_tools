<?php
session_start();	

if (!isset($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "user") {	//check if user is a normal user
    header("Location: login.php?error=User access only");	//deny access if not user
    exit();													
}

include("dbconnection.php");	//database connection

$rentalLimit = 3;	//set rental limit per user
$dueDate = "";	//set default for due date

if ($_SERVER["REQUEST_METHOD"] === "POST") {	//check if form has been submitted
    $equipmentID = intval($_POST["equipment_id"]);	//get equipment id and convert to integer
    $dueDate = $_POST["due_date"];	//get due date from form
    $userID = $_SESSION["userID"];	//get logged in user id from session

    if ($dueDate == "") {	//check if due date is empty
        $errorMessage = "Please select a due date.";	//show error if no due date entered
    }
    elseif ($dueDate < date("Y-m-d")) {	//check if due date has past
        $errorMessage = "Due date cannot be in the past.";	//show error if due date has passed
    }
    else {
        /* Count active rentals for user */
        $countSql = "SELECT COUNT(*) AS active_count
                     FROM rentals
                     WHERE user_id = $userID
                     AND return_date IS NULL";	//SQL query to count current active rentals

        $countResult = mysqli_query($db, $countSql);	//run count query

        if ($countResult) {	//check if count query worked
            $countRow = $countResult->fetch_array();	//get count result
            $activeCount = $countRow["active_count"];	//store active rental count
        } else {
            $activeCount = 0;	//set count as zero if query failed
        }

        if ($activeCount >= $rentalLimit) {	//check if user has reached rental limit
            $errorMessage = "You have reached the rental limit of $rentalLimit items.";	//show rental limit error
        }
        else {
            $checkSql = "SELECT * FROM equipment WHERE equipment_id = $equipmentID";	//SQL query to get selected equipment
            $checkResult = mysqli_query($db, $checkSql);	//run equipment query

            if ($checkResult && mysqli_num_rows($checkResult) == 1) {	//check if equipment was found
                $equipmentRow = $checkResult->fetch_array();	//get equipment record

                if ($equipmentRow["quantity"] > 0) {	//check if item is in stock
                    $rentDate = date("Y-m-d");	//set rent date as today

                    $insertSql = "INSERT INTO rentals (user_id, equipment_id, rent_date, due_date, return_date, status)
                                  VALUES ($userID, $equipmentID, '$rentDate', '$dueDate', NULL, 'rented')";	//SQL query to create rental record

                    if (mysqli_query($db, $insertSql)) {	//run rental insert query
                        $updateSql = "UPDATE equipment
                                      SET quantity = quantity - 1
                                      WHERE equipment_id = $equipmentID";	//SQL query to reduce equipment quantity

                        mysqli_query($db, $updateSql);	//run quantity update query
                        mysqli_close($db);	//close database connection

                        header("Location: my_rentals.php");	//redirect to my rentals page
                        exit();							
                    }
                    else {
                        $errorMessage = "Problem creating rental record.";	//show error if insert fails
                    }
                }
                else {
                    $errorMessage = "This item is not currently available.";	//show error if item is out of stock
                }
            }
            else {
                $errorMessage = "Equipment not found.";	//show error if equipment id is invalid
            }
        }
    }
}

if (!isset($_GET["equipment_id"]) && $_SERVER["REQUEST_METHOD"] !== "POST") {	//check if no equipment id was given
    header("Location: browse_equipment.php");	//send back to browse equiment
    exit();							
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {	
    $equipmentID = intval($_GET["equipment_id"]);	//get equipment id from URL
}
else {
    $equipmentID = intval($_POST["equipment_id"]);	//get equipment id from form after submit
}

$sql = "SELECT * FROM equipment WHERE equipment_id = $equipmentID";	//SQL query to get equipment details
$result = mysqli_query($db, $sql);	//run equipment query

if (!$result || mysqli_num_rows($result) == 0) {	//check if no matching equipment was found
    mysqli_close($db);	//close database connection
    header("Location: browse_equipment.php");	// retirn to browse page
    exit();							
}

$row = $result->fetch_array();	//get equipment record

$name = $row["name"];	//set equipment name
$category = $row["category"];	//set category
$serialNumber = $row["serial_number"];	//set serial number
$condition = $row["equipment_condition"];	//set condition
$quantity = $row["quantity"];	//set quantity
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Equipment - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->
</head>
<body>

<div class="page-shell grid-container">	<!-- main page container -->

    <header>
        <a href="user_dashboard.php" class="pt-brand">	<!-- dashboard links and Paterson Tools text -->
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">	<!-- user nav bar -->
                <li><a href="user_dashboard.php">Dashboard</a></li>
                <li><a href="browse_equipment.php">Browse Equipment</a></li>
                <li><a href="my_rentals.php">My Rentals</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">	<!-- main content grid area -->
            <h1>Rent Equipment</h1>

            <?php
            if (isset($errorMessage)) {	//check if there is an error message
                echo "<p class='message-error'>" . htmlspecialchars($errorMessage) . "</p>";	//show error message
            }
            ?>
<!--htmlspecialchars() means browser does not treat special chars as HTML or JS-->
            <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>	<!-- show equipment name --> 
            <p><strong>Category:</strong> <?php echo htmlspecialchars($category); ?></p>	<!-- show category -->
            <p><strong>Serial Number:</strong> <?php echo htmlspecialchars($serialNumber); ?></p>	<!-- show serial number -->
            <p><strong>Condition:</strong> <?php echo htmlspecialchars($condition); ?></p>	<!-- show condition -->
            <p><strong>Available Quantity:</strong> <?php echo htmlspecialchars($quantity); ?></p>	<!-- show available quantity -->
            <p><strong>Rental Limit:</strong> <?php echo $rentalLimit; ?> active items per user</p>	<!-- show rental limit -->

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">	<!-- form to confirm rental -->
                <input type="hidden" name="equipment_id" value="<?php echo htmlspecialchars($equipmentID); ?>">	<!-- hidden input for equipment id -->

                <p>
                    <label for="due_date">Due Date</label><br>
                    <input type="date" name="due_date" id="due_date" value="<?php echo htmlspecialchars($dueDate); ?>" required>	<!-- due date input -->
                </p>

                <p>
                    <button type="submit">Confirm Rental</button>	<!-- submit button -->
                </p>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>	<!-- page footer -->
    </footer>

</div>

</body>
</html>