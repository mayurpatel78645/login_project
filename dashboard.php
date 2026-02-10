<?php
  session_start();

  if (isset($_SESSION['id']) && isset($_SESSION['user_name'])) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link rel="stylesheet" href="css/style.css">
      <title>HOME</title>
    </head>
    <body>
      <form style="text-align: center; width: 400px;">
        <h1>Hello, <?php echo $_SESSION['user_name']; ?></h1>
        <p>Welcome to your dashboard.</p>
        <a href="logout.php" class="logout-btn">Logout</a>
      </form>
    </body>
    </html>
  <?php 
  } else {
    header("Location: index.php");
  } 
  ?>