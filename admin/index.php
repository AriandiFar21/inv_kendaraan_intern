<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (localStorage.getItem('login_success') === 'true') {
            let role = localStorage.getItem('role');
            Swal.fire({
                title: "Login Berhasil!",
                text: "Selamat datang, " + (role === 'admin' ? "Admin!" : "User!"),
                icon: "success",
                confirmButtonText: "OK"
            });

            // Hapus tanda login_success setelah alert muncul
            localStorage.removeItem('login_success');
            localStorage.removeItem('role');
        }
    });
</script>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php
        include 'nav.php';
        ?>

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
                    <!-- <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div> -->

                    <!-- Content Row -->
                    <div class="row">

                        <?php
                        include '../includes/db.php';

                        // Hitung jumlah user
                        $query_user = "SELECT COUNT(*) AS total_user FROM user";
                        $result_user = mysqli_query($conn, $query_user);
                        $data_user = mysqli_fetch_assoc($result_user);
                        $total_user = $data_user['total_user'];

                        // Hitung total kendaraan
                        $query_kendaraan = "SELECT COUNT(*) AS total_kendaraan FROM mobil";
                        $result_kendaraan = mysqli_query($conn, $query_kendaraan);
                        $data_kendaraan = mysqli_fetch_assoc($result_kendaraan);
                        $total_kendaraan = $data_kendaraan['total_kendaraan'];

                        // Hitung kendaraan yang sedang dipinjam
                        $query_dipinjam = "SELECT COUNT(*) AS kendaraan_dipinjam FROM mobil WHERE status_mobil = 'dipinjam'";
                        $result_dipinjam = mysqli_query($conn, $query_dipinjam);
                        $data_dipinjam = mysqli_fetch_assoc($result_dipinjam);
                        $kendaraan_dipinjam = $data_dipinjam['kendaraan_dipinjam'];

                        // Hitung kendaraan yang tersedia
                        $query_tersedia = "SELECT COUNT(*) AS kendaraan_tersedia FROM mobil WHERE status_mobil = 'tersedia'";
                        $result_tersedia = mysqli_query($conn, $query_tersedia);
                        $data_tersedia = mysqli_fetch_assoc($result_tersedia);
                        $kendaraan_tersedia = $data_tersedia['kendaraan_tersedia'];
                        ?>


                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Daftar User</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_user; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Kendaraan</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_kendaraan; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kendaraan di pinjam
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $kendaraan_dipinjam; ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                kendaraan tersedia</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $kendaraan_tersedia; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    include '../includes/db.php';

                    // Query untuk mengambil 7 data terbaru dari tabel user, peminjaman, dan mobil
                    $query = "SELECT u.nama AS nama_peminjaman, m.nama_mobil AS mobil_dipinjam, 
                 p.tanggal_pinjam, p.tgl_pengembalian, p.status_peminjaman
                FROM peminjaman p
                JOIN user u ON p.id_user = u.id
                JOIN mobil m ON p.id_mobil = m.id
                ORDER BY p.tanggal_pinjam DESC 
                LIMIT 7"; // Membatasi hanya 7 data terbaru

                    // Eksekusi query
                    $result = mysqli_query($conn, $query);
                    ?>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Daftar User (Terbaru)</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nama Peminjaman</th>
                                            <th>Mobil Dipinjam</th>
                                            <th>Jam Pinjam</th>
                                            <th>Jam Dikembalikan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Nama Peminjaman</th>
                                            <th>Mobil Dipinjam</th>
                                            <th>Jam Pinjam</th>
                                            <th>Jam Dikembalikan</th>
                                            <th>Status</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php
                                        if ($result) {
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo '<tr>';
                                                    echo '<td>' . htmlspecialchars($row['nama_peminjaman']) . '</td>';
                                                    echo '<td>' . htmlspecialchars($row['mobil_dipinjam']) . '</td>';
                                                    echo '<td>' . htmlspecialchars($row['tanggal_pinjam']) . '</td>';
                                                    echo '<td>' . ($row['tgl_pengembalian'] ? htmlspecialchars($row['tgl_pengembalian']) : '-') . '</td>';
                                                    echo '<td>' . htmlspecialchars($row['status_peminjaman']) . '</td>';
                                                    echo '</tr>';
                                                }
                                            } else {
                                                echo '<tr><td colspan="5">Tidak ada data peminjaman.</td></tr>';
                                            }
                                        } else {
                                            echo '<tr><td colspan="5">Error: ' . mysqli_error($conn) . '</td></tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <a href="tables.php">Lihat Data Lengkap</a>

                        </div>
                    </div>



                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php
            include 'footer.php';
            ?>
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
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>


</html>