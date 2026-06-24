<?php
session_start();
include 'config.php';

// Proteksi: Harus login untuk melihat profil
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user terbaru dari database
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

    <!-- NAVBAR -->
    <nav class="p-5 bg-gray-800 shadow-lg mb-10">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-blue-400">GameStore</a>
            <a href="index.php" class="text-gray-400 hover:text-white">← Kembali</a>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto p-5">
        <div class="bg-gray-800 rounded-3xl border border-gray-700 overflow-hidden shadow-2xl">
            <!-- Header Profil -->
            <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-700"></div>
            
            <div class="px-8 pb-8">
                <div class="relative flex justify-between items-end -mt-12 mb-6">
                    <div class="p-2 bg-gray-900 rounded-2xl border-4 border-gray-800">
                        <!-- Avatar Inisial -->
                        <div class="w-24 h-24 bg-blue-500 rounded-xl flex items-center justify-center text-4xl font-black uppercase">
                            <?= substr($user['username'], 0, 1); ?>
                        </div>
                    </div>
                    <div class="pb-2">
                        <span class="px-4 py-1 bg-blue-900 text-blue-300 rounded-full text-sm font-bold uppercase tracking-widest">
                            <?= $user['role']; ?>
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Info Dasar -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-gray-500 text-sm mb-1">Username</label>
                            <p class="text-xl font-bold">@<?= $user['username']; ?></p>
                        </div>
                        <div>
                            <label class="block text-gray-500 text-sm mb-1">Status Akun</label>
                            <p class="text-lg text-green-400 font-semibold italic">Aktif</p>
                        </div>
                        <div>
                            <label class="block text-gray-500 text-sm mb-1">Terdaftar Sejak</label>
                            <p class="text-gray-300"><?= date('d F Y', strtotime($user['created_at'] ?? '2026-01-01')); ?></p>
                        </div>
                    </div>

                    <!-- Statistik / Info Tambahan -->
                    <div class="bg-gray-900 p-6 rounded-2xl border border-gray-700">
                        <h3 class="text-gray-400 font-bold mb-4 uppercase text-xs tracking-widest">Aktivitas Akun</h3>
                        <div class="space-y-4">
                            <?php if($user['role'] == 'seller'): ?>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400 text-sm">Produk Dijual</span>
                                    <?php 
                                    $jml = mysqli_query($conn, "SELECT count(*) as total FROM products WHERE seller_id = '$user_id'");
                                    $total = mysqli_fetch_assoc($jml);
                                    ?>
                                    <span class="font-bold text-blue-400"><?= $total['total']; ?> Akun</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400 text-sm">Status Seller</span>
                                    <span class="text-xs bg-green-900 text-green-400 px-2 py-1 rounded font-bold">TERVERIFIKASI</span>
                                </div>
                            <?php else: ?>
                                <p class="text-gray-500 text-sm italic">Kamu belum terdaftar sebagai Seller.</p>
                                <a href="become_seller.php" class="block mt-2 text-blue-400 text-sm font-bold hover:underline">Daftar Seller Sekarang →</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-gray-700 flex gap-4">
                    <button onclick="alert('Fitur edit profil sedang dikembangkan!')" class="bg-gray-700 hover:bg-gray-600 px-6 py-2 rounded-lg font-bold transition">
                        Edit Profil
                    </button>
                    <a href="logout.php" class="bg-red-900/30 hover:bg-red-900/50 text-red-500 px-6 py-2 rounded-lg font-bold transition">
                        Keluar Akun
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>