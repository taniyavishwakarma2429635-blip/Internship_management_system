<?php
require_once "php/config.php";
require_once "php/auth_guard.php";

$company_id = $_SESSION['company_id'];

// stats
$total_internships = 0;
$total_applicants = 0;
$open_count = 0;

$res = $conn->prepare("SELECT COUNT(*) AS c FROM internships WHERE company_id = ?");
$res->bind_param("i", $company_id);
$res->execute();
$total_internships = $res->get_result()->fetch_assoc()['c'];
$res->close();

$res = $conn->prepare("SELECT COUNT(*) AS c FROM internships WHERE company_id = ? AND last_date >= CURDATE()");
$res->bind_param("i", $company_id);
$res->execute();
$open_count = $res->get_result()->fetch_assoc()['c'];
$res->close();

$res = $conn->prepare("SELECT COUNT(*) AS c FROM applicants a JOIN internships i ON a.internship_id = i.id WHERE i.company_id = ?");
$res->bind_param("i", $company_id);
$res->execute();
$total_applicants = $res->get_result()->fetch_assoc()['c'];
$res->close();

// recent internships
$stmt = $conn->prepare("SELECT id, title, location, duration, stipend, last_date FROM internships WHERE company_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$recent = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Internship Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Internship MS</div>
        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="add_internship.php">Add Internship</a>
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
            <div>
                <h2 style="margin-bottom:2px;">Company Dashboard</h2>
                <div class="who">Welcome back, <strong><?= htmlspecialchars($_SESSION['org_name']) ?></strong></div>
            </div>
            <a href="add_internship.php" class="btn btn-primary" style="width:auto; padding:11px 20px;">+ Add Internship</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card"><div class="num"><?= $total_internships ?></div><div class="label">Total Internships</div></div>
            <div class="stat-card"><div class="num"><?= $open_count ?></div><div class="label">Currently Open</div></div>
            <div class="stat-card"><div class="num"><?= $total_applicants ?></div><div class="label">Total Applicants</div></div>
        </div>

        <div class="actions-row">
            <a href="add_internship.php" class="action-tile">
                <div class="icon">📝</div>
                <div class="title">Add Internship</div>
                <div class="desc">Publish a new internship opening</div>
            </a>
            <a href="view_applicants.php" class="action-tile">
                <div class="icon">👥</div>
                <div class="title">View Applicants</div>
                <div class="desc">See everyone who has applied</div>
            </a>
            <a href="manage_internships.php" class="action-tile">
                <div class="icon">✏️</div>
                <div class="title">Modify Internship</div>
                <div class="desc">Edit or remove a listing</div>
            </a>
        </div>

        <div class="card">
            <div class="section-title">
                <h3>Recent Internships</h3>
                <a href="manage_internships.php" style="font-size:13px; color:var(--forest-700); font-weight:600;">View all &rarr;</a>
            </div>

            <?php if ($recent->num_rows === 0): ?>
                <div class="empty-state">
                    <div class="big">📋</div>
                    No internships posted yet.<br>
                    <a href="add_internship.php" style="color:var(--forest-700); font-weight:600;">Post your first internship</a>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Title</th><th>Location</th><th>Duration</th><th>Stipend</th><th>Apply By</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent->fetch_assoc()):
                            $open = strtotime($row['last_date']) >= strtotime(date('Y-m-d')); ?>
                        <tr>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['location']) ?></td>
                            <td><?= htmlspecialchars($row['duration']) ?></td>
                            <td><?= htmlspecialchars($row['stipend']) ?></td>
                            <td><?= htmlspecialchars($row['last_date']) ?></td>
                            <td><span class="badge <?= $open ? 'badge-open' : 'badge-closed' ?>"><?= $open ? 'Open' : 'Closed' ?></span></td>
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
