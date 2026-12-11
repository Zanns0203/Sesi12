<?php


$id = (int) ($_GET["id"] ?? 0);
if ($id <= 0) {
    die("ID tidak valid. <a href='data_mahasiswa.php'>Kembali</a>");
}

$conn = @new mysqli("localhost", "root", "", "web_programming_1");
if (!$conn || $conn->connect_error) {
    die("Koneksi database gagal: " . ($conn ? $conn->connect_error : "Gagal terhubung"));
}

$conn->set_charset("utf8mb4");

$stmt = $conn->prepare(
    "SELECT id, nim, nama, program_studi, email
     FROM mahasiswa
     WHERE id = ?
     LIMIT 1"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$mahasiswa = $stmt->get_result()->fetch_assoc();

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan. <a href='data_mahasiswa.php'>Kembali</a>");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa — CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div>
            <h1>EDIT DATA MAHASISWA</h1>
        </div>
    </header>

    <!-- NAVIGASI TERSAMBUNG KE SEMUA HALAMAN -->
    <nav class="topnav">
        <a href="index.html">Biodata</a>
        <a href="layout.html">Layout Lab</a>
        <a href="data_mahasiswa.php">Data Mahasiswa</a>
        <a href="pertemuan9.html">Tambah Mahasiswa</a>
        <a href="crud-media/index.php">CRUD Media</a>
    </nav>

    <main>
        <section class="card">
            <h2>Form Edit Mahasiswa</h2>
            <p class="subtitle">Ubah informasi mahasiswa pada formulir di bawah ini.</p>

            <!-- FORM EDIT DENGAN DATA LAMA & VALIDASI JAVASCRIPT (STEP 10) -->
            <form class="crud-form" data-crud-form action="proses_update.php" method="POST" novalidate>

                <!-- Hidden Input ID untuk mengenali record yang diubah -->
                <input type="hidden" name="id" value="<?= $mahasiswa["id"]; ?>">

                <!-- Field NIM -->
                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input id="nim" name="nim" type="text" value="<?= htmlspecialchars($mahasiswa["nim"]); ?>" required>
                    <small class="form-error" id="errorNim"></small>
                </div>

                <!-- Field Nama -->
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" value="<?= htmlspecialchars($mahasiswa["nama"]); ?>"
                        required>
                    <small class="form-error" id="errorNama"></small>
                </div>

                <!-- Field Program Studi -->
                <div class="form-group">
                    <label for="program_studi">Program Studi</label>
                    <input id="program_studi" name="program_studi" type="text"
                        value="<?= htmlspecialchars($mahasiswa["program_studi"]); ?>" required>
                    <small class="form-error" id="errorProdi"></small>
                </div>

                <!-- Field Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= htmlspecialchars($mahasiswa["email"]); ?>"
                        required>
                    <small class="form-error" id="errorEmail"></small>
                </div>

                <!-- Tombol Aksi -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Update Data</button>
                    <a href="data_mahasiswa.php" class="btn-batal">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>Copyright &copy; 2026 — Muhammad Fauzan Putra | Web Programming 1</p>
    </footer>

    <script src="crud.js"></script>
</body>

</html>
<?php
$stmt->close();
$conn->close();
?>