<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Charts</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        @media only screen and (max-width: 600px) {
            .row {
                gap: 10px;
            }

            .hapus {
                margin-top: 5px;
            }
        }
    </style>

</head>

<body id="page-top">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (localStorage.getItem('add_success') === 'true') {
                Swal.fire({
                    title: "Berhasil!",
                    text: "Data kendaraan berhasil ditambahkan!",
                    icon: "success",
                    confirmButtonText: "OK"
                });
                localStorage.removeItem('add_success');
            } else if (localStorage.getItem('add_failed') === 'true') {
                Swal.fire({
                    title: "Gagal!",
                    text: "Terjadi kesalahan saat menambahkan data.",
                    icon: "error",
                    confirmButtonText: "Coba Lagi"
                });
                localStorage.removeItem('add_failed');
            }
        });
    </script>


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

                <div class="container mt-4">
                    <!-- Modal -->
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        <i class="fa-solid fa-plus"></i>Tambahkan Data
                    </button>

                    <!-- Modal -->
                    <!-- Modal untuk Tambah Kendaraan -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Kendaraan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="proses/tambah_mobil.php" method="POST" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="vehicleName" class="form-label">Nama Kendaraan</label>
                                            <input type="text" class="form-control" name="nama_mobil" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="vehiclePlate" class="form-label">Plat Nomor</label>
                                            <input type="text" class="form-control" name="plat_mobil" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="deskripsiKendaraan" class="form-label">Deskripsi Kendaraan</label>
                                            <textarea class="form-control" name="jenis_mobil" id="deskripsiKendaraan" rows="3" required></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="vehicleImages" class="form-label">Foto Kendaraan</label>
                                            <input type="file" class="form-control" name="photo_1">
                                            <input type="file" class="form-control mt-2" name="photo_2">
                                            <input type="file" class="form-control mt-2" name="photo_3">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- End Modal -->
                    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center mt-3">
                        <?php
                        include '../includes/db.php';
                        $result = mysqli_query($conn, "SELECT * FROM mobil");
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <div class="col d-flex mt-3">
                                <div class="card h-100 w-100">
                                    <img src="foto/<?php echo basename($row['photo_1']); ?>" class="card-img-top" alt="Gambar Kendaraan">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo $row['nama_mobil']; ?></h5>
                                        <p class="card-text">Plat : <?php echo $row['plat_mobil']; ?></p>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $row['id']; ?>">
                                            Detail Kendaraan
                                        </button>
                                        <div class="modal fade" id="detailModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="detailModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" id="detailModalLabel<?php echo $row['id']; ?>">Detail Kendaraan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <!-- Foto Kendaraan (List) -->
                                                            <?php
                                                            // Ambil foto kendaraan yang tersedia
                                                            $photos = [];
                                                            if (!empty($row['photo_1'])) $photos[] = basename($row['photo_1']);
                                                            if (!empty($row['photo_2'])) $photos[] = basename($row['photo_2']);
                                                            if (!empty($row['photo_3'])) $photos[] = basename($row['photo_3']);
                                                            ?>

                                                            <?php if (!empty($photos)) : ?>
                                                                <div class="col-md-6">
                                                                    <h5 class="fw-bold">Foto Kendaraan</h5>
                                                                    <ul class="list-unstyled">
                                                                        <?php foreach ($photos as $photo) : ?>
                                                                            <li class="mb-2">
                                                                                <img src="foto/<?php echo $photo; ?>" class="img-fluid rounded shadow-sm" alt="Foto Kendaraan" style="width: 100%; aspect-ratio: 5 / 4; object-fit: cover;">
                                                                            </li>
                                                                        <?php endforeach; ?>
                                                                    </ul>
                                                                </div>
                                                            <?php endif; ?>

                                                            <!-- Detail Kendaraan -->
                                                            <div class="col-md-6">
                                                                <h4 class="fw-bold"><?php echo $row['nama_mobil']; ?></h4>
                                                                <p><i class="bi bi-car-front"></i> <strong>Plat Nomor:</strong> <?php echo $row['plat_mobil']; ?></p>
                                                                <p><i class="bi bi-info-circle"></i> <strong>Deskripsi:</strong> <?php echo $row['jenis_mobil']; ?></p>
                                                                <p><i class="bi bi-clipboard-check"></i> <strong>Status:</strong>
                                                                    <?php if ($row['status_mobil'] == 'tersedia') { ?>
                                                                        <span class="badge bg-success">Tersedia</span>
                                                                    <?php } else { ?>
                                                                        <span class="badge bg-danger">Dipinjam</span>
                                                                    <?php } ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tambahkan Bootstrap Icons untuk ikon -->
                                        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

                                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                            Edit
                                        </button>
                                        <!-- Modal Edit Kendaraan -->
                                        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editModalLabel">Edit Kendaraan</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="proses/proses_edit_mobil.php" method="POST" enctype="multipart/form-data">
                                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                                                            <div class="mb-3">
                                                                <label class="form-label">Nama Kendaraan</label>
                                                                <input type="text" class="form-control" name="nama_mobil" value="<?php echo $row['nama_mobil']; ?>" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Plat Nomor</label>
                                                                <input type="text" class="form-control" name="plat_mobil" value="<?php echo $row['plat_mobil']; ?>" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Deskripsi Kendaraan</label>
                                                                <textarea class="form-control" name="jenis_mobil" rows="3" required><?php echo $row['jenis_mobil']; ?></textarea>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Status Kendaraan</label>
                                                                <select class="form-control" name="status_mobil">
                                                                    <option value="tersedia" <?php echo ($row['status_mobil'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                                                    <option value="dipinjam" <?php echo ($row['status_mobil'] == 'dipinjam') ? 'selected' : ''; ?>>Dipinjam</option>
                                                                    <option value="rusak" <?php echo ($row['status_mobil'] == 'rusak') ? 'selected' : ''; ?>>Rusak</option>
                                                                </select>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Foto Kendaraan</label>
                                                                <div class="mb-2">
                                                                    <?php for ($i = 1; $i <= 3; $i++) {
                                                                        $photo_col = "photo_" . $i;
                                                                        if (!empty($row[$photo_col])) { ?>
                                                                            <div class="d-flex align-items-center mb-2">
                                                                                <img src="foto/<?php echo basename($row[$photo_col]); ?>" width="100" class="rounded me-2" id="preview_<?php echo $photo_col; ?>">
                                                                                <button type="button" class="btn btn-danger btn-sm" onclick="hapusFoto(<?php echo $row['id']; ?>, '<?php echo $photo_col; ?>')">Hapus</button>
                                                                            </div>
                                                                    <?php }
                                                                    } ?>
                                                                </div>
                                                                <input type="file" class="form-control" name="photo_1">
                                                                <input type="file" class="form-control mt-2" name="photo_2">
                                                                <input type="file" class="form-control mt-2" name="photo_3">
                                                            </div>

                                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                            function hapusFoto(id, photoColumn) {
                                                if (confirm("Apakah Anda yakin ingin menghapus foto ini?")) {
                                                    $.ajax({
                                                        url: "proses/hapus_foto.php",
                                                        type: "POST",
                                                        data: {
                                                            id: id,
                                                            photo_column: photoColumn
                                                        },
                                                        dataType: "json",
                                                        success: function(response) {
                                                            if (response.status === "success") {
                                                                document.getElementById("preview_" + photoColumn).style.display = "none";
                                                            } else {
                                                                alert("Gagal menghapus foto!");
                                                            }
                                                        },
                                                        error: function() {
                                                            alert("Terjadi kesalahan!");
                                                        }
                                                    });
                                                }
                                            }
                                        </script>
                                        <!-- SweetAlert2 -->
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                                        <script>
                                            document.addEventListener("DOMContentLoaded", function() {
                                                if (localStorage.getItem('edit_success') === 'true') {
                                                    Swal.fire({
                                                        title: "Berhasil!",
                                                        text: "Data kendaraan berhasil diperbarui!",
                                                        icon: "success",
                                                        confirmButtonText: "OK"
                                                    });
                                                    localStorage.removeItem('edit_success');
                                                } else if (localStorage.getItem('edit_failed') === 'true') {
                                                    Swal.fire({
                                                        title: "Gagal!",
                                                        text: "Terjadi kesalahan saat memperbarui data.",
                                                        icon: "error",
                                                        confirmButtonText: "Coba Lagi"
                                                    });
                                                    localStorage.removeItem('edit_failed');
                                                }
                                            });
                                        </script>


                                        <!-- end modal edit -->
                                        <button class="hapus btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapusModal<?php echo $row['id']; ?>">
                                            Delete
                                        </button>
                                        <!-- Modal Konfirmasi Hapus -->
                                        <!-- SweetAlert2 -->
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

                                        <script>
                                            document.addEventListener("DOMContentLoaded", function() {
                                                if (localStorage.getItem('delete_success') === 'true') {
                                                    Swal.fire({
                                                        title: "Berhasil!",
                                                        text: "Data kendaraan berhasil dihapus!",
                                                        icon: "success",
                                                        confirmButtonText: "OK"
                                                    });
                                                    localStorage.removeItem('delete_success');
                                                } else if (localStorage.getItem('delete_failed') === 'true') {
                                                    Swal.fire({
                                                        title: "Gagal!",
                                                        text: "Terjadi kesalahan saat menghapus data.",
                                                        icon: "error",
                                                        confirmButtonText: "Coba Lagi"
                                                    });
                                                    localStorage.removeItem('delete_failed');
                                                }
                                            });
                                        </script>

                                        <div class="modal fade" id="hapusModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="hapusModalLabel">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus data kendaraan <strong><?php echo $row['nama_mobil']; ?></strong>?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="proses/hapus_kendaraan.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Iya, Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end modal hapus -->

                                    </div>
                                </div>
                            </div>
                            <!-- Modal Detail Kendaraan -->

                        <?php
                        }
                        ?>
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
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    <script src="js/demo/chart-bar-demo.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



</body>

</html>