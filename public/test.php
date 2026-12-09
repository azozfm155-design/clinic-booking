<?php
require __DIR__ . '/../config/db.php';

$doctors = $pdo->query('SELECT name, specialty FROM doctors')->fetchAll();

echo '<h3>Connection OK ✅</h3><ul>';
foreach ($doctors as $d) {
    echo '<li>' . htmlspecialchars($d['name']) . ' - ' . htmlspecialchars($d['specialty']) . '</li>';
}
echo '</ul>';
