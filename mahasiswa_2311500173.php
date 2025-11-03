<!DOCTYPE html>
<html>
<head>
    <title>CRUD dengan PHP dan MySQL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="CSS&JS/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "header_2311500173.php"; ?>
    <div class="container">
        <h2 class="text-center">Data Dosen</h2>
        <div class="text-end">
            <a href="input_2311500173.php" class="btn btn-primary">Tambah Data Baru</a>
        </div>
        <br>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>No Telpon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "koneksi_2311500173.php";
                $query = "SELECT * FROM dosen";
                $result = mysqli_query($conn, $query);

                while ($data = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>".$data['nip']."</td>";
                    echo "<td>".$data['nama']."</td>";
                    echo "<td>".$data['notelp']."</td>";
                    echo "<td>
                            <a href='edit_2311500173.php?nip=".$data['nip']."' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='hapus_2311500173.php?nip=".$data['nip']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\");'>Hapus</a>
                        </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
