<?php
require_once "php/config.php";
require_once "php/auth_guard.php";

$company_id = $_SESSION['company_id'];
$errors = [];
$success = false;
$editing = null;

// Handle delete
if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM internships WHERE id = ? AND company_id = ?");
    $stmt->bind_param("ii", $del_id, $company_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_internships.php");
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['internship_id'])) {
    $id = (int) $_POST['internship_id'];
    $title = trim($_POST['title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $stipend = trim($_POST['stipend'] ?? '');
    $last_date = trim($_POST['last_date'] ?? '');

    if (!$title || !$location || !$duration || !$stipend || !$last_date) {
        $errors[] = "Please fill in every field.";
    } else {
        $stmt = $conn->prepare("UPDATE internships SET title=?, location=?, duration=?, stipend=?, last_date=? WHERE id=? AND company_id=?");
        $stmt->bind_param("sssssii", $title, $location, $duration, $stipend, $last_date, $id, $company_id);
        $stmt->execute();
        $stmt->close();
        $success = true;
    }
}

// Load one for editing
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM internships WHERE id = ? AND company_id = ?");
    $stmt->bind_param("ii", $edit_id, $company_id);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM internships WHERE company_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$all = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modify Internships — Internship Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Internship MS</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_internship.php">Add Internship</a>
            <a href="view_applicants.php">View Applicants</a>
            <a href="manage_internships.php" class="active">Modify Internship</a>
        </nav>
        <div class="foot">
            <div style="margin-bottom:10px;">Signed in as<br><strong style="color:#fff;"><?= htmlspecialchars($_SESSION['org_name']) ?></strong></div>
            <a href="php/logout.php" style="color:#e3a9a9;">Log out</a>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div><h2>Modify Internship</h2><div class="who">Edit details or remove a listing</div></div>
        </div>

        <?php if ($editing): ?>
        <div class="card" style="max-width:560px; margin-bottom:28px;">
            <h3>Editing: <?= htmlspecialchars($editing['title']) ?></h3>
            <?php if ($success): ?><div class="alert alert-success">Updated successfully.</div><?php endif; ?>
            <?php foreach ($errors as $e): ?><div class="alert alert-error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
            <form method="POST" action="manage_internships.php">
                <input type="hidden" name="internship_id" value="<?= $editing['id'] ?>">
                <div class="field"><label>Internship Name</label><input type="text" name="title" value="<?= htmlspecialchars($editing['title']) ?>" required></div>
                <div class="field"><label>Location</label><input type="text" name="location" value="<?= htmlspecialchars($editing['location']) ?>" required></div>
                <div class="two-col">
                    <div class="field"><label>Duration</label><input type="text" name="duration" value="<?= htmlspecialchars($editing['duration']) ?>" required></div>
                    <div class="field"><label>Stipend</label><input type="text" name="stipend" value="<?= htmlspecialchars($editing['stipend']) ?>" required></div>
                </div>
                <div class="field"><label>Last Date for Application</label><input type="date" name="last_date" value="<?= htmlspecialchars($editing['last_date']) ?>" required></div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" class="btn btn-primary" style="width:auto; padding:12px 26px;">Save Changes</button>
                    <a href="manage_internships.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="section-title"><h3>All Internships</h3></div>
            <?php if ($all->num_rows === 0): ?>
                <div class="empty-state"><div class="big">📋</div>No internships posted yet.</div>
            <?php else: ?>
                <table>
                    <thead><tr><th>Title</th><th>Location</th><th>Duration</th><th>Stipend</th><th>Apply By</th><th></th></tr></thead>
                    <tbody>
                        <?php while ($row = $all->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td><?= htmlspecialchars($row['duration']) ?></td>
                            <td><?= htmlspecialchars($row['stipend']) ?></td>
                            <td><?= htmlspecialchars($row['last_date']) ?></td>
                            <td>
                                <a href="?edit=<?= $row['id'] ?>" style="font-weight:600; color:var(--forest-700); margin-right:14px;">Edit</a>
                                <a href="?delete=<?= $row['id'] ?>" class="link-danger" onclick="return confirm('Delete this internship?');">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
