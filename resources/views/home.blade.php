<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ResepMasakan - Inspirasi Masakan Rumahan</title>

    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container nav-content">
            <a href="/" class="logo">Resep<span>Masakan.</span></a>

            <nav>
                <a href="#beranda">Beranda</a>
                <a href="#resep">Daftar Resep</a>
                <a href="#tentang">Tentang</a>
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container hero-content">
            <p class="eyebrow">INSPIRASI MASAKAN RUMAHAN</p>

            <h1>Masak Enak,<br>Mulai dari Rumah.</h1>

            <p class="hero-description">
                Temukan berbagai resep masakan sederhana,
                lezat, dan mudah dibuat untuk menemani
                aktivitas memasakmu setiap hari.
            </p>

            <a href="#resep" class="hero-button">
                Jelajahi Resep
            </a>
        </div>
    </section>

    <!-- DAFTAR RESEP -->
    <main class="container recipe-section" id="resep">

        <div class="section-heading">
            <div>
                <p class="eyebrow">KOLEKSI MASAKAN</p>
                <h2>Temukan Resep Favoritmu</h2>
                <p class="section-description">
                    Pilih resep yang ingin kamu coba hari ini.
                </p>
            </div>
        </div>

        <!-- PENCARIAN -->
        <div class="search-area">
            <input
                type="text"
                id="searchInput"
                placeholder="Cari nama masakan..."
            >
        </div>

        <!-- FILTER KATEGORI -->
        <div class="category-filter">
            <button class="filter-button active" data-category="Semua">
                Semua
            </button>

            <button class="filter-button" data-category="Makanan Utama">
                Makanan Utama
            </button>

            <button class="filter-button" data-category="Sup">
                Sup
            </button>

            <button class="filter-button" data-category="Lauk">
                Lauk
            </button>

            <button class="filter-button" data-category="Sayuran">
                Sayuran
            </button>

            <button class="filter-button" data-category="Camilan">
                Camilan
            </button>
        </div>

        <!-- RESEP DARI API AKAN DITAMPILKAN DI SINI -->
        <div id="recipeList" class="recipe-grid">
            <p class="loading-message">Memuat daftar resep...</p>
        </div>

        <p id="emptyMessage" class="empty-message" hidden>
            Resep tidak ditemukan.
        </p>

    </main>

    <!-- TENTANG -->
    <section class="about-section" id="tentang">
        <div class="container about-content">
            <p class="eyebrow">TENTANG KAMI</p>

            <h2>Resep Sederhana untuk Semua.</h2>

            <p>
                ResepMasakan merupakan website informasi resep
                masakan yang membantu pengguna menemukan
                bahan dan langkah memasak dengan mudah.
            </p>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <p>&copy; 2026 ResepMasakan. Semua Hak Dilindungi.</p>
    </footer>

    <script src="/js/script.js"></script>

</body>
</html>
