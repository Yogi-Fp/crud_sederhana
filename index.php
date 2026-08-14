<?php
include "auth.php";
include "config.php";
$isAdmin = isAdmin();
$accessError = ($_GET['error'] ?? '') === 'akses';
$search = trim($_GET['cari'] ?? '');

if ($search !== '') {
    $keyword = '%' . $search . '%';
    $statement = mysqli_prepare($conn, 'SELECT * FROM siswa WHERE nisn LIKE ? OR nama LIKE ? OR kelas LIKE ? OR jurusan LIKE ?');
    mysqli_stmt_bind_param($statement, 'ssss', $keyword, $keyword, $keyword, $keyword);
    mysqli_stmt_execute($statement);
    $data = mysqli_stmt_get_result($statement);
} else {
    $data = mysqli_query($conn, "SELECT * FROM siswa");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>CRUD Sederhana</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .btn-primary,
        .btn-warning {
            background-color: #020202;
            border-color: #020202;
            color: #ffffff;
        }

        .btn-danger {
            background-color: #B2D5E5;
            border-color: #B2D5E5;
            color: #020202;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-warning:hover,
        .btn-warning:focus {
            background-color: #020202;
            border-color: #020202;
            color: #ffffff;
            opacity: 0.85;
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: #B2D5E5;
            border-color: #B2D5E5;
            color: #020202;
            opacity: 0.85;
        }

        .profile-logo {
            width: 40px;
            height: 40px;
            display: inline-grid;
            place-items: center;
            border-radius: 50%;
            background-color: #ffffff;
            border: 1px solid #d7d7d7;
            color: #020202;
            font-size: 1.2rem;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .45rem .5rem .45rem .6rem;
            background-color: #f8f9fa;
            border: 1px solid #e7e7e7;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(2, 2, 2, .06);
        }

        .profile-details {
            line-height: 1.15;
        }

        .profile-label {
            display: block;
            color: #6c757d;
            font-size: .72rem;
        }

        .profile-name {
            display: block;
            font-weight: 600;
        }

        .btn-logout {
            border-radius: 9px;
            padding: .45rem .7rem;
        }

        .role-badge {
            font-size: .7rem;
            letter-spacing: .03em;
        }

        .search-input {
            max-width: 360px;
        }

        @media (max-width: 575.98px) {
            .page-header { align-items: flex-start !important; gap: 1rem; }
            .user-menu { gap: .5rem; }
            .profile-label { display: none; }
        }
    </style>
</head>

<body>

    <div class="container mt-5">

        <div class="page-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Data Siswa</h2>
            <div class="d-flex align-items-center gap-2">
                <div class="user-menu">
                    <span class="profile-logo" title="<?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna') ?>" aria-label="Profil <?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna') ?>">
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                    </span>
                    <span class="profile-details">
                        <span class="profile-label"></span>
                        <span class="profile-name"><?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna') ?></span>
                        <span class="badge rounded-pill text-bg-dark role-badge"><?= $isAdmin ? 'Admin' : 'User' ?></span>
                    </span>
                </div>
                <a href="logout.php" class="btn btn-danger btn-logout">Keluar</a>
            </div>
        </div>

        <?php if ($accessError): ?>
            <div class="alert alert-warning" role="alert">Anda tidak memiliki akses untuk mengubah data.</div>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
            <a href="create.php" class="btn btn-primary mb-3">Tambah Data</a>
        <?php endif; ?>

        <form method="get" class="d-flex gap-2 mb-3" role="search">
            <label for="cari" class="visually-hidden">Cari data siswa</label>
            <input type="search" class="form-control search-input" id="cari" name="cari" value="<?= htmlspecialchars($search) ?>" placeholder="Cari NISN, nama, kelas, atau jurusan">
            <button type="submit" class="btn btn-primary">Cari</button>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <table class="table table-bordered text-center">

            <tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <?php if ($isAdmin): ?><th>Aksi</th><?php endif; ?>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($data)) {
                ?>

                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nisn'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['kelas'] ?></td>
                    <td><?= $row['jurusan'] ?></td>
                    <?php if ($isAdmin): ?>
                        <td>
                            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    <?php endif; ?>
                </tr>

            <?php } ?>

        </table>

    </div>

</body>

</html>
