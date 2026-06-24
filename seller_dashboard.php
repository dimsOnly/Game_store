<?php
session_start();
include 'config.php';

// Proteksi: Hanya Seller yang bisa masuk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'seller') {
    echo "<script>alert('Akses Ditolak!'); window.location='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Logika Hapus Produk
if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    
    // Ambil nama file foto dulu supaya bisa dihapus dari folder assets
    $cek_foto = mysqli_query($conn, "SELECT image_name FROM product_images WHERE product_id = '$id_hapus'");
    $foto = mysqli_fetch_assoc($cek_foto);
    
    if ($foto) {
        $path = "assets/img/products/" . $foto['image_name'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data dari database
    mysqli_query($conn, "DELETE FROM products WHERE id = '$id_hapus' AND seller_id = '$user_id'");
    
    echo "<script>alert('Produk berhasil dihapus!'); window.location='seller_dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 p-6 border-r border-gray-700 flex flex-col shadow-xl">
        <h2 class="text-2xl font-black text-blue-500 italic mb-10 tracking-tighter">SELLER PANEL</h2>
        
        <nav class="flex-1 space-y-2">
            <a href="index.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-700 transition group">
                <span class="text-gray-400 group-hover:text-white">Beranda Toko</span>
            </a>
            <a href="add_account.php" class="flex items-center gap-3 p-3 rounded-xl bg-blue-600 font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-900/20">
                <span>+ Jual Akun Baru</span>
            </a>
            <a href="profile.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-700 transition">
                <span class="text-gray-400">Profil Saya</span>
            </a>
        </nav>

        <a href="logout.php" class="p-3 rounded-xl text-red-500 hover:bg-red-900/20 font-bold transition">
            Keluar
        </a>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-4xl font-black italic">Dashboard <span class="text-blue-500">Seller</span></h1>
                <p class="text-gray-500 mt-1">Kelola semua akun game yang kamu tawarkan di sini.</p>
            </div>
            <div class="bg-gray-800 px-6 py-3 rounded-2xl border border-gray-700 shadow-sm">
                <p class="text-xs text-gray-500 uppercase font-bold tracking-widest">Saldo Penjualan</p>
                <p class="text-xl font-black text-green-400">Rp 0</p>
            </div>
        </div>

        <!-- Tabel Produk -->
        <div class="bg-gray-800 rounded-3xl border border-gray-700 overflow-hidden shadow-2xl">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-750/50 border-b border-gray-700">
                    <tr>
                        <th class="p-6 text-gray-400 text-xs uppercase font-black">Detail Produk</th>
                        <th class="p-6 text-gray-400 text-xs uppercase font-black">Harga</th>
                        <th class="p-6 text-gray-400 text-xs uppercase font-black">Status</th>
                        <th class="p-6 text-center text-gray-400 text-xs uppercase font-black">Opsi Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php
                    $query = mysqli_query($conn, "SELECT p.*, pi.image_name 
                                                  FROM products p 
                                                  LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_thumbnail = 1 
                                                  WHERE p.seller_id = '$user_id' 
                                                  ORDER BY p.created_at DESC");

                    if (mysqli_num_rows($query) == 0): ?>
                        <tr>
                            <td colspan="4" class="p-20 text-center text-gray-600 italic">
                                Belum ada produk yang kamu upload. <br>
                                <a href="add_account.php" class="text-blue-500 underline font-bold mt-2 inline-block">Mulai Jualan Sekarang</a>
                            </td>
                        </tr>
                    <?php endif;

                    while($row = mysqli_fetch_assoc($query)): ?>
                    <tr class="hover:bg-gray-750/30 transition duration-300">
                        <td class="p-6 flex items-center gap-4">
                            <div class="w-20 h-14 rounded-lg overflow-hidden border border-gray-700">
                                <img src="assets/img/products/<?= $row['image_name']; ?>" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="font-black text-white"><?= $row['judul']; ?></p>
                                <p class="text-xs text-blue-400 font-bold uppercase"><?= $row['kategori']; ?></p>
                            </div>
                        </td>
                        <td class="p-6">
                            <p class="font-black text-lg">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                        </td>
                        <td class="p-6">
                            <?php if($row['status'] == 'active'): ?>
                                <span class="bg-green-900/30 text-green-400 text-[10px] font-black px-3 py-1 rounded-full border border-green-900/50">ACTIVE</span>
                            <?php else: ?>
                                <span class="bg-red-900/30 text-red-400 text-[10px] font-black px-3 py-1 rounded-full border border-red-900/50"><?= strtoupper($row['status']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="p-6">
                            <div class="flex justify-center gap-3">
                                <a href="product_detail.php?id=<?= $row['id']; ?>" class="p-2 bg-gray-700 hover:bg-gray-600 rounded-lg transition" title="Lihat">
                                    Lihat
                                </a>
                                <a href="edit_account.php?id=<?= $row['id']; ?>" class="p-2 bg-yellow-600/20 text-yellow-500 hover:bg-yellow-600 hover:text-white rounded-lg transition font-bold" title="Edit">
                                    Edit
                                </a>
                                <a href="?hapus=<?= $row['id']; ?>" 
                                   onclick="return confirm('Hapus permanen produk ini?')" 
                                   class="p-2 bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white rounded-lg transition font-bold" title="Hapus">
                                    Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>