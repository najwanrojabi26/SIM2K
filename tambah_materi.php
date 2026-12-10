
<?php
require_once 'auth.php';
include 'koneksi.php';

// Ambil ID akun yang sedang login
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$semester = $_POST['semester'] ?? '';
$mata_kuliah = trim($_POST['mata_kuliah'] ?? '');
$judul = trim($_POST['judul'] ?? '');
$tag = trim($_POST['tag'] ?? '');
$lokasi_file = trim($_POST['lokasi_file'] ?? '');
$status = $_POST['status'] ?? 'Belum Dipahami';

if (
    $semester === '' ||
    $mata_kuliah === '' ||
    $judul === '' ||
    !in_array($status, ['Sudah Dipahami', 'Belum Dipahami'], true)
) {
    header("Location: index.php?status=tidak_valid");
    exit;
}

// Simpan materi beserta ID pemiliknya
$query = "INSERT INTO materi
(user_id, semester, mata_kuliah, judul, tag, lokasi_file, status)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "issssss",
    $user_id,
    $semester,
    $mata_kuliah,
    $judul,
    $tag,
    $lokasi_file,
    $status
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?status=berhasil");
    exit;
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menyimpan materi: " . htmlspecialchars($error));
}
?>
