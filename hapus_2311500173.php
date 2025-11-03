<?php
include "koneksi_2311500173.php";
$nip = $_GET['nip'];

$query = "DELETE FROM dosen WHERE nip='$nip'";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>alert('Data berhasil dihapus');window.location='mahasiswa_2311500173.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data');</script>";
}
?>
