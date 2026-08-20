<?php
require_once "php/config.php";
if (isset($_SESSION['company_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Internship Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-shell">
        <div class="auth-brand">
            <div>
                <div class="eyebrow">Internship Management System</div>
                <h1>Post internships. Track applicants. All in one place.</h1>
                <p>A simple dashboard for companies to register, publish internship openings, and manage everyone who applies.</p>
            </div>
            <div>
                <div class="stat-row">
                    <div><strong>01</strong><span>Register your company</span></div>
                    <div><strong>02</strong><span>Post an internship</span></div>
                    <div><strong>03</strong><span>Review applicants</span></div>
                </div>
                <div style="margin-top:32px; display:flex; gap:12px;">
                    <a href="php/login.php" class="btn btn-primary" style="width:auto; padding:12px 26px;">Log in</a>
                    <a href="php/register.php" class="btn btn-ghost">Register company</a>
                </div>
            </div>
        </div>
        <div class="auth-panel">
            <div class="auth-card">
                <h2>Welcome</h2>
                <p class="subtitle">New here? Create a company account to start posting internships. Already registered? Log in to your dashboard.</p>
                <a href="php/register.php" class="btn btn-primary" style="margin-bottom:12px;">Create company account</a>
                <a href="php/login.php" class="btn btn-outline" style="width:100%; text-align:center; display:block;">I already have an account</a>
            </div>
        </div>
    </div>
</body>
</html>
