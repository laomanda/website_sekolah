<?php
include 'config/koneksi.php';

// Cek parameter ID tersedia
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h1>Berita tidak ditemukan</h1>";
    exit;
}

$id = intval($_GET['id']);

// Ambil data berita berdasarkan ID
$query = "SELECT * FROM berita WHERE id = $id LIMIT 1";
$result = mysqli_query($con, $query);

// cek
if (mysqli_num_rows($result) === 0) {
    echo "<h1>Berita tidak ditemukan</h1>";
    exit;
}

$row = mysqli_fetch_assoc($result); // Ambil data berita dalam array
$judul   = htmlspecialchars($row['judul']); // Amankan teks dari XSS
$foto    = './uploads/' . $row['foto'];
$article = nl2br($row['article']); // Tampilkan enter/line break
$created = date('d M Y', strtotime($row['created_at']));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $judul ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Import Tailwind CSS dari CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Font Awesome untuk icon -->
    <link rel="stylesheet" href="./css/beranda.css">
    <!-- Import CSS kustom -->
    <link rel="stylesheet" href="./css/font.css">
    <!-- Import font khusus -->
    <link rel="icon" type="image" href="./assets/smkn64.png">
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="fixed top-0 left-0 w-full z-50 bg-white/80 backdrop-blur-md text-gray-800 shadow">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden border-2 border-primary">
                        <img src="./assets/smkn64.png" alt="Logo SMKN 64" class="w-10 h-10 object-cover rounded-full" />
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">SMKN 64 Jakarta</h1>
                        <p class="text-sm opacity-90">Sekolah Unggulan Berkarakter</p>
                    </div>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="beranda.php" class="hover:text-sky-500 transition-colors duration-300 font-medium">Beranda</a>
                    <a href="berita.php" class="hover:text-sky-500 transition-colors duration-300 font-medium">Literasi</a>
                    <a href="./auth/login.php" class="bg-green-400 px-4 py-2 rounded-full text-gray-700 hover:text-green-700 transition-colors duration-300 font-medium">Login</a>
                </div>
                
                <div class="md:hidden">
                    <i class="fas fa-bars text-2xl cursor-pointer"></i>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-24 pb-12 px-4 max-w-3xl mx-auto">
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-12">
            <img src="<?= $foto ?>" alt="<?= $judul ?>" class="w-full h-72 object-cover">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-2"><?= $judul ?></h1>
                <p class="text-sm text-gray-500 mb-4"><?= $created ?></p>
                <div class="text-base leading-relaxed text-gray-800">
                    <?= $article ?>
                </div>
            </div>
        </div>

        <!-- Berita Lainnya -->
        <section class="mb-16">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Berita Terbaru Lainnya</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <?php
                // Ambil 4 berita terbaru selain yang sedang dibuka dengan 4 berita dan article dipersingkat
                $berita_lain = mysqli_query($con, "SELECT id, judul, foto, created_at, LEFT(article, 100) as snippet FROM berita WHERE id != $id ORDER BY created_at DESC LIMIT 4");
                if (mysqli_num_rows($berita_lain) > 0):
                    while ($b = mysqli_fetch_assoc($berita_lain)):
                ?>
                <a href="detail_berita.php?id=<?= $b['id'] ?>" class="block bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden group border border-gray-100">
                    <div class="h-40 w-full overflow-hidden relative">
                        <img src="./uploads/<?= htmlspecialchars($b['foto']) ?>" alt="<?= htmlspecialchars($b['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <span class="absolute top-2 right-2 bg-black/60 text-white text-xs px-3 py-1 rounded-full"><?= date('d M Y', strtotime($b['created_at'])) ?></span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2 group-hover:text-primary transition-colors"><?= htmlspecialchars($b['judul']) ?></h3>
                        <p class="text-gray-500 text-sm line-clamp-2"><?= strip_tags($b['snippet']) ?>...</p>
                        <span class="inline-block mt-3 text-green-600 text-xs font-semibold group-hover:none">Baca Selengkapnya</span>
                    </div>
                </a>
                <?php endwhile; else: ?>
                    <p class="text-gray-400">Belum ada berita lain.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="bg-black text-white py-16">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md overflow-hidden border-4 border-white">
                            <img src="./assets/smkn64.png" alt="Logo SMKN 64" class="w-10 h-10 object-cover rounded-full" />
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">SMKN 64</h3>
                            <p class="text-sm text-gray-400">Jakarta</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-4">Sekolah Menengah Kejuruan terdepan yang menghasilkan lulusan berkualitas tinggi dan siap menghadapi tantangan dunia kerja.</p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/smkn64jakarta/" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.youtube.com/@smkn64jakarta22" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-primary transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
    
                <div>
                    <h4 class="text-lg font-semibold mb-6 text-primary">Link Cepat</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Profil Sekolah</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Visi & Misi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Jurusan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Fasilitas</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Prestasi</a></li>
                        <li><a href="berita.php" class="text-gray-400 hover:text-white transition-colors">Informasi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Galeri</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-6 text-secondary">Program Unggulan</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Rekayasa Perangkat Lunak</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Desain Komunikasi Visual</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-6 text-accent">Tag Populer</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#SMKBisa</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#TeknologiTerbaru</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#SiapKerja</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#BerkarakterUnggul</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#PrestasiTinggi</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#IndustriReady</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#KompetisiNasional</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#MagangKerja</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#SertifikatProfesi</span>
                        <span class="bg-gray-800 text-xs px-3 py-1 rounded-full hover:bg-primary transition-colors cursor-pointer">#WirausahaMuda</span>
                    </div>
                    
                    <div class="mt-6">
                        <h5 class="font-semibold mb-3">Kemitraan</h5>
                        <div class="grid grid-cols-2 gap-2 text-sm text-gray-400">
                            <div>• Microsoft</div>
                            <div>• Google</div>
                            <div>• Adobe</div>
                            <div>• Cisco</div>
                            <div>• Oracle</div>
                            <div>• IBM</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-400 text-sm mb-4 md:mb-0">
                        <p>&copy; 2025 SMKN 64 Jakarta. All rights reserved. | Developed with ❤️ by Jakkob Panjaitan</p>
                    </div>
                </div>

                <div class="mt-8 bg-gradient-to-r from-primary via-secondary to-accent p-4 rounded-xl text-center">
                    <div class="flex flex-wrap justify-center items-center gap-6 text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-trophy"></i>
                            <span>Sekolah Menengah Kejuruan 64 JAKARTA</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-star"></i>
                            <span>Akreditasi A</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-certificate"></i>
                            <span>Sekolah Rujukan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="./js/berita.js"></script>
</body>
</html>
