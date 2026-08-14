<?php
session_start();
include 'config.php';

if (!empty($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirmation = $_POST['password_confirmation'] ?? '';

    if ($username === '' || $password === '' || $passwordConfirmation === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username harus terdiri dari 3 sampai 50 karakter.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal terdiri dari 6 karakter.';
    } elseif ($password !== $passwordConfirmation) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $statement = mysqli_prepare($conn, 'SELECT id FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($statement, 's', $username);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $exists = mysqli_fetch_assoc($result);
        mysqli_stmt_close($statement);

        if ($exists) {
            $error = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $statement = mysqli_prepare($conn, 'INSERT INTO users (username, password) VALUES (?, ?)');
            mysqli_stmt_bind_param($statement, 'ss', $username, $passwordHash);

            if (mysqli_stmt_execute($statement)) {
                mysqli_stmt_close($statement);
                header('Location: login.php?registered=1');
                exit;
            }

            mysqli_stmt_close($statement);
            $error = 'Akun gagal dibuat. Silakan coba lagi.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Akun | Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink: #020202; --blue: #b2d5e5; }
        body { min-height: 100vh; background: linear-gradient(135deg, #eef8fc 0%, var(--blue) 100%); font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
        .account-card { width: min(100%, 430px); border: 0; border-radius: 20px; box-shadow: 0 18px 50px rgba(2, 2, 2, .16); }
        .form-control { border-radius: 10px; padding: .7rem .85rem; }
        .form-control:focus { border-color: var(--ink); box-shadow: 0 0 0 .2rem rgba(2, 2, 2, .12); }
        .btn-account { background: var(--ink); border-color: var(--ink); border-radius: 10px; padding: .7rem; }
        .btn-account:hover, .btn-account:focus { background: #242424; border-color: #242424; }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <main class="account-card card mx-auto">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <h1 class="h3 mb-2">Buat Akun</h1>
                <p class="text-secondary mb-0">Daftar untuk mengakses data siswa.</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($username) ?>" autocomplete="username" minlength="3" maxlength="50" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" minlength="6" required>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-primary btn-account w-100">Buat Akun</button>
            </form>
            <p class="text-center text-secondary mt-4 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p>
        </div>
    </main>
</body>
</html>
