<?php
require_once __DIR__ . "/database/koneksi.php";

// HANDLE TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $warna = $_POST['warna'];
    $harga = $_POST['harga'];

    $stmt = $pdo->prepare("INSERT INTO sayur (nama_sayur, warna, harga) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $warna, $harga]);

    header("Location: index.php");
    exit;
}

// HANDLE UPDATE WARNA
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $warna = $_POST['warna'];

    $stmt = $pdo->prepare("UPDATE sayur SET warna=? WHERE id=?");
    $stmt->execute([$warna, $id]);

    header("Location: index.php");
    exit;
}

// HANDLE DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    $stmt = $pdo->prepare("DELETE FROM sayur WHERE id=?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}

// AMBIL DATA
$data = $pdo->query("SELECT * FROM sayur")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Sayur</title>
</head>
<body>

<h2>Tambah Data Sayur</h2>
<form method="POST">
    Nama: <input type="text" name="nama" required><br>
    Warna: <input type="text" name="warna" required><br>
    Harga: <input type="number" name="harga" required><br>
    <button type="submit" name="tambah">Tambah</button>
</form>

<hr>

<h2>Data Sayur</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Warna</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama_sayur'] ?></td>
    <td><?= $row['warna'] ?></td>
    <td><?= $row['harga'] ?></td>
    <td>
        <!-- Form update -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="text" name="warna" placeholder="Warna baru" required>
            <button name="update">Update</button>
        </form>

        <!-- Hapus -->
        <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>