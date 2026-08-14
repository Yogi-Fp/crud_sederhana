<?php
session_start();
include 'config.php';

if (!empty($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = isset($_GET['registered']) ? 'Akun berhasil dibuat. Silakan masuk.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = mysqli_prepare($conn, 'SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($statement, 's', $username);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($statement);

    if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'] ?? 'user';

        header('Location: index.php');
        exit;
    }

    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --ink: #020202; --blue: #b2d5e5; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef8fc 0%, #b2d5e5 100%);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        .login-card {
            width: min(100%, 430px);
            border: 0;
            border-radius: 20px;
            box-shadow: 0 18px 50px rgba(2, 2, 2, .16);
        }
        .brand-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            margin: 0 auto 1.25rem;
            color: #fff;
            background: var(--ink);
            border-radius: 16px;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .form-control { border-radius: 10px; padding: .7rem .85rem; }
        .form-control:focus { border-color: var(--ink); box-shadow: 0 0 0 .2rem rgba(2, 2, 2, .12); }
        .btn-login { background: var(--ink); border-color: var(--ink); border-radius: 10px; padding: .7rem; }
        .btn-login:hover, .btn-login:focus { background: #242424; border-color: #242424; }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <main class="login-card card mx-auto">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <h1 class="h3 mb-2">Login</h1>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success py-2" role="alert"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" autocomplete="username" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-login w-100">Masuk</button>
            </form>
            <p class="text-center text-secondary mt-4 mb-0">Belum punya akun? <a href="register.php">Buat akun</a></p>
        </div>
    </main>
</body>
</html>
