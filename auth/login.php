<?php
include '../config/koneksi.php';
session_start();

$error = ''; // Inisialisasi variabel error

// Cek apakah form login disubmit dalam metode POST
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username != '' && $password != '') {
        $query = mysqli_query($con, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
        if (mysqli_num_rows($query) == 1) {
            $_SESSION['login'] = true;
            header('Location: ../admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Username dan password tidak boleh kosong!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMKN 64 JAKARTA</title>
    <link rel="icon" type="image" href="../assets/smkn64.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/login.css">
</head>

<body class="relative min-h-screen flex items-center justify-center overflow-hidden">

    <!-- Background Video -->
    <video autoplay loop muted class="bg-video" src="../assets/video-bg.mp4">
        <source src="../assets/video-bg.mp4" type="video/mp4" />
    </video>

    <div class="bg-overlay p-8 rounded-2xl shadow-2xl w-[90%] max-w-md text-white fade-in relative z-10">
        <div class="text-center mb-6">
            <div class="w-20 h-20 mx-auto mb-4 glass-effect rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield text-3xl text-green-400"></i>
            </div>
            <h2 class="text-3xl font-bold text-white">
                Login SMKN 64 JKT
            </h2>
        </div>

        <!-- Jika ada pesan error -->
        <?php if ($error): ?>
            <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white px-4 py-3 rounded-lg mb-6 text-sm flex items-center error-shake relative z-20">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" class="space-y-6" id="loginForm">
            <div class="relative">
                <label class="block mb-2 text-sm font-semibold text-gray-200" for="username">
                    <i class="fas fa-user mr-2"></i>Username
                </label>
                <input
                    type="text"
                    name="username"
                    id="username"
                    required
                    class="glass-input input-focus w-full px-4 py-3 pl-12 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    placeholder="Masukkan username">
                <i class="fas fa-user absolute left-4 top-[42px] text-gray-300"></i>
            </div>

            <div class="relative">
                <label class="block mb-2 text-sm font-semibold text-gray-200" for="password">
                    <i class="fas fa-lock mr-2"></i>Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="glass-input input-focus w-full px-4 py-3 pl-12 pr-12 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                    placeholder="Masukkan password">
                <i class="fas fa-lock absolute left-4 top-[42px] text-gray-300"></i>
                <button type="button" id="togglePassword" class="absolute right-4 top-[42px] text-gray-300 hover:text-white transition">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>

            <button
                type="submit"
                id="loginBtn"
                class="w-full bg-gradient-to-r from-green-700 to-green-600 hover:from-green-500 hover:to-green-400 py-3 rounded-lg text-white font-semibold btn-hover flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <span id="btnText">
                    <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                </span>
                <div id="loadingSpinner" class="spinner hidden"></div>
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="../beranda.php" class="inline-flex items-center text-sm text-green-600 hover:text-green-500 transition group">
                <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="../js/login.js"></script>
</body>

</html>