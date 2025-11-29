<?php
session_start();
include '../includes/db.php';

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
	echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
	echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak!',
                text: 'Anda harus login terlebih dahulu.',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '../index.php'; // Redirect ke halaman login
            });
        });
    </script>";
	exit();
}

$id_user = $_SESSION['user_id']; // Ambil ID user yang sedang login
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Carbook - Free Bootstrap 4 Template by Colorlib</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
	<link rel="stylesheet" href="css/animate.css">

	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/owl.theme.default.min.css">
	<link rel="stylesheet" href="css/magnific-popup.css">

	<link rel="stylesheet" href="css/aos.css">

	<link rel="stylesheet" href="css/ionicons.min.css">

	<link rel="stylesheet" href="css/bootstrap-datepicker.css">
	<link rel="stylesheet" href="css/jquery.timepicker.css">


	<link rel="stylesheet" href="css/flaticon.css">
	<link rel="stylesheet" href="css/icomoon.css">
	<link rel="stylesheet" href="css/style.css">
</head>

<body>

	<?php
	include 'nav.php';
	?>
	<!-- END nav -->

	<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('images/bg_3.jpg');" data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="container">
			<div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
				<div class="col-md-9 ftco-animate pb-5">
					<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Daftar Peminjam <i class="ion-ios-arrow-forward"></i></span></p>
					<h1 class="mb-3 bread">Daftar Peminjam</h1>
				</div>
			</div>
		</div>
	</section>

	<?php
	include '../includes/db.php';

	// Query untuk mengambil data peminjaman terbaru (hanya 7 data terbaru)
	$query = "SELECT u.nama AS nama_peminjam, 
                 m.nama_mobil AS kendaraan_dipinjam, 
                 m.plat_mobil, 
                 m.photo_1, -- Mengambil foto kendaraan pertama
                 p.tanggal_pinjam,
                 p.status_peminjaman
          FROM peminjaman p
          JOIN user u ON p.id_user = u.id
          JOIN mobil m ON p.id_mobil = m.id
          WHERE p.status_peminjaman = 'dipinjam' -- Hanya data dengan status dipinjam
          ORDER BY p.tanggal_pinjam DESC
          LIMIT 7";;

	$result = mysqli_query($conn, $query);
	?>

	<section class="ftco-section ftco-cart">
		<div class="container">
			<div class="row">
				<div class="col-md-12 ftco-animate">
					<div class="car-list">
						<table class="table">
							<thead class="thead-primary">
								<tr class="text-center">
									<th class="bg-primary heading">Foto Kendaraan</th>
									<th class="bg-primary heading">Nama Kendaraan</th>
									<th class="bg-primary heading">Nama Peminjam</th>
									<th class="bg-primary heading">Plat Kendaraan</th>
									<th class="bg-dark heading">Status Kendaraan</th>
									<th class="bg-black heading">Jam Dipinjam</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if ($result && mysqli_num_rows($result) > 0) {
									while ($row = mysqli_fetch_assoc($result)) {
										$photo_src = "../admin/foto/" . $row['photo_1'];

										echo '<tr class="text-center">';
										echo '<td class="car-image"><img src="' . $photo_src . '" width="100" height="60" alt="Mobil"></td>';
										echo '<td class="product-name"><h3>' . htmlspecialchars($row['kendaraan_dipinjam']) . '</h3></td>';
										echo '<td>' . htmlspecialchars($row['nama_peminjam']) . '</td>';
										echo '<td>' . htmlspecialchars($row['plat_mobil']) . '</td>';
										echo '<td>' . htmlspecialchars($row['status_peminjaman']) . '</td>';
										echo '<td>' . htmlspecialchars($row['tanggal_pinjam']) . '</td>';
										echo '</tr>';
									}
								} else {
									echo '<tr><td colspan="5" class="text-center">Tidak ada kendaraan yang sedang dipinjam.</td></tr>';
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php
	include 'footer.php';
	?>



	<!-- loader -->
	<div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
			<circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
			<circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
		</svg></div>


	<script src="js/jquery.min.js"></script>
	<script src="js/jquery-migrate-3.0.1.min.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.easing.1.3.js"></script>
	<script src="js/jquery.waypoints.min.js"></script>
	<script src="js/jquery.stellar.min.js"></script>
	<script src="js/owl.carousel.min.js"></script>
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/aos.js"></script>
	<script src="js/jquery.animateNumber.min.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/jquery.timepicker.min.js"></script>
	<script src="js/scrollax.min.js"></script>
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
	<script src="js/google-map.js"></script>
	<script src="js/main.js"></script>

</body>

</html>