<?php
// Start session
session_start();
require_once 'includes/db.php'; // Include database connection

// Ensure the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch total sales
$total_sales = 0;
$sales_sql = "SELECT SUM(total_price) AS total_sales FROM orders WHERE status = 'completed'";
$sales_result = $conn->query($sales_sql);
if ($sales_result->num_rows > 0) {
    $row = $sales_result->fetch_assoc();
    $total_sales = $row['total_sales'];
}

// Fetch all users (for account management)
$users_sql = "SELECT * FROM users";
$users_result = $conn->query($users_sql);

// Handle account deletion
if (isset($_GET['delete_user'])) {
    $user_id = $_GET['delete_user'];
    $delete_sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param('i', $user_id);
    if ($stmt->execute()) {
        header('Location: admin.php');
    } else {
        $error = "Failed to delete user.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">Online Store</a>
                <nav>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="register.php">Add User</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="dashboard-container">
                <div class="dashboard-header">
                    <h1>Admin Dashboard</h1>
                    <p>Manage users and view sales statistics</p>
                </div>

                <!-- Total Sales Section -->
                <div class="dashboard-stats">
                    <div class="stat-card">
                        <h3>Total Sales</h3>
                        <div class="stat-value">$<?php echo number_format($total_sales, 2); ?></div>
                    </div>
                </div>

                <!-- Error / Success Message -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Manage Users Section -->
                <div class="card">
                    <div class="card-header">
                        <h2>Manage Accounts</h2>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = $users_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo $user['username']; ?></td>
                                        <td><span class="badge badge-primary"><?php echo ucfirst($user['role']); ?></span></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                <a href="?delete_user=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Admin Dashboard</h3>
                    <p>Manage your ecommerce platform</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Actions</h3>
                    <a href="register.php">Add User</a>
                    <a href="index.php">View Store</a>
                </div>
                <div class="footer-section">
                    <h3>Account</h3>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Our Online Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
