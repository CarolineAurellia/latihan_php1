
<?php
// Username dan password dummy
$username = "admin";
$password = "123456";

$message = "";
$status = "";

// Cek request POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data input
    $userInput = trim($_POST['user'] ?? '');
    $passInput = trim($_POST['pass'] ?? '');

    // Validasi username
    if ($userInput == "") {
        $message = "Username tidak boleh kosong!";
        $status = "warning";
    }

    // Validasi password
    elseif ($passInput == "") {
        $message = "Password tidak boleh kosong!";
        $status = "warning";
    }

    // Cek username dan password
    elseif ($userInput == $username && $passInput == $password) {
        $message = "Login berhasil! Selamat datang di My Daily Journal.";
        $status = "success";
    }

    // Jika data salah
    else {
        $message = "Username atau Password yang kamu masukkan salah!";
        $status = "danger";
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | My Daily Journal</title>

    <link rel="icon" href="img/logo.png">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    >

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: linear-gradient(135deg, #fce4ec, #fff0f3, #ffffff);
            min-height: 100vh;
        }

        .login-card {
            max-width: 430px;
            border: none;
            transition: 0.3s;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .icon-login {
            width: 75px;
            height: 75px;
            background-color: #fce4ec;
            color: #c34d78;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        .form-control {
            background-color: #fff5f8;
            border: 1px solid #f8d7e2;
        }

        .form-control:focus {
            background-color: white;
            border-color: #c34d78;
            box-shadow: 0 0 0 0.2rem rgba(195, 77, 120, 0.15);
        }

        .input-group-text {
            background-color: #fff5f8;
            border-color: #f8d7e2;
            color: #c34d78;
        }

        .btn-login {
            background-color: #c34d78;
            color: white;
            border: none;
        }

        .btn-login:hover {
            background-color: #a93662;
            color: white;
        }

        .text-pink {
            color: #c34d78;
        }

        .modal-icon {
            font-size: 55px;
        }
    </style>
</head>

<body>

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="card login-card shadow-lg rounded-5 w-100">

            <div class="card-body p-4 p-md-5">

                <!-- Header -->
                <div class="text-center mb-4">

                    <div class="icon-login mb-3">
                        <i class="bi bi-journal-heart fs-1"></i>
                    </div>

                    <h3 class="fw-bold text-pink">My Daily Journal</h3>

                    <p class="text-secondary small">
                        Welcome Back! Please login to continue.
                    </p>

                    <hr class="w-75 mx-auto">

                </div>

                <!-- Form Login -->
                <form id="loginForm" action="" method="post">

                    <!-- Username -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Username
                        </label>

                        <div class="input-group">
                            <span class="input-group-text rounded-start-4">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                id="user"
                                name="user"
                                class="form-control py-2 rounded-end-4"
                                placeholder="Enter your username"
                                value="<?php echo htmlspecialchars($_POST['user'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            >
                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text rounded-start-4">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                id="pass"
                                name="pass"
                                class="form-control py-2"
                                placeholder="Enter your password"
                            >

                            <button
                                class="btn btn-outline-secondary rounded-end-4"
                                type="button"
                                id="togglePassword"
                            >
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>

                        </div>

                    </div>

                    <!-- Button -->
                    <div class="d-grid">

                        <button
                            type="submit"
                            class="btn btn-login rounded-4 py-2 fw-semibold"
                        >
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login
                        </button>

                    </div>

                </form>

                <!-- Footer -->
                <div class="text-center mt-4">

                    <small class="text-secondary">
                        Make today a day worth remembering
                        <i class="bi bi-heart-fill text-pink"></i>
                    </small>

                </div>

            </div>
        </div>
    </div>


    <!-- Bootstrap Modal Popup -->
    <div
        class="modal fade"
        id="messageModal"
        tabindex="-1"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 rounded-5 shadow">

                <div class="modal-body text-center p-4">

                    <div id="modalIcon" class="modal-icon mb-3"></div>

                    <h4 id="modalTitle" class="fw-bold"></h4>

                    <p id="modalMessage" class="text-secondary"></p>

                    <button
                        type="button"
                        class="btn btn-login rounded-4 px-5"
                        data-bs-dismiss="modal"
                    >
                        OK
                    </button>

                </div>

            </div>
        </div>
    </div>


    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>

        // Tampilkan popup dari PHP
        <?php if ($message != "") { ?>

            const modalElement = document.getElementById("messageModal");

            const messageModal = new bootstrap.Modal(modalElement);

            const status = "<?php echo $status; ?>";

            document.getElementById("modalMessage").textContent =
                <?php echo json_encode($message); ?>;

            if (status === "success") {

                document.getElementById("modalIcon").innerHTML =
                    '<i class="bi bi-check-circle-fill text-success"></i>';

                document.getElementById("modalTitle").textContent =
                    "Login Berhasil!";

            } else if (status === "warning") {

                document.getElementById("modalIcon").innerHTML =
                    '<i class="bi bi-exclamation-circle-fill text-warning"></i>';

                document.getElementById("modalTitle").textContent =
                    "Perhatian!";

            } else {

                document.getElementById("modalIcon").innerHTML =
                    '<i class="bi bi-x-circle-fill text-danger"></i>';

                document.getElementById("modalTitle").textContent =
                    "Login Gagal!";

            }

            messageModal.show();

        <?php } ?>


        // Validasi form sebelum dikirim
        document.getElementById("loginForm").addEventListener("submit", function(event) {

            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();

            if (user === "") {
                event.preventDefault();
                showWarning("Username tidak boleh kosong!");
                return;
            }

            if (pass === "") {
                event.preventDefault();
                showWarning("Password tidak boleh kosong!");
                return;
            }

        });


        // Fungsi popup peringatan
        function showWarning(message) {

            document.getElementById("modalIcon").innerHTML =
                '<i class="bi bi-exclamation-circle-fill text-warning"></i>';

            document.getElementById("modalTitle").textContent =
                "Perhatian!";

            document.getElementById("modalMessage").textContent =
                message;

            const modal = new bootstrap.Modal(
                document.getElementById("messageModal")
            );

            modal.show();
        }


        // Tampilkan dan sembunyikan password
        document.getElementById("togglePassword").addEventListener("click", function() {

            const password = document.getElementById("pass");
            const eyeIcon = document.getElementById("eyeIcon");

            if (password.type === "password") {

                password.type = "text";
                eyeIcon.classList.replace("bi-eye", "bi-eye-slash");

            } else {

                password.type = "password";
                eyeIcon.classList.replace("bi-eye-slash", "bi-eye");

            }

        });

    </script>

</body>
</html>
