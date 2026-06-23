<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include 'db.php';

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $conn->real_escape_string($_POST['role']);

    $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    if ($conn->query($sql)) {
        header("Location: dashboard.php");
        exit();
    } else { $msg = "Cillad ayaa dhacday: " . $conn->error; }
}
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Ku dar Shaqaale</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card p-4 mx-auto shadow-sm" style="max-width: 500px;">
        <h4 class="mb-3 text-success">Ku dar Shaqaale Cusub</h4>
        <?php if($msg): ?> <div class="alert alert-danger"><?= $msg; ?></div> <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Magaca</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Role (Booska)</label>
                <select name="role" class="form-select" required>
                    <option value="Admin">Admin</option>
                    <option value="Manager">Manager</option>
                    <option value="Staff">Staff</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success w-100">Save Employee</button>
            <a href="dashboard.php" class="btn btn-link w-100 text-center mt-2">Ku noqo Dashboard</a>
        </form>
    </div>
</div>
</body>
</html>