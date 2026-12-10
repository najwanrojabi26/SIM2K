
<?php
require_once 'auth.php';
include 'koneksi.php';

$namaPengguna = $_SESSION['nama'] ?? 'Mahasiswa';
$inisial = strtoupper(substr($namaPengguna, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIM2K - Sistem Manajemen Materi Kuliah</title>

    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">S</div>
            <div>
                <h2>SIM2K</h2>
                <span>Student Workspace</span>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="navigation">
            <a href="#" class="nav-item active" data-page="dashboard">
                <span>▦</span> Dashboard
            </a>

            <a href="#" class="nav-item" data-page="materi">
                <span>▤</span> Semua Materi
            </a>

            <a href="#" class="nav-item" data-page="tambah">
                <span>＋</span> Tambah Materi
            </a>
        </nav>

        <div class="sidebar-bottom">

            <div class="profile">
                <div class="avatar">
                    <?= htmlspecialchars($inisial) ?>
                </div>

                <div>
                    <strong>
                        <?= htmlspecialchars($namaPengguna) ?>
                    </strong>
                    <small>Student Account</small>
                </div>
            </div>

            <!-- TOMBOL LOGOUT -->
            <a href="logout.php"
               class="logout-button"
               onclick="return confirm('Apakah kamu yakin ingin Logout?')">
                <span>⇥</span>
                Logout
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <span class="breadcrumb">
                    Workspace / <b id="breadcrumb">Dashboard</b>
                </span>

                <h1 id="page-title">Dashboard</h1>
            </div>

            <button class="primary-button" id="top-add">
                + Tambah Materi
            </button>
        </header>

        <!-- DASHBOARD -->
        <section id="dashboard-page" class="page">

            <div class="welcome-card">
                <div>
                    <span class="welcome-tag">
                        YOUR PERSONAL LEARNING SPACE
                    </span>

                    <h2>Selamat Datang di SIM2K!</h2>

                    <p>
                        Kelola, simpan, dan temukan kembali materi kuliahmu dengan mudah.
                    </p>
                </div>

                <div class="welcome-icon">📚</div>
            </div>

            <!-- STATISTICS -->
            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon blue">▤</div>
                    <span>Total Materi</span>
                    <h2 id="total-count">0</h2>
                    <small>Materi tersimpan</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <span>Sudah Dipahami</span>
                    <h2 id="understood-count">0</h2>
                    <small>Materi dipahami</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">◷</div>
                    <span>Belum Dipahami</span>
                    <h2 id="pending-count">0</h2>
                    <small>Perlu dipelajari</small>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">▣</div>
                    <span>Mata Kuliah</span>
                    <h2 id="course-count">0</h2>
                    <small>Kategori tersimpan</small>
                </div>

            </div>

            <!-- SEARCH -->
            <div class="section-heading">
                <div>
                    <h2>Materi Perkuliahan</h2>
                    <p>Temukan dan kelola materi pembelajaranmu.</p>
                </div>
            </div>

            <div class="search-container">
                <span>⌕</span>

                <input
                    type="text"
                    id="search-input"
                    placeholder="Cari judul materi, mata kuliah, atau kata kunci..."
                >
            </div>

            <div class="filter-row">
                <select id="status-filter">
                    <option value="semua">Semua Status</option>
                    <option value="sudah">Sudah Dipahami</option>
                    <option value="belum">Belum Dipahami</option>
                </select>
            </div>

            <div id="material-list" class="material-grid"></div>

        </section>

        <!-- ALL MATERIALS -->
        <section id="materi-page" class="page hidden">

            <div class="section-heading">
                <div>
                    <h2>Semua Materi</h2>
                    <p>Seluruh materi yang sudah kamu simpan.</p>
                </div>
            </div>

            <div class="search-container">
                <span>⌕</span>

                <input
                    type="text"
                    id="search-all"
                    placeholder="Cari materi..."
                >
            </div>

            <div id="all-material-list" class="material-grid"></div>

        </section>

        <!-- ADD MATERIAL -->
        <section id="tambah-page" class="page hidden">

            <div class="section-heading">
                <div>
                    <h2>Tambah Materi Baru</h2>
                    <p>Masukkan informasi materi perkuliahanmu.</p>
                </div>
            </div>

            <div class="form-card">

                <form
                    id="material-form"
                    action="tambah_materi.php"
                    method="POST"
                >

                    <div class="form-group">
                        <label>Semester</label>

                        <select id="semester" name="semester" required>
                            <option value="">Pilih Semester</option>
                            <option value="Semester 1">Semester 1</option>
                            <option value="Semester 2">Semester 2</option>
                            <option value="Semester 3">Semester 3</option>
                            <option value="Semester 4">Semester 4</option>
                            <option value="Semester 5">Semester 5</option>
                            <option value="Semester 6">Semester 6</option>
                            <option value="Semester 7">Semester 7</option>
                            <option value="Semester 8">Semester 8</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Mata Kuliah</label>

                        <input
                            type="text"
                            id="course"
                            name="mata_kuliah"
                            placeholder="Contoh: Dasar Pemrograman"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Judul / Topik Materi</label>

                        <input
                            type="text"
                            id="title"
                            name="judul"
                            placeholder="Masukkan judul materi"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Tag / Kata Kunci</label>

                        <input
                            type="text"
                            id="tags"
                            name="tag"
                            placeholder="Contoh: C++, Array, Looping"
                        >
                    </div>

                    <div class="form-group">
                        <label>Lokasi File / Link Materi</label>

                        <input
                            type="text"
                            id="file-link"
                            name="lokasi_file"
                            placeholder="Masukkan link materi (opsional)"
                        >
                    </div>

                    <div class="form-group">
                        <label>Status Pemahaman</label>

                        <select id="status" name="status" required>
                            <option value="Belum Dipahami">
                                Belum Dipahami
                            </option>

                            <option value="Sudah Dipahami">
                                Sudah Dipahami
                            </option>
                        </select>
                    </div>

                    <div class="form-actions">

                        <button type="reset" class="secondary-button">
                            Reset
                        </button>

                        <button type="submit" class="primary-button">
                            Simpan Materi
                        </button>

                    </div>

                </form>

            </div>

        </section>

        <footer>
            © 2026 SIM2K - Sistem Manajemen Materi Kuliah Personal
        </footer>

    </main>

</div>

<script src="script.js"></script>

</body>
</html>
