<?php
include("dbconnection.php");	//database connection

/* this is a temporary file to create an admin prior to setting up login pages */
$fullName = "Annie Paterson";
$email = "admin@patersontools.com";
$username = "annieadmin";
$plainPassword = "Password123!";
$role = "admin";

/* Hash the password */
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);	//turn plain password into secure hashed version

/* Insert admin user into table*/
$sql = "INSERT INTO users (full_name, email, username, password, role)
        VALUES (?, ?, ?, ?, ?)";	//SQL query and placeholders for safer insert

$stmt = mysqli_prepare($db, $sql);	//prepare SQL statement before binding

if (!$stmt) {	//check if statement failed
    die("Prepare failed: " . mysqli_error($db));	//if so, show error
}

mysqli_stmt_bind_param($stmt, "sssss", $fullName, $email, $username, $hashedPassword, $role);
//bind variables placeholders in SQL query.. "sssss" is the five strings

if (mysqli_stmt_execute($stmt)) {	//run prepared statement
    echo "Admin user created successfully.";	//message if row inserted
} else {
    echo "Error: " . mysqli_stmt_error($stmt);	//show this error if insert fails
}

mysqli_stmt_close($stmt);	//close prepared statement
mysqli_close($db);	//close database connection
?>