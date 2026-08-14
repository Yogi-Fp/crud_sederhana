<?php
include "auth.php";
include "config.php";
requireAdmin();

if (isset($_POST['simpan'])) {

    $nisn = $_POST['nisn'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "INSERT INTO siswa(nisn,nama,kelas,jurusan)
    VALUES('$nisn','$nama','$kelas','$jurusan')");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-success {
            background-color: #020202;
            border-color: #020202;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #B2D5E5;
            border-color: #B2D5E5;
            color: #020202;
        }

        .btn-success:hover,
        .btn-success:focus {
            background-color: #020202;
            border-color: #020202;
            color: #ffffff;
            opacity: 0.85;
        }

        .btn-secondary:hover,
        .btn-secondary:focus {
            background-color: #B2D5E5;
            border-color: #B2D5E5;
            color: #020202;
            opacity: 0.85;
        }
    </style>

</head>

<body>

    <div class="container mt-5">

        <h2>Tambah Data</h2>

        <form method="POST">
            
            NISN
            <input type="text" name="nisn" class="form-control">

            Nama
            <input type="text" name="nama" class="form-control">

            Kelas
            <input type="text" name="kelas" class="form-control">

            Jurusan
            <input type="text" name="jurusan" class="form-control">

            <br>

            <button class="btn btn-success" name="simpan">
                Simpan
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</body>
</html>
