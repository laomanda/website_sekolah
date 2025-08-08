<?php
include '../config/koneksi.php';

$success = false;
$error = '';

// post data form jika button submit ditekan
if (isset($_POST['submit'])) {
    $judul = $_POST['judul']; // ambil input judul
    $deskripsi = $_POST['deskripsi']; // ambil input deskripsi

    $namaFile = $_FILES['gambar']['name']; // nama file asli
    $tmpName = $_FILES['gambar']['tmp_name']; 
    $folder = '../uploads/' . $namaFile; // sasaran foto yang diupload

    // pindahkan foto dari $tmpName ke $folder 
    if (move_uploaded_file($tmpName, $folder)) {
        $sql = "INSERT INTO berita (judul, article, foto) VALUES ('$judul', '$deskripsi', '$namaFile')";
        $query = mysqli_query($con, $sql);

        if ($query) {
            $success = true;
        } else {
            $error = "Data gagal disimpan.";
        }
    } else {
        $error = "Gagal upload gambar.";
    }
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

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-8">

    <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-2xl space-y-6">
        <h1 class="text-2xl font-bold text-gray-800 text-center">Form Posting Berita</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-4">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
            <div>
                <label for="judul" class="block mb-1 font-medium text-gray-700">Judul Berita</label>
                <input type="text" name="judul" id="judul" required
                    class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md shadow-sm px-4 py-2">
            </div>

            <div>
                <label for="deskripsi" class="block mb-1 font-medium text-gray-700">Article</label>
                <textarea name="deskripsi" id="deskripsi" rows="5" required
                    class="w-full border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-md shadow-sm px-4 py-2"></textarea>
            </div>

            <div>
                <label for="gambar" class="block mb-1 font-medium text-gray-700">Unggah Gambar</label>
                <input type="file" name="gambar" id="gambar" accept="image/*" required
                    class="w-full file:border file:border-gray-300 file:rounded-md file:px-3 file:py-2 file:bg-blue-50 hover:file:bg-blue-100 transition duration-200">
            </div>

            <div class="flex justify-between items-center pt-2">
                <!-- Back to Dashboard -->
                <div class="text-center mt-4">
                    <a href="../admin/dashboard.php" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition group">
                        <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Kembali ke dashboard
                    </a>
                </div>
                <button type="submit" name="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition duration-200 font-medium">
                    Publish Berita
                </button>
            </div>
        </form>
    </div>

    <?php if ($success): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Berita berhasil diposting.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = "../admin/dashboard.php";
            });
        </script>
    <?php endif; ?>
</body>

</html>