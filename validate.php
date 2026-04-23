<?php
session_start();	
include("dbconnection.php");	//database connection

if ($_SERVER["REQUEST_METHOD"] !== "POST") {	//check if page was accessed without submitting form
    header("Location: login.php");	//send back to login
    exit();							
}

$username = trim($_POST["user"]);	//get username from form
$password = $_POST["password"];	//get password from form
$role = $_POST["role"];	//get selected role from form

if (empty($username) || empty($password) || empty($role)) {	//check if any fields are empty
    header("Location: login.php?error=Please fill in all fields");	 //send back with error message
    exit();							
}

$sql = "SELECT user_id, username, password, role
        FROM users
        WHERE username = ? AND role = ?";	//SQL query to find matching user by username and role

$stmt = mysqli_prepare($db, $sql);	//prepare SQL statement

if (!$stmt) {	//check if statement failed
    die("Prepare failed: " . mysqli_error($db));	//stop and show prepare error
}

mysqli_stmt_bind_param($stmt, "ss", $username, $role);	//bind username and role values to placeholders
mysqli_stmt_execute($stmt);	//run prepared statement
$result = mysqli_stmt_get_result($stmt);	//get query result

if ($result && mysqli_num_rows($result) === 1) {	//check if one matching user was found
    $user = mysqli_fetch_assoc($result);	//get user record as associative array

    if (password_verify($password, $user["password"])) {	//check submitted password against stored hashed password
        $_SESSION["userID"] = $user["user_id"];	//store user id in session
        $_SESSION["user"] = $user["username"];	//store username in session
        $_SESSION["role"] = $user["role"];	//store role in session

        if ($user["role"] === "admin") {	//check if logged in user is admin
            header("Location: admin_dashboard.php");	//send admin to admin dashboard
        } else {
            header("Location: user_dashboard.php");	//send normal user to user dashboard
        }
        exit();							
    }
}

header("Location: login.php?error=Invalid username, password, or role");	//send back to login if credentials are invalid
exit();	
?>