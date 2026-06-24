<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Silakan login untuk membeli!'); window.location='login.php';</script>";
    exit();
}

$id_produk = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id_produk' AND status = 'active'");
$item = mysqli_fetch_assoc($query);

if (!$item) {
    echo "<script>alert('Produk tidak tersedia!'); window.location='index.php';</script>";
    exit();
}

if (isset($_POST['konfirmasi'])) {
    $user_id = $_SESSION['user_id'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // 1. Logika: Ubah status produk menjadi 'sold' agar tidak bisa dibeli orang lain
    mysqli_query($conn, "UPDATE products SET status = 'sold' WHERE id = '$id_produk'");
    
    // 2. (Opsional) Simpan ke tabel pesanan jika kamu mau membuat riwayat belanja
    
    echo "<script>alert('Pesanan berhasil dibuat! Admin akan segera menghubungi Anda melalui WhatsApp.'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Konfirmasi Pembelian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">
    <div class="max-w-xl mx-auto bg-gray-800 p-8 rounded-3xl border border-gray-700 shadow-2xl">
        <h2 class="text-3xl font-black mb-6 italic text-blue-400 uppercase">Checkout</h2>
        
        <div class="bg-gray-900 p-5 rounded-2xl mb-6 border border-gray-700">
            <p class="text-gray-500 text-xs font-bold uppercase mb-2">Item yang dibeli:</p>
            <h3 class="font-bold text-xl"><?= $item['judul'] ?></h3>
            <p class="text-blue-400 font-black text-2xl mt-1">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
        </div>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Nomor WhatsApp Aktif</label>
                <input type="text" placeholder="Contoh: 08123456789" class="w-full p-4 rounded-xl bg-gray-700 border border-gray-600 outline-none focus:border-blue-500" required>
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-2">Catatan untuk Admin (Opsional)</label>
                <textarea name="catatan" rows="3" class="w-full p-4 rounded-xl bg-gray-700 border border-gray-600 outline-none focus:border-blue-500" placeholder="Contoh: Tolong respon cepat gan..."></textarea>
            </div>

            <div class="p-4 bg-blue-900/20 border border-blue-900/50 rounded-xl text-xs text-blue-300 leading-relaxed italic">
                *Dengan mengklik konfirmasi, status akun akan berubah menjadi <b>TERJUAL</b>. Silakan selesaikan pembayaran melalui instruksi Admin setelah ini.
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" name="konfirmasi" class="flex-1 bg-blue-600 hover:bg-blue-700 p-4 rounded-xl font-black text-lg transition">
                    Konfirmasi Beli
                </button>
                <a href="product_detail.php?id=<?= $id_produk ?>" class="bg-gray-700 px-6 flex items-center rounded-xl font-bold">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>