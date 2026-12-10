
// ==================================
// SIM2K - JAVASCRIPT
// Terhubung dengan database MySQL
// ==================================

let materials = [];

// ==================================
// NAVIGASI HALAMAN
// ==================================

const pages = ["dashboard", "materi", "tambah"];

function showPage(page) {
    pages.forEach(item => {
        const element = document.getElementById(item + "-page");

        if (element) {
            element.classList.toggle("hidden", item !== page);
        }
    });

    const title =
        page === "materi" ? "Semua Materi" :
        page === "tambah" ? "Tambah Materi" :
        "Dashboard";

    document.getElementById("page-title").textContent = title;
    document.getElementById("breadcrumb").textContent = title;

    document.querySelectorAll(".nav-item").forEach(nav => {
        nav.classList.toggle("active", nav.dataset.page === page);
    });
}

// Navigasi sidebar
document.querySelectorAll(".nav-item").forEach(nav => {
    nav.addEventListener("click", function(event) {
        event.preventDefault();
        showPage(this.dataset.page);
    });
});

// Tombol tambah materi
document.getElementById("top-add").addEventListener("click", () => {
    showPage("tambah");
});

// ==================================
// MENGAMBIL DATA DARI DATABASE
// ==================================

async function loadMaterials() {
    try {
        const response = await fetch("ambil_materi.php");

        if (!response.ok) {
            throw new Error("Gagal menghubungi server.");
        }

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message);
        }

        materials = result.data;

        renderMaterials();

    } catch (error) {
        console.error("Kesalahan:", error);

        document.getElementById("material-list").innerHTML =
            '<div class="empty-state">Gagal mengambil data materi.</div>';

        document.getElementById("all-material-list").innerHTML =
            '<div class="empty-state">Gagal mengambil data materi.</div>';
    }
}

// ==================================
// KEAMANAN TAMPILAN TEKS
// ==================================

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[char]);
}

// Membatasi link yang dapat dibuka
function safeLink(value) {
    try {
        const url = new URL(value);

        if (url.protocol === "http:" || url.protocol === "https:") {
            return escapeHTML(url.href);
        }
    } catch (error) {
        return "";
    }

    return "";
}

// ==================================
// MEMBUAT KARTU MATERI
// ==================================



function createCard(material) {

    const tags = material.tag
        ? material.tag.split(",").map(tag =>
            `<span>${escapeHTML(tag.trim())}</span>`
        ).join("")
        : "";

    const link = safeLink(material.lokasi_file);

    const linkHTML = link
        ? `<a href="${link}" target="_blank" rel="noopener noreferrer">Buka Materi ↗</a>`
        : `<span></span>`;

    const sudahDipahami = material.status === "Sudah Dipahami";

    const statusClass = sudahDipahami ? "sudah" : "belum";

    const statusText = sudahDipahami
        ? "✓ Sudah Dipahami"
        : "◷ Belum Dipahami";

    const statusBaru = sudahDipahami
        ? "Belum Dipahami"
        : "Sudah Dipahami";

    return `
        <div class="material-card">

            <div class="material-top">
                <span class="course-tag">
                    ${escapeHTML(material.mata_kuliah)}
                </span>

                <span class="status ${statusClass}">
                    ${statusText}
                </span>
            </div>

            <h3>${escapeHTML(material.judul)}</h3>

            <p>${escapeHTML(material.semester)}</p>

            <div class="material-tags">
                ${tags}
            </div>

            <div class="material-actions">

                ${linkHTML}

                <div>
                    <form action="ubah_status.php" method="POST">
                        <input type="hidden" name="id" value="${Number(material.id)}">
                        <input type="hidden" name="status" value="${statusBaru}">
                        <button type="submit">Ubah Status</button>
                    </form>

                    <form action="hapus_materi.php" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                        <input type="hidden" name="id" value="${Number(material.id)}">
                        <button type="submit">Hapus</button>
                    </form>
                </div>

            </div>

        </div>
    `;
}



// ==================================
// MENAMPILKAN DATA MATERI
// ==================================

function renderMaterials() {

    const searchInput = document.getElementById("search-input");
    const searchAllInput = document.getElementById("search-all");
    const statusFilter = document.getElementById("status-filter");

    const search = searchInput.value.toLowerCase();
    const searchAll = searchAllInput.value.toLowerCase();
    const filter = statusFilter.value;

    const dashboardList = document.getElementById("material-list");
    const allList = document.getElementById("all-material-list");

    // Filter dashboard
    const dashboardFiltered = materials.filter(material => {

        const text = (
            material.judul + " " +
            material.mata_kuliah + " " +
            material.tag
        ).toLowerCase();

        const statusCocok =
            filter === "semua" ||
            (filter === "sudah" && material.status === "Sudah Dipahami") ||
            (filter === "belum" && material.status === "Belum Dipahami");

        return text.includes(search) && statusCocok;
    });

    // Filter semua materi
    const allFiltered = materials.filter(material => {

        const text = (
            material.judul + " " +
            material.mata_kuliah + " " +
            material.tag
        ).toLowerCase();

        return text.includes(searchAll);
    });

    dashboardList.innerHTML = dashboardFiltered.length
        ? dashboardFiltered.map(material => createCard(material)).join("")
        : '<div class="empty-state">Belum ada materi yang ditemukan.</div>';

    allList.innerHTML = allFiltered.length
        ? allFiltered.map(material => createCard(material)).join("")
        : '<div class="empty-state">Belum ada materi tersimpan.</div>';

    updateStatistics();
}

// ==================================
// STATISTIK DASHBOARD
// ==================================

function updateStatistics() {

    const total = materials.length;

    const understood = materials.filter(material =>
        material.status === "Sudah Dipahami"
    ).length;

    const pending = materials.filter(material =>
        material.status === "Belum Dipahami"
    ).length;

    const courses = new Set(
        materials.map(material =>
            material.mata_kuliah.toLowerCase()
        )
    ).size;

    document.getElementById("total-count").textContent = total;
    document.getElementById("understood-count").textContent = understood;
    document.getElementById("pending-count").textContent = pending;
    document.getElementById("course-count").textContent = courses;
}

// ==================================
// PENCARIAN DAN FILTER
// ==================================

document.getElementById("search-input")
    .addEventListener("input", renderMaterials);

document.getElementById("search-all")
    .addEventListener("input", renderMaterials);

document.getElementById("status-filter")
    .addEventListener("change", renderMaterials);

// ==================================
// NOTIFIKASI SETELAH SIMPAN MATERI
// ==================================

const params = new URLSearchParams(window.location.search);

if (params.get("status") === "berhasil") {
    alert("Materi berhasil disimpan!");

    window.history.replaceState(
        {},
        document.title,
        window.location.pathname
    );
}

if (params.get("status") === "tidak_valid") {
    alert("Data belum lengkap atau status tidak valid!");

    window.history.replaceState(
        {},
        document.title,
        window.location.pathname
    );
}

// ==================================
// MEMULAI APLIKASI
// ==================================

loadMaterials();
