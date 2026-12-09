<?php
require __DIR__ . '/../controllers/AppointmentController.php';
(new AppointmentController($pdo))->updateStatus();
