<?php
$title = $mode === 'edit' ? 'Edit appointment' : 'Book appointment';
$action = $mode === 'edit' ? 'edit.php?id=' . (int)($_GET['id'] ?? 0) : 'book.php';
include __DIR__ . '/../partials/header.php';
?>
<div class="card">
  <h2><?= e($title) ?></h2>
  <?php if ($errors): ?>
    <div class="alert error" role="alert"><ul>
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>

  <form method="post" action="<?= e($action) ?>" id="bookingForm" novalidate>
    <?= csrf_field() ?>
    <div class="alert error js-errors" role="alert" style="display:none"></div>

    <label for="doctor_id">Doctor</label>
    <select id="doctor_id" name="doctor_id">
      <option value="">-- Choose a doctor --</option>
      <?php foreach ($doctors as $d): ?>
        <option value="<?= (int)$d['id'] ?>" <?= (int)$old['doctor_id'] === (int)$d['id'] ? 'selected' : '' ?>>
          <?= e($d['name']) ?> (<?= e($d['specialty']) ?>)
        </option>
      <?php endforeach; ?>
    </select>

    <label for="date">Date</label>
    <input type="date" id="date" name="date" min="<?= date('Y-m-d') ?>" value="<?= e($old['date']) ?>">

    <label for="time">Time</label>
    <select id="time" name="time">
      <option value="">-- Choose a time --</option>
      <?php foreach (time_slots() as $t): ?>
        <option value="<?= $t ?>" <?= $old['time'] === $t ? 'selected' : '' ?>><?= $t ?></option>
      <?php endforeach; ?>
    </select>

    <label for="notes">Notes (optional)</label>
    <textarea id="notes" name="notes" rows="3" maxlength="255"><?= e($old['notes']) ?></textarea>

    <button type="submit"><?= $mode === 'edit' ? 'Save changes' : 'Book appointment' ?></button>
    <p class="muted"><a href="appointments.php">← Back to appointments</a></p>
  </form>
</div>
<script src="js/validation.js"></script>
<?php include __DIR__ . '/../partials/footer.php'; ?>
