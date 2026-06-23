<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include 'db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $conn->real_escape_string($_POST['role']);
    
    // Haddii password cusub la qoray, baddal, haddii kale daf (kii hore u daa)
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $update_sql = "UPDATE users SET name='$name', email='$email', password='$password', role='$role' WHERE id=$id";
    } else {
        $update_sql = "UPDATE users SET name='$name', email='$email', role='$role' WHERE id=$id";
    }

    if ($conn->query($update_sql)) {
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Wax ka baddal Shaqaale</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 500px;">
        <h4 class="mb-3 text-warning">Wax ka baddal Xogta Shaqaalaha</h4>
        <form method="POST">
            <div class="mb-3">
                <label>Magaca</label>
                <input type="text" name="name" class="form-control" value="<?= $user['name']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Password (Ku daa maran haddaanad baddaleyn)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="Admin" <?= $user['role'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="Manager" <?= $user['role'] == 'Manager' ? 'selected' : ''; ?>>Manager</option>
                    <option value="Staff" <?= $user['role'] == 'Staff' ? 'selected' : ''; ?>>Staff</option>
                </select>
            </div>
            <button type="submit" class="btn btn-warning w-100">Cusboonaysii (Update)</button>
            <a href="dashboard.php" class="btn btn-link w-100 text-center mt-2">Iska dhaaf</a>
        </form>
    </div>
</div>
</body>
</html>