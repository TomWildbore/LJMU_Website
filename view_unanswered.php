<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'staff') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_POST['id']) || !isset($_POST['answer'])) {
    die("Invalid submission.");
}

$id = $_POST['id'];
$answer = trim($_POST['answer']);

if ($answer === '') {
    die("Answer cannot be empty.");
}

$data_path = '../data/questions.json';
$data = json_decode(file_get_contents($data_path), true);

foreach ($data as &$q) {
    if ($q['id'] === $id) {
        $q['answer'] = $answer;
        break;
    }
}

file_put_contents($data_path, json_encode($data, JSON_PRETTY_PRINT));

header('Location: dashboard.php');
exit;
