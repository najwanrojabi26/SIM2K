
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {

        // Sesuaikan nama kolom dengan tabel users milikmu
        $stmt = $conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Mendukung password_hash() dan password_verify()
            if (password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];

                header("Location: index.php");
                exit;

            } else {
                $error = 'Email atau password tidak sesuai.';
            }

        } else {
            $error = 'Email atau password tidak sesuai.';
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SIM2K</title>

    <link rel="stylesheet" href="login.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<div class="login-wrapper">

    <!-- BAGIAN KIRI -->
    <div class="login-intro">

        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h2>SIM2K</h2>
                <span>Student Workspace</span>
            </div>
        </div>

        <div class="intro-content">

            <span class="intro-tag">PERSONAL LEARNING SPACE</span>

            <h1>Belajar Lebih Teratur, Kelola Materi Lebih Mudah.</h1>

            <p>
                Simpan, kelola, dan temukan kembali seluruh materi
                perkuliahanmu dalam satu ruang belajar personal.
            </p>

            <div class="feature-list">

                <div class="feature">
                    <span>✓</span>
                    <p>Kelola materi perkuliahan</p>
                </div>

                <div class="feature">
                    <span>✓</span>
                    <p>Pantau pemahaman materi</p>
                </div>

                <div class="feature">
                    <span>✓</span>
                    <p>Data tersimpan secara personal</p>
                </div>

            </div>

        </div>

        <div class="intro-footer">
            © 2026 SIM2K - Student Workspace
        </div>

    </div>


    <!-- BAGIAN KANAN -->
    <div class="login-content">

        <div class="login-card">

            <div class="mobile-brand">
                <div class="brand-icon">S</div>
                <h2>SIM2K</h2>
            </div>

            <div class="login-heading">
                <span>WELCOME BACK</span>
                <h1>Selamat Datang!</h1>
                <p>Silakan login untuk melanjutkan aktivitas belajarmu.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email kamu"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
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
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Login
                    <span>→</span>
                </button>

            </form>

            <div class="register-link">
                Belum memiliki akun?
                <a href="register.php">Daftar sekarang</a>
            </div>

            <div class="login-note">
                Ruang belajar personal untuk mahasiswa.
            </div>

        </div>

    </div>

</div>

</body>
</html>
