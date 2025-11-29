<?php
include '../../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama_mobil = $_POST['nama_mobil'];
    $plat_mobil = $_POST['plat_mobil'];
    $jenis_mobil = $_POST['jenis_mobil'];
    $status_mobil = $_POST['status_mobil'];

    // Ambil data foto lama dari database
    $query = "SELECT photo_1, photo_2, photo_3 FROM mobil WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    $photo_1 = $row['photo_1'];
    $photo_2 = $row['photo_2'];
    $photo_3 = $row['photo_3'];
    $target_dir = "../foto/";

    // Cek dan update foto jika diunggah yang baru
    if (!empty($_FILES["photo_1"]["name"])) {
        $photo_1 = $target_dir . basename($_FILES["photo_1"]["name"]);
        move_uploaded_file($_FILES["photo_1"]["tmp_name"], $photo_1);
    }
    if (!empty($_FILES["photo_2"]["name"])) {
        $photo_2 = $target_dir . basename($_FILES["photo_2"]["name"]);
        move_uploaded_file($_FILES["photo_2"]["tmp_name"], $photo_2);
    }
    if (!empty($_FILES["photo_3"]["name"])) {
        $photo_3 = $target_dir . basename($_FILES["photo_3"]["name"]);
        move_uploaded_file($_FILES["photo_3"]["tmp_name"], $photo_3);
    }

    // Update data di database
    $update_query = "UPDATE mobil SET 
                        nama_mobil='$nama_mobil', 
                        plat_mobil='$plat_mobil', 
                        jenis_mobil='$jenis_mobil', 
                        status_mobil='$status_mobil',
                        photo_1='$photo_1',
                        photo_2='$photo_2',
                        photo_3='$photo_3'
                    WHERE id='$id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>
            localStorage.setItem('edit_success', 'true');
            window.location.href='../charts.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('edit_failed', 'true');
            window.location.href='../charts.php';
        </script>";
    }
}
