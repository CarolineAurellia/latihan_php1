
<?php
$username = "admin";
$password = "123456";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST as $key => $val) {
        echo $key . " : " . $val . "<br>";
    }

    if ($_POST['user'] == "" || $_POST['pass'] == "") {
        echo "Username dan Password tidak boleh kosong";
    } else {
        if ($_POST['user'] == $username && $_POST['pass'] == $password) {
            echo "Login Berhasil";
        } else {
            echo "Username atau Password salah";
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
                            <h3 class="fw-bold text-danger mt-3">My Daily Journal</h3>
                            <p class="text-secondary">Silakan login ke akun Anda</p>
                        </div>

                        <form action="" method="post" id="loginForm">

                            <div class="mb-3">
                                <label for="user" class="form-label fw-semibold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control" name="user" id="user" placeholder="Masukkan username">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="pass" class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" name="pass" id="pass" placeholder="Masukkan password">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 rounded-3 py-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <small class="text-secondary">My Daily Journal &copy; 2026</small>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.getElementById("loginForm").addEventListener("submit", function(event) {
            var user = document.getElementById("user").value;
            var pass = document.getElementById("pass").value;

            if (user == "" || pass == "") {
                alert("Username dan Password tidak boleh kosong!");
                event.preventDefault();
            }
        });
    </script>

</body>
</html>
