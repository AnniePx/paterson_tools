<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">	
    <meta name="viewport" content="width=device-width, initial-scale=1.0">	<!-- responsive for smaller screens -->
    <title>Paterson Tools</title>

    <link rel="stylesheet" href="assets/css/unsemantic-grid-responsive-tablet.css">	<!-- grid stylesheet-->
    <link rel="stylesheet" href="assets/css/style.css">	<!-- stylesheet for main -->

    <link rel="preconnect" href="https://fonts.googleapis.com">	<!-- connect to Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>	<!--  font files -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">	<!-- Poppins font -->
</head>
<body>

    <div class="page-shell grid-container">	<!-- main page container -->

        <header>
            <div class="brand-strip">	
                <a href="index.php" class="pt-brand">	<!-- dashboard links and Paterson Tools text -->
                    <span class="pt-brand-main">Paterson Tools</span>
                    <span class="pt-brand-sub">Tool Library</span>
                </a>
            </div>

            <nav>
                <ul class="clearfix">	<!-- nav bar -->
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Inventory</a></li>
                    <li><a href="#">Rentals</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Users</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </nav>
        </header>

        <main class="grid-container content-row clearfix">
            <section class="mobile-grid-100 tablet-grid-100 grid-100 dashboard-panel">	<!-- main content grid area -->
                <h2>Welcome to Paterson Tools</h2>
                <p>
                    This area can be used for dashboard content, equipment tables, user tables,
                    rental history, or return information.
                </p>
            </section>
        </main>

        <footer>
            <p>&copy; Annie Paterson</p>	<!-- page footer -->
        </footer>

    </div>

</body>
</html>