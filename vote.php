<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('../login.html');
    exit;
}

include 'filter_banned_words.php';

$question = trim($_POST['question'] ?? '');
$module = $_POST['module'] ?? '';

if (empty($question) || empty($module)) {
    die("Module and question must be provided.");
}

if (contains_banned_words($question)) {
    die("Your question contains inappropriate content.");
}

$new_question = [
    "id" => uniqid(),
    "module" => $module,
    "text" => $question,
    "author" => $_SESSION['user']['username'],
    "priority" => 0,
    "answer" => null
];

$data_path = '../data/questions.json';
$data = file_exists($data_path) ? json_decode(file_get_contents($data_path), true) : [];
$data[] = $new_question;
file_put_contents($data_path, json_encode($data, JSON_PRETTY_PRINT));

header("Location: dashboard.php");
exit;
?>