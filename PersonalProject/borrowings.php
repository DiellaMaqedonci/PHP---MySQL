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
<?php $pageTitle = $is_admin ? "All borrowings" : "My borrowings";
//Codex layout helpers (session, safe output, navbar state)
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
if (!function_exists('e')) {
	function e($value) {
		return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
	}
}
$current  = basename($_SERVER['SCRIPT_NAME']);
$loggedIn = !empty($_SESSION['username']);
$isAdmin  = !empty($_SESSION['is_admin']);
function nav_active($file) {
	global $current;
	return $current === $file ? ' active" aria-current="page' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($pageTitle) ?> | Codex Electronic Library</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&family=Source+Serif+4:wght@500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
:root {
  --codex-ink: #12263A; --codex-teal: #1F6F78; --codex-amber: #E3A72F; --codex-paper: #F5F7F6; --codex-mist: #DCE5E8;
  --bs-body-bg: var(--codex-paper); --bs-body-color: #22313F;
  --bs-body-font-family: "IBM Plex Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
  --bs-heading-color: var(--codex-ink);
  --bs-primary: var(--codex-teal); --bs-primary-rgb: 31, 111, 120;
  --bs-link-color: var(--codex-teal); --bs-link-hover-color: var(--codex-ink);
  --bs-border-color: var(--codex-mist); --bs-border-radius: .35rem;
}
body { line-height: 1.6; }
h1, h2, h3, h4, h5 { font-family: "Source Serif 4", Georgia, serif; font-weight: 600; letter-spacing: -.01em; }
p { max-width: 70ch; }

/* Navbar */
.codex-nav { background: var(--codex-ink); border-bottom: 3px solid var(--codex-amber); }
.codex-nav .navbar-brand { font-family: "Source Serif 4", Georgia, serif; font-weight: 700; font-size: 1.45rem; color: #fff; }
.codex-nav .navbar-brand .brand-tag { color: var(--codex-amber); font-weight: 400; font-size: .9rem; margin-left: .35rem; }
.codex-nav .nav-link { color: rgba(255,255,255,.78); }
.codex-nav .nav-link:hover, .codex-nav .nav-link.active { color: #fff; }
.codex-nav .nav-link.active { box-shadow: inset 0 -2px 0 var(--codex-amber); }
.codex-nav .navbar-toggler { border-color: rgba(255,255,255,.4); }
.codex-nav .navbar-toggler-icon { filter: invert(1); }

/* Buttons */
.btn-primary {
  --bs-btn-bg: var(--codex-teal); --bs-btn-border-color: var(--codex-teal);
  --bs-btn-hover-bg: var(--codex-ink); --bs-btn-hover-border-color: var(--codex-ink);
  --bs-btn-active-bg: var(--codex-ink); --bs-btn-active-border-color: var(--codex-ink);
  --bs-btn-disabled-bg: var(--codex-teal); --bs-btn-disabled-border-color: var(--codex-teal);
}
.btn-accent {
  --bs-btn-color: var(--codex-ink); --bs-btn-bg: var(--codex-amber); --bs-btn-border-color: var(--codex-amber);
  --bs-btn-hover-color: var(--codex-ink); --bs-btn-hover-bg: #efba50; --bs-btn-hover-border-color: #efba50;
}
.btn-outline-primary {
  --bs-btn-color: var(--codex-teal); --bs-btn-border-color: var(--codex-teal);
  --bs-btn-hover-bg: var(--codex-teal); --bs-btn-hover-border-color: var(--codex-teal);
}

/* Forms */
.form-control, .form-select { background: #fff; border-color: #b9c8cd; }
.form-control:focus, .form-select:focus { border-color: var(--codex-teal); box-shadow: 0 0 0 .2rem rgba(31,111,120,.2); }
.form-label { font-weight: 500; }

/* Panels */
.codex-auth { max-width: 460px; margin: 3rem auto; }
.codex-panel { background: #fff; border: 1px solid var(--codex-mist); border-top: 4px solid var(--codex-teal); border-radius: var(--bs-border-radius); padding: 2rem; }

/* Hero */
.codex-hero { background: var(--codex-ink); color: #fff; padding: 4rem 0 3.5rem; }
.codex-hero h1 { color: #fff; font-size: clamp(2rem, 5vw, 3.2rem); max-width: 18ch; }
.codex-hero p { color: rgba(255,255,255,.8); font-size: 1.1rem; }

/* Book card: the spine is the signature element */
.book-card { display: flex; height: 100%; background: #fff; border: 1px solid var(--codex-mist); border-radius: var(--bs-border-radius); overflow: hidden; }
.book-card .spine { flex: 0 0 14px; background: var(--codex-teal); border-right: 3px solid var(--codex-amber); }
.col:nth-child(3n+2) .book-card .spine { background: var(--codex-ink); }
.col:nth-child(3n+3) .book-card .spine { background: #7a4b2a; }
.book-card .book-body { padding: 1.1rem 1.25rem; display: flex; flex-direction: column; flex: 1; }
.book-card .book-title { font-size: 1.15rem; margin-bottom: .1rem; }
.book-card .book-author { color: #5b6b77; font-size: .92rem; margin-bottom: .6rem; }
.book-card .book-desc { color: #3b4956; font-size: .95rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.book-card .book-meta { margin-top: auto; padding-top: .8rem; display: flex; justify-content: space-between; align-items: center; gap: .5rem; }
.rating { color: #b27d0c; font-weight: 600; }
.copies-ok { color: var(--codex-teal); }
.copies-none { color: #a33; }
.book-cover { width: 76px; height: 108px; object-fit: cover; border-radius: 3px; border: 1px solid var(--codex-mist); flex-shrink: 0; }
.book-cover-lg { width: 100%; max-width: 280px; height: auto; border-radius: var(--bs-border-radius); border: 1px solid var(--codex-mist); }

/* Tables */
.codex-table { background: #fff; border: 1px solid var(--codex-mist); }
.codex-table thead th { background: var(--codex-ink); color: #fff; font-weight: 500; border: 0; }
.codex-table tbody tr:hover { background: #eef4f5; }

/* Footer */
.alert { border-radius: var(--bs-border-radius); }
.codex-footer { background: var(--codex-ink); color: rgba(255,255,255,.7); border-top: 3px solid var(--codex-amber); font-size: .92rem; }

/* Accessibility */
a:focus-visible, .btn:focus-visible, .nav-link:focus-visible { outline: 3px solid var(--codex-amber); outline-offset: 2px; }
@media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
	</style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg codex-nav" data-bs-theme="dark">
	<div class="container">
		<a class="navbar-brand" href="home.php">Codex<span class="brand-tag">Electronic Library</span></a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#codexMenu" aria-controls="codexMenu" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="codexMenu">
			<ul class="navbar-nav me-auto">
				<li class="nav-item"><a class="nav-link<?= nav_active('home.php') ?>" href="home.php">Home</a></li>
				<?php if ($loggedIn): ?>
					<li class="nav-item"><a class="nav-link<?= nav_active('list_books.php') ?>" href="list_books.php">Books</a></li>
					<li class="nav-item"><a class="nav-link<?= nav_active('borrowings.php') ?>" href="borrowings.php">Borrowings</a></li>
					<?php if ($isAdmin): ?>
						<li class="nav-item"><a class="nav-link<?= nav_active('books.php') ?>" href="books.php">Add book</a></li>
					<?php endif; ?>
					<li class="nav-item"><a class="nav-link<?= nav_active('dashboard.php') ?>" href="dashboard.php">Dashboard</a></li>
				<?php endif; ?>
			</ul>
			<ul class="navbar-nav align-items-lg-center gap-lg-2">
				<?php if ($loggedIn): ?>
					<li class="nav-item text-white-50 me-lg-2">
						<?= e($_SESSION['name'] ?? $_SESSION['username']) ?>
						<?php if ($isAdmin): ?><span class="badge text-bg-warning ms-1">Admin</span><?php endif; ?>
					</li>
					<li class="nav-item"><a class="btn btn-accent btn-sm" href="logout.php">Log out</a></li>
				<?php else: ?>
					<li class="nav-item"><a class="nav-link<?= nav_active('login.php') ?>" href="login.php">Log in</a></li>
					<li class="nav-item"><a class="btn btn-accent btn-sm" href="index.php">Create account</a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</nav>

<main class="flex-grow-1">

<div class="container my-5">
	<h1 class="h2 mb-4"><?= $is_admin ? 'All borrowings' : 'My borrowings' ?></h1>
	<?php if (empty($borrowings_data)): ?>
		<div class="alert alert-info">No borrowings yet. <a href="list_books.php">Browse the books</a> to make a request.</div>
	<?php else: ?>
	<div class="table-responsive">
		<table class="table codex-table align-middle mb-0">
			<thead>
				<tr>
					<th>Book</th>
					<?php if ($is_admin): ?><th>User</th><?php endif; ?>
					<th>Copies</th>
					<th>Date</th>
					<th>Time</th>
					<th>Status</th>
					<?php if ($is_admin): ?><th class="text-end">Actions</th><?php endif; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($borrowings_data as $b): ?>
					<tr>
						<td><?= e($b['book_name']) ?></td>
						<?php if ($is_admin): ?><td><?= e($b['email']) ?></td><?php endif; ?>
						<td><?= e($b['nr_tickets']) ?></td>
						<td><?= e($b['date']) ?></td>
						<td><?= e($b['time']) ?></td>
						<td>
							<?php if ($b['is_approved'] === 'true' || $b['is_approved'] === '1'): ?>
								<span class="badge text-bg-success">Approved</span>
							<?php elseif ($b['is_approved'] === 'false' || $b['is_approved'] === '0'): ?>
								<span class="badge text-bg-danger">Declined</span>
							<?php else: ?>
								<span class="badge text-bg-warning">Pending</span>
							<?php endif; ?>
						</td>
						<?php if ($is_admin): ?>
							<td class="text-end">
								<a href="approve.php?id=<?= (int)$b['id'] ?>" class="btn btn-primary btn-sm">Approve</a>
								<a href="decline.php?id=<?= (int)$b['id'] ?>" class="btn btn-outline-danger btn-sm">Decline</a>
							</td>
						<?php endif; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php endif; ?>
</div>

</main>

<footer class="codex-footer mt-5 py-4">
	<div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
		<span>&copy; <?= date('Y') ?> Codex Electronic Library</span>
		<span>Borrow, read and discover.</span>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>