<?php 
  /*Creating a session  based on a session identifier, passed via a GET or POST request.
  We will include config.php for connection with database.
  We will get the data of books from database based on each books ids.
  Creating a form which will post some of those datas into book.php file
  */
	session_start();
  
   include_once('config.php');
   $id = $_GET['id'];
   $_SESSION['movie_id'] = $id;
   $sql = "SELECT * FROM books WHERE id=:id";
   $selectBook = $conn->prepare($sql);
   $selectBook->bindParam(":id",$id);
   $selectBook->execute();
   $book_data = $selectBook->fetch();
?>