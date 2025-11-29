<?php
include '../../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file gambar sebelum menghapus data
    $query = "SELECT photo_1, photo_2, photo_3 FROM mobil WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    // Hapus file gambar dari folder "foto"
    if ($row) {
        $foto_dir = "../foto/";
        if (file_exists($foto_dir . basename($row['photo_1']))) {
            unlink($foto_dir . basename($row['photo_1']));
        }
        if (file_exists($foto_dir . basename($row['photo_2']))) {
            unlink($foto_dir . basename($row['photo_2']));
        }
        if (file_exists($foto_dir . basename($row['photo_3']))) {
            unlink($foto_dir . basename($row['photo_3']));
        }
    }

    // Hapus data kendaraan dari database
    $delete_query = "DELETE FROM mobil WHERE id = '$id'";

    if (mysqli_query($conn, $delete_query)) {
        echo "<script>
            localStorage.setItem('delete_success', 'true');
            window.location.href='../charts.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('delete_failed', 'true');
            window.location.href='../charts.php';
        </script>";
    }
}
