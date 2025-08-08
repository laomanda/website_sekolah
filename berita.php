<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Berita - SMKN 64 Jakarta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./assets/smkn64.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/beranda.css">
    <link rel="stylesheet" href="./css/font.css">
</head>

<body class="bg-gray-50 text-gray-800">
    <!-- Navigation -->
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

    <section class="pt-36 pb-16 px-6">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12">Berita Terbaru</h2>
            <div id="berita-container" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                <!-- Berita akan dimuat di sini -->
            </div>

            <div class="mt-10 text-center">
                <button id="loadMoreBtn"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition mt-4 z-10 relative">
                    Lihat Lebih Banyak
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-white py-16">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- School Info -->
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

                <!-- Quick Links -->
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

                <!-- Program -->
                <div>
                    <h4 class="text-lg font-semibold mb-6 text-secondary">Program Unggulan</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Rekayasa Perangkat Lunak</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Desain Komunikasi Visual</a></li>
                    </ul>
                </div>

                <!-- Tags -->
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

            <!-- Bottom Footer -->
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-400 text-sm mb-4 md:mb-0">
                        <p>&copy; 2025 SMKN 64 Jakarta. All rights reserved. | Developed with ❤️ by Jakkob Panjaitan</p>
                    </div>
                </div>

                <!-- Achievement Banner -->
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