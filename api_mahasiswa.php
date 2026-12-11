<?php
header("Content-Type: application/json; charset=utf-8");

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli("localhost", "root", "", "web_programming_1");

if (!$conn || $conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Koneksi database gagal: " . ($conn ? $conn->connect_error : "Gagal terhubung ke MySQL.")
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

function readRequestData(): array
{
    $raw = file_get_contents("php://input");
    if ($raw !== false && trim($raw) !== "") {
        $json = json_decode($raw, true);
        if (is_array($json)) {
            return $json;
        }
    }
    return $_POST;
}

function sendJson(int $code, array $payload): void
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
    $q = trim($_GET["q"] ?? "");

    if ($id > 0) {
        $stmt = $conn->prepare("SELECT id, nim, nama, program_studi, email FROM mahasiswa WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            sendJson(404, ["status" => "error", "message" => "Data mahasiswa tidak ditemukan."]);
        }

        sendJson(200, ["status" => "success", "data" => $row]);
    }

    if ($q !== "") {
        $like = "%" . $q . "%";
        $stmt = $conn->prepare(
            "SELECT id, nim, nama, program_studi, email
             FROM mahasiswa
             WHERE nim LIKE ? OR nama LIKE ? OR program_studi LIKE ? OR email LIKE ?
             ORDER BY id DESC"
        );
        $stmt->bind_param("ssss", $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        $result = $conn->query("SELECT id, nim, nama, program_studi, email FROM mahasiswa ORDER BY id DESC");
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    sendJson(200, [
        "status" => "success",
        "total" => count($rows),
        "data" => $rows
    ]);
}

if ($method === "POST") {
    $input = readRequestData();
    $nim = trim($input["nim"] ?? "");
    $nama = trim($input["nama"] ?? "");
    $program_studi = trim($input["program_studi"] ?? "");
    $email = trim($input["email"] ?? "");

    if ($nim === "" || $nama === "" || $program_studi === "" || $email === "") {
        sendJson(400, ["status" => "error", "message" => "Semua field (NIM, Nama, Program Studi, Email) wajib diisi."]);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(400, ["status" => "error", "message" => "Format email tidak valid."]);
    }

    $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, program_studi, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nim, $nama, $program_studi, $email);

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        sendJson(500, ["status" => "error", "message" => "Gagal menyimpan data: " . $err]);
    }

    $newId = $stmt->insert_id;
    $stmt->close();

    sendJson(201, [
        "status" => "success",
        "message" => "Data mahasiswa berhasil ditambahkan via API.",
        "data" => [
            "id" => $newId,
            "nim" => $nim,
            "nama" => $nama,
            "program_studi" => $program_studi,
            "email" => $email
        ]
    ]);
}

if ($method === "PUT") {
    $input = readRequestData();
    $id = (int) ($input["id"] ?? $_GET["id"] ?? 0);
    $nim = trim($input["nim"] ?? "");
    $nama = trim($input["nama"] ?? "");
    $program_studi = trim($input["program_studi"] ?? "");
    $email = trim($input["email"] ?? "");

    if ($id <= 0) {
        sendJson(400, ["status" => "error", "message" => "ID mahasiswa tidak valid."]);
    }

    if ($nim === "" || $nama === "" || $program_studi === "" || $email === "") {
        sendJson(400, ["status" => "error", "message" => "Semua field (NIM, Nama, Program Studi, Email) wajib diisi."]);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(400, ["status" => "error", "message" => "Format email tidak valid."]);
    }

    $stmt = $conn->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, program_studi = ?, email = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nim, $nama, $program_studi, $email, $id);

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        sendJson(500, ["status" => "error", "message" => "Gagal memperbarui data: " . $err]);
    }

    $stmt->close();

    sendJson(200, [
        "status" => "success",
        "message" => "Data mahasiswa berhasil diperbarui via API.",
        "data" => [
            "id" => $id,
            "nim" => $nim,
            "nama" => $nama,
            "program_studi" => $program_studi,
            "email" => $email
        ]
    ]);
}

if ($method === "DELETE") {
    $input = readRequestData();
    $id = (int) ($input["id"] ?? $_GET["id"] ?? 0);

    if ($id <= 0) {
        sendJson(400, ["status" => "error", "message" => "ID mahasiswa tidak valid."]);
    }

    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        sendJson(500, ["status" => "error", "message" => "Gagal menghapus data: " . $err]);
    }

    $affected = $stmt->affected_rows;
    $stmt->close();

    if ($affected === 0) {
        sendJson(404, ["status" => "error", "message" => "Data mahasiswa tidak ditemukan."]);
    }

    sendJson(200, [
        "status" => "success",
        "message" => "Data mahasiswa berhasil dihapus via API."
    ]);
}

sendJson(405, ["status" => "error", "message" => "Method HTTP tidak didukung."]);
