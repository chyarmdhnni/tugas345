<?php

require_once __DIR__ . "/database/koneksi.php";

echo "===============================\n";
echo "       UPDATE WARNA SAYUR      \n";
echo "===============================\n";

// Input ID Sayur yang ingin dicari
$id = readline("Masukkan ID sayur yang ingin diupdate: ");

try {
    // 1. Cek data sayur berdasarkan ID
    $check = $pdo->prepare("SELECT * FROM sayur WHERE id = :id");
    $check->execute([':id' => $id]);
    $sayur = $check->fetch();

    // Jika data tidak ditemukan
    if (!$sayur) {
        echo "Sayur dengan ID $id tidak ditemukan.\n";
        exit;
    }

    // Tampilkan info sayur
    echo "Sayur ditemukan: " . $sayur['nama_sayur'] . "\n";
    echo "Warna saat ini: " . $sayur['warna'] . "\n";

    // 2. Input warna baru
    $warnaBaru = readline("Masukkan warna baru: ");

    // 3. Update warna ke database
    $stmt = $pdo->prepare("
        UPDATE sayur
        SET warna = :warna
        WHERE id = :id
    ");

    $stmt->execute([
        ':warna' => $warnaBaru,
        ':id'    => $id
    ]);

    echo "Sukses! Warna " . $sayur['nama_sayur'] . " berhasil diupdate.\n";

} catch (PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}
?>