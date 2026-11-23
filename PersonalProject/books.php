<?php 
/*Creating a session  based on a session identifier, passed via a GET or POST request.
  Creating a form which users will use to give some movie data, then we will post those datas into addBook.php file
*/

  session_start();

  //Only logged in users can open this page
  if (empty($_SESSION['username'])) {
    header("Location: login.php");
    exit;
  }

  //Only admins can add movies
  $is_admin = !empty($_SESSION['is_admin']);
  if (!$is_admin) {
    header("Location: dashboard.php");
    exit;
  }

 ?>
