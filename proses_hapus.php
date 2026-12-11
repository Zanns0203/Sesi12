<?php
/**
 * ====================================================================
 * proses_hapus.php — Proses Hapus Data Mahasiswa dari Database
 * Sumber: SAS Modul 08 (Step 12 - Buat proses/proses_hapus.php)
 * ====================================================================
 */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_mahasiswa.php");
    exit;
}

$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    die("ID tidak valid. <a href='data_mahasiswa.php'>Kembali</a>");
}

$conn = @new mysqli("localhost", "root", "", "web_programming_1");

if ($conn && !$conn->connect_error) {
    $conn->set_charset("utf8mb4");

    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    $conn->close();
}

// Redirect kembali ke data_mahasiswa.php dengan status=hapus
header("Location: data_mahasiswa.php?status=hapus");
exit;
?>

