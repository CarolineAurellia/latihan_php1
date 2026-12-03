<?php
session_start();

// Menghubungkan ke database
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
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

                        <!-- action="" : data dikirim ke halaman ini sendiri, method="post" : data dikirim lewat body request -->
                        <form action="" method="post" id="loginForm">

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

<?php
// check apakah ada request dengan method POST yang dilakukan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ambil nilai input
    $userInput = trim($_POST['user'] ?? '');
    $passInput = trim($_POST['pass'] ?? '');

    echo '<div class="mt-4">';

    // VALIDASI SISI SERVER (wajib, tidak bisa dimatikan oleh user)
    if ($userInput == "") {

        // Cek username kosong
        echo '<div class="alert alert-warning text-center mb-0">Username tidak boleh kosong!</div>';

    } elseif ($passInput == "") {

        // Cek password kosong
        echo '<div class="alert alert-warning text-center mb-0">Password tidak boleh kosong!</div>';

    } else {

        // jika lolos semua validasi
        // tampilkan isi dari variable array POST menggunakan perulangan
        echo '<div class="small bg-body-tertiary rounded-3 p-3 mb-3">';
        foreach ($_POST as $key => $val) {
            echo htmlspecialchars($key) . " : " . htmlspecialchars($val) . "<br>";
        }
        echo '</div>';

        // Mengambil data username dan password (password di database disimpan dalam bentuk MD5)
        $username = $userInput;
        $password = md5($passInput);

        // Prepared statement (aman dari SQL Injection)
        $stmt = $conn->prepare("SELECT username
                                FROM user
                                WHERE username=? AND password=?");

        // Parameter binding
        $stmt->bind_param("ss", $username, $password);

        // Menjalankan query
        $stmt->execute();

        // Menampung hasil eksekusi
        $hasil = $stmt->get_result();

        // Mengambil baris hasil data
        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        // Check apakah ada baris hasil data user yang cocok
        if (!empty($row)) {
            echo '<div class="alert alert-success text-center mb-0">Username dan Password Benar</div>';
        } else {
            echo '<div class="alert alert-danger text-center mb-0">Username dan Password Salah</div>';
        }

        $stmt->close();
    }

    echo '</div>';
}
?>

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

    <!-- VALIDASI SISI CLIENT (validasi awal sebelum data dikirim ke server) -->
    <script>
        document.getElementById("loginForm").addEventListener("submit", function (event) {
            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();

            // Cek username kosong
            if (user === "") {
                alert("Username tidak boleh kosong!");
                event.preventDefault(); // stop submit (stop kirim data dari form ke server)
                return;
            }

            // Cek password kosong
            if (pass === "") {
                alert("Password tidak boleh kosong!");
                event.preventDefault(); // stop submit (stop kirim data dari form ke server)
                return;
            }

            // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
