<?php
include 'config/koneksi.php';

// Ambil nilai offset dan limit dari request POST
$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$limit = isset($_POST['limit']) ? intval($_POST['limit']) : 8;

// Query untuk mengambil data berita berdasarkan urutan terbaru
$query = "SELECT * FROM berita ORDER BY created_at DESC LIMIT $offset, $limit";
$result = mysqli_query($con, $query);

// Loop untuk menampilkan setiap data berita
while ($row = mysqli_fetch_assoc($result)) {
    $id = intval($row['id']); // Pastikan ID berupa angka untuk keamanan
    $judul = htmlspecialchars($row['judul']); // Mencegah XSS pada judul
    $foto = './uploads/' . $row['foto']; // Lokasi gambar
    $excerpt = substr(strip_tags($row['article']), 0, 100) . '...'; // Ringkasan artikel

    // Cetak elemen berita dengan tampilan modern TailwindCSS
    echo "
    <a href='detail_berita.php?id=$id' class='block'>
      <div class='bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:scale-[1.02] fade-in'>
        <img src='$foto' alt='$judul' class='w-full h-48 object-cover'>
        <div class='p-4'>
          <h3 class='font-semibold text-lg mb-2'>$judul</h3>
          <p class='text-sm text-gray-600 mb-4'>$excerpt</p>
          <span class='text-green-600 font-medium hover:none'>Selengkapnya</span>
        </div>
      </div>
    </a>
    ";
}