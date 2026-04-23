<?php
session_start();	

if (!isset($_SESSION["userID"])) {	// if user is not logged in 
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "admin") {	//check if admin
    header("Location: login.php?error=Admin access only");	//deny access if not admin
    exit();													
}

include("dbconnection.php");	//database connection

$name = "";				//set default value for equipment name
$category = "";			// for category and so on
$serialNumber = "";		
$condition = "";		
$quantity = "";			
if ($_SERVER["REQUEST_METHOD"] === "POST") {	//check form has been submitted
    $name = trim($_POST["name"]);				//get equipment name from form
    $category = trim($_POST["category"]);		//get category from form etc
    $serialNumber = trim($_POST["serial_number"]);	
    $condition = trim($_POST["equipment_condition"]);	
    $quantity = trim($_POST["quantity"]);		

    if ($name !== "" && $category !== "" && $serialNumber !== "" && $condition !== "" && $quantity !== "") {	//check all fields have been filled in
        $sql = "INSERT INTO equipment (name, category, serial_number, equipment_condition, quantity)
                VALUES (?, ?, ?, ?, ?)";	//SQL query- insert new equipment item

        $stmt = mysqli_prepare($db, $sql);	

        if ($stmt) {	
            mysqli_stmt_bind_param($stmt, "ssssi", $name, $category, $serialNumber, $condition, $quantity);	
            //bind form values to prepared statement

            if (mysqli_stmt_execute($stmt)) {	
                header("Location: show_equipment.php");	//redirect back to equipment list
                exit();									
            } else {
                $errorMessage = "Problem adding equipment.";	//show message if insert fails
            }
        } else {
            $errorMessage = "Problem preparing statement.";	
        }
    } else {
        $errorMessage = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Equipment - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->
</head>
<body>

<div class="page-shell grid-container">	<!-- main page container -->

    <header>
        <a href="admin_dashboard.php" class="pt-brand">	<!-- dashboard links and Paterson tools text -->
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">	<!-- admin navigation menu -->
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
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">	<!-- main content -->
            <h1>Add Equipment</h1>

            <?php
            if (isset($errorMessage)) 
                echo "<p class='message-error'>" . htmlspecialchars($errorMessage) . "</p>";
            ?>

            <form action="add_equipment.php" method="post">	<!-- new equipment form-->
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
                    <button type="submit">Add Equipment</button>	<!-- submit button -->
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