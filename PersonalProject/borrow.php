<?php 
 /*Creating a session  based on a session identifier, passed via a GET or POST request.
  We will include config.php for connection with database.
  */

	session_start();

	include_once('config.php');

	//Only logged in users can borrow, and only through the form in details.php
	if (empty($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}
	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		header("Location: home.php");
		exit;
	}

	//Getting values 'id' and the book id (saved in the session by details.php)
	$user_id = (int)$_SESSION['id'];
	$book_id = (int)($_SESSION['movie_id'] ?? 0);

	//Getting some of data from details.php form (the form field is called nr_tickets, the database column nr_borrowings)
	$nr_borrowings = (int)($_POST['nr_tickets'] ?? 1);
	$date = $_POST['date'] ?? '';
	$time = $_POST['time'] ?? '';

	if ($book_id <= 0 || $nr_borrowings < 1 || $date === '' || $time === '') {
		header("Location: list_books.php");
		exit;
	}

	//Inserting the new data into database
	$sql = "INSERT INTO borrowings(user_id, book_id, nr_borrowings, date, time) VALUES (:user_id, :book_id, :nr_borrowings, :date, :time)";

	$insertBorrowing = $conn->prepare($sql);

	$insertBorrowing->bindParam(":user_id", $user_id);
	$insertBorrowing->bindParam(":book_id", $book_id);
	$insertBorrowing->bindParam(":nr_borrowings", $nr_borrowings);
	$insertBorrowing->bindParam(":date", $date);
	$insertBorrowing->bindParam(":time", $time);

	$insertBorrowing->execute();

	header("Location: borrowings.php");
	exit;