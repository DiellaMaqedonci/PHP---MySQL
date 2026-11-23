<?php 
 /*Creating a session  based on a session identifier, passed via a GET or POST request.
  We will include config.php for connection with database.
  */

	session_start();

	include_once('config.php');

	//Getting values 'id' and 'book_id' using $_SESSION
	$user_id = $_SESSION['id'];
    $book_id = $_SESSION['book_id'];

	//Getting some of data from details.php form
	$nr_tickets = $_POST['nr_tickets'];
	$date = $_POST['date'];
	$time = $_POST['time'];
	//Inserting the new data into database
	$sql = "INSERT INTO borrowings(user_id, book_id, nr_borrowings, date, time) VALUES (:user_id, :book_id, :nr_borrowings, :date, :time)";

	$insertBorrowing = $conn->prepare($sql);

	$insertBorrowing->bindParam(":user_id", $user_id);
	$insertBorrowing->bindParam(":book_id", $book_id);
	$insertBorrowing->bindParam(":nr_borrowings", $nr_borrowings);
	$insertBorrowing->bindParam(":date", $date);
	$insertBorrowing->bindParam(":time", $time);

	$insertBorrowing->execute();

	header("Location: home.php");

	
?>