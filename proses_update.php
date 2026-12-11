<?php
/**
 * ====================================================================
 * proses_update.php — Proses Update Data Mahasiswa ke Database
 * Sumber: SAS Modul 08 (Step 11 - Buat proses/proses_update.php)
 * ====================================================================
 */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_mahasiswa.php");
    exit;
}

$id            = (int) ($_POST["id"] ?? 0);
$nim           = trim($_POST["nim"] ?? "");
$nama          = trim($_POST["nama"] ?? "");
$program_studi = trim($_POST["program_studi"] ?? "");
$email         = trim($_POST["email"] ?? "");

// 1. Validasi Server-Side
if ($id <= 0 || $nim === "" || $nama === "" || $program_studi === "" || $email === "") {
    die("Data update tidak valid. <a href='data_mahasiswa.php'>Kembali</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid. <a href='edit.php?id=$id'>Kembali</a>");
}

// 2. Update Database
$conn = @new mysqli("localhost", "root", "", "web_programming_1");

if ($conn && !$conn->connect_error) {
    $conn->set_charset("utf8mb4");

    $stmt = $conn->prepare(
        "UPDATE mahasiswa
         SET nim = ?, nama = ?, program_studi = ?, email = ?
         WHERE id = ?"
    );

    if ($stmt) {
        $stmt->bind_param("ssssi", $nim, $nama, $program_studi, $email, $id);
        $stmt->execute();
        $stmt->close();
    }
    $conn->close();
}

// Redirect kembali ke data_mahasiswa.php dengan status=update
header("Location: data_mahasiswa.php?status=update");
exit;
?>

