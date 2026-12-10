
<?php
require_once 'auth.php';
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$user_id = $_SESSION['user_id'];

if (
    $id <= 0 ||
    !in_array($status, ['Sudah Dipahami', 'Belum Dipahami'], true)
) {
    die("Data tidak valid.");
}

// Ubah status hanya jika materi milik akun yang sedang login
$query = "UPDATE materi
          SET status = ?
          WHERE id = ? AND user_id = ?";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan query.");
}

mysqli_stmt_bind_param($stmt, "sii", $status, $id, $user_id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?status=diubah");
    exit;
}

$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);

die("Gagal mengubah status: " . htmlspecialchars($error));
?>
