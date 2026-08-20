<?php
require_once "php/config.php";
require_once "php/auth_guard.php";

$company_id = $_SESSION['company_id'];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $stipend  = trim($_POST['stipend'] ?? '');
    $last_date = trim($_POST['last_date'] ?? '');

    if (!$title || !$location || !$duration || !$stipend || !$last_date) {
        $errors[] = "Please fill in every field.";
    }

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO internships (company_id, title, location, duration, stipend, last_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $company_id, $title, $location, $duration, $stipend, $last_date);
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
<title>Add Internship — Internship Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Internship MS</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_internship.php" class="active">Add Internship</a>
            <a href="view_applicants.php">View Applicants</a>
            <a href="manage_internships.php">Modify Internship</a>
        </nav>
        <div class="foot">
            <div style="margin-bottom:10px;">Signed in as<br><strong style="color:#fff;"><?= htmlspecialchars($_SESSION['org_name']) ?></strong></div>
            <a href="php/logout.php" style="color:#e3a9a9;">Log out</a>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div><h2>New Internship</h2><div class="who">Post a new opening for candidates to apply to</div></div>
        </div>

        <div class="card" style="max-width:560px;">
            <?php if ($success): ?>
                <div class="alert alert-success">Internship posted successfully.</div>
                <a href="dashboard.php" class="btn btn-outline">&larr; Back to dashboard</a>
            <?php else: ?>
                <?php foreach ($errors as $e): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>

                <form method="POST" action="add_internship.php">
                    <div class="field">
                        <label>Internship Name</label>
                        <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
                    </div>
                    <div class="field">
                        <label>Location</label>
                        <input type="text" name="location" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>" required>
                    </div>
                    <div class="two-col">
                        <div class="field">
                            <label>Duration</label>
                            <input type="text" name="duration" placeholder="e.g. 3 months" value="<?= htmlspecialchars($_POST['duration'] ?? '') ?>" required>
                        </div>
                        <div class="field">
                            <label>Stipend</label>
                            <input type="text" name="stipend" placeholder="e.g. ₹10,000/month" value="<?= htmlspecialchars($_POST['stipend'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="field">
                        <label>Last Date for Application</label>
                        <input type="date" name="last_date" value="<?= htmlspecialchars($_POST['last_date'] ?? '') ?>" required>
                    </div>
                    <div style="display:flex; gap:12px;">
                        <button type="submit" class="btn btn-primary" style="width:auto; padding:12px 26px;">Submit</button>
                        <button type="reset" class="btn btn-outline">Reset</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
