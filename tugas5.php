<?php
require_once __DIR__ . "/database/koneksi.php";

// ==========================
// HANDLE UPDATE
// ==========================
if (isset($_POST['update'])) {
    $id     = $_POST['id'];
    $email  = $_POST['email'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("
        UPDATE user 
        SET email = ?, status = ?, updated_at = ?
        WHERE id = ?
    ");

    $stmt->execute([$email, $status, time(), $id]);

    header("Location: user.php");
    exit;
}

// ==========================
// AMBIL DATA USER
// ==========================
$users = $pdo->query("SELECT * FROM user")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
</head>
<body>

<h2>Data User</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php foreach ($users as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['username'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <!-- FORM UPDATE -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="email" name="email" value="<?= $row['email'] ?>" required>
            <input type="number" name="status" value="<?= $row['status'] ?>" required>
            <button name="update">Update</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>