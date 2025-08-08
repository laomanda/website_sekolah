<?php 
include './config/koneksi.php'; // Pastikan path sudah benar
// Ambil 6 berita terbaru dari database
$berita_data = [];
$result = mysqli_query($con, "SELECT * FROM berita ORDER BY created_at DESC LIMIT 6");
while ($row = mysqli_fetch_assoc($result)) {
    $berita_data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 64 Jakarta - Sekolah Unggulan Berkarakter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="./assets/smkn64.png">
    <link rel="stylesheet" href="./css/font.css">
    <link rel="stylesheet" href="./css/beranda.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    
</head>

<body class="bg-gray-50">
    <nav class="fixed w-full z-50 glass-effect text-white shadow-lg">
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
                    <a href="#beranda" class="hover:text-sky-500 transition-colors duration-300 font-medium">Beranda</a>
                    <a href="berita.php" class="hover:text-sky-500 transition-colors duration-300 font-medium">Literasi</a>
                    <a href="./auth/login.php" class="bg-green-400 px-4 py-2 rounded-full text-gray-700 hover:text-green-700 transition-colors duration-300 font-medium">Login</a>
                </div>
                
                <div class="md:hidden">
                    <i class="fas fa-bars text-2xl cursor-pointer"></i>
                </div>
            </div>
        </div>
    </nav>

    <section id="beranda" class="relative min-h-screen flex items-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="./assets/sekolah.jpg" class="w-full h-full object-cover blur-sm brightness-50" alt="Background Sekolah" />
        </div>

        <div class="absolute inset-0 bg-black bg-opacity-40 backdrop-blur-sm"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center text-white">
                <h1 class="text-5xl md:text-7xl font-bold mb-6">
                    SMKN 64 JAKARTA
                </h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90" data-aos="fade-up" data-aos-delay="200">
                    Membangun Generasi Unggul dan Berkarakter untuk Masa Depan Indonesia
                </p>
                <div class="flex flex-col md:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="400">
                    <button class="text-white border-white border-2 px-8 py-4 rounded-full font-semibold shadow-lg hover:bg-green-600 transition-all duration-300">
                        Jelajahi Sekolah
                    </button>
                    <button class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-blue-600 transition-all duration-300">
                        Daftar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white" id="#profil">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-4 text-gray-800">Tentang <span class="text-primary">SMKN 64 Jakarta</span></h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Sekolah Menengah Kejuruan terdepan yang menghasilkan lulusan berkualitas tinggi dan siap kerja</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-8" data-aos="fade-right">
                    <div class="flex items-center space-x-6">
                        <img src="./assets/kepala-sekolah.jpg" 
                             alt="Kepala Sekolah" 
                             class="w-24 h-24 rounded-full object-cover shadow-lg hover-scale">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">Dewi Puspitasari, S.ST.Par, M.Par</h3>
                            <p class="text-primary font-medium">Kepala Sekolah</p>
                            <p class="text-gray-600 text-sm mt-2">"Mendidik dengan hati, mengajar dengan cinta"</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="text-center p-6 bg-gray-50 rounded-xl hover-scale">
                            <i class="fas fa-trophy text-3xl text-primary mb-3"></i>
                            <h4 class="font-semibold text-gray-800">Prestasi Terbaik</h4>
                            <p class="text-sm text-gray-600">Juara 1 LKS Se-Jakarta Timur 2</p>
                        </div>
                        <div class="text-center p-6 bg-gray-50 rounded-xl hover-scale">
                            <i class="fas fa-briefcase text-3xl text-secondary mb-3"></i>
                            <h4 class="font-semibold text-gray-800">Job Placement</h4>
                            <p class="text-sm text-gray-600">90% Lulusan Terserap</p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-6" data-aos="fade-left">
                    <img src="./assets/tentang.jpeg" 
                         alt="Gedung Sekolah" 
                         class="w-full h-80 object-cover rounded-2xl shadow-lg card-3d">
                    
                    <div class="bg-gradient-to-r from-primary to-secondary p-6 rounded-2xl">
                        <h3 class="text-xl font-bold mb-3">Keunggulan Kami</h3>
                        <ul class="space-y-2">
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-500"></i> Fasilitas Modern & Lengkap</li>
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-500"></i> Tenaga Pengajar Berpengalaman</li>
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-500"></i> Kerjasama dengan Industri</li>
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3 text-green-500"></i> Program Magang Terintegrasi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 gradient-bg relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid md:grid-cols-3 gap-8 text-center text-white">
                <div data-aos="zoom-in" data-aos-delay="100">
                    <div class="mb-4">
                        <i class="fas fa-users text-6xl opacity-80"></i>
                    </div>
                    <div class="counter text-gray-300" data-count="300">0</div>
                    <p class="text-xl font-medium">Siswa Aktif</p>
                    <p class="text-sm opacity-80">Siswa berprestasi dan berkarakter</p>
                </div>
                
                <div data-aos="zoom-in" data-aos-delay="200">
                    <div class="mb-4">
                        <i class="fas fa-chalkboard-teacher text-6xl opacity-80"></i>
                    </div>
                    <div class="counter text-gray-300" data-count="20">0</div>
                    <p class="text-xl font-medium">Tenaga Pengajar</p>
                    <p class="text-sm opacity-80">Guru profesional dan berpengalaman</p>
                </div>
                
                <div data-aos="zoom-in" data-aos-delay="300">
                    <div class="mb-4">
                        <i class="fas fa-user-tie text-6xl opacity-80"></i>
                    </div>
                    <div class="counter text-gray-300" data-count="8">0</div>
                    <p class="text-xl font-medium">Tata Usaha</p>
                    <p class="text-sm opacity-80">Staff administrasi yang kompeten</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-4 text-gray-800">Berita <span class="text-primary">Terbaru</span></h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Ikuti perkembangan dan kegiatan terbaru di SMKN 64 Jakarta</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($berita_data as $index => $berita): ?>
            <article class="bg-white rounded-2xl shadow-lg overflow-hidden card-3d cursor-pointer" 
                    data-aos="fade-up" 
                    data-aos-delay="<?= $index * 100 ?>"
                    onclick="window.location.href='detail_berita.php?id=<?= $berita['id'] ?>'">
                <div class="h-48 bg-gradient-to-br from-primary to-secondary relative overflow-hidden">
                    <?php if (!empty($berita['foto'])): ?>
                        <img src="uploads/<?= htmlspecialchars($berita['foto']) ?>" alt="foto" class="absolute inset-0 w-full h-full object-cover opacity-80">
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-black opacity-20"></div>
                    <div class="absolute bottom-4 left-4 text-white">
                        <span class="bg-white bg-opacity-20 px-3 py-1 rounded-full text-sm">
                            <?= date('d M Y', strtotime($berita['created_at'])) ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3 line-clamp-2 hover:text-primary transition-colors">
                        <?= htmlspecialchars($berita['judul']) ?>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                        <?= isset($berita['article']) ? substr(strip_tags($berita['article']), 0, 120) . '...' : '' ?>
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-medium text-sm ">Baca Selengkapnya</span>
                        <i class="fas fa-arrow-right text-green-600"></i>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
            
            <div class="text-center mt-12" data-aos="fade-up">
                <button onclick="window.location.href='berita.php'" 
                        class="bg-primary text-white px-8 py-4 rounded-full font-semibold hover-scale shadow-lg">
                    Lihat Semua Berita
                </button>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-4 text-gray-800">Ekstrakurikuler <span class="text-primary">Unggulan</span></h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Kembangkan bakat dan minat melalui berbagai kegiatan ekstrakurikuler yang menarik</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                <?php 
                $ekskul = [
                    ['name' => 'Futsal', 'icon' => 'fas fa-futbol', 'color' => 'from-green-400 to-green-600'],
                    ['name' => 'Basket', 'icon' => 'fas fa-basketball-ball', 'color' => 'from-orange-400 to-orange-600'],
                    ['name' => 'Tari', 'icon' => 'fas fa-people-group', 'color' => 'from-pink-400 to-pink-600'],
                    ['name' => 'Rohis', 'icon' => 'fas fa-mosque', 'color' => 'from-blue-400 to-blue-600'],
                    ['name' => 'Rohkris', 'icon' => 'fas fa-cross', 'color' => 'from-purple-400 to-purple-600'],
                    ['name' => 'PMR', 'icon' => 'fas fa-first-aid', 'color' => 'from-red-400 to-red-600'],
                    ['name' => 'Pramuka', 'icon' => 'fas fa-campground', 'color' => 'from-yellow-400 to-yellow-600'],
                    ['name' => 'Paskibra', 'icon' => 'fas fa-flag', 'color' => 'from-indigo-400 to-indigo-600'],
                    ['name' => 'Fotografi', 'icon' => 'fas fa-camera', 'color' => 'from-gray-400 to-gray-600'],
                    ['name' => 'Taekwondo', 'icon' => 'fas fa-fist-raised', 'color' => 'from-teal-400 to-teal-600']
                ];
                
                foreach ($ekskul as $index => $item): ?>
                <div class="text-center" data-aos="flip-up" data-aos-delay="<?= $index * 50 ?>">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-2xl bg-gradient-to-br <?= $item['color'] ?> flex items-center justify-center ekskul-icon shadow-lg">
                        <i class="<?= $item['icon'] ?> text-2xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800"><?= $item['name'] ?></h3>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-900 text-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-4">Hubungi <span class="text-primary">Kami</span></h2>
                <p class="text-gray-300 max-w-2xl mx-auto">Kunjungi sekolah kami atau hubungi melalui kontak di bawah ini</p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-12">
                <div data-aos="fade-right">
                    <div class="bg-gray-800 rounded-2xl p-8 h-full">
                        <h3 class="text-2xl font-bold mb-6 text-primary">Informasi Kontak</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Alamat</h4>
                                    <p class="text-gray-300">Jalan Jaani Nasir No.8, RT.8/RW.11, Cawang, Kec. Kramat jati</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-secondary rounded-full flex items-center justify-center">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Telepon</h4>
                                    <p class="text-gray-300">08978891895 (Hilal) / 081212001521 (Agus)</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-accent rounded-full flex items-center justify-center">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold">Email</h4>
                                    <p class="text-gray-300">info.smkn64jkt@gmail.com</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <h4 class="font-semibold mb-4">Media Sosial</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center hover-scale">
                                    <i class="fab fa-whatsapp text-xl"></i>
                                </a>
                                <a href="https://www.instagram.com/smkn64jakarta/" class="w-12 h-12 bg-pink-500 rounded-full flex items-center justify-center hover-scale">
                                    <i class="fab fa-instagram text-xl"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center hover-scale">
                                    <i class="fab fa-facebook text-xl"></i>
                                </a>
                                <a href="https://www.youtube.com/@smkn64jakarta22" class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center hover-scale">
                                    <i class="fab fa-youtube text-xl"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div data-aos="fade-left">
                    <div class="bg-gray-800 rounded-2xl overflow-hidden h-96">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26273.30577987073!2d106.89062579742382!3d-6.298574431509085!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f34a18a336c7%3A0x3a85f62d85e1ba8a!2sSMK%20Negeri%2064%20Jakarta%20Timur!5e0!3m2!1sid!2sid!4v1753550287931!5m2!1sid!2sid"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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

    <button id="backToTop" class="fixed bottom-6 right-6 w-14 h-14 bg-primary text-white rounded-full shadow-lg hover:bg-red-700 transition-all duration-300 transform translate-y-16 opacity-0 z-50">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="./js/beranda.js"></script>
</body>
</html>