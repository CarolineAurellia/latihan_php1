
<?php
session_start();

// Menghubungkan ke database
include "koneksi.php";

// Username dan password sementara
$username = "admin";
$password = "123456";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';

    if (empty($user) || empty($pass)) {
        $pesan = "Username dan Password tidak boleh kosong!";
    } else {

        if ($user == $username && $pass == $password) {

            $_SESSION['username'] = $user;

            header("Location: index.php");
            exit;

        } else {
            $pesan = "Username atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - My Daily Journal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-danger-subtle">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">

        <div class="row justify-content-center w-100">

            <div class="col-12 col-sm-10 col-md-6 col-lg-5 col-xl-4">

                <div class="card shadow-lg border-0 rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">

                            <i class="bi bi-journal-heart display-3 text-danger"></i>

                            <h3 class="fw-bold text-danger mt-3">
                                My Daily Journal
                            </h3>

                            <p class="text-secondary">
                                Silakan login ke akun Anda
                            </p>

                        </div>

                        <?php if ($pesan != ""): ?>
                            <div class="alert alert-danger text-center">
                                <?= htmlspecialchars($pesan) ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST" id="loginForm">

                            <div class="mb-3">

                                <label for="user" class="form-label fw-semibold">
                                    Username
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>

                                    <input
                                        type="text"
                                        class="form-control"
                                        name="user"
                                        id="user"
                                        placeholder="Masukkan username"
                                        required
                                    >

                                </div>

                            </div>

                            <div class="mb-4">

                                <label for="pass" class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>

                                    <input
                                        type="password"
                                        class="form-control"
                                        name="pass"
                                        id="pass"
                                        placeholder="Masukkan password"
                                        required
                                    >

                                </div>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-danger w-100 rounded-3 py-2"
                            >
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Login
                            </button>

                        </form>

                        <div class="text-center mt-4">

                            <small class="text-secondary">
                                My Daily Journal &copy; 2026
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
