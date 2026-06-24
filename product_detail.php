<?php 
session_start(); 
include 'config.php';

$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

$sql = "SELECT p.*, pi.image_name, u.username 
        FROM products p 
        LEFT JOIN product_images pi ON p.id = pi.product_id 
        JOIN users u ON p.seller_id = u.id 
        WHERE p.id = '$id'";

$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

// Persiapan Link WhatsApp
$pesan_wa = "Halo Gan, saya minat dengan akun ini:%0A%0A" . 
            "*Judul:* " . $data['judul'] . "%0A" .
            "*Harga:* Rp " . number_format($data['harga'], 0, ',', '.') . "%0A" .
            "*Link:* http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $data['judul']; ?> - GameStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white">

    <nav class="p-5 bg-gray-800 shadow-lg sticky top-0 z-50 border-b border-gray-700">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-blue-400 italic">GameStore</a>
            <a href="index.php" class="text-gray-400 hover:text-white flex items-center gap-2 transition text-sm">← Kembali</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto mt-10 p-5">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <div class="relative">
                <div class="rounded-3xl overflow-hidden border-4 border-gray-800 shadow-2xl <?= $data['status'] == 'sold' ? 'grayscale opacity-50' : '' ?>">
                    <img src="assets/img/products/<?php echo $data['image_name']; ?>" class="w-full h-auto object-cover">
                </div>
                
                <!-- Overlay Sold Out -->
                <?php if($data['status'] == 'sold'): ?>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-red-600 text-white font-black text-4xl px-10 py-5 rounded-xl rotate-12 border-8 border-white shadow-2xl">
                        SOLD OUT
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="bg-gray-800 p-10 rounded-3xl border border-gray-700 shadow-2xl relative">
                <h1 class="text-4xl font-black mb-4"><?php echo $data['judul']; ?></h1>
                
                <?php if($data['status'] == 'active'): ?>
                    <p class="text-blue-500 text-5xl font-black mb-8">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></p>
                    
                    <div class="space-y-4">
                        <a href="https://wa.me/628123456789?text=<?= $pesan_wa ?>" target="_blank"
                           class="flex items-center justify-center gap-3 w-full bg-green-600 hover:bg-green-700 py-5 rounded-2xl font-black text-xl transition-all">
                            Hubungi Penjual
                        </a>
                        <a href="checkout.php?id=<?= $data['id'] ?>" 
                           class="block text-center w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-2xl font-bold transition">
                            Beli Sekarang (Rekber)
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-red-500 text-3xl font-black mb-8 uppercase tracking-tighter italic">Produk Ini Sudah Terjual</p>
                    <div class="p-5 bg-gray-900 rounded-2xl border border-red-900/30 text-gray-500 text-center font-bold">
                        Maaf, akun ini sudah laku dan tidak tersedia lagi untuk dipesan.
                    </div>
                    <a href="index.php" class="block mt-5 text-center text-blue-400 font-bold hover:underline">Cari Akun Lainnya →</a>
                <?php endif; ?>

                <div class="mt-10 pt-8 border-t border-gray-700">
                    <h3 class="text-xs font-black text-gray-500 uppercase mb-4">Deskripsi</h3>
                    <p class="text-gray-400 leading-relaxed"><?php echo $data['deskripsi']; ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>