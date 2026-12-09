<?php $title = 'Register'; include __DIR__ . '/partials/header.php'; ?>
<div class="card">
  <h2>Create account</h2>
  <?php if ($errors): ?>
    <div class="alert error"><ul>
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>
  <form method="post" id="registerForm" novalidate>
    <div class="alert error js-errors" style="display:none"></div>
    <label>Full name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($old['name']) ?>">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
    <label>Password</label>
    <input type="password" name="password">
    <label>Confirm password</label>
    <input type="password" name="confirm">
    <button type="submit">Register</button>
    <p class="muted">Already have an account? <a href="login.php">Login</a></p>
  </form>
</div>
<script src="js/validation.js"></script>
<?php include __DIR__ . '/partials/footer.php'; ?>
