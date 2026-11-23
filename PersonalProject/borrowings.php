<?php
/* Creating a session based on a session identifier, passed via a GET or POST request.
   We include config.php for the database connection.
*/

session_start();

include_once('config.php');

// Only logged in users can see borrowings
if (empty($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$user_id  = (int)$_SESSION['id'];
$is_admin = !empty($_SESSION['is_admin']);

/*
If the user is admin we fetch all borrowings and show an option to approve or decline each one
(links to approve.php and decline.php). If the user is not admin we only fetch their own borrowings.
*/
if ($is_admin) {
    $sql = "SELECT books.book_name, users.email, borrowings.id, borrowings.nr_tickets,
                   borrowings.date, borrowings.is_approved, borrowings.time
            FROM books
            INNER JOIN borrowings ON books.id = borrowings.book_id
            INNER JOIN users ON users.id = borrowings.user_id
            ORDER BY borrowings.date DESC";

    $selectBorrowings = $conn->prepare($sql);
    $selectBorrowings->execute();
    $borrowings_data = $selectBorrowings->fetchAll();
} else {
    $sql = "SELECT books.book_name, users.email, borrowings.id, borrowings.nr_tickets,
                   borrowings.date, borrowings.is_approved, borrowings.time
            FROM books
            INNER JOIN borrowings ON books.id = borrowings.book_id
            INNER JOIN users ON users.id = borrowings.user_id
            WHERE borrowings.user_id = :user_id
            ORDER BY borrowings.date DESC";

    $selectBorrowings = $conn->prepare($sql);
    $selectBorrowings->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $selectBorrowings->execute();
    $borrowings_data = $selectBorrowings->fetchAll();
}
?>