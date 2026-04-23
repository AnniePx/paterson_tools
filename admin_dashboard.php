<?php
session_start();	
include("dbconnection.php");	//database connection

if (!isset($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "admin") {	//check if admin
    header("Location: login.php?error=Admin access only");	//deny access if not admin
    exit();													
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Paterson Tools</title>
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
                <h1>Admin Dashboard</h1>

                <p>Welcome, <?php echo htmlspecialchars($_SESSION["user"]); ?></p>	<!-- welcome message for user -->

                <ul>	<!-- dashboard links to main admin tasks -->
                    <li><a href="show_equipment.php">View All Equipment</a></li>
                    <li><a href="add_equipment.php">Add Equipment</a></li>
                    <li><a href="show_users.php">View All Users</a></li>
                    <li><a href="add_user.php">Add User</a></li>
                    <li><a href="show_rentals.php">View All Rentals</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </section>
        </main>

        <footer>
            <p>&copy; Annie Paterson</p>	<!-- page footer -->
        </footer>
    </div>
</body>
</html>