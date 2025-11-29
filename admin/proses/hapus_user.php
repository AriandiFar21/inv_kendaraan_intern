<?php
include '../../includes/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus user berdasarkan ID
    $query = "DELETE FROM user WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
            localStorage.setItem('user_deleted', 'true');
            window.location.href='../user.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('user_delete_failed', 'true');
            window.location.href='../user.php';
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: ../user.php");
    exit();
}
