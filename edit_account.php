<?php
session_start();
include 'config.php';

// Proteksi: Hanya Seller yang bisa akses
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    echo "<script>alert('Akses Ditolak!'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$id_produk = $_GET['id'];

// Ambil data produk lama
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id_produk' AND seller_id = '$user_id'");
$data = mysqli_fetch_assoc($query);

// Jika produk tidak ditemukan atau bukan milik seller yang login
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='seller_dashboard.php';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $judul     = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga     = $_POST['harga'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $status    = $_POST['status'];

    // Update data teks
    $update_sql = "UPDATE products SET 
                   judul = '$judul', 
                   kategori = '$kategori', 
                   harga = '$harga', 
                   deskripsi = '$deskripsi', 
                   status = '$status' 
                   WHERE id = '$id_produk' AND seller_id = '$user_id'";

    if (mysqli_query($conn, $update_sql)) {
        // Logika Ganti Foto (Hanya jika seller mengunggah foto baru)
        if ($_FILES['foto']['name'] != "") {
            $nama_foto = $_FILES['foto']['name'];
            $tmp_foto  = $_FILES['foto']['tmp_name'];
            $ekstensi  = pathinfo($nama_foto, PATHINFO_EXTENSION);
            $foto_baru = "ACC_" . time() . "." . $ekstensi;
            $tujuan    = "assets/img/products/" . $foto_baru;

            if (move_uploaded_file($tmp_foto, $tujuan)) {
                // Hapus foto lama dari folder
                $cek_foto_lama = mysqli_query($conn, "SELECT image_name FROM product_images WHERE product_id = '$id_produk'");
                $foto_lama = mysqli_fetch_assoc($cek_foto_lama);
                if ($foto_lama) {
                    unlink("assets/img/products/" . $foto_lama['image_name']);
                }

                // Update nama foto di database
                mysqli_query($conn, "UPDATE product_images SET image_name = '$foto_baru' WHERE product_id = '$id_produk'");
            }
        }
        echo "<script>alert('Data berhasil diperbarui!'); window.location='seller_dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Akun - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-2xl border border-gray-700 shadow-2xl">
        <h2 class="text-3xl font-bold mb-6 text-yellow-500">Edit Dagangan</h2>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-gray-400 mb-1">Judul Iklan</label>
                <input type="text" name="judul" value="<?= $data['judul']; ?>" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none" required>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Kategori Game</label>
                <select name="kategori" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none">
                    <option value="Mobile Legends" <?= $data['kategori'] == 'Mobile Legends' ? 'selected' : ''; ?>>Mobile Legends</option>
                    <option value="Free Fire" <?= $data['kategori'] == 'Free Fire' ? 'selected' : ''; ?>>Free Fire</option>
                    <option value="PUBG Mobile" <?= $data['kategori'] == 'PUBG Mobile' ? 'selected' : ''; ?>>PUBG Mobile</option>
                    <option value="Genshin Impact" <?= $data['kategori'] == 'Genshin Impact' ? 'selected' : ''; ?>>Genshin Impact</option>
                    <option value="Lainnya" <?= $data['kategori'] == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" value="<?= (int)$data['harga']; ?>" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none" required>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Status Produk</label>
                <select name="status" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none">
                    <option value="active" <?= $data['status'] == 'active' ? 'selected' : ''; ?>>Aktif (Dijual)</option>
                    <option value="sold" <?= $data['status'] == 'sold' ? 'selected' : ''; ?>>Terjual</option>
                    <option value="hidden" <?= $data['status'] == 'hidden' ? 'selected' : ''; ?>>Sembunyikan</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Deskripsi Akun</label>
                <textarea name="deskripsi" rows="5" class="w-full p-3 rounded bg-gray-700 border border-gray-600 outline-none"><?= $data['deskripsi']; ?></textarea>
            </div>

            <div>
                <label class="block text-gray-400 mb-1">Ganti Foto (Biarkan kosong jika tidak ingin ganti)</label>
                <input type="file" name="foto" class="w-full text-gray-400">
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" name="update" class="flex-1 bg-yellow-600 hover:bg-yellow-700 p-3 rounded-xl font-bold transition">Simpan Perubahan</button>
                <a href="seller_dashboard.php" class="bg-gray-700 hover:bg-gray-600 p-3 rounded-xl">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>