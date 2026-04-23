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

$userID = $_SESSION["userID"];

$overdueSql = "UPDATE rentals
               SET status = 'overdue'
               WHERE user_id = $userID
               AND status = 'rented'
               AND due_date < CURDATE()
               AND return_date IS NULL";
mysqli_query($db, $overdueSql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Rentals - Paterson Tools</title>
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
            <h1>My Rentals</h1>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">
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
                        ORDER BY rentals.rental_id DESC";

                $result = mysqli_query($db, $sql);

                if ($result) {
                    while ($row = $result->fetch_array()) {
                        $rentalID = $row["rental_id"];
                        $name = $row["name"];
                        $category = $row["category"];
                        $rentDate = $row["rent_date"];
                        $dueDate = $row["due_date"];
                        $returnDate = $row["return_date"];
                        $status = $row["status"];

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($rentalID) . "</td>";
                        echo "<td>" . htmlspecialchars($name) . "</td>";
                        echo "<td>" . htmlspecialchars($category) . "</td>";
                        echo "<td>" . htmlspecialchars($rentDate) . "</td>";
                        echo "<td>" . htmlspecialchars($dueDate) . "</td>";
                        echo "<td>" . htmlspecialchars($returnDate) . "</td>";
                        echo "<td>" . htmlspecialchars($status) . "</td>";
                        echo "<td>";

                        if ($status == "rented" || $status == "overdue") {
                            echo "<a href='return_equipment.php?rental_id=" . $rentalID . "'>Return</a>";
                        } else {
                            echo "-";
                        }

                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>Problem retrieving rentals.</td></tr>";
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