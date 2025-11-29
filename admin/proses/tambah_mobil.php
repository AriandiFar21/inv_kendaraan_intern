<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include '../../includes/db.php';

    $nama_mobil = $_POST['nama_mobil'];
    $plat_mobil = $_POST['plat_mobil'];
    $jenis_mobil = $_POST['jenis_mobil'];

    $target_dir = "../foto/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $photo_1 = $target_dir . basename($_FILES["photo_1"]["name"]);
    $photo_2 = $target_dir . basename($_FILES["photo_2"]["name"]);
    $photo_3 = $target_dir . basename($_FILES["photo_3"]["name"]);

    move_uploaded_file($_FILES["photo_1"]["tmp_name"], $photo_1);
    move_uploaded_file($_FILES["photo_2"]["tmp_name"], $photo_2);
    move_uploaded_file($_FILES["photo_3"]["tmp_name"], $photo_3);

    $query = "INSERT INTO mobil (nama_mobil, plat_mobil, jenis_mobil, photo_1, photo_2, photo_3) 
              VALUES ('$nama_mobil', '$plat_mobil', '$jenis_mobil', '$photo_1', '$photo_2', '$photo_3')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            localStorage.setItem('add_success', 'true');
            window.location.href='../charts.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('add_failed', 'true');
            window.location.href='../charts.php';
        </script>";
    }
}
