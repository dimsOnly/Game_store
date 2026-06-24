<?php
session_start();
include 'config.php';

// Proteksi: Hanya Seller yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    echo "<script>alert('Akses Ditolak! Anda bukan Seller.'); window.location='login.php';</script>";
    exit();
}

if (isset($_POST['upload'])) {
    $seller_id = $_SESSION['user_id'];
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga     = $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Proses Upload Gambar
    $nama_foto = $_FILES['foto']['name'];
    $tmp_foto  = $_FILES['foto']['tmp_name'];
    $ekstensi  = pathinfo($nama_foto, PATHINFO_EXTENSION);
    $foto_baru = "ACC_" . time() . "." . $ekstensi;
    $tujuan    = "assets/img/products/" . $foto_baru;

    if (move_uploaded_file($tmp_foto, $tujuan)) {
        // Simpan ke tabel products (Tambah kolom kategori)
        $query_prod = "INSERT INTO products (seller_id, judul, kategori, deskripsi, harga, status) 
                       VALUES ('$seller_id', '$judul', '$kategori', '$deskripsi', '$harga', 'active')";
        
        if (mysqli_query($conn, $query_prod)) {
            $product_id = mysqli_insert_id($conn);
            mysqli_query($conn, "INSERT INTO product_images (product_id, image_name, is_thumbnail) 
                                 VALUES ('$product_id', '$foto_baru', 1)");
            
            echo "<script>alert('Akun berhasil dipajang!'); window.location='seller_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal upload gambar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Jual Akun Game</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-2xl border border-gray-700 shadow-2xl">
        <h2 class="text-3xl font-bold mb-6 text-blue-400">Pasang Iklan Akun Baru</h2>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-gray-400 mb-1">Judul Iklan</label>
                <input type="text" name="judul" placeholder="Contoh: Akun MLBB Mythic" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none" required>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Pilih Game (Kategori)</label>
                <select name="kategori" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none" required>
                    <option value="Mobile Legends">Mobile Legends</option>
                    <option value="Free Fire">Free Fire</option>
                    <option value="PUBG Mobile">PUBG Mobile</option>
                    <option value="Genshin Impact">Genshin Impact</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" placeholder="500000" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none" required>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Deskripsi Akun</label>
                <textarea name="deskripsi" rows="5" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Screenshot Akun</label>
                <input type="file" name="foto" class="w-full text-gray-400" required>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" name="upload" class="flex-1 bg-blue-600 hover:bg-blue-700 p-3 rounded-xl font-bold transition">Posting Sekarang</button>
                <a href="seller_dashboard.php" class="bg-gray-700 hover:bg-gray-600 p-3 rounded-xl">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>