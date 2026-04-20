<?php
require_once 'db.php';
logPageView('cases');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Studies | Urbanization Watch</title>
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
                <li><a href="cases.php" class="active">Case Studies</a></li>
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
            <h1>Case Studies</h1>
            <p>Real-world examples of urbanization challenges and successes</p>
        </div>
    </section>

    <section class="cases-list">
        <div class="container">
            <div class="case-study">
                <div class="case-header">
                    <h2>🇯🇵 Tokyo, Japan</h2>
                    <span class="case-tag success">Success Story</span>
                </div>
                <p>Tokyo, the world's most populous metropolitan area with over 37 million people, demonstrates how efficient public transportation, strict zoning laws, and innovative urban planning can create a livable megacity. The city's railway system carries over 40 million passengers daily with remarkable punctuality.</p>
                <div class="case-stats">
                    <div class="stat-item">
                        <span class="stat-value">37M+</span>
                        <span class="stat-label">Population</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">99%</span>
                        <span class="stat-label">On-time Trains</span>
                    </div>
                </div>
            </div>

            <div class="case-study">
                <div class="case-header">
                    <h2>🇧🇷 São Paulo, Brazil</h2>
                    <span class="case-tag challenge">Challenge</span>
                </div>
                <p>São Paulo faces severe traffic congestion, with commuters spending an average of 36 days per year in traffic. The city has implemented rodízio (license plate-based driving restrictions) and is expanding its metro system to combat this issue.</p>
                <div class="case-stats">
                    <div class="stat-item">
                        <span class="stat-value">295km</span>
                        <span class="stat-label">Traffic Queues</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">6M+</span>
                        <span class="stat-label">Vehicles</span>
                    </div>
                </div>
            </div>

            <div class="case-study">
                <div class="case-header">
                    <h2>🇸🇬 Singapore</h2>
                    <span class="case-tag success">Success Story</span>
                </div>
                <p>Singapore transformed from a developing nation to a global leader in sustainable urban development. Through innovative water management (NEWater), green building initiatives, and congestion pricing, Singapore maintains high livability despite high population density.</p>
                <div class="case-stats">
                    <div class="stat-item">
                        <span class="stat-value">47%</span>
                        <span class="stat-label">Green Cover</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value">8,358</span>
                        <span class="stat-label">People/km²</span>
                    </div>
                </div>
            </div>

            <div class="case-study">
                <div class="case-header">
                    <h2>🇰🇪 Kibera, Nairobi</h2>
                    <span class="case-tag challenge">Challenge</span>
                </div>
                <p>Kibera is one of Africa's largest slums, housing an estimated 250,000-500,000 people in informal settlements. Lack of sanitation, clean water, and secure tenure creates significant health and social challenges, though community organizations are working toward solutions.</p>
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