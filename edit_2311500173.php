<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Dosen</title>
    <link href="CSS&JS/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "header_2311500173.php"; ?>
    <div class="container">
        <h2>Edit Data Dosen</h2>

        <?php
        include "koneksi_2311500173.php";
        if (isset($_GET['nip'])) {
            $nip = $_GET['nip'];
            $query = "SELECT * FROM dosen WHERE nip='$nip'";
            $result = mysqli_query($conn, $query);
            $data = mysqli_fetch_array($result);
} else {
    echo "<script>alert('NIP tidak ditemukan!');window.location='mahasiswa_2311500173.php';</script>";
    exit;
}

        ?>

        <form method="POST">
            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" value="<?php echo $data['nip']; ?>" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" value="<?php echo $data['nama']; ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>No Telpon</label>
                <input type="text" name="notelp" value="<?php echo $data['notelp']; ?>" class="form-control" required>
            </div>
            <button type="submit" name="SubmitButton" class="btn btn-primary">Update Data</button>
        </form>
    </div>

<?php
if (isset($_POST['SubmitButton'])) {
    include "koneksi_2311500173.php";
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $notelp = $_POST['notelp'];

    $query = "UPDATE dosen SET nama='$nama', notelp='$notelp' WHERE nip='$nip'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "<script>alert('Data Dosen berhasil diubah');window.location='mahasiswa_2311500173.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data');</script>";
    }
}
?>
</body>
</html>
