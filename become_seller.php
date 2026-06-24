<?php
session_start();
include 'config.php';

// TAMBAHKAN INI: Cek apakah user sudah login atau belum
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Login dulu bro!'); window.location='login.php';</script>";
    exit();
}

if (isset($_POST['kirim_bukti'])) {
    $user_id = $_SESSION['user_id'];
    $nama_file = $_FILES['bukti']['name'];
    $tmp_file = $_FILES['bukti']['tmp_name'];
    
    // Acak nama file agar tidak bentrok
    $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = "BUKTI_" . time() . "." . $ekstensi;
    $tujuan = "assets/img/bukti/" . $nama_baru;

    if (move_uploaded_file($tmp_file, $tujuan)) {
        mysqli_query($conn, "INSERT INTO topup_requests (user_id, bukti_transfer) VALUES ('$user_id', '$nama_baru')");
        echo "<script>alert('Bukti terkirim! Tunggu Admin verifikasi ya.'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Seller</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex justify-center items-center h-screen">
    <div class="bg-gray-800 p-8 rounded-xl w-96 border border-blue-500">
        <h2 class="text-xl font-bold mb-4">Upgrade Jadi Seller</h2>
        <div class="bg-blue-900/30 p-4 rounded mb-4 text-sm">
            <p>Silakan transfer <b>Rp 50.000</b> ke:</p>
            <p class="font-mono mt-2 text-yellow-400">DANA: 0812-3456-7890</p>
            <p class="font-mono text-yellow-400">A/N: Admin GameStore</p>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <label class="block text-sm mb-2">Upload Bukti Transfer:</label>
            <input type="file" name="bukti" class="mb-4 block w-full text-sm text-gray-400" required>
            <button type="submit" name="kirim_bukti" class="w-full bg-blue-600 p-3 rounded font-bold">Kirim Bukti</button>
        </form>
    </div>
</body>
</html>