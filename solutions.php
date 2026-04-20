<?php
require_once 'db.php';
logPageView('solutions');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solutions | Urbanization Watch</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>Urban<span>Watch</span></h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="problems.php">Problems</a></li>
                <li><a href="statistics.php">Statistics</a></li>
                <li><a href="cases.php">Case Studies</a></li>
                <li><a href="solutions.php" class="active">Solutions</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="user-dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <section class="page-header">
        <div class="container">
            <h1>Sustainable Solutions</h1>
            <p>Building better cities for tomorrow</p>
        </div>
    </section>

    <section class="solutions-list">
        <div class="container">
            <div class="solution-category">
                <h2>🚆 Transportation</h2>
                <div class="solution-grid">
                    <div class="solution-card">
                        <h3>Public Transit Expansion</h3>
                        <p>Investing in reliable, affordable public transportation reduces car dependency and emissions.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Bike Infrastructure</h3>
                        <p>Protected bike lanes and bike-sharing programs encourage active transportation.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Electric Vehicles</h3>
                        <p>Transitioning to electric public transport and incentivizing EV adoption.</p>
                    </div>
                </div>
            </div>

            <div class="solution-category">
                <h2>🏡 Housing</h2>
                <div class="solution-grid">
                    <div class="solution-card">
                        <h3>Affordable Housing Policies</h3>
                        <p>Inclusionary zoning and rent control to ensure housing access for all income levels.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Slum Upgrading</h3>
                        <p>Providing infrastructure and legal tenure to informal settlements.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Mixed-Use Development</h3>
                        <p>Creating walkable neighborhoods with housing, work, and amenities nearby.</p>
                    </div>
                </div>
            </div>

            <div class="solution-category">
                <h2>🌿 Environment</h2>
                <div class="solution-grid">
                    <div class="solution-card">
                        <h3>Green Roofs & Walls</h3>
                        <p>Vegetated surfaces that reduce heat island effect and manage stormwater.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Urban Forests</h3>
                        <p>Strategic tree planting to improve air quality and provide shade.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Waste-to-Energy</h3>
                        <p>Converting waste into energy while reducing landfill use.</p>
                    </div>
                </div>
            </div>

            <div class="solution-category">
                <h2>💡 Smart City Technology</h2>
                <div class="solution-grid">
                    <div class="solution-card">
                        <h3>IoT Sensors</h3>
                        <p>Real-time monitoring of air quality, traffic, and energy use.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Smart Grids</h3>
                        <p>Efficient energy distribution and renewable integration.</p>
                    </div>
                    <div class="solution-card">
                        <h3>Data-Driven Planning</h3>
                        <p>Using analytics to optimize city services and infrastructure.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Urbanization Watch. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>