<?php
include '../../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    // $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Cek apakah username sudah ada
    $query_check = "SELECT * FROM user WHERE username = ?";
    $stmt_check = $conn->prepare($query_check);
    $stmt_check->bind_param("s", $username);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        echo "<script>
            localStorage.setItem('user_exists', 'true');
            window.location.href='../user.php';
        </script>";
        exit();
    }

    // Insert data user
    $query = "INSERT INTO user (nama, username, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $nama, $username, $password, $role);

    if ($stmt->execute()) {
        echo "<script>
            localStorage.setItem('user_added', 'true');
            window.location.href='../user.php';
        </script>";
    } else {
        echo "<script>
            localStorage.setItem('user_failed', 'true');
            window.location.href='../user.php';
        </script>";
    }

    $stmt->close();
    $stmt_check->close();
    $conn->close();
} else {
    header("Location: ../user.php");
    exit();
}
