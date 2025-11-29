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
					<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Daftar Kendaraan <i class="ion-ios-arrow-forward"></i></span></p>
					<h1 class="mb-3 bread">Daftar Kendaraan</h1>
				</div>
			</div>
		</div>
	</section>


	<section class="ftco-section bg-light">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12 heading-section text-center ftco-animate mb-5">
					<span class="subheading">BPJS Ketenagakerjaan Nagoya</span>
					<h2 class="mb-2">Daftar Kendaraan Tersedia</h2>
				</div>
			</div>
			<?php
			include '../includes/db.php'; // Pastikan ini file koneksi ke database

			$query = "SELECT * FROM mobil WHERE status_mobil = 'tersedia'";
			$result = mysqli_query($conn, $query);

			if (!$result) {
				die("Query error: " . mysqli_error($conn));
			}

			if (mysqli_num_rows($result) > 0) { ?>
				<div class="row">
					<?php while ($row = mysqli_fetch_assoc($result)) { ?>
						<div class="col-md-4">
							<div class="car-wrap rounded ftco-animate">
								<div class="img rounded d-flex align-items-end" style="background-image: url('../admin/img/<?php echo $row['photo_1']; ?>');">
								</div>
								<div class="text">
									<h2 class="mb-0"><?php echo $row['nama_mobil']; ?></h2>
									<div class="mb-3">
										<?php echo (strlen($row['jenis_mobil']) > 26) ? substr($row['jenis_mobil'], 0, 26) . '...' : $row['jenis_mobil']; ?>
										<span class="d-block text-muted"><?php echo $row['plat_mobil']; ?></span>
									</div>

									<button class="btn btn-primary py-2 mr-1" data-bs-toggle="modal" data-bs-target="#konfirmasiPinjam<?php echo $row['id']; ?>">
										Pinjam Kendaraan
									</button>
									<button class="btn btn-secondary py-2 ml-1" data-bs-toggle="modal" data-bs-target="#modalMobil<?php echo $row['id']; ?>">Details</button>
								</div>
							</div>
						</div>

						<!-- MODAL -->
						<div class="modal fade" id="modalMobil<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $row['id']; ?>" aria-hidden="true">
							<div class="modal-dialog modal-lg modal-dialog-centered">
								<div class="modal-content">
									<div class="modal-header bg-primary text-white">
										<h5 class="modal-title fw-bold text-light">Detail Mobil - <?php echo $row['nama_mobil']; ?></h5>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>
									<div class="modal-body">
										<div class="container-fluid">
											<!-- Tata Letak Foto dengan Ukuran 5:4 -->
											<div class="row g-2">
												<?php
												$photos = ['photo_1', 'photo_2', 'photo_3'];
												foreach ($photos as $photo) {
													if (!empty($row[$photo])) { // Cek apakah foto tersedia
												?>
														<div class="col-12 col-sm-6 col-md-4">
															<div class="image-container">
																<img src="../admin/img/<?php echo $row[$photo]; ?>" class="img-fluid rounded shadow w-100">
															</div>
														</div>
												<?php
													}
												}
												?>
											</div>

											<!-- Data Mobil -->
											<div class="mt-4 p-3 border rounded shadow-sm bg-light">
												<div class="row mb-3">
													<div class="col-md-4">
														<h6 class="text-muted">Nama Mobil</h6>
														<p class="fw-bold mb-0"><?php echo $row['nama_mobil']; ?></p>
													</div>
													<div class="col-md-4">
														<h6 class="text-muted">Plat Mobil</h6>
														<p class="fw-bold mb-0"><?php echo $row['plat_mobil']; ?></p>
													</div>
												</div>
												<div>
													<h6 class="text-muted">Deskripsi</h6>
													<p class="fw-normal text-justify"><?php echo $row['jenis_mobil']; ?></p>
												</div>
											</div>
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
									</div>
								</div>
							</div>
						</div>

						<!-- CSS untuk memastikan gambar 5:4 -->
						<style>
							.image-container {
								position: relative;
								width: 100%;
								padding-top: 80%;
								/* 5:4 aspect ratio */
								overflow: hidden;
							}

							.image-container img {
								position: absolute;
								top: 0;
								left: 0;
								width: 100%;
								height: 100%;
								object-fit: cover;
							}
						</style>


						<!-- END MODAL -->

						<!-- Modal Konfirmasi Peminjaman -->
						<!-- SweetAlert2 -->
						<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

						<script>
							document.addEventListener("DOMContentLoaded", function() {
								if (localStorage.getItem('login_required') === 'true') {
									Swal.fire({
										title: "Login Diperlukan!",
										text: "Anda harus login terlebih dahulu.",
										icon: "warning",
										confirmButtonText: "OK"
									});
									localStorage.removeItem('login_required');
								}

								if (localStorage.getItem('masih_meminjam') === 'true') {
									Swal.fire({
										title: "Peminjaman Gagal!",
										text: "Anda masih memiliki kendaraan yang belum dikembalikan.",
										icon: "error",
										confirmButtonText: "OK"
									});
									localStorage.removeItem('masih_meminjam');
								}

								if (localStorage.getItem('mobil_tidak_tersedia') === 'true') {
									Swal.fire({
										title: "Kendaraan Tidak Tersedia!",
										text: "Kendaraan sudah dipinjam atau tidak tersedia.",
										icon: "error",
										confirmButtonText: "OK"
									});
									localStorage.removeItem('mobil_tidak_tersedia');
								}

								if (localStorage.getItem('peminjaman_berhasil') === 'true') {
									Swal.fire({
										title: "Berhasil!",
										text: "Kendaraan berhasil dipinjam.",
										icon: "success",
										confirmButtonText: "OK"
									});
									localStorage.removeItem('peminjaman_berhasil');
								}

								if (localStorage.getItem('peminjaman_gagal') === 'true') {
									Swal.fire({
										title: "Gagal!",
										text: "Terjadi kesalahan saat meminjam kendaraan.",
										icon: "error",
										confirmButtonText: "Coba Lagi"
									});
									localStorage.removeItem('peminjaman_gagal');
								}

								if (localStorage.getItem('id_kendaraan_tidak_ditemukan') === 'true') {
									Swal.fire({
										title: "Kesalahan!",
										text: "ID kendaraan tidak ditemukan.",
										icon: "error",
										confirmButtonText: "OK"
									});
									localStorage.removeItem('id_kendaraan_tidak_ditemukan');
								}
							});
						</script>

						<div class="modal fade" id="konfirmasiPinjam<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $row['id']; ?>" aria-hidden="true">
							<div class="modal-dialog modal-dialog-centered">
								<div class="modal-content">
									<!-- Header Modal -->
									<div class="modal-header bg-primary text-white">
										<h5 class="modal-title text-light">Konfirmasi Peminjaman</h5>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>

									<!-- Body Modal -->
									<div class="modal-body">
										<form action="proses/pinjam_kendaraan.php" method="POST">
											<p>Apakah Anda yakin ingin meminjam kendaraan ini?</p>
											<p><strong>Nama Kendaraan:</strong> <?php echo $row['nama_mobil']; ?></p>
											<p><strong>Plat Nomor:</strong> <?php echo $row['plat_mobil']; ?></p>

											<!-- Input Alasan Peminjaman -->
											<div class="mb-3">
												<label for="alasanPinjam<?php echo $row['id']; ?>" class="form-label"><strong>Alasan Peminjaman:</strong></label>
												<textarea class="form-control" name="alasan_peminjaman" id="alasanPinjam<?php echo $row['id']; ?>" rows="3" placeholder="Masukkan alasan peminjaman..." onkeyup="validateAlasan(<?php echo $row['id']; ?>)" required></textarea>
											</div>

											<!-- Input ID Mobil (Hidden) -->
											<input type="hidden" name="id_mobil" value="<?php echo $row['id']; ?>">

											<!-- Footer Modal -->
											<div class="modal-footer">
												<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
												<button type="submit" class="btn btn-primary" id="btnPinjam<?php echo $row['id']; ?>" disabled>Ya, Pinjam</button>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>

						<!-- Script Validasi Alasan Peminjaman -->
						<script>
							function validateAlasan(id) {
								let alasan = document.getElementById("alasanPinjam" + id).value.trim();
								let btnPinjam = document.getElementById("btnPinjam" + id);

								// Aktifkan tombol jika alasan tidak kosong
								if (alasan.length > 0) {
									btnPinjam.removeAttribute("disabled");
								} else {
									btnPinjam.setAttribute("disabled", "disabled");
								}
							}
						</script>

					<?php } ?>
				</div>
			<?php } else { ?>
				<div class="row">
					<div class="col-md-12 text-center">
						<h3 class="mt-5">⚠️ Maaf, tidak ada kendaraan yang tersedia saat ini.</h3>
						<p>Silakan cek kembali nanti atau hubungi admin untuk informasi lebih lanjut.</p>
					</div>
				</div>
			<?php } ?>

		</div>
	</section>

	<section class="ftco-section bg-light">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-12 heading-section text-center ftco-animate">
					<span class="subheading">BPJS Ketenagakerjaan Nagoya</span>
					<h2 class="mb-2">Daftar Kendaraan Yang Kamu Pinjam</h2>
				</div>
			</div>
			<?php
			include '../includes/db.php'; // Pastikan ini file koneksi ke database 

			$query = "SELECT mobil.* 
          FROM mobil 
          JOIN peminjaman ON mobil.id = peminjaman.id_mobil 
          WHERE peminjaman.id_user = '$id_user' 
          AND peminjaman.status_peminjaman = 'dipinjam'";


			$result = mysqli_query($conn, $query);

			if (!$result) {
				die("Query error: " . mysqli_error($conn));
			}

			if (mysqli_num_rows($result) > 0) { ?>
				<div class="row">
					<?php while ($row = mysqli_fetch_assoc($result)) { ?>
						<div class="col-md-4">
							<div class="car-wrap rounded ftco-animate">
								<div class="img rounded d-flex align-items-end" style="background-image: url('../admin/img/<?php echo $row['photo_1']; ?>');">
								</div>
								<div class="text">
									<h2 class="mb-0"><?php echo $row['nama_mobil']; ?></h2>
									<div class="d-flex mb-3">
										<span class="cat"><?php echo $row['jenis_mobil']; ?></span>
									</div>
									<button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalKembalikan" data-id="<?php echo $row['id']; ?>">
										Kembalikan
									</button>

									<button class="btn btn-secondary py-2 ml-1" data-bs-toggle="modal" data-bs-target="#modalMobil<?php echo $row['id']; ?>">Details</button>
								</div>
							</div>
						</div>
						<!-- SweetAlert2 -->
						<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
						<script>
							document.addEventListener("DOMContentLoaded", function() {
								<?php if (isset($_SESSION['error'])): ?>
									Swal.fire({
										title: "Gagal!",
										text: "<?php echo $_SESSION['error']; ?>",
										icon: "error",
										confirmButtonText: "OK"
									});
									<?php unset($_SESSION['error']); ?>
								<?php endif; ?>

								<?php if (isset($_SESSION['success'])): ?>
									Swal.fire({
										title: "Berhasil!",
										text: "<?php echo $_SESSION['success']; ?>",
										icon: "success",
										confirmButtonText: "OK"
									});
									<?php unset($_SESSION['success']); ?>
								<?php endif; ?>
							});
						</script>
						<!-- SweetAlert2 -->
						<!-- Modal Konfirmasi Pengembalian -->
						<div class="modal fade" id="modalKembalikan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="modalLabel">Konfirmasi Pengembalian</h5>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>
									<div class="modal-body text-center">
										<video id="video" autoplay class="w-100 rounded shadow"></video>
										<canvas id="canvas" style="display: none;"></canvas>
										<img id="preview" src="" class="img-fluid rounded shadow mt-2" style="display: none; max-width: 100%;">
									</div>
									<div class="modal-footer">
										<button type="button" id="captureBtn" class="btn btn-primary">Ambil Foto</button>
										<form id="formKembalikan" action="proses/proses_kembalikan.php" method="POST">
											<input type="hidden" name="id" id="id_peminjaman">
											<input type="hidden" name="bukti_pengembalian" id="bukti_pengembalian"> <!-- Sudah diperbaiki -->
											<button type="submit" id="submitBtn" class="btn btn-success" style="display: none;">Ya, Kembalikan</button>
										</form>
									</div>
								</div>
							</div>
						</div>

						<script>
							document.addEventListener("DOMContentLoaded", function() {
								const video = document.getElementById("video");
								const canvas = document.getElementById("canvas");
								const captureBtn = document.getElementById("captureBtn");
								const submitBtn = document.getElementById("submitBtn");
								const preview = document.getElementById("preview");
								const inputHidden = document.getElementById("bukti_pengembalian");
								let stream;

								// Fungsi untuk meminta izin kamera dan memulai stream
								async function startCamera() {
									if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
										alert("Browser tidak mendukung akses kamera.");
										return;
									}

									try {
										// Coba akses kamera belakang terlebih dahulu
										const constraints = {
											video: {
												facingMode: {
													exact: "environment"
												}
											}
										};
										stream = await navigator.mediaDevices.getUserMedia(constraints);
									} catch (error) {
										console.warn("Kamera belakang tidak tersedia, menggunakan kamera default.");
										try {
											stream = await navigator.mediaDevices.getUserMedia({
												video: true
											});
										} catch (err) {
											alert("Gagal mengakses kamera: " + err.message);
											return;
										}
									}

									video.srcObject = stream;
								}

								// Ketika tombol "Kembalikan" ditekan, mulai kamera
								document.getElementById('modalKembalikan').addEventListener('shown.bs.modal', function(event) {
									const button = event.relatedTarget;
									const idPeminjaman = button.getAttribute("data-id");

									document.getElementById("id_peminjaman").value = idPeminjaman;

									// Minta izin dan mulai kamera hanya setelah user menekan tombol
									if (!stream) {
										startCamera();
									}
								});

								// Hentikan kamera saat modal ditutup
								document.getElementById('modalKembalikan').addEventListener('hidden.bs.modal', function() {
									if (stream) {
										stream.getTracks().forEach(track => track.stop());
										stream = null;
									}
								});

								// Ambil Foto
								captureBtn.addEventListener("click", function() {
									const context = canvas.getContext("2d");
									canvas.width = video.videoWidth;
									canvas.height = video.videoHeight;
									context.drawImage(video, 0, 0, canvas.width, canvas.height);

									// Konversi ke Base64
									const imageData = canvas.toDataURL("image/jpeg");

									// Tampilkan Preview
									preview.src = imageData;
									preview.style.display = "block";

									// Simpan Base64 ke input hidden
									inputHidden.value = imageData.split(',')[1];

									submitBtn.style.display = "block"; // Munculkan tombol submit
								});
							});
						</script>

					<?php } ?>

				<?php } else { ?>
					<div class="row">
						<div class="col-md-12 text-center">
							<h3 class="mt-5">⚠️ Maaf, kamu belum meminjam kendaraan</h3>
							<p>Silakan cek kembali nanti atau hubungi admin untuk informasi lebih lanjut.</p>
						</div>
					</div>
				<?php } ?>

				</div>
	</section>

	<?php include 'footer.php'; ?>

	<!-- Loader -->
	<div id="ftco-loader" class="show fullscreen">
		<svg class="circular" width="48px" height="48px">
			<circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
			<circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
		</svg>
	</div>

	<!-- Scripts -->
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
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	<script src="js/google-map.js"></script>
	<script src="js/main.js"></script>

</body>

</html>