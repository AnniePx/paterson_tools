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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Equipment - Paterson Tools</title>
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

        
<div class="clearfix" style="margin-bottom: 15px;">	<!-- heading row above table -->
    <h1 style="float:left; margin:0;">Equipment Inventory</h1>
    <p style="float:right; margin:8px 0 0 0;">
        <a href="add_equipment.php" style="font-size:1.4em;">Add Item</a>	<!-- quick link to add equipment -->
    </p>
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%">	<!-- equipment table -->
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Serial Number</th>
                    <th>Condition</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>

                <?php
                $sql = "SELECT * FROM equipment";	//SQL query to get all equipment
                $result = mysqli_query($db, $sql);	//run equipment query

                if ($result) {	//check if query worked
                    while ($row = $result->fetch_array()) {	//loop through equipment records
                        $equipmentID = $row["equipment_id"];	//get equipment id
                        $name = $row["name"];	//get equipment name
                        $category = $row["category"];	//get category
                        $serialNumber = $row["serial_number"];	//get serial number
                        $condition = $row["equipment_condition"];	//get condition
                        $quantity = $row["quantity"];	//get quantity

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($equipmentID) . "</td>"; //htmlspecialchars() means browser does not treat special chars as HTML or JS.
                        echo "<td>" . htmlspecialchars($name) . "</td>";
                        echo "<td>" . htmlspecialchars($category) . "</td>";
                        echo "<td>" . htmlspecialchars($serialNumber) . "</td>";
                        echo "<td>" . htmlspecialchars($condition) . "</td>";
                        echo "<td>" . htmlspecialchars($quantity) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_equipment.php?equipment_id=" . $equipmentID . "'>Edit</a> | ";	//edit link
                        echo "<a href='delete_equipment.php?equipment_id=" . $equipmentID . "' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>";	//delete link with confirm box
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Problem retrieving equipment.</td></tr>";	//show message if query fails
                }

                mysqli_close($db);	//close database connection
                ?>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>	<!-- page footer -->
    </footer>

</div>

</body>
</html>