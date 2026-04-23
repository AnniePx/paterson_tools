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
    <title>All Users - Paterson Tools</title>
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
            <h1>User Accounts</h1>

            <p><a href="add_user.php">Add New User</a></p>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>

                <?php
                $sql = "SELECT * FROM users";
                $result = mysqli_query($db, $sql);

                if ($result) {
                    while ($row = $result->fetch_array()) {
                        $userID = $row["user_id"];
                        $fullName = $row["full_name"];
                        $email = $row["email"];
                        $username = $row["username"];
                        $role = $row["role"];

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($userID) . "</td>";
                        echo "<td>" . htmlspecialchars($fullName) . "</td>";
                        echo "<td>" . htmlspecialchars($email) . "</td>";
                        echo "<td>" . htmlspecialchars($username) . "</td>";
                        echo "<td>" . htmlspecialchars($role) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_user.php?user_id=" . $userID . "'>Edit</a> | ";
                        echo "<a href='delete_user.php?user_id=" . $userID . "' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Problem retrieving users.</td></tr>";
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