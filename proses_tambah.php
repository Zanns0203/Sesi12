<?php
/**
 * ====================================================================
 * proses_tambah.php — Validasi Sisi Server (Server-Side) & Simpan Data
 * Sumber: SAS Modul 08 (Step 9 - Buat proses/proses_crud_tambah.php)
 * ====================================================================
 */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pertemuan9.html");
    exit;
}

$nim           = trim($_POST["nim"] ?? "");
$nama          = trim($_POST["nama"] ?? "");
$program_studi = trim($_POST["program_studi"] ?? "");
$email         = trim($_POST["email"] ?? "");

// 1. Validasi Server-Side: Semua data tidak boleh kosong
if ($nim === "" || $nama === "" || $program_studi === "" || $email === "") {
    die("<h3>Error Validasi Server:</h3><p>Semua field wajib diisi!</p><a href='pertemuan9.html'>Kembali</a>");
}

// 2. Validasi Server-Side: Format email harus benar
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("<h3>Error Validasi Server:</h3><p>Format email tidak valid!</p><a href='pertemuan9.html'>Kembali</a>");
}

// 3. Simpan ke database jika MySQL aktif
$conn = @new mysqli("localhost", "root", "", "web_programming_1");

if ($conn && !$conn->connect_error) {
    $conn->set_charset("utf8mb4");

    $stmt = $conn->prepare(
        "INSERT INTO mahasiswa (nim, nama, program_studi, email)
         VALUES (?, ?, ?, ?)"
    );

    if ($stmt) {
        $stmt->bind_param("ssss", $nim, $nama, $program_studi, $email);
        $stmt->execute();
        $stmt->close();
    }
    $conn->close();
}

// Redirect ke data_mahasiswa.php dengan status=tambah (Pola PRG sesuai PPT Step 9 & Step 15)
header("Location: data_mahasiswa.php?status=tambah");
exit;
?>
