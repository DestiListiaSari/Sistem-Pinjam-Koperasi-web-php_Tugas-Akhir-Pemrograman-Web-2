<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Langsung set session tanpa cek database
    $_SESSION['username'] = $_POST['username'];
    header("Location: dashboard.php");
    exit();
}
