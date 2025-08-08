<?php
include '../config/koneksi.php';
// Mulai sesi login
session_start();

// Ambil parameter keyword dari URL (GET method)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

// Jika keyword tidak kosong, jalankan query pencarian
if ($keyword !== '') {
    // Ambil data berita yang judulnya mengandung keyword (pencarian)
    $berita = mysqli_query($con, "SELECT * FROM berita WHERE judul LIKE '%$keyword%' ORDER BY created_at DESC");
} else {
    // Jika tidak ada keyword, tampilkan semua berita terbaru
    $berita = mysqli_query($con, "SELECT * FROM berita ORDER BY created_at DESC");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMKN 64 JAKARTA</title>
    <link rel="icon" type="image" href="../assets/smkn64.png">
    <!-- Import Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Import font khusus -->
    <link rel="stylesheet" href="../css/font.css">
    <!-- Sweet Alert untuk pop-up notifikasi -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- AOS (Animate On Scroll) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
</head>


<body class="bg-gray-100 p-6 min-h-screen font-sans">
    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800">Manajemen Berita</h1>
        <div class="flex gap-2">
            <a href="post_berita.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Post Berita</a>
            <a href="../auth/logout.php" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Logout</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap items-center gap-2 mb-4">
        <div class="relative flex-1 min-w-[200px]">
            <input type="text" name="keyword" placeholder="Cari berita..." value="<?= htmlspecialchars($keyword) ?>"
                class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full shadow-sm" />
            <div class="absolute left-3 top-2.5 text-gray-400">
                <i class="fas fa-search"></i>
            </div>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Cari
        </button>
        <a href="dashboard.php" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
            Reset
        </a>
    </form>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md" data-aos="fade-up">
        <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="bg-blue-700 text-white text-base">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Judul</th>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                //nomor urut
                $no = 1;
                // Jika data berita ditemukan
                if (mysqli_num_rows($berita) > 0) :
                    // Looping data berita
                    while ($row = mysqli_fetch_assoc($berita)) : ?>
                        <tr class="border-t hover:bg-gray-50 transition"
                            data-aos="fade-up"
                            data-aos-delay="<?= $no * 100 ?>"
                            data-aos-duration="600">
                            <td class="p-4"><?= $no++ ?></td>
                            <td class="p-4 font-semibold text-gray-800"><?= htmlspecialchars($row['judul']) ?></td>
                            <!-- Gambar berita dari folder uploads -->
                            <td class="p-4">
                                <img src="../uploads/<?= htmlspecialchars($row['foto']) ?>" alt="foto"
                                    class="w-20 h-14 object-cover rounded shadow-sm border border-gray-300">
                            </td>
                            <!-- Tampilan tanggal dibuatnya berita -->
                            <td class="p-4"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                            <td class="p-4 space-x-3">
                                <a href="update_berita.php?id=<?= $row['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
                                <a href="delete_berita.php?id=<?= $row['id'] ?>" class="text-red-600 hover:underline btn-hapus"
                                    data-id="<?= $row['id'] ?>">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile;
                // Jika tidak ada berita ditemukan
                else : ?>
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 py-6">Tidak ada data berita ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Script AOS dan SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS untuk animasi scroll
        AOS.init({
            duration: 700,
            once: true,
            easing: 'ease-in-out'
        });

        // Event pada tombol hapus
        document.querySelectorAll('.btn-hapus').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');

                // SweetAlert
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Arahkan ke URL delete_berita.php jika hapus
                        window.location.href = href;
                    }
                });
            });
        });
    </script>

    <body>

</html>