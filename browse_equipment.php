<?php
session_start();	

if (!isset($_SESSION["userID"])) {	//if user is not logged in
    header("Location: login.php");	//send to login
    exit();							
}

if ($_SESSION["role"] !== "user") {	//check if user role is user
    header("Location: login.php?error=User access only");	//deny access if not user
    exit();													
}

include("dbconnection.php");	//database connection

$search = "";		//set default for search etc
$category = "";		
$condition = "";	

if (isset($_GET["search"])) {	//check if search was entered
    $search = trim($_GET["search"]);	//get search from form
}

if (isset($_GET["category"])) {	//check if category was selected
    $category = trim($_GET["category"]);	//get category from form
}

if (isset($_GET["condition"])) {	//check if condition was selected
    $condition = trim($_GET["condition"]);	//get condition from form
}

/* Build the SQL query */
$sql = "SELECT * FROM equipment WHERE quantity > 0";	//only show equipment that is available

if ($search != "") {	//if search box is not empty
    $safeSearch = mysqli_real_escape_string($db, $search);	//safe search for SQL query
    $sql .= " AND (name LIKE '%$safeSearch%' OR category LIKE '%$safeSearch%')";	//search by name or category
}

if ($category != "") {	//if category was selected
    $safeCategory = mysqli_real_escape_string($db, $category);	//make category safe for SQL query
    $sql .= " AND category = '$safeCategory'";	//filter by category
}

if ($condition != "") {	//if condition was selected
    $safeCondition = mysqli_real_escape_string($db, $condition);	//safe donition for SQL query
    $sql .= " AND equipment_condition = '$safeCondition'";	//filter by condition
}

$sql .= " ORDER BY name";	//sort results by equipment name

$result = mysqli_query($db, $sql);	//run equipment query

/* Query categories for dropdown */
$categorySql = "SELECT DISTINCT category FROM equipment ORDER BY category";	//get categories for dropdown menu
$categoryResult = mysqli_query($db, $categorySql);	//run category query
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Equipment - Paterson Tools</title>
    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->
</head>
<body>

<div class="page-shell grid-container">	<!-- main page container -->

    <header>
        <a href="user_dashboard.php" class="pt-brand">	<!-- dashboard links and Paterson Tools text -->
            <span class="pt-brand-main">Paterson Tools</span>
            <span class="pt-brand-sub">Tool Library</span>
        </a>

        <nav>
            <ul class="clearfix">	<!-- user nav bar -->
                <li><a href="user_dashboard.php">Dashboard</a></li>
                <li><a href="browse_equipment.php">Browse Equipment</a></li>
                <li><a href="my_rentals.php">My Rentals</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="grid-container content-row clearfix">
        <section class="mobile-grid-100 tablet-grid-100 grid-100 main-content">	<!-- main content grid area -->
            <h1>Browse Equipment</h1>

            <form action="browse_equipment.php" method="get">	<!-- equipment search and filter form -->
                <p>
                    <label for="search">Search by Name or Category</label><br>
                    <input type="text" name="search" id="search" value="<?php echo htmlspecialchars($search); ?>">	<!-- search input -->
                </p>

                <p>
                    <label for="category">Category</label><br>
                    <select name="category" id="category">	<!-- category dropdown menu -->
                        <option value="">All Categories</option>
                        <?php
                        if ($categoryResult) {	//check category query worked
                            while ($categoryRow = $categoryResult->fetch_array()) {	//loop through each category
                                $categoryName = $categoryRow["category"];	//get category name
                                echo "<option value='" . htmlspecialchars($categoryName) . "'";
                                if ($category == $categoryName) {	//keep selected category after submit
                                    echo " selected";
                                }
                                echo ">" . htmlspecialchars($categoryName) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </p>

                <p>
                    <label for="condition">Condition</label><br>
                    <select name="condition" id="condition">	<!-- condition dropdown menu -->
                        <option value="">All Conditions</option>
                        <option value="Good" <?php if ($condition == "Good") echo "selected"; ?>>Good</option>
                        <option value="Fair" <?php if ($condition == "Fair") echo "selected"; ?>>Fair</option>
                        <option value="Damaged" <?php if ($condition == "Damaged") echo "selected"; ?>>Damaged</option>
                    </select>
                </p>

                <p>
                    <button type="submit">Search</button>	<!-- submit button -->
                    <a href="browse_equipment.php">Clear</a>	<!-- clear filters link -->
                </p>
            </form>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">	<!-- equipment table -->
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Serial Number</th>
                    <th>Condition</th>
                    <th>Quantity</th>
                    <th>Action</th>
                </tr>

                <?php
                if ($result && mysqli_num_rows($result) > 0) {	//check if equipment records were found
                    while ($row = $result->fetch_array()) {	//loop through each equipment record
                        $equipmentID = $row["equipment_id"];	//get equipment id
                        $name = $row["name"];	//get equipment name
                        $categoryName = $row["category"];	//get category
                        $serialNumber = $row["serial_number"];	//get serial number
                        $equipmentCondition = $row["equipment_condition"];	//get condition
                        $quantity = $row["quantity"];	//get quantity

                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($equipmentID) . "</td>";
                        echo "<td>" . htmlspecialchars($name) . "</td>";
                        echo "<td>" . htmlspecialchars($categoryName) . "</td>";
                        echo "<td>" . htmlspecialchars($serialNumber) . "</td>";
                        echo "<td>" . htmlspecialchars($equipmentCondition) . "</td>";
                        echo "<td>" . htmlspecialchars($quantity) . "</td>";
                        echo "<td><a href='rent_equipment.php?equipment_id=" . $equipmentID . "'>Rent</a></td>";	//link to rent selected item
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No equipment found.</td></tr>";	//message if no equipment matches search
                }

                mysqli_close($db);	//close database connection
                ?>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; Annie Paterson</p>	<!-- page footer -->
    </footer>

</div>

</body>
</html>