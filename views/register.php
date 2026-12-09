<?php $title = 'Register'; include __DIR__ . '/partials/header.php'; ?>
<div class="card">
  <h2>Create account</h2>
  <?php if ($errors): ?>
    <div class="alert error" role="alert"><ul>
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>
  <form method="post" id="registerForm" novalidate>
    <div class="alert error js-errors" role="alert" style="display:none"></div>
    <label for="fullname">Full name</label>
    <input type="text" id="fullname" name="name" autocomplete="name" value="<?= htmlspecialchars($old['name']) ?>">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" autocomplete="email" value="<?= htmlspecialchars($old['email']) ?>">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" autocomplete="new-password">
    <label for="confirm">Confirm password</label>
    <input type="password" id="confirm" name="confirm" autocomplete="new-password">
    <button type="submit">Register</button>
    <p class="muted">Already have an account? <a href="login.php">Login</a></p>
  </form>
</div>
<script src="js/validation.js"></script>
<?php include __DIR__ . '/partials/footer.php'; ?>
