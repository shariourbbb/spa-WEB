<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($id && $name && $email) {
        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $db->prepare("UPDATE admin_users SET full_name=?, email=?, password=? WHERE id=?")->execute([$name, $email, $hash, $id]);
        } else {
            $db->prepare("UPDATE admin_users SET full_name=?, email=? WHERE id=?")->execute([$name, $email, $id]);
        }
        $message = 'User updated successfully.';
    }
}

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM admin_users WHERE id = ? AND id != 1")->execute([intval($_GET['delete'])]);
    header('Location: users.php?msg=deleted');
    exit;
}

if (isset($_GET['add'])) {
    $name = trim($_GET['name'] ?? '');
    $email = trim($_GET['email'] ?? '');
    $pass = $_GET['pass'] ?? '';
    $user = trim($_GET['user'] ?? '');
    if ($name && $email && $pass && $user) {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $db->prepare("INSERT INTO admin_users (username, password, full_name, email) VALUES (?, ?, ?, ?)")->execute([$user, $hash, $name, $email]);
        header('Location: users.php?msg=added');
        exit;
    }
}

$users = $db->query("SELECT * FROM admin_users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar"><h2>Users Management</h2></div>

            <?php if ($message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $message ?></div>
            <?php endif; ?>

            <div class="content-card">
                <div class="card-header"><h3>Add New User</h3></div>
                <form method="GET" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" required placeholder="Full name">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" required placeholder="Email">
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="user" required placeholder="Username">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="pass" required placeholder="Password">
                        </div>
                    </div>
                    <input type="hidden" name="add" value="1">
                    <button type="submit" class="btn btn-gold"><i class="fas fa-plus"></i> Add User</button>
                </form>
            </div>

            <div class="content-card">
                <div class="card-header"><h3>All Users</h3></div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($u['full_name']) ?></strong></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                <td><span class="status-badge status-confirmed"><?= ucfirst($u['role']) ?></span></td>
                                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <?php if ($u['id'] != 1): ?>
                                        <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
