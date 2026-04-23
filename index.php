<?php
session_start();	

if (isset($_SESSION["user"])) {	//check if user session exists
    if ($_SESSION["role"] === "admin") {	//check if logged in user is admin
        header("Location: admin_dashboard.php");	//send admin to admin dashboard
    } else {
        header("Location: user_dashboard.php");	//send regular user to user dashboard
    }
} else {
    header("Location: login.php");	//send back to login if no session found
}
exit();
?>