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

if ($_SERVER["REQUEST_METHOD"] === "POST") {	//check if form has been submitted
    $userID = intval($_POST["user_id"]);	//get user id and convert to integer
    $fullName = mysqli_real_escape_string($db, trim($_POST["full_name"]));	//get name from form - make safe for SQL
    $email = mysqli_real_escape_string($db, trim($_POST["email"]));	//as above
    $username = mysqli_real_escape_string($db, trim($_POST["username"]));	
    $role = mysqli_real_escape_string($db, trim($_POST["role"]));
    $password = $_POST["password"];	//get password from form

    if ($password !== "") {	//check if a new password was entered
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);	//hash before storing

        $sql = "UPDATE users
                SET full_name = '$fullName',
                    email = '$email',
                    username = '$username',
                    password = '$hashedPassword',
                    role = '$role'
                WHERE user_id = $userID";	//SQL query to update user including password
    } else {
        $sql = "UPDATE users
                SET full_name = '$fullName',
                    email = '$email',
                    username = '$username',
                    role = '$role'
                WHERE user_id = $userID";	//SQL query to update user without changing password
    }

    mysqli_query($db, $sql);	//run update query
    mysqli_close($db);	//close database connection

    header("Location: show_users.php");	//redirect show_users
    exit();							
}

if (!isset($_GET["user_id"])) {	//check if no user id was passed in URL
    header("Location: show_users.php");	//send back to users list
    exit();							
}

$userID = intval($_GET["user_id"]);	//get user id and convert to integer
$sql = "SELECT * FROM users WHERE user_id = $userID";	//SQL query to get selected user
$result = mysqli_query($db, $sql);	//run select query

if (!$result || mysqli_num_rows($result) == 0) {	//check if no matching user was found
    mysqli_close($db);	//close database connection
    header("Location: show_users.php");	//send back to list of users
    exit();							
}

$row = $result->fetch_array();	//get user record

$fullName = $row["full_name"];	//set full name
$email = $row["email"];	//etc
$username = $row["username"];
$role = $row["role"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Paterson Tools</title>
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
            <h1>Edit User</h1>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">	<!-- form to edit selected user -->
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userID); ?>">	<!-- hidden input for user id -->

                <p>
                    <label for="full_name">Full Name</label><br>
                    <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($fullName); ?>" required>	<!-- input full name -->
                </p>

                <p>
                    <label for="email">Email</label><br>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required>	<!-- email input etc.. -->
                </p>

                <p>
                    <label for="username">Username</label><br>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" required>	<!-- username input -->
                </p>

                <p>
                    <label for="password">New Password</label><br>
                    <input type="password" name="password" id="password">	<!-- new password input -->
                    <br><small>Leave blank to keep current password.</small>	<!-- leave blank to keep current password -->
                </p>

                <p>
                    <label for="role">Role</label><br>
                    <select name="role" id="role" required>	<!-- role selection dropdown menu -->
                        <option value="admin" <?php if ($role == "admin") echo "selected"; ?>>Admin</option>
                        <option value="user" <?php if ($role == "user") echo "selected"; ?>>User</option>
                    </select>
                </p>

                <p>
                    <button type="submit">Update User</button>	<!-- submit button -->
                </p>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>	<!-- page footer -->
    </footer>

</div>

</body>
</html>