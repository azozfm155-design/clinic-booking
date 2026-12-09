<?php
require __DIR__ . '/../controllers/AuthController.php';
(new AuthController($pdo))->register();
