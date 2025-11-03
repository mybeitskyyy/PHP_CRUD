<!DOCTYPE html>
<html>
<head>
    <title>Input Data Dosen</title>
    <link href="CSS&JS/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "header_2311500173.php"; ?>
    <div class="container">
        <h2>Input Data Dosen</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No Telp</label>
                <input type="text" name="notelp" class="form-control" required>
            </div>
            <button type="submit" name="SubmitButton" class="btn btn-success">Simpan Data</button>
        </form>
    </div>

<?php
if (isset($_POST['SubmitButton'])) {
    include "koneksi_2311500173.php";
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $notelp = $_POST['notelp'];

    $query = "INSERT INTO dosen VALUES('$nip', '$nama', '$notelp')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Data berhasil disimpan');window.location='mahasiswa_2311500173.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data');</script>";
    }
}
?>
</body>
</html>
