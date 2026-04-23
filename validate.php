<?php
session_start();
include("dbconnection.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$username = trim($_POST["user"]);
$password = $_POST["password"];
$role = $_POST["role"];

if (empty($username) || empty($password) || empty($role)) {
    header("Location: login.php?error=Please fill in all fields");
    exit();
}

$sql = "SELECT user_id, username, password, role
        FROM users
        WHERE username = ? AND role = ?";

$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($db));
}

mysqli_stmt_bind_param($stmt, "ss", $username, $role);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user["password"])) {
        $_SESSION["userID"] = $user["user_id"];
        $_SESSION["user"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] === "admin") {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
        exit();
    }
}

header("Location: login.php?error=Invalid username, password, or role");
exit();
?>