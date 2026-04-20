<?php
require_once 'db.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitize($_POST['first_name']);
    $lastName = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $subscribeNewsletter = isset($_POST['newsletter']);
    
    // Validation
    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters';
    } else {
        $conn = getConnection();
        
        // Check if email exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        
        if ($checkResult->num_rows > 0) {
            $error = 'Email already registered';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, subscribe_newsletter) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $firstName, $lastName, $email, $hashedPassword, $subscribeNewsletter);
            
            if ($stmt->execute()) {
                if ($subscribeNewsletter) {
                    $newsletterStmt = $conn->prepare("INSERT IGNORE INTO newsletter_subscribers (email) VALUES (?)");
                    $newsletterStmt->bind_param("s", $email);
                    $newsletterStmt->execute();
                }
                $success = 'Account created successfully! Please login.';
                header('refresh:2;url=login.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $stmt->close();
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Urbanization Watch</title>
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
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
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
            <h1>Create Account</h1>
            <p>Join Urbanization Watch today</p>
        </div>
    </section>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-icon">📝</div>
                        <h2>Sign Up</h2>
                        <p>Create your free account</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <form class="auth-form" method="POST" action="">
                        <div class="form-row">
                            <div class="form-group half">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" required placeholder="John">
                            </div>
                            <div class="form-group half">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" required placeholder="Doe">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required placeholder="you@example.com">
                            <span class="input-hint">We'll never share your email</span>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required placeholder="Create a strong password">
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm your password">
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter">
                                Subscribe to urbanization updates and newsletter
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Create Account</button>

                        <div class="auth-divider">
                            <span>or</span>
                        </div>

                        <div class="social-login">
                            <button type="button" class="social-btn google-btn">
                                <span>G</span> Sign up with Google
                            </button>
                            <button type="button" class="social-btn github-btn">
                                <span>🐙</span> Sign up with GitHub
                            </button>
                        </div>
                    </form>

                    <div class="auth-footer">
                        <p>Already have an account? <a href="login.php">Login here</a></p>
                    </div>
                </div>

                <div class="auth-info">
                    <div class="info-content">
                        <h3>Benefits of joining</h3>
                        <ul>
                            <li>📊 <strong>Save statistics</strong> - Bookmark important data</li>
                            <li>💬 <strong>Join discussions</strong> - Share your insights</li>
                            <li>📧 <strong>Monthly newsletter</strong> - Latest trends</li>
                            <li>⭐ <strong>Personal dashboard</strong> - Track favorites</li>
                        </ul>
                        <div class="info-note">
                            <p>✨ <strong>Free forever</strong> - No credit card required</p>
                        </div>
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