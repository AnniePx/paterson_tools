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

/* update overdue rentals before displaying them */
$overdueSql = "UPDATE rentals
               SET status = 'overdue'
               WHERE status = 'rented'
               AND due_date < CURDATE()
               AND return_date IS NULL";	//SQL query to mark overdue rentals
mysqli_query($db, $overdueSql);	//run overdue update query
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Rentals - Paterson Tools</title>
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
            <h1>All Rentals</h1>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">	<!-- rentals table -->
                <tr>
                    <th>Rental ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Equipment</th>
                    <th>Category</th>
                    <th>Rent Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>

                <?php
                $sql = "SELECT rentals.*, users.full_name, users.email, equipment.name, equipment.category
                        FROM rentals
                        INNER JOIN users ON rentals.user_id = users.user_id
                        INNER JOIN equipment ON rentals.equipment_id = equipment.equipment_id
                        ORDER BY rentals.rental_id DESC";	//SQL query to get all rentals with user and equipment details

                $result = mysqli_query($db, $sql);	//run rentals query

                if ($result) {	//check if query worked
                    while ($row = $result->fetch_array()) {	//loop through rental records
                        $rentalID = $row["rental_id"];	//get rental id
                        $fullName = $row["full_name"];	//get user full name
                        $email = $row["email"];	//get user email
                        $name = $row["name"];	//get equipment name
                        $category = $row["category"];	//get equipment category
                        $rentDate = $row["rent_date"];	//get rent date
                        $dueDate = $row["due_date"];	//get due date
                        $returnDate = $row["return_date"];	//get return date
                        $status = $row["status"];	//get rental status

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($rentalID) . "</td>";	//htmlspecialchars() makes output safe so browser does not treat special chars as HTML or JS
                        echo "<td>" . htmlspecialchars($fullName) . "</td>";
                        echo "<td>" . htmlspecialchars($email) . "</td>";
                        echo "<td>" . htmlspecialchars($name) . "</td>";
                        echo "<td>" . htmlspecialchars($category) . "</td>";
                        echo "<td>" . htmlspecialchars($rentDate) . "</td>";
                        echo "<td>" . htmlspecialchars($dueDate) . "</td>";
                        echo "<td>" . htmlspecialchars($returnDate) . "</td>";
                        echo "<td>" . htmlspecialchars($status) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>Problem retrieving rentals.</td></tr>";	//show message if query fails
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