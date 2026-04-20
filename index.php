<?php
require_once 'db.php';
logPageView('home');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urbanization Watch | Home</title>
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="problems.php">Problems</a></li>
                <li><a href="statistics.php">Statistics</a></li>
                <li><a href="cases.php">Case Studies</a></li>
                <li><a href="solutions.php">Solutions</a></li>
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

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Understanding Urbanization</h1>
                <p class="hero-subtitle">The rapid growth of cities and its impact on our world</p>
                <p>Urbanization is reshaping our planet. By 2050, 68% of the world's population will live in urban areas. Explore the challenges, statistics, and solutions for sustainable urban development.</p>
                <div class="hero-buttons">
                    <a href="statistics.php" class="btn btn-primary">Explore Data</a>
                    <a href="solutions.php" class="btn btn-secondary">Discover Solutions</a>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2 class="section-title">Key Topics</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🏙️</div>
                    <h3>Urban Growth</h3>
                    <p>Understanding the patterns and drivers of global urbanization.</p>
                    <a href="problems.php" class="read-more">Learn More →</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Key Statistics</h3>
                    <p>Data-driven insights into urban population trends worldwide.</p>
                    <a href="statistics.php" class="read-more">View Data →</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌱</div>
                    <h3>Sustainable Solutions</h3>
                    <p>Innovative approaches to create livable, green cities.</p>
                    <a href="solutions.php" class="read-more">Explore →</a>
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