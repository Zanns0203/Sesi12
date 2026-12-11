<?php

$conn = @new mysqli("localhost", "root", "", "web_programming_1");

$result = null;
if ($conn && !$conn->connect_error) {
    $conn->set_charset("utf8mb4");
    $sql = "SELECT id, nim, nama, program_studi, email
            FROM mahasiswa
            ORDER BY id DESC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div>
            <h1>CRUD Mahasiswa</h1>
            <p>Web Programming 1</p>
        </div>
    </header>

    <nav class="topnav">
        <a href="index.html">Biodata</a>
        <a href="layout.html">Layout Lab</a>
        <a href="data_mahasiswa.php" class="active">Data Mahasiswa</a>
        <a href="pertemuan9.html">Tambah Mahasiswa</a>
        <a href="crud-media/index.php">CRUD Media</a>
        <a href="ajax_mahasiswa.html">API &amp; AJAX</a>
    </nav>

    <main>
        <section class="card">
            <div class="crud-toolbar">
                <a class="btn-submit" href="pertemuan9.html" style="text-decoration: none;">+ Tambah Mahasiswa</a>
                <input type="search" id="searchMahasiswa" placeholder="Cari NIM, nama, program studi, atau email...">
            </div>

            <p class="table-info" id="tableInfo">Menampilkan semua mahasiswa.</p>

            <!-- TABEL DATA MAHASISWA (STEP 5) -->
            <table class="data-table" id="crudTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Email</th>
                        <th style="width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        $no = 1;
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row["nim"]); ?></td>
                                <td><?= htmlspecialchars($row["nama"]); ?></td>
                                <td><?= htmlspecialchars($row["program_studi"]); ?></td>
                                <td><?= htmlspecialchars($row["email"]); ?></td>
                                <td class="actions">
                                    <!-- LINK EDIT (STEP 10) -->
                                    <a href="edit.php?id=<?= $row["id"]; ?>" class="btn-edit">Edit</a>

                                    <!-- FORM HAPUS DENGAN CONFIRM JAVASCRIPT (STEP 12 & 13) -->
                                    <form action="proses_hapus.php" method="POST" class="delete-form">
                                        <input type="hidden" name="id" value="<?= $row["id"]; ?>">
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" style="padding: 20px; text-align: center; color: #888;">
                                Belum ada data mahasiswa dalam database. Silakan klik tombol
                                <a href="pertemuan9.html" style="color: #1f4e8c; font-weight: bold;">+ Tambah Data</a> untuk
                                menambahkan data baru.
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>Copyright &copy; 2026 — Muhammad Fauzan Putra | Web Programming 1</p>
    </footer>

    <script src="crud.js"></script>
</body>

</html>
<?php
if ($conn && !$conn->connect_error) {
    $conn->close();
}
?>