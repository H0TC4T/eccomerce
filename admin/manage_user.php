<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';

// Fetch users
$users = $conn->query("SELECT id, username, role FROM users");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];

    if (isset($_POST['delete'])) {
        $conn->query("DELETE FROM users WHERE id = $user_id");
    }
    header("Location: manage_users.php");
    exit;
}
?>

<h1>Manage Users</h1>
<table>
    <tr>
        <th>Username</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>
    <?php while ($user = $users->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $user['username']; ?></td>
            <td><?php echo $user['role']; ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
