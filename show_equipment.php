<?php
session_start();

if (!isset($_SESSION["userID"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] !== "admin") {
    header("Location: login.php?error=Admin access only");
    exit();
}

include("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Equipment - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="page-shell grid-container">

    <header>
        <a href="admin_dashboard.php" class="pt-brand">
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">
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
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">

        
<div class="clearfix" style="margin-bottom: 15px;">
    <h1 style="float:left; margin:0;">Equipment Inventory</h1>
    <p style="float:right; margin:8px 0 0 0;">
        <a href="add_equipment.php" style="font-size:1.4em;">Add Item</a>
    </p>
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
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
                $sql = "SELECT * FROM equipment";
                $result = mysqli_query($db, $sql);

                if ($result) {
                    while ($row = $result->fetch_array()) {
                        $equipmentID = $row["equipment_id"];
                        $name = $row["name"];
                        $category = $row["category"];
                        $serialNumber = $row["serial_number"];
                        $condition = $row["equipment_condition"];
                        $quantity = $row["quantity"];

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($equipmentID) . "</td>";
                        echo "<td>" . htmlspecialchars($name) . "</td>";
                        echo "<td>" . htmlspecialchars($category) . "</td>";
                        echo "<td>" . htmlspecialchars($serialNumber) . "</td>";
                        echo "<td>" . htmlspecialchars($condition) . "</td>";
                        echo "<td>" . htmlspecialchars($quantity) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_equipment.php?equipment_id=" . $equipmentID . "'>Edit</a> | ";
                        echo "<a href='delete_equipment.php?equipment_id=" . $equipmentID . "' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Problem retrieving equipment.</td></tr>";
                }

                mysqli_close($db);
                ?>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>
    </footer>

</div>

</body>
</html>