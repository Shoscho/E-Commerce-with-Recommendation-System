<?php
require_once 'config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');

    if (empty($email)) {
        $errors[] = 'ইমেইল প্রয়োজন';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'বৈধ ইমেইল প্রয়োজন';
    } else {
        // Check if email exists
        $query = "SELECT id FROM users WHERE email = '$email'";
        $result = $conn->query($query);

        if ($result->num_rows === 0) {
            $errors[] = 'এই ইমেইলে কোন অ্যাকাউন্ট নেই';
        } else {
            // Generate reset token
            $reset_token = generateToken();
            $token_hash = password_hash($reset_token, PASSWORD_BCRYPT);

            // Store token in session (in production, use database)
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_token'] = $reset_token;
            $_SESSION['reset_token_time'] = time();

            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পাসওয়ার্ড ভুলে গেছেন - ডিজিটাল বাজার</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">পাসওয়ার্ড রিসেট করুন</h2>

                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <h5>নির্দেশনা পাঠানো হয়েছে</h5>
                                <p>আপনার ইমেইল ঠিকানায় পাসওয়ার্ড রিসেট করার জন্য একটি লিঙ্ক পাঠানো হয়েছে।</p>
                                <p class="mb-0">অনুগ্রহ করে আপনার ইমেইল চেক করুন এবং লিঙ্কটি অনুসরণ করুন।</p>
                            </div>
                            <p class="text-center">
                                <a href="login.php">লগইন পেজে ফিরে যান</a>
                            </p>
                        <?php else: ?>
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <?php foreach ($errors as $error): ?>
                                        <div>• <?php echo htmlspecialchars($error); ?></div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label for="email" class="form-label">আপনার ইমেইল ঠিকানা</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <small class="text-muted">আপনার অ্যাকাউন্টের সাথে যুক্ত ইমেইল ঠিকানা প্রবেশ করুন</small>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mb-3">
                                    রিসেট লিঙ্ক পাঠান
                                </button>
                            </form>

                            <p class="text-center">
                                <a href="login.php">লগইন করুন</a> | 
                                <a href="signup.php">নতুন অ্যাকাউন্ট তৈরি করুন</a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
