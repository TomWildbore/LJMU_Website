<?php
session_start();

// If form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('../data/user.json'), true);
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $error = '';

    $found = false;
    foreach ($data['users'] as $user) {
        if ($user['username'] === $username && $user['password'] === $password) {
            $_SESSION['user'] = $user;
            header("Location: dashboard.php");
            exit;
        }
    }

    // If no match
    $error = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Module Q&A</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS for color overrides -->
<link rel="stylesheet" href="../css/styles.css" />
</head>  
</head>
<body>
    <!--Header-->
  <header class="text-white p-3 mb-4">
    <div class="container d-flex align-items-center">
      <img src="../img/logo.png" alt="Logo" style="height: 50px;" class="me-3">
      <div>
        <h1 class="h3 mb-0 text-center">Log in</h1>
      </div>
      <div class="ms-auto">
        <a href="../index.html" class="btn btn-primary">Home</a>
      </div>
    </div>
  </header>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header text-center">
            <h3>Log in to Module Q&A</h3>
          </div>
          <div class="card-body">
            <?php if (!empty($error)) : ?>
              <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error); ?>
              </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <button type="submit" class="btn btn-info w-100">Login</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
