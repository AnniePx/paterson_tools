<?php
session_start();	

if (!isset($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "admin") {	//check if admin
    header("Location: login.php?error=Admin access only");	//deny access if not admin
    exit();													
}

include("dbconnection.php");	//database connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {	//check if form submitted
    $equipmentID = intval($_POST["equipment_id"]);	//get equipment id and convert to integer
    $name = mysqli_real_escape_string($db, trim($_POST["name"]));	//get name from form and make safe for SQL etc
    $category = mysqli_real_escape_string($db, trim($_POST["category"]));	
    $serialNumber = mysqli_real_escape_string($db, trim($_POST["serial_number"]));	
    $condition = mysqli_real_escape_string($db, trim($_POST["equipment_condition"]));
    $quantity = intval($_POST["quantity"]);	

    $sql = "UPDATE equipment
            SET name = '$name',
                category = '$category',
                serial_number = '$serialNumber',
                equipment_condition = '$condition',
                quantity = $quantity
            WHERE equipment_id = $equipmentID";	//SQL query to update selected equipment

    mysqli_query($db, $sql);	//run update query
    mysqli_close($db);	//close database connection

    header("Location: show_equipment.php");	//redirect back to equipment list
    exit();	
}

if (!isset($_GET["equipment_id"])) {	//check if no equipment id was passed in URL
    header("Location: show_equipment.php");	//send back to equipment list
    exit();	
}

$equipmentID = intval($_GET["equipment_id"]);	//get equipment id and convert to integer
$sql = "SELECT * FROM equipment WHERE equipment_id = $equipmentID";	//SQL query to get selected equipment
$result = mysqli_query($db, $sql);	//run SELCT query

if (!$result || mysqli_num_rows($result) == 0) {	//check if no matching equipment was found
    mysqli_close($db);	//close database connection
    header("Location: show_equipment.php");	//send back to equipment list
    exit();
}

$row = $result->fetch_array();	//get equipment record

$name = $row["name"];	//set current name etc..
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
    <title>Edit Equipment - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->
</head>
<body>

<div class="page-shell grid-container">	<!-- main page container -->

    <header>
        <a href="admin_dashboard.php" class="pt-brand">	<!-- dashboard links and Paterson Tools text -->
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">	<!-- admin nav bar -->
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="show_equipment.php">Inventory</a></li>
                <li><a href="add_equipment.php">Add Equipment</a></li>
                <li><a href="show_users.php">Users</a></li>
                <li><a href="add_user.php">Add User</a></li>
                <li><a href="show_rentals.php">Rentals</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">	<!-- main content grid area -->
            <h1>Edit Equipment</h1>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">	<!-- form to edit selected equipment -->
                <input type="hidden" name="equipment_id" value="<?php echo htmlspecialchars($equipmentID); ?>">	<!-- hidden input for equipment id -->

                <p>
                    <label for="name">Equipment Name</label><br>
                    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" required>	<!-- equipment name input -->
                </p>

                <p>
                    <label for="category">Category</label><br>
                    <input type="text" name="category" id="category" value="<?php echo htmlspecialchars($category); ?>" required>	<!-- category input -->
                </p>

                <p>
                    <label for="serial_number">Serial Number</label><br>
                    <input type="text" name="serial_number" id="serial_number" value="<?php echo htmlspecialchars($serialNumber); ?>" required>	<!-- serial no input -->
                </p>

                <p>
                    <label for="equipment_condition">Condition</label><br>
                    <input type="text" name="equipment_condition" id="equipment_condition" value="<?php echo htmlspecialchars($condition); ?>" required>	<!-- tool condition input -->
                </p>

                <p>
                    <label for="quantity">Quantity</label><br>
                    <input type="number" name="quantity" id="quantity" min="1" value="<?php echo htmlspecialchars($quantity); ?>" required>	<!-- quantity input -->
                </p>

                <p>
                    <button type="submit">Update Equipment</button>	<!-- submit button -->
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