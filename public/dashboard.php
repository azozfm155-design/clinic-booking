<?php
require __DIR__ . '/../controllers/AuthController.php';
$user = (new AuthController($pdo))->requireLogin();
$title = 'Dashboard';
include __DIR__ . '/../views/partials/header.php';
?>
<div class="card">
  <h2>Welcome, <?= htmlspecialchars($user['name']) ?> 👋</h2>
  <p>Role: <strong><?= htmlspecialchars($user['role']) ?></strong></p>
  <?php if ($user['role'] === 'admin'): ?>
    <a class="btn block" href="appointments.php">Manage all appointments</a>
  <?php else: ?>
    <a class="btn block" href="book.php">+ Book an appointment</a>
    <a class="btn block secondary" href="appointments.php">My appointments</a>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../views/partials/footer.php'; ?>
