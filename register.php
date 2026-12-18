<?php
require_once "config/koneksi.php";

$pesan = "";

if (isset($_POST['register'])) {

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Cek apakah semua data sudah diisi
    if ($nama == "" || $email == "" || $password == "") {

        $pesan = "Semua data harus diisi!";

    } elseif (strlen($password) < 6) {

        $pesan = "Password minimal 6 karakter!";

    } else {

        // Cek email apakah sudah terdaftar
        $cek = $pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $cek->execute([$email]);

        if ($cek->rowCount() > 0) {

            $pesan = "Email sudah terdaftar!";

        } else {

            // Password menggunakan MD5
            $password = md5($password);

            // Simpan data pelanggan
            $query = $pdo->prepare(
                "INSERT INTO users (nama, email, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            $query->execute([
                $nama,
                $email,
                $password,
                "pelanggan"
            ]);

            header("Location: ../grooming_hewan/index.php");
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Register PetCare</title>

    <link rel="stylesheet" href="./assets/css/adminlte.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="register-page bg-body-secondary">

    <main class="register-box">

        <div class="card card-outline card-primary">

            <div class="card-header text-center">
                <h1 class="mb-0"><b>Pet</b>Care</h1>
            </div>

            <div class="card-body register-card-body">

                <p class="register-box-msg">
                    Daftar akun pelanggan baru
                </p>

                <?php if ($pesan != "") { ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <form method="POST">

                    <!-- Nama -->
                    <div class="input-group mb-3">

                        <div class="form-floating">
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Nama Lengkap"
                                required
                            >

                            <label>Nama Lengkap</label>
                        </div>

                        <div class="input-group-text">
                            <i class="bi bi-person"></i>
                        </div>

                    </div>

                    <!-- Email -->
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

                    <!-- Password -->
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

                    <!-- Persetujuan dan tombol -->
                    <div class="row">

                        <div class="col-8 d-inline-flex align-items-center">

                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="setuju"
                                    id="setuju"
                                    required
                                >

                                <label
                                    class="form-check-label"
                                    for="setuju"
                                >
                                    Saya setuju
                                </label>
                            </div>

                        </div>

                        <div class="col-4">
                            <div class="d-grid">

                                <button
                                    type="submit"
                                    name="register"
                                    class="btn btn-primary"
                                >
                                    Daftar
                                </button>

                            </div>
                        </div>

                    </div>

                </form>

                <p class="mb-0 mt-3">
                    <a href="login.php" class="text-center">
                        Saya sudah punya akun
                    </a>
                </p>

            </div>

        </div>

    </main>

    <script src="./assets/js/adminlte.js"></script>

</body>
</html>
