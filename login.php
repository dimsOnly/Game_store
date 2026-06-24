<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($query) == 1) {
        $row = mysqli_fetch_assoc($query);
        
        if (password_verify($password, $row['password'])) {
            // Simpan data ke session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // CEK ROLE: Admin ke folder admin, Customer ke index utama
            if ($row['role'] == 'admin') {
                echo "<script>alert('Login Admin Berhasil!'); window.location='admin/dashboard.php';</script>";
            } else {
                echo "<script>alert('Login Berhasil!'); window.location='index.php';</script>";
            }
        } else {
            echo "<script>alert('Password Salah!');</script>";
        }
    } else {
        echo "<script>alert('Username Tidak Ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex justify-center items-center h-screen">
    <div class="bg-gray-800 p-8 rounded-2xl shadow-xl w-96 border border-gray-700">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-400">Login GameStore</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" class="w-full p-3 mb-4 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" required>
            <input type="password" name="password" placeholder="Password" class="w-full p-3 mb-6 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-blue-500" required>
            <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 p-3 rounded-lg font-bold transition">Masuk</button>
        </form>
        <p class="mt-4 text-center text-gray-400 text-sm">
            Belum punya akun? <a href="register.php" class="text-blue-500 hover:underline font-bold">Daftar di sini</a>
        </p>
    </div>
</body>
</html>