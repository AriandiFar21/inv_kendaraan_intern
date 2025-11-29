<?php
include '../../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    // Cek apakah password diubah
    if (!empty($_POST['password'])) {
        $password = $_POST['password']; // Simpan password tanpa hashing
        $query = "UPDATE user SET nama=?, username=?, password=?, role=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssi", $nama, $username, $password, $role, $id);
    } else {
        $query = "UPDATE user SET nama=?, username=?, role=? WHERE id=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssi", $nama, $username, $role, $id);
    }

    if ($stmt->execute()) {
        echo "<script>
            localStorage.setItem('user_updated', 'true');
            window.location.href='../user.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('user_update_failed', 'true');
            window.location.href='../user.php';
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../user.php");
    exit();
}
