<?php
require_once 'db.php';

// Check if user is admin (you can modify this logic)
// For demo purposes, user with ID 1 is admin
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Check if user is admin (you can add an 'is_admin' column to users table)
$conn = getConnection();
$checkAdmin = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$checkAdmin->bind_param("i", $_SESSION['user_id']);
$checkAdmin->execute();
$adminResult = $checkAdmin->get_result();
$isAdmin = $adminResult->fetch_assoc();

// If not admin, redirect (for now, let's assume first user is admin)
// You should add 'is_admin' TINYINT(1) DEFAULT 0 to users table

// Handle different actions
$action = $_GET['action'] ?? 'dashboard';
$message = '';
$messageType = '';

// Handle Delete Contact
if (isset($_GET['delete_contact'])) {
    $id = (int)$_GET['delete_contact'];
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Contact deleted successfully!";
        $messageType = "success";
    } else {
        $message = "Error deleting contact!";
        $messageType = "error";
    }
    $stmt->close();
}

// Handle Delete User
if (isset($_GET['delete_user'])) {
    $id = (int)$_GET['delete_user'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "User deleted successfully!";
        $messageType = "success";
    } else {
        $message = "Error deleting user!";
        $messageType = "error";
    }
    $stmt->close();
}

// Handle Update Contact Status
if (isset($_GET['update_status']) && isset($_GET['status'])) {
    $id = (int)$_GET['update_status'];
    $status = $_GET['status'];
    $stmt = $conn->prepare("UPDATE contacts SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        $message = "Contact status updated!";
        $messageType = "success";
    }
    $stmt->close();
}

// Handle Newsletter Removal
if (isset($_GET['remove_subscriber'])) {
    $id = (int)$_GET['remove_subscriber'];
    $stmt = $conn->prepare("DELETE FROM newsletter_subscribers WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Subscriber removed successfully!";
        $messageType = "success";
    }
    $stmt->close();
}

// Get statistics
$stats = [];

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['total_users'] = $result->fetch_assoc()['count'];

// Total contacts
$result = $conn->query("SELECT COUNT(*) as count FROM contacts");
$stats['total_contacts'] = $result->fetch_assoc()['count'];

// Unread contacts
$result = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE status = 'unread'");
$stats['unread_contacts'] = $result->fetch_assoc()['count'];

// Total subscribers
$result = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers");
$stats['total_subscribers'] = $result->fetch_assoc()['count'];

// Total page views
$result = $conn->query("SELECT COUNT(*) as count FROM page_views");
$stats['total_views'] = $result->fetch_assoc()['count'];

// Recent users
$recentUsers = $conn->query("SELECT id, first_name, last_name, email, created_at FROM users ORDER BY created_at DESC LIMIT 5");

// Recent contacts
$recentContacts = $conn->query("SELECT id, name, email, subject, message, status, created_at FROM contacts ORDER BY created_at DESC LIMIT 10");

// Newsletter subscribers
$subscribers = $conn->query("SELECT id, email, subscribed_at FROM newsletter_subscribers ORDER BY subscribed_at DESC");

// Page views statistics
$pageViews = $conn->query("SELECT page_name, COUNT(*) as views FROM page_views GROUP BY page_name ORDER BY views DESC");

// Get data for charts
$usersByMonth = $conn->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month DESC");

$contactsByMonth = $conn->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count FROM contacts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(created_at, '%Y-%m') ORDER BY month DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Urbanization Watch</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Admin Dashboard Specific Styles */
        .admin-container {
            display: flex;
            min-height: calc(100vh - 200px);
        }

        .admin-sidebar {
            width: 280px;
            background: linear-gradient(135deg, var(--green-dark), var(--green-primary));
            color: var(--white);
            padding: 2rem 0;
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
            overflow-y: auto;
        }

        .admin-sidebar .sidebar-header {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 1.5rem;
        }

        .admin-sidebar .sidebar-header h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .admin-sidebar .sidebar-header p {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .admin-sidebar .nav-item {
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .admin-sidebar .nav-item:hover,
        .admin-sidebar .nav-item.active {
            background: rgba(255,255,255,0.1);
            border-left-color: var(--gold-primary);
        }

        .admin-sidebar .nav-item .icon {
            font-size: 1.2rem;
        }

        .admin-main {
            flex: 1;
            padding: 2rem;
            background: #f5f5f0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card-admin {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid var(--gold-primary);
        }

        .stat-card-admin .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--green-primary);
        }

        .stat-card-admin .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        .section-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-card h3 {
            color: var(--green-primary);
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .data-table-admin {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table-admin th,
        .data-table-admin td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .data-table-admin th {
            background: #f8f8f8;
            font-weight: 600;
            color: var(--green-primary);
        }

        .data-table-admin tr:hover {
            background: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-unread {
            background: #dc3545;
            color: white;
        }

        .status-read {
            background: #28a745;
            color: white;
        }

        .status-replied {
            background: #ffc107;
            color: #333;
        }

        .action-btn {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.8rem;
            margin: 0 0.2rem;
        }

        .btn-view {
            background: var(--gold-primary);
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-edit {
            background: #28a745;
            color: white;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .chart-container-admin {
            max-width: 100%;
            height: 300px;
            margin-top: 1rem;
        }

        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                position: relative;
                top: 0;
                height: auto;
            }
            
            .two-columns {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="admin-dashboard.php" class="active">Admin</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
                <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>!</p>
            </div>
            <a href="?action=dashboard" class="nav-item <?php echo $action == 'dashboard' ? 'active' : ''; ?>">
                <span class="icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="?action=contacts" class="nav-item <?php echo $action == 'contacts' ? 'active' : ''; ?>">
                <span class="icon">📧</span>
                <span>Contacts</span>
            </a>
            <a href="?action=users" class="nav-item <?php echo $action == 'users' ? 'active' : ''; ?>">
                <span class="icon">👥</span>
                <span>Users</span>
            </a>
            <a href="?action=newsletter" class="nav-item <?php echo $action == 'newsletter' ? 'active' : ''; ?>">
                <span class="icon">📧</span>
                <span>Newsletter</span>
            </a>
            <a href="?action=analytics" class="nav-item <?php echo $action == 'analytics' ? 'active' : ''; ?>">
                <span class="icon">📈</span>
                <span>Analytics</span>
            </a>
            <a href="?action=settings" class="nav-item <?php echo $action == 'settings' ? 'active' : ''; ?>">
                <span class="icon">⚙️</span>
                <span>Settings</span>
            </a>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($action == 'dashboard'): ?>
                <!-- Dashboard View -->
                <div class="stats-grid">
                    <div class="stat-card-admin">
                        <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    <div class="stat-card-admin">
                        <div class="stat-number"><?php echo $stats['total_contacts']; ?></div>
                        <div class="stat-label">Contact Messages</div>
                    </div>
                    <div class="stat-card-admin">
                        <div class="stat-number"><?php echo $stats['unread_contacts']; ?></div>
                        <div class="stat-label">Unread Messages</div>
                    </div>
                    <div class="stat-card-admin">
                        <div class="stat-number"><?php echo $stats['total_subscribers']; ?></div>
                        <div class="stat-label">Newsletter Subscribers</div>
                    </div>
                    <div class="stat-card-admin">
                        <div class="stat-number"><?php echo $stats['total_views']; ?></div>
                        <div class="stat-label">Total Page Views</div>
                    </div>
                </div>

                <div class="two-columns">
                    <div class="section-card">
                        <h3>Recent Users</h3>
                        <table class="data-table-admin">
                            <thead>
                                <tr><th>Name</th><th>Email</th><th>Joined</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php while($user = $recentUsers->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    <td><a href="?action=users&delete_user=<?php echo $user['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this user?')">Delete</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="section-card">
                        <h3>Recent Contacts</h3>
                        <table class="data-table-admin">
                            <thead><tr><th>Name</th><th>Subject</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody>
                                <?php 
                                $recentContacts2 = $conn->query("SELECT id, name, subject, status, created_at FROM contacts ORDER BY created_at DESC LIMIT 5");
                                while($contact = $recentContacts2->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                    <td><?php echo htmlspecialchars($contact['subject']); ?></td>
                                    <td><span class="status-badge status-<?php echo $contact['status']; ?>"><?php echo $contact['status']; ?></span></td>
                                    <td><a href="?action=contacts" class="action-btn btn-view">View</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php elseif ($action == 'contacts'): ?>
                <!-- Contacts Management -->
                <div class="section-card">
                    <h3>All Contact Messages</h3>
                    <table class="data-table-admin">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($contact = $recentContacts->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $contact['id']; ?></td>
                                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                <td><?php echo htmlspecialchars($contact['subject']); ?></td>
                                <td><?php echo substr(htmlspecialchars($contact['message']), 0, 50); ?>...</td>
                                <td>
                                    <select onchange="updateStatus(<?php echo $contact['id']; ?>, this.value)">
                                        <option value="unread" <?php echo $contact['status'] == 'unread' ? 'selected' : ''; ?>>Unread</option>
                                        <option value="read" <?php echo $contact['status'] == 'read' ? 'selected' : ''; ?>>Read</option>
                                        <option value="replied" <?php echo $contact['status'] == 'replied' ? 'selected' : ''; ?>>Replied</option>
                                    </select>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($contact['created_at'])); ?></td>
                                <td>
                                    <a href="?delete_contact=<?php echo $contact['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this message?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($action == 'users'): ?>
                <!-- Users Management -->
                <div class="section-card">
                    <h3>All Users</h3>
                    <table class="data-table-admin">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Newsletter</th>
                                <th>Joined</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $allUsers = $conn->query("SELECT id, first_name, last_name, email, subscribe_newsletter, created_at, last_login FROM users ORDER BY created_at DESC");
                            while($user = $allUsers->fetch_assoc()): 
                            ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo $user['subscribe_newsletter'] ? 'Yes' : 'No'; ?></td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td><?php echo $user['last_login'] ? date('M d, Y', strtotime($user['last_login'])) : 'Never'; ?></td>
                                <td>
                                    <a href="?action=users&delete_user=<?php echo $user['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this user?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($action == 'newsletter'): ?>
                <!-- Newsletter Management -->
                <div class="section-card">
                    <h3>Newsletter Subscribers</h3>
                    <table class="data-table-admin">
                        <thead>
                            <tr><th>ID</th><th>Email</th><th>Subscribed Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php while($sub = $subscribers->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $sub['id']; ?></td>
                                <td><?php echo htmlspecialchars($sub['email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($sub['subscribed_at'])); ?></td>
                                <td>
                                    <a href="?remove_subscriber=<?php echo $sub['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Remove this subscriber?')">Remove</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($action == 'analytics'): ?>
                <!-- Analytics View -->
                <div class="section-card">
                    <h3>Page Views Statistics</h3>
                    <div class="chart-container-admin">
                        <canvas id="pageViewsChart"></canvas>
                    </div>
                </div>

                <div class="two-columns">
                    <div class="section-card">
                        <h3>User Registrations (Last 6 Months)</h3>
                        <div class="chart-container-admin">
                            <canvas id="usersChart"></canvas>
                        </div>
                    </div>
                    <div class="section-card">
                        <h3>Contact Messages (Last 6 Months)</h3>
                        <div class="chart-container-admin">
                            <canvas id="contactsChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="section-card">
                    <h3>Top Pages</h3>
                    <table class="data-table-admin">
                        <thead><tr><th>Page Name</th><th>Views</th></tr></thead>
                        <tbody>
                            <?php while($view = $pageViews->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo ucfirst($view['page_name']); ?></td>
                                <td><?php echo $view['views']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <script>
                // Page Views Chart
                const pageCtx = document.getElementById('pageViewsChart').getContext('2d');
                new Chart(pageCtx, {
                    type: 'bar',
                    data: {
                        labels: <?php 
                            $pages = [];
                            $views = [];
                            $pageViews->data_seek(0);
                            while($row = $pageViews->fetch_assoc()) {
                                $pages[] = ucfirst($row['page_name']);
                                $views[] = $row['views'];
                            }
                            echo json_encode($pages);
                        ?>,
                        datasets: [{
                            label: 'Page Views',
                            data: <?php echo json_encode($views); ?>,
                            backgroundColor: '#c6a43b',
                            borderColor: '#2d6a2b',
                            borderWidth: 1
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: true }
                });

                // Users Chart
                const usersData = <?php 
                    $userMonths = [];
                    $userCounts = [];
                    $usersByMonth->data_seek(0);
                    while($row = $usersByMonth->fetch_assoc()) {
                        $userMonths[] = $row['month'];
                        $userCounts[] = $row['count'];
                    }
                    echo json_encode(['months' => $userMonths, 'counts' => $userCounts]);
                ?>;
                
                if(usersData.months.length > 0) {
                    new Chart(document.getElementById('usersChart'), {
                        type: 'line',
                        data: {
                            labels: usersData.months,
                            datasets: [{ label: 'New Users', data: usersData.counts, borderColor: '#2d6a2b', fill: false }]
                        },
                        options: { responsive: true, maintainAspectRatio: true }
                    });
                }

                // Contacts Chart
                const contactsData = <?php 
                    $contactMonths = [];
                    $contactCounts = [];
                    $contactsByMonth->data_seek(0);
                    while($row = $contactsByMonth->fetch_assoc()) {
                        $contactMonths[] = $row['month'];
                        $contactCounts[] = $row['count'];
                    }
                    echo json_encode(['months' => $contactMonths, 'counts' => $contactCounts]);
                ?>;
                
                if(contactsData.months.length > 0) {
                    new Chart(document.getElementById('contactsChart'), {
                        type: 'line',
                        data: {
                            labels: contactsData.months,
                            datasets: [{ label: 'Contact Messages', data: contactsData.counts, borderColor: '#c6a43b', fill: false }]
                        },
                        options: { responsive: true, maintainAspectRatio: true }
                    });
                }
                </script>

            <?php elseif ($action == 'settings'): ?>
                <!-- Settings View -->
                <div class="section-card">
                    <h3>Admin Settings</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Site Title</label>
                            <input type="text" class="form-control" value="Urbanization Watch" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Admin Email</label>
                            <input type="email" class="form-control" value="admin@urbanizationwatch.org" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Contact Email</label>
                            <input type="email" class="form-control" value="info@urbanizationwatch.org" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Urbanization Watch. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
    <script>
    function updateStatus(id, status) {
        window.location.href = `?action=contacts&update_status=${id}&status=${status}`;
    }
    </script>
</body>
</html>