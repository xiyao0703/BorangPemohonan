<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fasa1_db");
if ($conn->connect_error) {
    die("Sambungan pangkalan data gagal: " . $conn->connect_error);
}

$data = ['nama' => '', 'no_kp' => '', 'emel' => ''];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

$source = $_GET['source'] ?? 'session';

if ($source === 'session') {
    if (isset($_SESSION['form_data'])) {
        $data = $_SESSION['form_data'];
    }
} elseif ($source === 'cookies') {
    if (isset($_COOKIE['form_data'])) {
        $data = json_decode($_COOKIE['form_data'], true) ?? $data;
    }
} elseif ($source === 'mysql') {
    $result = $conn->query("SELECT nama, no_kp, emel FROM permohonan WHERE id = 1");
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
}

require 'borang.view.php';