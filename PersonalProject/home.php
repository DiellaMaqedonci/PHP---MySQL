<?php 
 /*
  We will include config.php for connection with database.
  We will fetch all datas from books in database and show them.
  */
	
   include_once('config.php');

   $sql = "SELECT * FROM books";
   $selectBooks = $conn->prepare($sql);
   $selectBooks->execute();
   $books_data = $selectBooks->fetchAll();



 ?>