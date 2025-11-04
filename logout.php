
<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Logged Out</title>
  <meta charset="UTF-8">
  <style>
    body {
      font-family: Arial, sans-serif;
      text-align: center;
      margin-top: 100px;
    }
    a {
      color: green;
    }
  </style>
</head>
<body>
  <h2>You have been logged out successfully.</h2>
  <p><a href="<?php echo 'login.html'; ?>">Click here to login again</a></p>

</body>
</html>
