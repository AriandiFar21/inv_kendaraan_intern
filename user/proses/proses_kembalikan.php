<?php
session_start();
require __DIR__ . '/../../vendor/autoload.php';
include '../../includes/db.php';

use Intervention\Image\ImageManagerStatic as Image;

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Anda belum login!";
    header("Location: ../login.php");
    exit();
}

$id_user = intval($_SESSION['user_id']);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'], $_POST['bukti_pengembalian'])) {
    $id_mobil = intval($_POST['id']);
    $bukti_pengembalian = trim($_POST['bukti_pengembalian']); // Data Base64

    if (empty($bukti_pengembalian)) {
        $_SESSION['error'] = "Harap ambil foto sebelum mengembalikan!";
        header("Location: ../car.php");
        exit();
    }

    // 1️⃣ **Cek apakah user benar-benar meminjam kendaraan ini**
    $query_check = "SELECT id FROM peminjaman 
                    WHERE id_mobil = ? AND id_user = ? AND status_peminjaman = 'dipinjam' 
                    ORDER BY tanggal_pinjam DESC LIMIT 1";
    $stmt_check = mysqli_prepare($conn, $query_check);
    mysqli_stmt_bind_param($stmt_check, "ii", $id_mobil, $id_user);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);

    if (!$result_check || mysqli_num_rows($result_check) == 0) {
        $_SESSION['error'] = "Anda tidak memiliki kendaraan ini untuk dikembalikan!";
        header("Location: ../car.php");
        exit();
    }

    // Ambil ID peminjaman
    $row = mysqli_fetch_assoc($result_check);
    $id_peminjaman = $row['id'];

    // 2️⃣ **Proses & Simpan Bukti Pengembalian**
    $folderPath = "../../admin/bukti_pengembalian/";
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    // Decode Base64 ke gambar
    $image_base64 = base64_decode($bukti_pengembalian);
    if ($image_base64 === false) {
        $_SESSION['error'] = "Format gambar tidak valid!";
        header("Location: ../car.php");
        exit();
    }

    // Simpan gambar dengan nama unik
    $fileName = uniqid("bukti_") . ".jpg";
    $filePath = $folderPath . $fileName;
    file_put_contents($filePath, $image_base64);

    // Kompres gambar menggunakan Intervention Image
    $image = Image::make($filePath)->encode('jpg', 75);
    $image->save($filePath);

    // 3️⃣ **Update status peminjaman**
    $query_peminjaman = "UPDATE peminjaman 
                        SET status_peminjaman = 'dikembalikan', 
                            tgl_pengembalian = NOW(), 
                            bukti_pengembalian = ? 
                        WHERE id = ?";
    $stmt_peminjaman = mysqli_prepare($conn, $query_peminjaman);
    mysqli_stmt_bind_param($stmt_peminjaman, "si", $fileName, $id_peminjaman);

    // 4️⃣ **Update status mobil menjadi 'tersedia'**
    $query_mobil_update = "UPDATE mobil SET status_mobil = 'tersedia' WHERE id = ?";
    $stmt_mobil_update = mysqli_prepare($conn, $query_mobil_update);
    mysqli_stmt_bind_param($stmt_mobil_update, "i", $id_mobil);

    if (mysqli_stmt_execute($stmt_peminjaman) && mysqli_stmt_execute($stmt_mobil_update)) {
        $_SESSION['success'] = "Kendaraan berhasil dikembalikan dan status mobil diperbarui!";
    } else {
        $_SESSION['error'] = "Gagal memperbarui data: " . mysqli_error($conn);
        error_log("Query error: " . mysqli_error($conn));
    }

    header("Location: ../car.php");
    exit();
} else {
    $_SESSION['error'] = "Akses tidak valid!";
    header("Location: ../car.php");
    exit();
}
?>
