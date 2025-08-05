  <!-- Clear history state so “Back” won’t restore prior form data -->
  <script>
    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, document.title, window.location.href);
    }
    window.addEventListener('pageshow', function(event) {
      if (event.persisted || (window.performance && window.performance.getEntriesByType('navigation').length)) {
        var form = document.getElementById('loginForm');
        if (form) form.reset();
      }
    });

    // Hide error banner on user input
    document.addEventListener('DOMContentLoaded', function(){
      const errorBanner = document.getElementById('errorBanner');
      const inputs = [
        document.getElementById('emailInput'),
        document.getElementById('passwordInput')
      ];
      if (errorBanner) {
        inputs.forEach(input => {
          if (input) {
            input.addEventListener('input', () => {
              errorBanner.style.display = 'none';
            });
          }
        });
      }
    });
  </script>
</body>
</html>
