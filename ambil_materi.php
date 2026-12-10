
<?php
require_once 'auth.php';
include 'koneksi.php';

header('Content-Type: application/json; charset=utf-8');

// Ambil ID pengguna yang sedang login
$user_id = $_SESSION['user_id'];

// Ambil materi khusus milik pengguna tersebut
$query = "SELECT * FROM materi
          WHERE user_id = ?
          ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Gagal menyiapkan query."
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$materials = [];

while ($row = mysqli_fetch_assoc($result)) {
    $materials[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $materials
]);

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
