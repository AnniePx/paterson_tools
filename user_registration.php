<?php
session_start();
include("dbconnection.php");

$fullName = "";
$email = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if ($fullName == "" || $email == "" || $username == "" || $password == "" || $confirmPassword == "") {
        $errorMessage = "Please fill in all fields.";
    }
    elseif ($password !== $confirmPassword) {
        $errorMessage = "Passwords do not match.";
    }
    else {
        $safeFullName = mysqli_real_escape_string($db, $fullName);
        $safeEmail = mysqli_real_escape_string($db, $email);
        $safeUsername = mysqli_real_escape_string($db, $username);

        $checkSql = "SELECT * FROM users WHERE username = '$safeUsername' OR email = '$safeEmail'";
        $checkResult = mysqli_query($db, $checkSql);

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {
            $errorMessage = "Username or email already exists.";
        }
        else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";

            $sql = "INSERT INTO users (full_name, email, username, password, role)
                    VALUES ('$safeFullName', '$safeEmail', '$safeUsername', '$hashedPassword', '$role')";

            if (mysqli_query($db, $sql)) {
                mysqli_close($db);
                header("Location: login.php?success=Your account has been created. Please log in.");
                exit();
            }
            else {
                $errorMessage = "Problem creating account.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - Paterson Tools</title>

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
            <h1>Create Account</h1>

            <?php
            if (isset($errorMessage)) {
                echo "<p class='message-error'>" . htmlspecialchars($errorMessage) . "</p>";
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <p>
                    <label for="full_name">Full Name</label><br>
                    <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($fullName); ?>" required>
                </p>

                <p>
                    <label for="email">Email</label><br>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </p>

                <p>
                    <label for="username">Username</label><br>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>
                </p>

                <p>
                    <label for="password">Password</label><br>
                    <input type="password" name="password" id="password" required>
                </p>

                <p>
                    <label for="confirm_password">Confirm Password</label><br>
                    <input type="password" name="confirm_password" id="confirm_password" required>
                </p>

                <p>
                    <button type="submit">Submit Details</button>
                </p>
            </form>

            <p>Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>
    </footer>

</div>

</body>
</html>