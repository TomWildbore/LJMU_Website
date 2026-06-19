let bannedWords = [];

// Load banned words dynamically from banned_words.txt
document.addEventListener('DOMContentLoaded', function() {
  // Fetch banned words list
  fetch('data/banned_words.txt')
    .then(response => response.text())
    .then(text => {
      bannedWords = text
        .split('\n')          // Split by new lines
        .map(word => word.trim())  // Remove extra spaces
        .filter(word => word && !word.startsWith('#')); // Ignore empty and commented lines
    });

  const form = document.querySelector('form');
  const textarea = document.getElementById('question');
  const counter = document.getElementById('charCount');
  const errorDiv = document.getElementById('errorMessage');

  if (form) {
    form.addEventListener('submit', function(e) {
      const text = textarea.value.toLowerCase();

      const found = bannedWords.some(word => text.includes(word.toLowerCase()));
      if (found) {
        e.preventDefault();
        if (errorDiv) {
          errorDiv.textContent = "Your question contains inappropriate language. Please fix it.";
          errorDiv.style.display = 'block';
        }
        return;
      }

      if (!confirm('Are you sure you want to submit this question?')) {
        e.preventDefault();
      }
    });

    if (textarea && counter) {
      textarea.addEventListener('input', function() {
        counter.textContent = `${textarea.value.length}/500 characters`;
      });
    }
  }
});
