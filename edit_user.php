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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userID = intval($_POST["user_id"]);
    $fullName = mysqli_real_escape_string($db, trim($_POST["full_name"]));
    $email = mysqli_real_escape_string($db, trim($_POST["email"]));
    $username = mysqli_real_escape_string($db, trim($_POST["username"]));
    $role = mysqli_real_escape_string($db, trim($_POST["role"]));
    $password = $_POST["password"];

    if ($password !== "") {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users
                SET full_name = '$fullName',
                    email = '$email',
                    username = '$username',
                    password = '$hashedPassword',
                    role = '$role'
                WHERE user_id = $userID";
    } else {
        $sql = "UPDATE users
                SET full_name = '$fullName',
                    email = '$email',
                    username = '$username',
                    role = '$role'
                WHERE user_id = $userID";
    }

    mysqli_query($db, $sql);
    mysqli_close($db);

    header("Location: show_users.php");
    exit();
}

if (!isset($_GET["user_id"])) {
    header("Location: show_users.php");
    exit();
}

$userID = intval($_GET["user_id"]);
$sql = "SELECT * FROM users WHERE user_id = $userID";
$result = mysqli_query($db, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    mysqli_close($db);
    header("Location: show_users.php");
    exit();
}

$row = $result->fetch_array();

$fullName = $row["full_name"];
$email = $row["email"];
$username = $row["username"];
$role = $row["role"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Paterson Tools</title>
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
            <h1>Edit User</h1>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userID); ?>">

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
                    <label for="password">New Password</label><br>
                    <input type="password" name="password" id="password">
                    <br><small>Leave blank to keep current password.</small>
                </p>

                <p>
                    <label for="role">Role</label><br>
                    <select name="role" id="role" required>
                        <option value="admin" <?php if ($role == "admin") echo "selected"; ?>>Admin</option>
                        <option value="user" <?php if ($role == "user") echo "selected"; ?>>User</option>
                    </select>
                </p>

                <p>
                    <button type="submit">Update User</button>
                </p>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>
    </footer>

</div>

</body>
</html>