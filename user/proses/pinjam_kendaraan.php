<?php
session_start();
include '../../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        localStorage.setItem('login_required', 'true');
        window.location.href='../login.php';
    </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_mobil'], $_POST['alasan_peminjaman'])) {
    $id_mobil = $_POST['id_mobil'];
    $id_user = $_SESSION['user_id']; // Mengambil ID user yang login
    $alasan_peminjaman = mysqli_real_escape_string($conn, $_POST['alasan_peminjaman']); // Mencegah SQL Injection

    // Cek apakah user sudah meminjam kendaraan yang belum dikembalikan
    $cek_pinjaman = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_user = '$id_user' AND status_peminjaman = 'dipinjam'");
    if (mysqli_num_rows($cek_pinjaman) > 0) {
        echo "<script>
            localStorage.setItem('masih_meminjam', 'true');
            window.location.href='../car.php';
        </script>";
        exit();
    }

    // Cek apakah kendaraan tersedia untuk dipinjam
    $cek_mobil = mysqli_query($conn, "SELECT * FROM mobil WHERE id = '$id_mobil' AND status_mobil = 'tersedia'");
    if (mysqli_num_rows($cek_mobil) == 0) {
        echo "<script>
            localStorage.setItem('mobil_tidak_tersedia', 'true');
            window.location.href='../car.php';
        </script>";
        exit();
    }

    // Insert ke tabel peminjaman dengan alasan peminjaman
    $query_pinjam = "INSERT INTO peminjaman (id_mobil, id_user, tanggal_pinjam, status_peminjaman, alasan_peminjaman) 
                     VALUES ('$id_mobil', '$id_user', NOW(), 'dipinjam', '$alasan_peminjaman')";
    $update_mobil = "UPDATE mobil SET status_mobil = 'dipinjam' WHERE id = '$id_mobil'";

    if (mysqli_query($conn, $query_pinjam) && mysqli_query($conn, $update_mobil)) {
        echo "<script>
            localStorage.setItem('peminjaman_berhasil', 'true');
            window.location.href='../car.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('peminjaman_gagal', 'true');
            window.history.back();
        </script>";
    }
} else {
    echo "<script>
        localStorage.setItem('id_kendaraan_tidak_ditemukan', 'true');
        window.history.back();
    </script>";
}
