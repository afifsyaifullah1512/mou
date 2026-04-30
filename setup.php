<?php
/**
 * MOU Dashboard — DB Setup Helper
 * Dipanggil oleh install.bat
 */
if ($argc < 6) {
    echo "[ERROR] Argumen tidak lengkap.\n";
    exit(1);
}

[$host, $port, $user, $pass, $db] = array_slice($argv, 1);

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "[OK] Database `{$db}` siap.\n";
    exit(0);
} catch (PDOException $e) {
    echo "[ERROR] Koneksi MySQL gagal: " . $e->getMessage() . "\n";
    echo "[INFO]  Pastikan:\n";
    echo "        1. MySQL/MariaDB sudah dijalankan di Laragon\n";
    echo "        2. Username dan password benar\n";
    echo "        3. Extension pdo_mysql aktif di PHP\n";
    exit(1);
}
