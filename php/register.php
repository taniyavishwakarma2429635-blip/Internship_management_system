<?php
require_once "config.php";

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $org_name = trim($_POST['org_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $mobile   = trim($_POST['mobile'] ?? '');

    if (!$org_name || !$email || !$password || !$first_name || !$last_name || !$mobile) {
        $errors[] = "Please fill in every field.";
    }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if ($password && strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if (!$errors && !preg_match('/^[0-9+\-\s]{7,15}$/', $mobile)) {
        $errors[] = "Enter a valid mobile number.";
    }

    if (!$errors) {
        // check duplicate email
        $stmt = $conn->prepare("SELECT id FROM companies WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = "An account with this email already exists.";
        }
        $stmt->close();
    }

    if (!$errors) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO companies (org_name, email, password, first_name, last_name, mobile_number) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $org_name, $email, $hashed, $first_name, $last_name, $mobile);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employer Registration — Internship Management System</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-brand">
            <div>
                <div class="eyebrow">Employer Registration</div>
                <h1>Set up your company profile in under a minute.</h1>
                <p>Once registered, you can post internship openings and manage every applicant from a single dashboard.</p>
            </div>
            <div><a href="../index.php" class="btn btn-ghost">&larr; Back to home</a></div>
        </div>
        <div class="auth-panel">
            <div class="auth-card">
                <h2>Company registration</h2>
                <p class="subtitle">Fill in your organisation and contact details.</p>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        Account created successfully. You can now
                        <a href="login.php"><strong>log in</strong></a>.
                    </div>
                <?php else: ?>
                    <?php foreach ($errors as $e): ?>
                        <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
                    <?php endforeach; ?>

                    <form method="POST" action="register.php">
                        <div class="field">
                            <label>Organisation Name</label>
                            <input type="text" name="org_name" value="<?= htmlspecialchars($_POST['org_name'] ?? '') ?>" required>
                        </div>
                        <div class="field">
                            <label>Official Email Address</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                        <div class="field">
                            <label>Password</label>
                            <input type="password" name="password" required minlength="6">
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label>First Name</label>
                                <input type="text" name="first_name" value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>" required>
                            </div>
                            <div class="field">
                                <label>Last Name</label>
                                <input type="text" name="last_name" value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="field">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile" value="<?= htmlspecialchars($_POST['mobile'] ?? '') ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Register</button>
                    </form>
                <?php endif; ?>

                <div class="switch-link">Already have an account? <a href="login.php">Log in</a></div>
            </div>
        </div>
    </div>
</body>
</html>
