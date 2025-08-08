<?php
include '../config/koneksi.php';
session_start();

$success = false;

if (!isset($_GET['id'])) {
  header("Location: dashboard.php");
  exit;
}

$id = (int)$_GET['id'];
$berita = mysqli_query($con, "SELECT * FROM berita WHERE id = $id");
$data = mysqli_fetch_assoc($berita);

if (!$data) {
  echo "Data tidak ditemukan!";
  exit;
}

if (isset($_POST['update'])) {
  $judul = htmlspecialchars($_POST['judul']);
  $article = htmlspecialchars($_POST['article']);
  $updated_at = date('Y-m-d H:i:s');

  if ($_FILES['foto']['name'] != "") {
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($ext, $allowed)) {
      $newFoto = uniqid('berita_', true) . '.' . $ext;
      $target = '../uploads/' . $newFoto;

      if (move_uploaded_file($tmp, $target)) {
        $query = "UPDATE berita SET judul = '$judul', foto = '$newFoto', article = '$article', updated_at = '$updated_at' WHERE id = $id";
        $data['foto'] = $newFoto;
      }
    }
  } else {
    $query = "UPDATE berita SET judul = '$judul', article = '$article', updated_at = '$updated_at' WHERE id = $id";
  }

  if (mysqli_query($con, $query)) {
    $success = true;
    $data['judul'] = $judul;
    $data['article'] = $article;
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

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-10">

  <div class="w-full max-w-3xl bg-white shadow-lg rounded-xl p-8">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-blue-700">Edit Berita</h2>
    </div>

    <!-- form data, saat submit maka data di convert dalam bentuk multipart/form-data -->
    <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
      <div>
        <label for="judul" class="block mb-1 font-semibold text-gray-700">Judul Berita</label>
        <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required
          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" />
      </div>

      <div>
        <label class="block mb-1 font-semibold text-gray-700">Gambar Saat Ini</label>
        <img src="../uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Foto Berita"
          class="w-40 h-28 object-cover rounded border" />
      </div>

      <div>
        <label for="foto" class="block mb-1 font-semibold text-gray-700">Ganti Gambar (Opsional)</label>
        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp"
          class="w-full file:py-2 file:px-4 file:border-0 file:bg-blue-600 file:text-white rounded file:rounded-md hover:file:bg-blue-700 transition-all" />
        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP. Maks: 2MB</p>
      </div>

      <div>
        <label for="article" class="block mb-1 font-semibold text-gray-700">Isi Berita</label>
        <textarea name="article" id="article" rows="7" required
          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm resize-none"><?= htmlspecialchars($data['article']) ?></textarea>
      </div>

      <div class="text-end">
        <button type="submit" name="update"
          class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition font-medium shadow">
          Simpan Perubahan
        </button>
      </div>
      <div class=" mt-4">
        <a href="../admin/dashboard.php" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition group">
          <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
          Kembali ke dashboard
        </a>
      </div>
    </form>
  </div>

  <?php if ($success): ?>
    <script>
      Swal.fire({
        title: 'Berita Diperbarui!',
        text: 'Perubahan berhasil disimpan.',
        icon: 'success',
        confirmButtonText: 'OK'
      }).then(() => {
        window.location.href = 'dashboard.php';
      });
    </script>
  <?php endif; ?>

</body>

</html>