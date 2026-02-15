<?php
require __DIR__ . '/config/database.php';

session_unset();
session_destroy();

header('Location: ' . BASE_URL . 'index.php');
exit;
