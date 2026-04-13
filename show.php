<?php
require_once __DIR__ . "/database/koneksi.php";

echo "===============================\n";
echo "        DATA SAYUR             \n";
echo "===============================\n";

try {
    // Ambil semua data dari tabel sayur
    $stmt = $pdo->query("SELECT * FROM sayur");

    $data = $stmt->fetchAll();

    // Cek kalau kosong
    if (count($data) === 0) {
        echo "Data sayur masih kosong.\n";
        exit;
    }

    // Tampilkan data
    foreach ($data as $row) {
        echo "ID     : " . $row['id'] . "\n";
        echo "Nama   : " . $row['nama_sayur'] . "\n";
        echo "Warna  : " . $row['warna'] . "\n";
        echo "Harga  : Rp " . number_format($row['harga'], 0, ',', '.') . "\n";
        echo "-------------------------------\n";
    }

} catch (PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}
?>