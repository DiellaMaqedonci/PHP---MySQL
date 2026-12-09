<?php 
	/* 
	 We will include config.php for connection with database.
	 We get the borrow id from the button in borrowings.php, take the borrowed copies out of the stock
	 and mark the request as approved.
	*/
	session_start();

	include_once('config.php');

	//Only logged in admins can approve borrowings
	if (empty($_SESSION['username'])) {
		header("Location: login.php");
		exit;
	}
	if (empty($_SESSION['is_admin'])) {
		header("Location: dashboard.php");
		exit;
	}
	if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		header("Location: borrowings.php");
		exit;
	}

	ensure_borrowing_schema($conn);

	$id = (int)($_POST['id'] ?? 0);

	if ($id > 0) {
		try {
			$conn->beginTransaction();

			//Lock the borrowing so it cannot be approved twice
			$lock = $conn->prepare("SELECT id, book_id, nr_borrowings, status FROM borrowings WHERE id = :id FOR UPDATE");
			$lock->bindValue(':id', $id, PDO::PARAM_INT);
			$lock->execute();
			$b = $lock->fetch();

			$message = null;
			if ($b && $b['status'] === 'pending') {
				$bookId = (int)$b['book_id'];
				$nr = (int)$b['nr_borrowings'];

				$stock = $conn->prepare("SELECT book_quantity FROM books WHERE id = :bid FOR UPDATE");
				$stock->bindValue(':bid', $bookId, PDO::PARAM_INT);
				$stock->execute();
				$available = $stock->fetchColumn();

				if ($available === false || (int)$available < $nr) {
					$message = "Not enough copies in stock to approve this request (" . (int)$available . " left, " . $nr . " requested).";
				} else {
					//The number of books left goes down by what the person borrowed
					$take = $conn->prepare("UPDATE books SET book_quantity = book_quantity - :n WHERE id = :bid");
					$take->bindValue(':n', $nr, PDO::PARAM_INT);
					$take->bindValue(':bid', $bookId, PDO::PARAM_INT);
					$take->execute();

					$ok = $conn->prepare("UPDATE borrowings SET status = 'approved' WHERE id = :id");
					$ok->bindValue(':id', $id, PDO::PARAM_INT);
					$ok->execute();
				}
			}

			if ($message === null) {
				$conn->commit();
			} else {
				$conn->rollBack();
				$_SESSION['flash_err'] = $message;
			}
		} catch (PDOException $e) {
			if ($conn->inTransaction()) {
				$conn->rollBack();
			}
			error_log($e->getMessage());
			$_SESSION['flash_err'] = "The request could not be approved. Please try again.";
		}

		//Keep the old is_approved column in sync (ignored if it has another format)
		try {
			$old = $conn->prepare("UPDATE `borrowings` SET `is_approved` = 'true' WHERE id = :id AND status = 'approved'");
			$old->bindValue(':id', $id, PDO::PARAM_INT);
			$old->execute();
		} catch (PDOException $e) {
			error_log($e->getMessage());
		}
	}

	header("Location: borrowings.php");
	exit;