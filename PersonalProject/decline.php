<?php 
	/* 
	 We will include config.php for connection with database.
	 We will get the booking id from the button in borrowings.php and mark the request as declined
	 (the stock does not change, because nothing was taken out yet)
	*/
	session_start();

	include_once('config.php');

	//Only logged in admins can decline bookings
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
			//Only a request that is still waiting can be declined
			$sql = "UPDATE borrowings SET status = 'declined' WHERE id = :id AND status = 'pending'";
			$prep = $conn->prepare($sql);
			$prep->bindValue(':id', $id, PDO::PARAM_INT);
			$prep->execute();
		} catch (PDOException $e) {
			error_log($e->getMessage());
			$_SESSION['flash_err'] = "The request could not be declined. Please try again.";
		}

		//Keep the old is_approved column in sync (ignored if it has another format)
		try {
			$old = $conn->prepare("UPDATE `borrowings` SET `is_approved` = 'false' WHERE id = :id AND status = 'declined'");
			$old->bindValue(':id', $id, PDO::PARAM_INT);
			$old->execute();
		} catch (PDOException $e) {
			error_log($e->getMessage());
		}
	}

	header("Location: borrowings.php");
	exit;