<?php
//Initialization of some variables for maintaining database data
$user = "root";
$pass = "";
$server = "localhost";
$dbname = "personalproject";

try {
	//Creating a PDO to connect with database
	$conn = new PDO(
		"mysql:host=$server;dbname=$dbname;charset=utf8mb4",
		$user,
		$pass,
		[
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		]
	);
} catch (PDOException $e) {
	//Log the real error, show a generic message to the user
	error_log($e->getMessage());
	die("Database connection failed.");
}

//Adds what the borrow / return system needs, only if it is not there yet (safe to call on every request)
function ensure_borrowing_schema($conn)
{
	static $done = false;
	if ($done) {
		return;
	}
	$done = true;

	try {
		$types = [];
		foreach ($conn->query("SHOW COLUMNS FROM borrowings")->fetchAll() as $col) {
			$types[$col['Field']] = strtolower($col['Type']);
		}

		//status: pending / approved / declined
		if (!isset($types['status'])) {
			$conn->exec("ALTER TABLE borrowings ADD status VARCHAR(20) NOT NULL DEFAULT 'pending'");
			//Requests that were approved before this update stay approved
			if (isset($types['is_approved'])) {
				if (strpos($types['is_approved'], 'int') !== false) {
					$conn->exec("UPDATE borrowings SET status = 'approved' WHERE is_approved = 1");
				} else {
					$conn->exec("UPDATE borrowings SET status = 'approved' WHERE is_approved = 'true'");
				}
			}
		}

		//How many of the borrowed copies were already brought back
		if (!isset($types['returned_qty'])) {
			$conn->exec("ALTER TABLE borrowings ADD returned_qty INT NOT NULL DEFAULT 0");
		}

		//History of every return form that was filled in
		$conn->exec("CREATE TABLE IF NOT EXISTS book_returns (
			id INT AUTO_INCREMENT PRIMARY KEY,
			borrowing_id INT NOT NULL,
			user_id INT NOT NULL,
			book_id INT NOT NULL,
			qty INT NOT NULL,
			book_condition VARCHAR(20) NOT NULL DEFAULT 'Good',
			note VARCHAR(500) NULL,
			returned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
	} catch (PDOException $e) {
		error_log($e->getMessage());
	}
}