<?php
session_start();	

if (!isset($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "user") {	//check if indeed regular user
    header("Location: login.php?error=User access only");	//deny access if not user
    exit();													
}

include("dbconnection.php");	//database connection

$userID = $_SESSION["userID"];	//get logged in user id from session

$overdueSql = "UPDATE rentals
               SET status = 'overdue'
               WHERE user_id = $userID
               AND status = 'rented'
               AND due_date < CURDATE()
               AND return_date IS NULL";	//SQL query to update overdue rentals for user
mysqli_query($db, $overdueSql);	//run overdue query
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Rentals - Paterson Tools</title>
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
            <h1>My Rentals</h1>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">	<!-- rentals table -->
                <tr>
                    <th>Rental ID</th>
                    <th>Equipment</th>
                    <th>Category</th>
                    <th>Rent Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                $sql = "SELECT rentals.*, equipment.name, equipment.category
                        FROM rentals
                        INNER JOIN equipment ON rentals.equipment_id = equipment.equipment_id
                        WHERE rentals.user_id = $userID
                        ORDER BY rentals.rental_id DESC";	//SQL query to get this user's rental records

                $result = mysqli_query($db, $sql);	//run rentals query

                if ($result) {	//check if rentals query worked
                    while ($row = $result->fetch_array()) {	//loop through rental records
                        $rentalID = $row["rental_id"];	//get rental id
                        $name = $row["name"];	//get equipment name
                        $category = $row["category"];	//get category
                        $rentDate = $row["rent_date"];	//get rent date
                        $dueDate = $row["due_date"];	//get due date
                        $returnDate = $row["return_date"];	//get return date
                        $status = $row["status"];	//get rental status

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($rentalID) . "</td>"; //htmlspecialchars() means browser does not treat special chars as HTML or JS.
                        echo "<td>" . htmlspecialchars($name) . "</td>";
                        echo "<td>" . htmlspecialchars($category) . "</td>";
                        echo "<td>" . htmlspecialchars($rentDate) . "</td>";
                        echo "<td>" . htmlspecialchars($dueDate) . "</td>";
                        echo "<td>" . htmlspecialchars($returnDate) . "</td>";
                        echo "<td>" . htmlspecialchars($status) . "</td>";
                        echo "<td>";

                        if ($status == "rented" || $status == "overdue") {	//only return link for active or overdue rentals
                            echo "<a href='return_equipment.php?rental_id=" . $rentalID . "'>Return</a>";	//return link
                        } else {
                            echo "-";	//no action if already returned
                        }

                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>Problem retrieving rentals.</td></tr>";	//show message if query fails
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