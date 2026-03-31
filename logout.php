<?php
require_once __DIR__ . '/company_bootstrap.php';

session_unset();
session_destroy();

session_start();
company_set_flash('success', 'Anda berhasil logout.');
header('Location: login.php');
exit;
