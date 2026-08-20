<?php
require_once "config.php";

if (isset($_SESSION['company_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = "Enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, org_name, password FROM companies WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['company_id'] = $row['id'];
                $_SESSION['org_name'] = $row['org_name'];
                header("Location: ../dashboard.php");
                exit;
            } else {
                $errors[] = "Incorrect email or password.";
            }
        } else {
            $errors[] = "Incorrect email or password.";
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
<title>Log in — Internship Management System</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-brand">
            <div>
                <div class="eyebrow">Welcome back</div>
                <h1>Log in to manage your internships.</h1>
                <p>Post new openings, review applicants, and keep your listings up to date.</p>
            </div>
            <div><a href="../index.php" class="btn btn-ghost">&larr; Back to home</a></div>
        </div>
        <div class="auth-panel">
            <div class="auth-card">
                <h2>Company log in</h2>
                <p class="subtitle">Use the email and password you registered with.</p>

                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>

                <form method="POST" action="login.php">
                    <div class="field">
                        <label>Official Email Address</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Log in</button>
                </form>

                <div class="switch-link">New company? <a href="register.php">Register here</a></div>
            </div>
        </div>
    </div>
</body>
</html>
