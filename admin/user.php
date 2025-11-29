<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Tables</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
        include 'nav.php';
        ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php
                include 'topbar.php';
                ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tables</h1>
                    <!-- Modal -->
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fa-solid fa-plus"></i>Tambahkan Data
                    </button>

                    <!-- Modal -->
                    <!-- Modal untuk Tambah Kendaraan -->
                    <!-- SweetAlert2 -->
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            if (localStorage.getItem('user_added') === 'true') {
                                Swal.fire({
                                    title: "Berhasil!",
                                    text: "User berhasil ditambahkan!",
                                    icon: "success",
                                    confirmButtonText: "OK"
                                });
                                localStorage.removeItem('user_added');
                            } else if (localStorage.getItem('user_exists') === 'true') {
                                Swal.fire({
                                    title: "Gagal!",
                                    text: "Username sudah digunakan!",
                                    icon: "warning",
                                    confirmButtonText: "OK"
                                });
                                localStorage.removeItem('user_exists');
                            } else if (localStorage.getItem('user_failed') === 'true') {
                                Swal.fire({
                                    title: "Gagal!",
                                    text: "Terjadi kesalahan saat menambahkan user.",
                                    icon: "error",
                                    confirmButtonText: "Coba Lagi"
                                });
                                localStorage.removeItem('user_failed');
                            }
                        });
                    </script>

                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="proses/tambah_user.php" method="POST">
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" name="nama" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" name="username" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" name="password" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="role" class="form-label">Role</label>
                                            <select class="form-control" name="role" required>
                                                <option value="admin">Admin</option>
                                                <option value="user">User</option>
                                            </select>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Tambah User</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4 mt-3">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <?php
                                include '../includes/db.php';

                                $query = "SELECT * FROM user";
                                $result = $conn->query($query);
                                ?>

                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <th>Role</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        include '../includes/db.php';
                                        $query = "SELECT * FROM user";
                                        $result = $conn->query($query);

                                        while ($row = $result->fetch_assoc()) { ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                                <td><?= htmlspecialchars($row['username']); ?></td>
                                                <td>******</td> <!-- Jangan tampilkan password -->
                                                <td><?= htmlspecialchars($row['role']); ?></td>
                                                <td>
                                                    <!-- Tombol untuk membuka modal -->
                                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id']; ?>">
                                                        Edit
                                                    </button>
                                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id']; ?>">
                                                        Hapus
                                                    </button>
                                                    <!-- Modal Konfirmasi Hapus -->
                                                    <!-- SweetAlert2 -->
                                                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                                                    <script>
                                                        document.addEventListener("DOMContentLoaded", function() {
                                                            if (localStorage.getItem('user_deleted') === 'true') {
                                                                Swal.fire({
                                                                    title: "Berhasil!",
                                                                    text: "User berhasil dihapus!",
                                                                    icon: "success",
                                                                    confirmButtonText: "OK"
                                                                });
                                                                localStorage.removeItem('user_deleted');
                                                            } else if (localStorage.getItem('user_delete_failed') === 'true') {
                                                                Swal.fire({
                                                                    title: "Gagal!",
                                                                    text: "Terjadi kesalahan saat menghapus user.",
                                                                    icon: "error",
                                                                    confirmButtonText: "Coba Lagi"
                                                                });
                                                                localStorage.removeItem('user_delete_failed');
                                                            }
                                                        });
                                                    </script>

                                                    <div class="modal fade" id="deleteModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="deleteModalLabel<?= $row['id']; ?>">Konfirmasi Hapus</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    Apakah Anda yakin ingin menghapus user <strong><?= htmlspecialchars($row['nama']); ?></strong>?
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <a href="proses/hapus_user.php?id=<?= $row['id']; ?>" class="btn btn-danger">Hapus</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </td>
                                            </tr>

                                            <!-- Modal Edit User (Diletakkan di dalam while agar tiap user punya modal) -->
                                            <!-- SweetAlert2 -->
                                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                                            <script>
                                                document.addEventListener("DOMContentLoaded", function() {
                                                    if (localStorage.getItem('user_updated') === 'true') {
                                                        Swal.fire({
                                                            title: "Berhasil!",
                                                            text: "User berhasil diperbarui!",
                                                            icon: "success",
                                                            confirmButtonText: "OK"
                                                        });
                                                        localStorage.removeItem('user_updated');
                                                    } else if (localStorage.getItem('user_update_failed') === 'true') {
                                                        Swal.fire({
                                                            title: "Gagal!",
                                                            text: "Terjadi kesalahan saat memperbarui user.",
                                                            icon: "error",
                                                            confirmButtonText: "Coba Lagi"
                                                        });
                                                        localStorage.removeItem('user_update_failed');
                                                    }
                                                });
                                            </script>

                                            <div class="modal fade" id="editModal<?= $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['id']; ?>" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel<?= $row['id']; ?>">Edit User</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="proses/edit_user.php" method="POST">
                                                                <input type="hidden" name="id" value="<?= $row['id']; ?>">

                                                                <div class="mb-3">
                                                                    <label for="nama" class="form-label">Nama</label>
                                                                    <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($row['nama']); ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Username</label>
                                                                    <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($row['username']); ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="password" class="form-label">Password (Kosongkan jika tidak diubah)</label>
                                                                    <input type="password" class="form-control" name="password">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="role" class="form-label">Role</label>
                                                                    <select class="form-control" name="role">
                                                                        <option value="admin" <?= ($row['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                                                        <option value="user" <?= ($row['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                                                                    </select>
                                                                </div>

                                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </tbody>
                                </table>

                                <?php $conn->close(); ?>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>

</html>