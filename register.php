<?php
include 'config.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 1. CEK APAKAH USERNAME SUDAH ADA
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Gagal! Username sudah digunakan orang lain.'); window.location='register.php';</script>";
    } else {
        // 2. JIKA BELUM ADA, BARU DAFTARKAN
        $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'customer')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Berhasil Daftar! Silakan Login.'); window.location='login.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex justify-center items-center h-screen">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-xl w-96 border border-gray-700">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-400">Buat Akun Baru</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" class="w-full p-3 mb-4 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" required>
            <input type="password" name="password" placeholder="Password" class="w-full p-3 mb-6 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" required>
            <button type="submit" name="register" class="w-full bg-blue-600 hover:bg-blue-700 p-3 rounded-lg font-bold transition">Daftar Sekarang</button>
        </form>
        <p class="mt-4 text-center text-gray-400 text-sm">
            Sudah punya akun? <a href="login.php" class="text-blue-500 hover:underline font-bold">Login di sini</a>
        </p>
    </div>
</body>
</html>