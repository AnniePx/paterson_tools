<?php
session_start();	

if (!isset($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login 
    exit();							
}

if ($_SESSION["role"] !== "admin") {	//check if user is an admin
    header("Location: login.php?error=Admin access only");	//deny access if not admin
    exit();													
}

include("dbconnection.php");	//database connection

$fullName = "";		//set default for full name.. etc
$email = "";	
$username = "";		
$role = "";			

if ($_SERVER["REQUEST_METHOD"] === "POST") {	//check if form has been submitted
    $fullName = trim($_POST["full_name"]);		//get name from form.. etc
    $email = trim($_POST["email"]);				
    $username = trim($_POST["username"]);		
    $password = $_POST["password"];				
    $confirmPassword = $_POST["confirm_password"];	
    $role = trim($_POST["role"]);				//

    if ($fullName == "" || $email == "" || $username == "" || $password == "" || $confirmPassword == "" || $role == "") {	//check all fields have been completed
        $errorMessage = "Please fill in all fields.";	//promt if fields are empty
    }
    elseif ($password !== $confirmPassword) {	//check password match
        $errorMessage = "Passwords do not match.";	//show error if not
    }
    else {
        $safeFullName = mysqli_real_escape_string($db, $fullName);	//make full name safe for SQL query etc
        $safeEmail = mysqli_real_escape_string($db, $email);			
        $safeUsername = mysqli_real_escape_string($db, $username);	
        $safeRole = mysqli_real_escape_string($db, $role);			

        $checkSql = "SELECT * FROM users WHERE username = '$safeUsername' OR email = '$safeEmail'";	//query to check for duplicates
        $checkResult = mysqli_query($db, $checkSql);	

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {	//if matching user already exists
            $errorMessage = "Username or email already exists.";	//show duplicate error
        }
        else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);	//hash password before storing

            $sql = "INSERT INTO users (full_name, email, username, password, role)
                    VALUES ('$safeFullName', '$safeEmail', '$safeUsername', '$hashedPassword', '$safeRole')";	//query to insert new user

            if (mysqli_query($db, $sql)) {	//run insert query and check if successful
                mysqli_close($db);			//close database connection
                header("Location: show_users.php");	//redirect show_users
                exit();							
            }
            else {
                $errorMessage = "Problem creating user.";	//show error if insert fails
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
    <title>Add User - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- stylesheet grid -->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->
</head>
<body>

<div class="page-shell grid-container">	<!-- container for main page -->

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
            <h1>Add User</h1>

            <?php
            if (isset($errorMessage)) {	
                echo "<p class='message-error'>" . htmlspecialchars($errorMessage) . "</p>";
            }
            ?>

            <form action="add_user.php" method="post">	<!-- form to add a new user -->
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
                    <label for="role">Role</label><br>
                    <select name="role" id="role" required>	<!-- role s electiondropdown menu -->
                        <option value="">Select Role</option>
                        <option value="admin" <?php if ($role == "admin") echo "selected"; ?>>Admin</option>
                        <option value="user" <?php if ($role == "user") echo "selected"; ?>>User</option>
                    </select>
                </p>

                <p>
                    <button type="submit">Add User</button>	<!-- submit button -->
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