<?php
include("dbconnection.php");	//database connection

$users = 	//array for user details
    [
        "full_name" => "Test User",	
        "email" => "user@patersontools.com",	
        "username" => "testuser",	
        "password" => "User12345!",	//temp passwrod
        "role" => "user"	//user role
    ];

$sql = "INSERT INTO users (full_name, email, username, password, role)
        VALUES (?, ?, ?, ?, ?)";	//SQL query to insert user into table

$stmt = mysqli_prepare($db, $sql);	//prepare SQL statement

if (!$stmt) {	//check if statement failed
    die("Prepare failed: " . mysqli_error($db));	//stop and show prepare error
}

foreach ($users as $user) {	//loop through user array
    $hashedPassword = password_hash($user["password"], PASSWORD_DEFAULT);	//hash password before storing

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",	//all values are strings
        $user["full_name"],
        $user["email"],
        $user["username"],
        $hashedPassword,
        $user["role"]
    );	//bind values to placeholders in the SQL query

    if (mysqli_stmt_execute($stmt)) {	//run insert query
        echo $user["role"] . " account created: " . $user["username"] . "<br>";	//success message
    } else {
        echo "Error creating " . $user["username"] . ": " . mysqli_stmt_error($stmt) . "<br>";	//show insert error
    }
}

mysqli_stmt_close($stmt);	//close prepared statement
mysqli_close($db);	//close database connection
?>