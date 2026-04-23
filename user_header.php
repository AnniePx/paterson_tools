<?php
if (session_status() === PHP_SESSION_NONE) {	//check if session is running
    session_start();	
}

if (!IsSet($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "user") {	//check if user is a normal user
    header("Location: login.php?error=User access only");	//deny access if not user
    exit();													
}

if (!isset($pageTitle)) {	//if page title has not been set
    $pageTitle = "User Page - Paterson Tools";	//set default page title
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>	<!-- show page title -->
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