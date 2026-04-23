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
    <title>All Users - Paterson Tools</title>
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
            <h1>User Accounts</h1>

            <p><a href="add_user.php">Add New User</a></p>	<!-- quick link to add new user -->

            <table border="1" cellpadding="10" cellspacing="0" width="100%">	<!-- users table -->
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>

                <?php
                $sql = "SELECT * FROM users";	//SQL query to get all users
                $result = mysqli_query($db, $sql);	//run users query

                if ($result) {	//check if query worked
                    while ($row = $result->fetch_array()) {	//loop through user records
                        $userID = $row["user_id"];	//get user id
                        $fullName = $row["full_name"];	//get full name
                        $email = $row["email"];	//get email
                        $username = $row["username"];	//get username
                        $role = $row["role"];	//get role

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($userID) . "</td>";	//htmlspecialchars() makes output safe so browser does not treat special chars as HTML or JS
                        echo "<td>" . htmlspecialchars($fullName) . "</td>";
                        echo "<td>" . htmlspecialchars($email) . "</td>";
                        echo "<td>" . htmlspecialchars($username) . "</td>";
                        echo "<td>" . htmlspecialchars($role) . "</td>";
                        echo "<td>";
                        echo "<a href='edit_user.php?user_id=" . $userID . "'>Edit</a> | ";	//edit link
                        echo "<a href='delete_user.php?user_id=" . $userID . "' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>";	//delete link with confirm box
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>Problem retrieving users.</td></tr>";	//show message if query fails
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