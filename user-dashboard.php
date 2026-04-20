<?php
require_once 'db.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user = getUserById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Urbanization Watch</title>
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
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="user-dashboard.php" class="active">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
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
            <h1>Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h1>
            <p>Your personal dashboard</p>
        </div>
    </section>

    <section class="dashboard-content">
        <div class="container">
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Profile Information</h3>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Member since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                </div>
                
                <div class="dashboard-card">
                    <h3>Newsletter Status</h3>
                    <p><?php echo $user['subscribe_newsletter'] ? '✅ Subscribed to newsletter' : '❌ Not subscribed to newsletter'; ?></p>
                </div>
                
                <div class="dashboard-card">
                    <h3>Saved Resources</h3>
                    <p>Coming soon: Save your favorite statistics and case studies!</p>
                </div>
                
                <div class="dashboard-card">
                    <h3>Recent Activity</h3>
                    <p>Track your interactions with our content here.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Urbanization Watch. All rights reserved.</p>
        </div>
    </footer>

    <style>
    .dashboard-content {
        padding: 60px 0;
        min-height: 60vh;
    }
    
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
    
    .dashboard-card {
        background: var(--white);
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border-left: 4px solid var(--gold-primary);
    }
    
    .dashboard-card h3 {
        color: var(--green-primary);
        margin-bottom: 1rem;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1rem;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    </style>
    
    <script src="js/script.js"></script>
</body>
</html>