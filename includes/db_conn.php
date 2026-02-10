<?php
  $name = "localhost";
  $uname = "root";
  $password = "";
  $db_name = "login_system";

  $conn = mysqli_connect($name, $uname, $password, $db_name);

  if(!$conn) {
    die("Connection failed: ". mysqli_connect_error());
  }
?>