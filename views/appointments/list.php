<?php $title = 'Appointments'; include __DIR__ . '/../partials/header.php'; ?>
<div class="card wide">
  <div class="row-between">
    <h2><?= $isAdmin ? 'All appointments' : 'My appointments' ?></h2>
    <?php if (!$isAdmin): ?>
      <a class="btn" href="book.php">+ Book appointment</a>
    <?php endif; ?>
  </div>

  <?php if (!empty($flash)): ?>
    <div class="alert <?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <?php if (!$appointments): ?>
    <p class="muted">No appointments yet.</p>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <?php if ($isAdmin): ?><th>Patient</th><?php endif; ?>
          <th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($appointments as $a): ?>
        <tr>
          <?php if ($isAdmin): ?><td><?= e($a['patient_name']) ?></td><?php endif; ?>
          <td><?= e($a['doctor_name']) ?><br><span class="muted"><?= e($a['specialty']) ?></span></td>
          <td><?= e($a['date']) ?></td>
          <td><?= e(substr($a['time'], 0, 5)) ?></td>
          <td><span class="badge <?= e($a['status']) ?>"><?= e(ucfirst($a['status'])) ?></span></td>
          <td><?= e($a['notes']) ?></td>
          <td class="actions">
            <?php if ($isAdmin): ?>
              <?php if ($a['status'] === 'pending'): ?>
                <form method="post" action="status.php">
                  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                  <input type="hidden" name="status" value="confirmed">
                  <button type="submit" class="ok">Confirm</button>
                </form>
                <form method="post" action="status.php">
                  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                  <input type="hidden" name="status" value="rejected">
                  <button type="submit" class="warn">Reject</button>
                </form>
              <?php endif; ?>
            <?php elseif ($a['status'] === 'pending'): ?>
              <a class="btn small" href="edit.php?id=<?= (int)$a['id'] ?>">Edit</a>
            <?php endif; ?>
            <form method="post" action="delete.php" onsubmit="return confirm('Delete this appointment?');">
              <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
              <button type="submit" class="danger"><?= $isAdmin ? 'Delete' : 'Cancel' ?></button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
