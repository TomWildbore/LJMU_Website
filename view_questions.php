<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'staff') {
    header('Location: ../login.php');
    exit;
}

$tutor = $_SESSION['user']['username'];
$modulesData = json_decode(file_get_contents('../data/modules.json'), true);
$assignedModules = array_filter($modulesData['modules'], fn($m) => $m['tutor'] === $tutor);

$availableModules = [];
foreach ($assignedModules as $m) {
    $availableModules[$m['code']] = $m['name'];
}

$module = $_GET['module'] ?? array_key_first($availableModules);
$data = json_decode(file_get_contents('../data/questions.json'), true);
$unanswered = array_filter($data, fn($q) => $q['module'] === $module && empty($q['answer']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post Answer (Staff)</title>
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
        <h1 class="h3 mb-0 text-center">Post Answer</h1>
      </div>
      <div class="ms-auto">
        <a href="dashboard.php" class="btn btn-primary">Home</a>
      </div>
    </div>
  </header>

  <div class="container mt-5">
    <h2>Post an Answer</h2>

    <form method="GET" class="mb-4">
      <label for="module" class="form-label">Select Module:</label>
      <select name="module" id="module" class="form-select w-auto d-inline" onchange="this.form.submit()">
        <?php foreach ($availableModules as $code => $name) : ?>
          <option value="<?php echo $code; ?>" <?php if ($module === $code) echo 'selected'; ?>><?php echo $name; ?></option>
        <?php endforeach; ?>
      </select>
    </form>

    <?php if ($module) : ?>
      <?php if (empty($unanswered)) : ?>
        <p>No unanswered questions in this module.</p>
      <?php else : ?>
        <form action="submit_answer.php" method="POST">
          <input type="hidden" name="module" value="<?php echo htmlspecialchars($module); ?>">
          <div class="mb-3">
            <label for="question_id" class="form-label">Select Question:</label>
            <select name="id" id="question_id" class="form-select" required>
              <?php foreach ($unanswered as $q) : ?>
                <option value="<?php echo htmlspecialchars($q['id']); ?>">
                  <?php echo htmlspecialchars($q['text']); ?> (Asked by <?php echo htmlspecialchars($q['author']); ?> | Votes: <?php echo $q['priority']; ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="answer" class="form-label">Your Answer:</label>
            <textarea class="form-control" id="answer" name="answer" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-success">Post Answer</button>
        </form>
      <?php endif; ?>
    <?php endif; ?>

  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

 <!-- Footer -->
 <footer class="text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 LJMU | Mobile & Web Dev</p>
</footer>

</html>
