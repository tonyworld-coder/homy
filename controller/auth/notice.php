<?php
session_start();

// Get email from GET or fallback to session
$email = $_GET['email'] ?? ($_SESSION['email'] ?? '');
?>



<!DOCTYPE html>
<html>

<head>
    <title>Verify Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow p-4 text-center" style="max-width: 420px; width:100%; border-radius:15px;">

            <h4 class="mb-3">📩 Verify Your Email</h4>

            <?php if (!empty($email)): ?>
                <p>
                    We’ve sent a verification link to <br>
                    <strong><?php echo htmlspecialchars($email); ?></strong>
                </p>
            <?php else: ?>
                <p class="text-muted">
                    Please request a new verification email.
                </p>
            <?php endif; ?>

            <p class="text-muted">
                Please check your inbox and click the link to activate your account.
            </p>

            <!-- Success message -->
            <?php if (isset($_GET['resent'])): ?>
                <div class="alert alert-success">✅ Verification email resent successfully</div>
            <?php endif; ?>

            <!-- Cooldown message -->
            <?php if (isset($_GET['cooldown'])): ?>
                <div class="alert alert-danger">⏳ Please wait 60 seconds before resending</div>
            <?php endif; ?>

            <!-- LOCAL DEV: Show link -->
            <?php if (isset($_SESSION['verify_link'])): ?>
                <div class="alert alert-info">
                    👉 <a href="<?php echo $_SESSION['verify_link']; ?>">Click here to verify</a>
                </div>
                <?php unset($_SESSION['verify_link']); ?>
            <?php endif; ?>

            <!-- Expired Token -->
            <?php if (isset($_GET['expired'])): ?>
                <div class="alert alert-warning">
                    ⚠️ Your verification link has expired. Please request a new one.
                </div>
            <?php endif; ?>

            <!-- Invalid Token -->
            <?php if (isset($_GET['invalid'])): ?>
                <div class="alert alert-danger">
                    ❌ Invalid or expired verification link. Please request a new one.
                </div>
            <?php endif; ?>

            <?php if (!empty($email)): ?>
                <a href="./resend.php?email=<?php echo urlencode($email); ?>" class="btn btn-primary w-100 mt-2">
                    Resend Email
                </a>
            <?php else: ?>
                <button class="btn btn-secondary w-100 mt-2" disabled>
                    Email not available
                </button>
            <?php endif; ?>

        </div>
    </div>

</body>

</html>