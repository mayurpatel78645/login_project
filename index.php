<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/style.css">
  <title>Login System</title>
</head>
<body>
  <form action="login.php" method="POST">
    <h2>LOGIN</h2>
    <?php if (isset($_GET['error'])) {  ?>
      <p class="error"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php } ?>

    <label for="username">Username</label>
    <input type="text" name="uname" placeholder="Enter Username">

    <label for="password">Password</label>
    <input type="passoword" name="password" placeholder="Enter Password">

    <button type="submit">Login</button>
  </form>
</body>
</html>