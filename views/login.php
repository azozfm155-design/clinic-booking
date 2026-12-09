<?php $title = 'Login'; include __DIR__ . '/partials/header.php'; ?>
<div class="card">
  <h2>Login</h2>
  <?php if (!empty($success)): ?>
    <div class="alert success" role="status"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert error" role="alert"><ul>
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>
  <form method="post" id="loginForm" novalidate>
    <div class="alert error js-errors" role="alert" style="display:none"></div>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" autocomplete="email" value="<?= htmlspecialchars($old['email']) ?>">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" autocomplete="current-password">
    <button type="submit">Login</button>
    <p class="muted">No account? <a href="register.php">Register</a></p>
  </form>
</div>
<script src="js/validation.js"></script>
<?php include __DIR__ . '/partials/footer.php'; ?>
