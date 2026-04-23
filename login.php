<?php
session_start();

if (isset($_SESSION["userID"])) {
    if ($_SESSION["role"] === "admin") {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Paterson Tools</title>

    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<div class="page-shell grid-container">

    <header>
        <a href="login.php" class="pt-brand">
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">
                <li><a href="login.php">Login</a></li>
                <li><a href="user_registration.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">
            <h1>Login</h1>

            <?php
            if (isset($_GET["success"])) {
                echo "<p class='message-success'>" . htmlspecialchars($_GET["success"]) . "</p>";
            }

            if (isset($_GET["error"])) {
                echo "<p class='message-error'>" . htmlspecialchars($_GET["error"]) . "</p>";
            }
            ?>

            <form action="validate.php" method="POST">
                <p>
                    <label for="role">Select account type</label><br>
                    <select name="role" id="role" required>
                        <option value="" disabled selected>Choose role...</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </p>

                <p>
                    <label for="user">Username</label><br>
                    <input type="text" name="user" id="user" required>
                </p>

                <p>
                    <label for="password">Password</label><br>
                    <input type="password" name="password" id="password" required>
                </p>

                <p>
                    <button type="submit">Login</button>
                </p>
            </form>

            <p>New to the tool library? <a href="user_registration.php">Register for an account</a></p>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>
    </footer>

</div>

</body>
</html>