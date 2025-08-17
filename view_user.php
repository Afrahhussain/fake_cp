<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
require_once __DIR__ . '/../includes/header.php';

$conn = get_db_connection();

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<div class="container mt-5">
    <h2>User Profile</h2>
    <div class="card shadow p-4">
        <h4><?= htmlspecialchars($user['name']); ?></h4>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($user['role']); ?></p>
        <p><strong>Status:</strong> <?= ucfirst($user['status']); ?></p>

        <?php if ($user['role'] === 'student') { ?>
            <p><strong>Branch:</strong> <?= htmlspecialchars($user['branch']); ?></p>
            <p><strong>Year:</strong> <?= htmlspecialchars($user['year']); ?></p>
            <p><strong>Section:</strong> <?= htmlspecialchars($user['section']); ?></p>
        <?php } elseif ($user['role'] === 'faculty') { ?>
            <p><strong>Department:</strong> <?= htmlspecialchars($user['branch']); ?></p>
            <p><strong>Assigned Subjects:</strong> <?= htmlspecialchars($user['subjects']); ?></p>
        <?php } ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
