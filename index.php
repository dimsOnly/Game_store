<?php 
session_start(); 
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - Marketplace Akun Terpercaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

    <!-- NAVBAR -->
    <nav class="p-5 bg-gray-800 flex justify-between items-center shadow-lg sticky top-0 z-50 border-b border-gray-700">
        <h1 class="text-2xl font-bold text-blue-400 italic tracking-tighter">GameStore</h1>
        
        <div class="flex items-center">
            <?php if(isset($_SESSION['username'])): ?>
                <!-- Link ke Profil -->
                <a href="profile.php" class="mr-4 text-gray-300 text-sm hover:text-blue-400 transition italic">
                    Halo, <b class="text-white text-base not-italic underline decoration-blue-500 underline-offset-4"><?php echo $_SESSION['username']; ?></b>
                </a>

                <?php if($_SESSION['role'] == 'customer'): ?>
                    <a href="become_seller.php" class="bg-blue-600 px-4 py-2 rounded-lg text-sm font-bold mr-2 hover:bg-blue-700 transition">Mulai Jual</a>
                <?php endif; ?>

                <?php if($_SESSION['role'] == 'seller'): ?>
                    <a href="seller_dashboard.php" class="bg-green-600 px-4 py-2 rounded-lg text-sm font-bold mr-2 hover:bg-green-700 transition">Dashboard</a>
                <?php endif; ?>

                <a href="logout.php" class="bg-red-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-700 transition">Logout</a>
            <?php else: ?>
                <a href="login.php" class="px-4 text-sm hover:text-blue-400 transition font-bold">Login</a>
                <a href="register.php" class="bg-blue-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-900/20">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- SEARCH & CATEGORY SECTION -->
    <div class="max-w-7xl mx-auto px-5 mt-10">
        <form method="GET" action="index.php" class="flex gap-2 mb-6">
            <input type="text" name="cari" placeholder="Cari akun (Mythic, Skin, Rank...)" 
                   value="<?= @$_GET['cari'] ?>" 
                   class="flex-1 p-4 rounded-xl bg-gray-800 border border-gray-700 outline-none focus:border-blue-500 transition shadow-inner">
            <button type="submit" class="bg-blue-600 px-8 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-900/20">Cari</button>
        </form>

        <!-- Filter Kategori -->
        <div class="flex gap-3 overflow-x-auto pb-4 no-scrollbar">
            <a href="index.php" class="bg-gray-800 px-6 py-2 rounded-full border border-gray-700 hover:border-blue-500 transition whitespace-nowrap text-sm font-bold">Semua</a>
            <a href="?kat=Mobile Legends" class="bg-gray-800 px-6 py-2 rounded-full border border-gray-700 hover:border-blue-500 transition whitespace-nowrap text-sm font-bold">Mobile Legends</a>
            <a href="?kat=Free Fire" class="bg-gray-800 px-6 py-2 rounded-full border border-gray-700 hover:border-blue-500 transition whitespace-nowrap text-sm font-bold">Free Fire</a>
            <a href="?kat=PUBG Mobile" class="bg-gray-800 px-6 py-2 rounded-full border border-gray-700 hover:border-blue-500 transition whitespace-nowrap text-sm font-bold">PUBG Mobile</a>
            <a href="?kat=Genshin Impact" class="bg-gray-800 px-6 py-2 rounded-full border border-gray-700 hover:border-blue-500 transition whitespace-nowrap text-sm font-bold">Genshin Impact</a>
        </div>
    </div>

    <!-- KATALOG UTAMA -->
    <div class="max-w-7xl mx-auto px-5 py-8">
        <h2 class="text-xl font-bold mb-8 text-gray-400 uppercase tracking-widest border-l-4 border-blue-500 pl-4">
            <?= isset($_GET['kat']) ? $_GET['kat'] : (isset($_GET['cari']) ? "Hasil Pencarian: ".$_GET['cari'] : "Katalog Terbaru") ?>
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php
            $where = "WHERE p.status = 'active'";
            if (isset($_GET['cari'])) {
                $c = mysqli_real_escape_string($conn, $_GET['cari']);
                $where .= " AND (p.judul LIKE '%$c%' OR p.deskripsi LIKE '%$c%')";
            }
            if (isset($_GET['kat'])) {
                $k = mysqli_real_escape_string($conn, $_GET['kat']);
                $where .= " AND p.kategori = '$k'";
            }

            $sql = "SELECT p.*, pi.image_name FROM products p 
                    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_thumbnail = 1 
                    $where ORDER BY p.created_at DESC";
            
            $res = mysqli_query($conn, $sql);
            if(mysqli_num_rows($res) > 0):
                while($row = mysqli_fetch_assoc($res)):
            ?>
            <div class="bg-gray-800 rounded-2xl border border-gray-700 overflow-hidden shadow-xl group hover:border-blue-500 transition-all duration-300">
                <div class="h-48 overflow-hidden relative">
                    <img src="assets/img/products/<?= $row['image_name']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute top-3 left-3 bg-blue-600/90 backdrop-blur-sm text-[10px] font-black px-2 py-1 rounded-md uppercase">
                        <?= $row['kategori']; ?>
                    </div>
                </div>
                <div class="p-5">
                    <h4 class="font-bold text-lg mb-2 truncate text-white"><?= $row['judul']; ?></h4>
                    <p class="text-blue-400 font-black text-xl mb-4">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
                    <a href="product_detail.php?id=<?= $row['id']; ?>" class="block w-full text-center bg-blue-600 hover:bg-blue-700 py-3 rounded-xl font-bold transition shadow-lg shadow-blue-900/20">Detail Akun</a>
                </div>
            </div>
            <?php 
                endwhile; 
            else:
                echo "<div class='col-span-full text-center py-20 text-gray-500 font-bold italic'>Belum ada akun di kategori ini.</div>";
            endif;
            ?>
        </div>
    </div>

    <footer class="mt-20 p-10 bg-gray-800 text-center text-gray-500 text-sm border-t border-gray-700">
        &copy; 2026 GameStore Marketplace 
    </footer>

</body>
</html>