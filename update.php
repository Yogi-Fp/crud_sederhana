<?php
include "auth.php";
include "config.php";
requireAdmin();

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $nisn = $_POST['nisn'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];

    mysqli_query($conn, "UPDATE siswa SET nisn='$nisn', nama='$nama', kelas='$kelas', jurusan='$jurusan' WHERE id='$id'");

    header("Location:index.php");

}
?>

<!DOCTYPE html>
<html>

<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-warning {
            background-color: #020202;
            border-color: #020202;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #B2D5E5;
            border-color: #B2D5E5;
            color: #020202;
        }

        .btn-warning:hover,
        .btn-warning:focus {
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

        <h2>Edit Data</h2>

        <form method="POST">
            
            nisn
            <input type="text" name="nisn" class="form-control" value="<?= $d['nisn'] ?>">

            Nama
            <input type="text" name="nama" class="form-control" value="<?= $d['nama'] ?>">

            Kelas
            <input type="text" name="kelas" class="form-control" value="<?= $d['kelas'] ?>">

            Jurusan
            <input type="text" name="jurusan" class="form-control" value="<?= $d['jurusan'] ?>">

            <br>

            <button class="btn btn-warning" name="update">
                Update
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</body>

</html>
