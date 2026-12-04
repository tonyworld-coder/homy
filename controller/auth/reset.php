<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../site.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: ../../index.php?reset_error=invalid");
    exit;
}

// Check token
$stmt = $conn->prepare("
SELECT id, reset_created_at 
FROM users 
WHERE reset_token = ?
");
$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: ../../index.php?reset_error=invalid");
    exit;
}

// Expiry check (1 hour)
if (!empty($user['reset_created_at'])) {
    if (time() - strtotime($user['reset_created_at']) > 3600) {
        header("Location: ../../index.php?reset_error=expired");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Reset Password</title>
    <link rel="stylesheet" type="text/css" href="../../css/bootstrap.min.css" media="all" />
    <link rel="stylesheet" type="text/css" href="../../css/style.min.css" media="all" />
    <style>
        .resPassIcon1,
        .resCPassIcon1 {
            display: none;
        }

        .resPassDiv {
            position: absolute;
            right: 3vw;
            top: 15.3vh;
            cursor: pointer;
        }

        .resCPassDiv {
            position: absolute;
            right: 3vw;
            top: 25vh;
            cursor: pointer;
        }

        @media (max-width: 992px) {
            .resPassDiv {
                position: absolute;
                right: 3.6vw;
            }

            .resCPassDiv {
                position: absolute;
                right: 3.6vw;
            }
        }

        @media (max-width: 768px) {
            .resPassDiv {
                position: absolute;
                right: 4.5vw;
            }

            .resCPassDiv {
                position: absolute;
                right: 4.5vw;
            }
        }

        @media (max-width: 600px) {
            .resPassDiv {
                position: absolute;
                right: 6vw;
            }

            .resCPassDiv {
                position: absolute;
                right: 6vw;
            }
        }

        @media (max-width: 460px) {
            .resPassDiv {
                position: absolute;
                right: 7.5vw;
            }

            .resCPassDiv {
                position: absolute;
                right: 7.5vw;
            }
        }

        @media (max-width: 359px) {
            #resetPassTxtHeader {
                font-size: 8vw;
            }

            .resPassDiv {
                position: absolute;
                right: 9vw;
                top: 16vh;
            }

            .resCPassDiv {
                position: absolute;
                right: 9vw;
                top: 26.5vh;
            }
        }

        @media (max-width: 333px) {
            .resPassDiv {
                position: absolute;
                right: 10vw;
                top: 15.5vh;
            }

            .resCPassDiv {
                position: absolute;
                right: 10vw;
                top: 26vh;
            }
        }

        @media (max-width: 300px) {
            .resPassDiv {
                position: absolute;
                right: 10vw;
                top: 15vh;
            }

            .resCPassDiv {
                position: absolute;
                right: 10vw;
                top: 25.5vh;
            }
        }

        @media (max-width: 260px) {
            #resetPassTxtHeader {
                font-size: 7vw;
            }

            .resPassDiv {
                position: absolute;
                right: 12vw;
                top: 13.3vh;
            }

            .resCPassDiv {
                position: absolute;
                right: 12vw;
                top: 24vh;
            }
        }

        #resetForm input.is-invalid {
            background-image: none !important;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="user-data-form card p-4 shadow" style="max-width: 400px; width:100%; border-radius:15px;">

            <h4 class="text-center mb-3" id="resetPassTxtHeader">🔐 Reset Password</h4>

            <form id="resetForm" action="./reset_process.php" method="POST">

                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <div class="mb-3">
                    <input type="password" name="password" id="resPassId" class="form-control"
                        placeholder="New Password" required>

                    <div class="resPassDiv">
                        <i class="bi bi-eye-slash resPassIcon"></i>
                        <i class="bi bi-eye resPassIcon1"></i>
                    </div>

                    <div class="text-danger small error-password"></div>
                    <div id="resetStrength" class="small mt-1"></div>
                </div>

                <div class="mb-3">
                    <input type="password" name="confirm_password" id="resCPassId" class="form-control"
                        placeholder="Confirm Password" required>

                    <div class="resCPassDiv">
                        <i class="bi bi-eye-slash resCPassIcon"></i>
                        <i class="bi bi-eye resCPassIcon1"></i>
                    </div>

                    <div class="text-danger small error-confirm"></div>
                </div>

                <button class="btn btn-dark w-100" id="resetBtn">
                    <span class="btn-text">Reset Password</span>
                    <span class="spinner-border spinner-border-sm d-none"></span>
                </button>

            </form>

        </div>
    </div>

    <script src="../../vendor/jquery.min.js"></script>
    <script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("resetForm").addEventListener("submit", function (e) {
            e.preventDefault();

            let form = this;
            let formData = new FormData(form);

            let btn = document.getElementById("resetBtn");
            let text = btn.querySelector(".btn-text");
            let spinner = btn.querySelector(".spinner-border");

            // Clear errors
            document.querySelectorAll(".text-danger").forEach(el => el.innerText = "");
            document.querySelectorAll(".form-error").forEach(el => el.remove());

            // Loading state
            btn.disabled = true;
            text.innerText = "Processing...";
            spinner.classList.remove("d-none");

            fetch(form.action, {
                method: "POST",
                body: formData
            })
                .then(res => res.json())
                .then(data => {

                    if (data.status === "error") {

                        if (data.errors.password) {
                            document.querySelector('[name="password"]').classList.add("is-invalid");
                            document.querySelector(".error-password").innerText = data.errors.password;
                            $(".resCPassDiv").css({ "position": "absolute", "top": "29.5vh" });
                        } else {
                            document.querySelector('[name="password"]').classList.remove("is-invalid");
                            $(".resCPassDiv").css({ "position": "absolute", "top": "25vh" });
                        }

                        if (data.errors.confirm) {
                            document.querySelector('[name="confirm_password"]').classList.add("is-invalid");
                            document.querySelector(".error-confirm").innerText = data.errors.confirm;
                        } else {
                            document.querySelector('[name="confirm_password"]').classList.remove("is-invalid");
                        }

                        if (data.errors.general) {
                            let div = document.createElement("div");
                            div.className = "alert alert-danger form-error";
                            div.innerText = data.errors.general;
                            form.prepend(div);
                        }

                    } else {

                        form.innerHTML = `
                            <div class="alert alert-success text-center">
                            ✅ Password reset successful! Redirecting...
                            </div>
                        `;

                        setTimeout(() => {
                            window.location.href = "<?= homy_url('index.php') ?>?reset=1&email=" + encodeURIComponent(data.email);
                        }, 2000);

                    }

                    // Reset button
                    btn.disabled = false;
                    text.innerText = "Reset Password";
                    spinner.classList.add("d-none");

                });
        });

        // ------------------------ Reset Password Toggler 
        if ($(".user-data-form").length) {
            $(".resPassIcon").on("click", function () {
                var input = $("#resPassId");
                if (input.attr("type") === "password") {
                    input.attr("type", "text");
                    $(".resPassIcon").hide();
                    $(".resPassIcon1").show();
                }
            });
        }
        if ($(".user-data-form").length) {
            $(".resPassIcon1").on("click", function () {
                var input = $("#resPassId");
                if (input.attr("type") === "text") {
                    input.attr("type", "password");
                    $(".resPassIcon1").hide();
                    $(".resPassIcon").show();
                }
            });
        }

        // ------------------------ Reset Confirm Password Toggler 
        if ($(".user-data-form").length) {
            $(".resCPassIcon").on("click", function () {
                var input = $("#resCPassId");
                if (input.attr("type") === "password") {
                    input.attr("type", "text");
                    $(".resCPassIcon").hide();
                    $(".resCPassIcon1").show();
                }
            });
        }
        if ($(".user-data-form").length) {
            $(".resCPassIcon1").on("click", function () {
                var input = $("#resCPassId");
                if (input.attr("type") === "text") {
                    input.attr("type", "password");
                    $(".resCPassIcon1").hide();
                    $(".resCPassIcon").show();
                }
            });
        }
    </script>
    <script>
        document.getElementById("resPassId")?.addEventListener("input", function () {
            const value = this.value;
            const meter = document.getElementById("resetStrength");
            let score = 0;
            if (value.length >= 8) score++;
            if (/[A-Z]/.test(value)) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[\W]/.test(value)) score++;
            const labels = ["Too weak", "Weak", "Fair", "Good", "Strong"];
            const colors = ["#c0392b", "#e67e22", "#d4a017", "#1e8449", "#0e6655"];
            meter.textContent = value ? labels[score] : "";
            meter.style.color = value ? colors[score] : "";
        });
    </script>

</body>

</html>