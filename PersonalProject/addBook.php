<?php	

//Including config.php file for connection with database 
	include_once('config.php');

//If the button Add Book in books.php is pressed, we will get datas that users added into the form, and insert them into database :
	if(isset($_POST['submit']))
	{

		$book_name = $_POST['book_name'];
		$book_author = $_POST['book_author'];
		$book_desc = $_POST['book_desc'];
		$book_quantity = $_POST['book_quantity'];
		$book_rating = $_POST['book_rating'];
		$book_img = $_POST['book_img'];
	

		$sql = "INSERT INTO books(book_name, book_author, book_desc, book_quantity, book_rating, book_img) VALUES (:book_name, :book_author, :book_desc, :book_quantity, :book_rating, :book_img)";

		$insertBook = $conn->prepare($sql);
			

		$insertBook->bindParam(':book_name', $book_name);
		$insertBook->bindParam(':book_author', $book_author);
		$insertBook->bindParam(':book_desc', $book_desc);
		$insertBook->bindParam(':book_quantity', $book_quantity);
		$insertBook->bindParam(':book_rating', $book_rating); // <-- Added missing parameter
		$insertBook->bindParam(':book_img', $book_img);

		$insertBook->execute();

		header("Location: books.php");
		exit(); // Good practice after a Location redirect
	}
?>
