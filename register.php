
<?php
require_once 'koneksi.php';

$pesan = '';
$nama = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = "Semua kolom wajib diisi.";

    } elseif (strlen($nama) > 100) {
        $pesan = "Nama maksimal 100 karakter.";

    } elseif (strlen($email) > 100 ||
              !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";

    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";

    } else {

        $cek = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );

        if (!$cek) {
            $pesan = "Terjadi kesalahan pada sistem.";

        } else {

            mysqli_stmt_bind_param($cek, "s", $email);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);

            if (mysqli_stmt_num_rows($cek) > 0) {
                $pesan = "Email sudah terdaftar.";

            } else {

                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO users (nama, email, password)
                     VALUES (?, ?, ?)"
                );

                if (!$stmt) {
                    $pesan = "Registrasi gagal. Silakan coba lagi.";

                } else {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sss",
                        $nama,
                        $email,
                        $hash
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        mysqli_stmt_close($stmt);
                        mysqli_stmt_close($cek);

                        header("Location: login.php?status=registrasi_berhasil");
                        exit;

                    } else {
                        $pesan = "Registrasi gagal. Silakan coba lagi.";
                    }

                    mysqli_stmt_close($stmt);
                }
            }

            mysqli_stmt_close($cek);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun - SIM2K</title>

    <link rel="stylesheet" href="register.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<div class="register-wrapper">

    <!-- BAGIAN KIRI -->
    <div class="register-intro">

        <div class="brand">
            <div class="brand-icon">S</div>

            <div>
                <h2>SIM2K</h2>
                <span>Student Workspace</span>
            </div>
        </div>

        <div class="intro-content">

            <span class="intro-tag">PERSONAL LEARNING SPACE</span>

            <h1>Mulai Perjalanan Belajarmu Bersama SIM2K.</h1>

            <p>
                Buat akun personal dan nikmati kemudahan
                mengelola seluruh materi perkuliahan
                dalam satu ruang belajar.
            </p>

            <div class="feature-list">

                <div class="feature">
                    <span>✓</span>
                    <p>Simpan materi perkuliahan dengan mudah</p>
                </div>

                <div class="feature">
                    <span>✓</span>
                    <p>Kelola materi berdasarkan mata kuliah</p>
                </div>

                <div class="feature">
                    <span>✓</span>
                    <p>Data materi terpisah untuk setiap akun</p>
                </div>

            </div>

        </div>

        <div class="intro-footer">
            © 2026 SIM2K - Student Workspace
        </div>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="register-content">

        <div class="register-card">

            <div class="mobile-brand">
                <div class="brand-icon">S</div>
                <h2>SIM2K</h2>
            </div>

            <div class="register-heading">
                <span>CREATE YOUR ACCOUNT</span>
                <h1>Buat Akun Baru</h1>
                <p>
                    Lengkapi informasi berikut untuk mulai
                    menggunakan SIM2K.
                </p>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="error-message">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        maxlength="100"
                        value="<?= htmlspecialchars($nama) ?>"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        maxlength="100"
                        value="<?= htmlspecialchars($email) ?>"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                    <p class="password-note">
                        Gunakan password minimal 8 karakter.
                    </p>
                </div>

                <button type="submit" class="register-button">
                    Buat Akun Sekarang →
                </button>

            </form>

            <div class="register-link">
                Sudah memiliki akun?
                <a href="login.php">Login di sini</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>
