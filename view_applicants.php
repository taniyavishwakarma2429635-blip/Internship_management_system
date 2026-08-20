<?php
require_once "php/config.php";
require_once "php/auth_guard.php";

$company_id = $_SESSION['company_id'];

$stmt = $conn->prepare("
    SELECT a.id, a.full_name, a.email, a.mobile_number, a.applied_at, i.title
    FROM applicants a
    JOIN internships i ON a.internship_id = i.id
    WHERE i.company_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$applicants = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Applicants — Internship Management System</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Internship MS</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="add_internship.php">Add Internship</a>
            <a href="view_applicants.php" class="active">View Applicants</a>
            <a href="manage_internships.php">Modify Internship</a>
        </nav>
        <div class="foot">
            <div style="margin-bottom:10px;">Signed in as<br><strong style="color:#fff;"><?= htmlspecialchars($_SESSION['org_name']) ?></strong></div>
            <a href="php/logout.php" style="color:#e3a9a9;">Log out</a>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div><h2>Applicants</h2><div class="who">Everyone who has applied to your internships</div></div>
        </div>

        <div class="card">
            <?php if ($applicants->num_rows === 0): ?>
                <div class="empty-state">
                    <div class="big">👥</div>
                    No applicants yet.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Name</th><th>Internship</th><th>Email</th><th>Mobile</th><th>Applied On</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $applicants->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['mobile_number']) ?></td>
                            <td><?= htmlspecialchars(date('d M Y', strtotime($row['applied_at']))) ?></td>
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
