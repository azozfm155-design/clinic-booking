<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($description ?? 'Book and manage clinic appointments online: choose a doctor, pick a time and track your booking status.') ?>">
  <title><?= htmlspecialchars($title ?? 'Clinic') ?> | Clinic Booking</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="dashboard.php">🩺 Clinic Booking</a>
  <nav>
    <?php if (!empty($_SESSION['user'])): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="appointments.php">Appointments</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
