<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include 'db.php';

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql = "SELECT * FROM users";
if ($search) {
    $sql .= " WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR role LIKE '%$search%'";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - EMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="#">Employee Management System</a>
    <span class="navbar-text text-white">Ku soo dhowow, <?= $_SESSION['user_name']; ?> (<?= $_SESSION['user_role']; ?>) | <a href="logout.php" class="btn btn-sm btn-danger text-white">Logout</a></span>
</nav>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liiska Shaqaalaha</h2>
        <a href="add_employee.php" class="btn btn-success">+ Ku dar Shaqaale</a>
    </div>

    <!-- Search Form -->
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Ku raadi Magac, Email ama Role..." value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Raadi</button>
        </div>
    </form>

    <table class="table table-striped table-hover shadow-sm bg-white rounded">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Magaca</th>
                <th>Email</th>
                <th>Role (Booska)</th>
                <th>Wax ka baddal / Tirtir</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><span class="badge bg-secondary"><?= $row['role']; ?></span></td>
                <td>
                    <a href="edit_employee.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete_employee.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Ma hubtaa inaad tirtirto shaqaalahan?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center">Wax xog ah lama helin.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>