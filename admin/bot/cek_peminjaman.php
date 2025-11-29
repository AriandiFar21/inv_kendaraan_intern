<?php
include '../../includes/db.php'; // Koneksi ke database

$jam_sekarang = date("H:i"); // Format 24 jam

if ($jam_sekarang >= "17:00") {
    $query = "SELECT u.nama AS peminjam, m.nama_mobil AS mobil, p.tanggal_pinjam 
              FROM peminjaman p
              JOIN user u ON p.id_user = u.id
              JOIN mobil m ON p.id_mobil = m.id
              WHERE p.status_peminjaman = 'Dipinjam'";

    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $pesan = "🚨 *Peringatan!* 🚨\n\nBerikut kendaraan yang belum dikembalikan setelah pukul 17:00:\n\n";

        while ($row = mysqli_fetch_assoc($result)) {
            $pesan .= "🔹 *" . $row['mobil'] . "* dipinjam oleh *" . $row['peminjam'] . "* sejak " . $row['tanggal_pinjam'] . "\n";
        }

        $pesan .= "\nMohon segera dikembalikan! 🙏";

        // Simpan pesan ke file
        file_put_contents("pesan.txt", $pesan);
    }
}
?>
