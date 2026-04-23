<?php
session_start();	
include("dbconnection.php");	//database connection

$fullName = "";		//set default for full name.. etc
$email = "";	
$username = "";	

if ($_SERVER["REQUEST_METHOD"] === "POST") {	//check if form has been submitted
    $fullName = trim($_POST["full_name"]);		//get name from form.. etc
    $email = trim($_POST["email"]);				
    $username = trim($_POST["username"]);		
    $password = $_POST["password"];				
    $confirmPassword = $_POST["confirm_password"];	

    if ($fullName == "" || $email == "" || $username == "" || $password == "" || $confirmPassword == "") {	//check all fields have been completed
        $errorMessage = "Please fill in all fields.";	//promt if fields are empty
    }
    elseif ($password !== $confirmPassword) {	//check password match
        $errorMessage = "Passwords do not match.";	//show error if not
    }
    else {
        $safeFullName = mysqli_real_escape_string($db, $fullName);	//make full name safe for SQL query etc
        $safeEmail = mysqli_real_escape_string($db, $email);			
        $safeUsername = mysqli_real_escape_string($db, $username);	

        $checkSql = "SELECT * FROM users WHERE username = '$safeUsername' OR email = '$safeEmail'";	//query to check for duplicates
        $checkResult = mysqli_query($db, $checkSql);	//run duplicate check query

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {	//if matching user already exists
            $errorMessage = "Username or email already exists.";	//show duplicate error
        }
        else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);	//hash password 
            $role = "user";	//set role as normal user

            $sql = "INSERT INTO users (full_name, email, username, password, role)
                    VALUES ('$safeFullName', '$safeEmail', '$safeUsername', '$hashedPassword', '$role')";	//query to insert new user

            if (mysqli_query($db, $sql)) {	//run insert query and check if successful
                mysqli_close($db);			//close database connection
                header("Location: login.php?success=Your account has been created. Please log in.");	//redirect to login with success message
                exit();							
            }
            else {
                $errorMessage = "Problem creating account.";	//show error if insert fails
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">	<!-- character set -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">	<!-- responsive layout on smaller screens -->
    <title>User Registration - Paterson Tools</title>

    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->

    <link rel="preconnect" href="https://fonts.googleapis.com">	<!-- connect to Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>	<!-- connect to font files -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">	<!-- Poppins font -->
</head>
<body>

<div class="page-shell grid-container">	<!-- main page container -->

    <header>
        <a href="login.php" class="pt-brand">	<!-- dashboard links and Paterson Tools text -->
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">	<!-- public nav bar -->
                <li><a href="login.php">Login</a></li>
                <li><a href="user_registration.php">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">	<!-- main content grid area -->
            <h1>Create Account</h1>

            <?php
            if (isset($errorMessage)) {	//check if there is an error message
                echo "<p class='message-error'>" . htmlspecialchars($errorMessage) . "</p>";	//show error message
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">	<!-- form to create account -->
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
                    <label for="password">Password</label><br>
                    <input type="password" name="password" id="password" required>	<!-- password input -->
                </p>

                <p>
                    <label for="confirm_password">Confirm Password</label><br>
                    <input type="password" name="confirm_password" id="confirm_password" required>  	<!-- confirm password input -->
                </p>

                <p>
                    <button type="submit">Submit Details</button>	<!-- submit button -->
                </p>
            </form>

            <p>Already have an account? <a href="login.php">Login here</a></p><!-- login link -->
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p><!-- page footer -->
    </footer>

</div>

</body>
</html>