<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('../login.html');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS for color overrides -->
  <link rel="stylesheet" href="../css/styles.css" />
</head>
<body>
<!--Header-->
<header class="text-white p-3 mb-4">
    <div class="container d-flex align-items-center">
      <img src="../img/logo.png" alt="Logo" style="height: 50px;" class="me-3">
      <div>
        <h1 class="h3 mb-0 text-center">Dashboard</h1>
      </div>
      <div class="ms-auto">
      <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>
  </header>

  <div class="container mt-5">
    

    <h1 class="mb-4">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</h1>

    <?php if ($user['role'] === 'student') : ?>
      <div class="row g-3">
        <div class="col-md-4">
          <a href="../submit.html" class="btn btn-primary w-100">Submit a Question</a>
        </div>
        <div class="col-md-4">
          <a href="view_unanswered.php" class="btn btn-primary w-100">View Unanswered Questions</a>
        </div>
        <div class="col-md-4">
          <a href="view_answered.php" class="btn btn-primary w-100">View Answered Questions</a>
        </div>
      </div>
    <?php elseif ($user['role'] === 'staff') : ?>
      <div class="row g-3">
        <div class="col-md-6">
          <a href="view_questions.php" class="btn btn-primary w-100">View All Questions by Priority</a>
        </div>
        <div class="col-md-6">
          <a href="post_answer.php" class="btn btn-primary w-100">Post Answers</a>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
 <!-- Footer -->
 <footer class="text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 LJMU | Mobile & Web Dev</p>
</footer>
</html>
