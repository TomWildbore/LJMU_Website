<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Submit a Question</title>
   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <!-- Custom CSS for color overrides -->
   <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <!--Header-->
  <header class="text-white p-3 mb-4">
    <div class="container d-flex align-items-center">
      <img src="img/logo.png" alt="Logo" style="height: 50px;" class="me-3">
      <div>
        <h1 class="h3 mb-0 text-center">Submit a Question</h1>
      </div>
      <div class="ms-auto">
        <a href="app/dashboard.php" class="btn btn-primary">Home</a>
      </div>
    </div>
  </header>

  <div class="container mt-5">
  
    <!-- Error Message -->
    <div id="errorMessage" class="alert alert-danger" style="display: none;"></div>


    <form action="app/submit_question.php" method="POST">
      <div class="mb-3">
        <label for="module" class="form-label">Select Module</label>
        <select class="form-select" name="module" id="module" required>
          <option value="5230COMP">Mobile and Web Development</option>
          <option value="4300COMP">Programming in Java</option>
          <option value="4500COMP">Computer Systems Architecture</option>
          <option value="6555COMP">Advanced AI</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="question" class="form-label">Your Question</label>
        <textarea class="form-control" id="question" name="question" rows="4" maxlength="500" required></textarea>
        <div id="charCount" class="form-text text-white">0/500 characters</div>
      </div>
      
      <button type="submit" class="btn btn-primary">Submit Question</button>
    </form>
  </div>
  <script src="js/scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
 <!-- Footer -->
 <footer class="text-center py-3 mt-5">
  <p class="mb-0">&copy; 2025 LJMU | Mobile & Web Dev</p>
</footer>
</html>
