<?php
require_once 'db.php';
logPageView('problems');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Problems | Urbanization Watch</title>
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
                <li><a href="problems.php" class="active">Problems</a></li>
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

    <section class="page-header">
        <div class="container">
            <h1>Urban Challenges</h1>
            <p>The pressing issues facing modern cities</p>
        </div>
    </section>

    <section class="problems-list">
        <div class="container">
            <div class="problem-card">
                <div class="problem-icon">🏠</div>
                <div class="problem-content">
                    <h2>Housing & Slums</h2>
                    <p>Rapid urbanization often outpaces housing development, leading to the growth of informal settlements and slums. Over 1 billion people currently live in slum conditions worldwide, lacking access to clean water, sanitation, and secure tenure.</p>
                    <img src="images/slum.jpg" alt="Urban Slum" class="problem-image">
                </div>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🚗</div>
                <div class="problem-content">
                    <h2>Traffic Congestion</h2>
                    <p>As cities grow, transportation infrastructure struggles to keep pace. Traffic congestion leads to lost productivity, increased pollution, and reduced quality of life. Major cities lose billions annually due to traffic delays.</p>
                    <img src="images/traffic.jpg" alt="City Traffic" class="problem-image">
                </div>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🌫️</div>
                <div class="problem-content">
                    <h2>Air Pollution</h2>
                    <p>Urban areas are major sources of air pollution, with vehicles, industry, and energy production releasing harmful pollutants. Poor air quality causes millions of premature deaths annually and contributes to climate change.</p>
                </div>
            </div>

            <div class="problem-card">
                <div class="problem-icon">🗑️</div>
                <div class="problem-content">
                    <h2>Waste Management</h2>
                    <p>Cities generate over 2 billion tons of waste annually. Inefficient collection and disposal systems lead to environmental contamination and health risks.</p>
                </div>
            </div>

            <div class="problem-card">
                <div class="problem-icon">⚡</div>
                <div class="problem-content">
                    <h2>Infrastructure Strain</h2>
                    <p>Water, electricity, and sanitation systems in many cities are aging and overwhelmed by population growth, leading to service disruptions and health hazards.</p>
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