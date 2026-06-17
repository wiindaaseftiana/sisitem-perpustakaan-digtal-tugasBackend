<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Logout</title>
  <script>
    // Redirect immediately after logout
    window.location.href = "../login.php";
  </script>
</head>
<body>
<?php
session_start();
// Hapus semua data session
session_unset();
session_destroy();
?>
<p>Logging out...</p>
</body>
</html>