<?php
session_start();

require_once "config/koneksi.php";

$pesan = "";

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['id_user'])) {

    if ($_SESSION['role'] == "admin") {
        header("Location: admin/dashboard.php");
        exit;
    } else {
        header("Location: pelanggan/dashboard.php");
        exit;
    }
}

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = $pdo->prepare(
        "SELECT * FROM users WHERE email = ? AND password = ?"
    );

    $query->execute([$email, $password]);

    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if ($user['role'] == "pelanggan" && $user['status'] == "nonaktif") {

            $pesan = "Akun Anda sedang dinonaktifkan. Silakan hubungi admin.";

        } else {

            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "admin") {
                header("Location: admin/dashboard.php");
                exit;
            } else {
                header("Location: pelanggan/dashboard.php");
                exit;
            }
        }

    } else {
        $pesan = "Email atau password salah!";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login PetCare</title>

    <link rel="stylesheet" href="./assets/css/adminlte.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="login-page bg-body-secondary">

    <main class="login-box">

        <div class="card card-outline card-primary">

            <div class="card-header text-center">
                <h1 class="mb-0"><b>Pet</b>Care</h1>
            </div>

            <div class="card-body login-card-body">

                <p class="login-box-msg">Silakan login untuk masuk</p>

                <?php if ($pesan != "") { ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <form method="POST">

                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Email"
                                required
                            >
                            <label>Email</label>
                        </div>

                        <div class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <div class="form-floating">
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Password"
                                required
                            >
                            <label>Password</label>
                        </div>

                        <div class="input-group-text">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-8"></div>

                        <div class="col-4">
                            <div class="d-grid">
                                <button
                                    type="submit"
                                    name="login"
                                    class="btn btn-primary"
                                >
                                    Login
                                </button>
                            </div>
                        </div>
                    </div>

                </form>

                <p class="mb-0 mt-3 text-center">
                    Belum punya akun?
                    <a href="register.php">Daftar sekarang</a>
                </p>

            </div>
        </div>

    </main>

    <script src="./assets/js/adminlte.js"></script>

</body>
</html>
