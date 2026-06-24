<?php
session_start();
include '../config.php';

// CEK PROTEKSI: Jika bukan admin, tendang keluar
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak! Anda bukan Admin.'); window.location='../login.php';</script>";
    exit();
}

// Logika Verifikasi (Terima Seller)
if (isset($_GET['aksi']) && $_GET['aksi'] == 'terima') {
    $id_req = $_GET['id'];
    $u_id = $_GET['user_id'];
    $tgl_akhir = date('Y-m-d H:i:s', strtotime('+30 days'));

    mysqli_query($conn, "UPDATE topup_requests SET status = 'success' WHERE id = '$id_req'");
    mysqli_query($conn, "UPDATE users SET role = 'seller', is_seller = 1, subscription_until = '$tgl_akhir' WHERE id = '$u_id'");
    
    echo "<script>alert('Berhasil Verifikasi!'); window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white p-10">
    <div class="flex justify-between items-center mb-10">
        <h1 class="text-3xl font-bold text-blue-400">Verifikasi Seller</h1>
        <a href="../logout.php" class="bg-red-600 px-4 py-2 rounded">Logout</a>
    </div>

    <div class="bg-gray-800 rounded-lg border border-gray-700">
        <table class="w-full text-left">
            <thead class="bg-gray-700">
                <tr>
                    <th class="p-4">Username</th>
                    <th class="p-4">Bukti</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT tr.*, u.username FROM topup_requests tr JOIN users u ON tr.user_id = u.id WHERE tr.status = 'pending'");
                while($row = mysqli_fetch_assoc($res)): ?>
                <tr class="border-t border-gray-700">
                    <td class="p-4"><?= $row['username']; ?></td>
                    <td class="p-4"><a href="../assets/img/bukti/<?= $row['bukti_transfer']; ?>" target="_blank" class="text-blue-400">Lihat Foto</a></td>
                    <td class="p-4">
                        <a href="?aksi=terima&id=<?= $row['id']; ?>&user_id=<?= $row['user_id']; ?>" class="bg-green-600 px-4 py-1 rounded">Terima</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>