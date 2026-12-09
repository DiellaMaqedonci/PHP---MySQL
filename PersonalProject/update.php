<?php 
/*
We will get the changed data from edit.php file and update them into database
*/
	session_start();

	include_once('config.php');

	//Only logged in admins can update bools
	if (empty($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}
	if (empty($_SESSION['is_admin'])) {
		header("Location: dashboard.php");
		exit;
	}

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$id = (int)($_POST['id'] ?? 0);
		$book_name = trim($_POST['book_name'] ?? '');
        $book_author = trim($_POST['book_author'] ?? '');
		$book_desc = trim($_POST['book_desc'] ?? '');
		$book_quantity = trim($_POST['book_quantity'] ?? '');
		$book_rating = $_POST['book_rating'] ?? '';

		if ($id <= 0 || $book_name === '' || $book_author === '' || $book_desc === '' || $book_quantity === '' || !ctype_digit($book_quantity) || !is_numeric($book_rating)) {
			die("Invalid data. Please go back and fill in all fields correctly.");
		}

		//The id is only used in WHERE; changing a primary key in SET makes no sense
		$sql = "UPDATE books SET book_name=:book_name, book_author=:book_author, book_desc=:book_desc, book_quantity=:book_quantity, book_rating=:book_rating WHERE id=:id";

		$prep = $conn->prepare($sql);
		$prep->bindParam(':id',$id, PDO::PARAM_INT);
		$prep->bindParam(':book_name',$book_name);
        $prep->bindParam(':book_author',$book_author);
		$prep->bindParam(':book_desc',$book_desc);
		$book_quantity = (int)$book_quantity;
		$prep->bindParam(':book_quantity',$book_quantity, PDO::PARAM_INT);
		$prep->bindParam(':book_rating',$book_rating);

		$prep->execute();
	}

	header("Location: list_books.php");
	exit;