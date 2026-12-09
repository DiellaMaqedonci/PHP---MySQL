<?php	

//Including config.php file for connection with database 
	session_start();

	include_once('config.php');

	//Only logged in admins can add books
	if (empty($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}
	if (empty($_SESSION['is_admin'])) {
		header("Location: dashboard.php");
		exit;
	}

//If the button Add Book in books.php is pressed, we will get datas that users added into the form, and insert them into database :
	if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit']))
	{

		$book_name = trim($_POST['book_name'] ?? '');
		$book_author = trim($_POST['book_author'] ?? '');
		$book_desc = trim($_POST['book_desc'] ?? '');
		$book_quantity = (int)($_POST['book_quantity'] ?? 0);
		$book_rating = (float)($_POST['book_rating'] ?? 0);
		$book_img = trim($_POST['book_img'] ?? '');

		if ($book_name === '' || $book_author === '' || $book_desc === '') {
			die("Please fill in the title, author and description. <a href='books.php'>Go back</a>");
		}
		if ($book_quantity < 0 || $book_rating < 0 || $book_rating > 5) {
			die("Copies must be 0 or more and the rating between 0 and 5. <a href='books.php'>Go back</a>");
		}

		//If a cover file was uploaded, save it in the images/ folder and store only its file name
		if (!empty($_FILES['book_file']['name'])) {
			if ($_FILES['book_file']['error'] !== UPLOAD_ERR_OK) {
				die("The image could not be uploaded. <a href='books.php'>Go back</a>");
			}
			$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
			$ext = strtolower(pathinfo($_FILES['book_file']['name'], PATHINFO_EXTENSION));
			if (!in_array($ext, $allowed, true) || @getimagesize($_FILES['book_file']['tmp_name']) === false) {
				die("The cover must be a JPG, PNG, WEBP or GIF image. <a href='books.php'>Go back</a>");
			}
			if ($_FILES['book_file']['size'] > 5 * 1024 * 1024) {
				die("The image is too big (max 5 MB). <a href='books.php'>Go back</a>");
			}
			$dir = __DIR__ . '/images';
			if (!is_dir($dir)) {
				mkdir($dir, 0755, true);
			}
			$fileName = bin2hex(random_bytes(8)) . '.' . $ext;
			if (!move_uploaded_file($_FILES['book_file']['tmp_name'], $dir . '/' . $fileName)) {
				die("The image could not be saved. <a href='books.php'>Go back</a>");
			}
			$book_img = $fileName;
		}

		//Find the column that holds the cover image (its name in your table may differ), or create it if it does not exist
		try {
			$imgColumn = null;
			foreach ($conn->query("SHOW COLUMNS FROM books")->fetchAll() as $col) {
				if (preg_match('/(img|image|photo|picture|pic|cover)/i', $col['Field'])) {
					$imgColumn = $col['Field'];
					break;
				}
			}
			if ($imgColumn === null) {
				$conn->exec("ALTER TABLE books ADD book_img VARCHAR(255) NULL");
				$imgColumn = 'book_img';
			}
		} catch (PDOException $e) {
			error_log($e->getMessage());
			die("Could not check the books table. <a href='books.php'>Go back</a>");
		}
		$imgColumnSql = "`" . str_replace("`", "``", $imgColumn) . "`";

		$sql = "INSERT INTO books(book_name, book_author,book_desc, book_quantity, book_rating, $imgColumnSql) VALUES (:book_name, :book_author, :book_desc, :book_quantity, :book_rating, :book_img)";

		$insertBook = $conn->prepare($sql);
			

		$insertBook->bindParam(':book_name', $book_name);
		$insertBook->bindParam(':book_desc', $book_desc);
		$insertBook->bindParam(':book_quantity', $book_quantity);
		$insertBook->bindParam(':book_author', $book_author);
		$insertBook->bindParam(':book_rating', $book_rating);
		$insertBook->bindParam(':book_img', $book_img);

		try {
			$insertBook->execute();
		} catch (PDOException $e) {
			error_log($e->getMessage());
			//Show the real reason only on your own computer
			$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
			die("The book could not be added." . ($local ? " " . htmlspecialchars($e->getMessage()) : "") . " <a href='books.php'>Go back</a>");
		}

		header("Location: list_books.php");
		exit;

	}

	header("Location: books.php");
	exit;