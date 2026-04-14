<?php

require_once __DIR__ . "/koneksi.php";

echo "===============================\n";
echo "        UPDATE USER CLI        \n";
echo "===============================\n";

// Input ID user
$id = readline("Masukkan ID user: ");

try {
    // 1. Cek apakah user ada
    $check = $pdo->prepare("SELECT * FROM user WHERE id = :id");
    $check->execute([':id' => $id]);
    $user = $check->fetch();

    if (!$user) {
        echo "User dengan ID $id tidak ditemukan.\n";
        exit;
    }

    // Tampilkan data lama
    echo "Username : " . $user['username'] . "\n";
    echo "Email    : " . $user['email'] . "\n";
    echo "Status   : " . $user['status'] . "\n";

    // 2. Input data baru
    $emailBaru  = readline("Masukkan email baru: ");
    $statusBaru = readline("Masukkan status baru (contoh: 10): ");

    // 3. Update ke database
    $stmt = $pdo->prepare("
        UPDATE user
        SET email = :email,
            status = :status,
            updated_at = :updated_at
        WHERE id = :id
    ");

    $stmt->execute([
        ':email'      => $emailBaru,
        ':status'     => (int)$statusBaru,
        ':updated_at' => time(),
        ':id'         => $id
    ]);

    echo "Sukses! Data user berhasil diupdate.\n";

} catch (PDOException $e) {
    echo "Error Database: " . $e->getMessage();
}
?>