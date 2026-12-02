
<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . "/../config/database.php";
if (!isset($conn)) {
    die(json_encode([
        "error" => "File database.php tidak menghasilkan variabel conn"
    ]));
}

if ($conn->connect_error) {
    die(json_encode([
        "error" => "Koneksi database gagal"
    ]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $result = $conn->query("SELECT * FROM barang ORDER BY id DESC");
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);

} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    $nama = $input['nama_barang'] ?? '';
    $kategori = $input['kategori'] ?? '';
    $harga = $input['harga'] ?? 0;
    $stok = $input['stok'] ?? 0;

    $stmt = $conn->prepare(
        "INSERT INTO barang (nama_barang, kategori, harga, stok) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssdi", $nama, $kategori, $harga, $stok);

    echo json_encode([
        "success" => $stmt->execute(),
        "message" => "Data barang berhasil ditambahkan"
    ]);

} elseif ($method === 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id'] ?? 0;
    $nama = $input['nama_barang'] ?? '';
    $kategori = $input['kategori'] ?? '';
    $harga = $input['harga'] ?? 0;
    $stok = $input['stok'] ?? 0;

    $stmt = $conn->prepare(
        "UPDATE barang SET nama_barang=?, kategori=?, harga=?, stok=? WHERE id=?"
    );
    $stmt->bind_param("ssdii", $nama, $kategori, $harga, $stok, $id);

    echo json_encode([
        "success" => $stmt->execute(),
        "message" => "Data barang berhasil diperbarui"
    ]);

} elseif ($method === 'DELETE') {
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $input['id'] ?? 0;

    $stmt = $conn->prepare("DELETE FROM barang WHERE id=?");
    $stmt->bind_param("i", $id);

    echo json_encode([
        "success" => $stmt->execute(),
        "message" => "Data barang berhasil dihapus"
    ]);

} else {
    http_response_code(405);
    echo json_encode(["message" => "Method tidak diizinkan"]);
}

$conn->close();
?>
