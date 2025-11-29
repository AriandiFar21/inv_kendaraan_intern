<?php
include '../../includes/db.php';

if (isset($_POST['id']) && isset($_POST['photo_column'])) {
    $id = $_POST['id'];
    $photo_column = $_POST['photo_column'];

    // Ambil nama file dari database
    $query = "SELECT $photo_column FROM mobil WHERE id='$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row && !empty($row[$photo_column])) {
        $foto_path = "../foto/" . basename($row[$photo_column]);

        // Hapus file dari folder
        if (file_exists($foto_path)) {
            unlink($foto_path);
        }

        // Update database: set kolom foto menjadi NULL
        $update_query = "UPDATE mobil SET $photo_column=NULL WHERE id='$id'";
        mysqli_query($conn, $update_query);
    }

    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
