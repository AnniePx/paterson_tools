<?php
session_start();	

if (isset($_SESSION["userID"])) {	//check if user is already logged in
    if ($_SESSION["role"] === "admin") {	//check if logged in user is admin
        header("Location: admin_dashboard.php");	//send admin to admin dashboard
    } else {
        header("Location: user_dashboard.php");	//send normal user to user dashboard
    }
    exit();	//stop script
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">	<!-- character set -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">	<!-- responsive layout on smaller screens -->
    <title>Login - Paterson Tools</title>

    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->

    <link rel="preconnect" href="https://fonts.googleapis.com">	<!-- connect to Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>	<!-- connect to font files -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">	<!-- Poppins font -->
</head>
<body>

<div class="page-shell grid-container">	<!-- main page container -->

    <header>
        <a href="login.php" class="pt-brand">	<!-- dashboard links and Paterson Tools text -->
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">	<!-- public nav bar -->
                <li><a href="login.php">Login</a></li>
                <li><a href="user_registration.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">	<!-- main content grid area -->
            <h1>Login</h1>

            <?php
            if (isset($_GET["success"])) {	//check if success message was passed in URL
                echo "<p class='message-success'>" . htmlspecialchars($_GET["success"]) . "</p>";	//show success message
            }

            if (isset($_GET["error"])) {	//check if error message was passed in URL
                echo "<p class='message-error'>" . htmlspecialchars($_GET["error"]) . "</p>";	//show error message
            }
            ?>

            <form action="validate.php" method="POST">	<!-- login form -->
                <p>
                    <label for="role">Select account type</label><br>
                    <select name="role" id="role" required>	<!-- account type dropdown -->
                        <option value="" disabled selected>Choose role...</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </p>

                <p>
                    <label for="user">Username</label><br>
                    <input type="text" name="user" id="user" required>	<!-- username input -->
                </p>

                <p>
                    <label for="password">Password</label><br>
                    <input type="password" name="password" id="password" required>	<!-- password input -->
                </p>

                <p>
                    <button type="submit">Login</button>	<!-- submit button -->
                </p>
            </form>

            <p>New to the tool library? <a href="user_registration.php">Register for an account</a></p>	<!-- registration link -->
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>	<!-- page footer -->
    </footer>

</div>

</body>
</html>