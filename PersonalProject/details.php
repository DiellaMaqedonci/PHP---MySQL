<?php 
  /*Creating a session  based on a session identifier, passed via a GET or POST request.
  We will include config.php for connection with database.
  We will get the data of books from database based on each books ids.
  Creating a form which will post some of those datas into book.php file
  */
	session_start();
  
   include_once('config.php');
   $id = $_GET['id'] ?? 0;
   $_SESSION['movie_id'] = $id;
   $sql = "SELECT * FROM books WHERE id=:id";
   $selectBook = $conn->prepare($sql);
   $selectBook->bindParam(":id",$id);
   $selectBook->execute();
   $book_data = $selectBook->fetch();
?>
<?php $pageTitle = $book_data ? $book_data['book_name'] : "Book not found";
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
//Finds the primary key of a row even if the column is not called exactly 'id'
function row_id($row) {
	foreach (['id', 'book_id', 'user_id', 'ID'] as $key) {
		if (isset($row[$key])) {
			return (int)$row[$key];
		}
	}
	return 0;
}
//Turns what is stored in books.book_img into a usable image address:
//full links (http/https) and paths with a folder are used as they are, a bare file name is looked up in the images/ folder
function book_img($path) {
	$path = trim((string)$path);
	if ($path === '') {
		return '';
	}
	if (preg_match('#^(https?:)?//#i', $path) || strpos($path, '/') !== false) {
		return $path;
	}
	return 'images/' . $path;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= e($pageTitle) ?> | NovaShelf Electronic Library</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
:root {
  --codex-navy: #0F2540; --codex-blue: #1D4ED8; --codex-bg: #F4F6F9; --codex-surface: #FFFFFF;
  --codex-line: #E2E8F0; --codex-text: #1E293B; --codex-muted: #64748B;
  --bs-body-bg: var(--codex-bg); --bs-body-color: var(--codex-text);
  --bs-body-font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  --bs-heading-color: var(--codex-navy);
  --bs-link-color: var(--codex-blue); --bs-link-hover-color: var(--codex-navy);
  --bs-border-color: var(--codex-line); --bs-border-radius: .5rem;
}
body { line-height: 1.6; }
h1, h2, h3, h4, h5 { font-weight: 600; letter-spacing: -.01em; }
p { max-width: 70ch; }

/* Navbar */
.codex-nav { background: var(--codex-navy); }
.codex-nav .navbar-brand { font-size: 1.35rem; font-weight: 700; color: #fff; }
.codex-nav .navbar-brand .brand-accent { color: #93C5FD; }
.codex-nav .navbar-brand small { color: rgba(255,255,255,.55); font-weight: 400; font-size: .75rem; margin-left: .6rem; }
.codex-nav .nav-link { color: rgba(255,255,255,.75); }
.codex-nav .nav-link:hover, .codex-nav .nav-link.active { color: #fff; }
.codex-nav .nav-link.active { box-shadow: inset 0 -2px 0 #93C5FD; }

/* Buttons */
.btn-primary {
  --bs-btn-bg: var(--codex-blue); --bs-btn-border-color: var(--codex-blue);
  --bs-btn-hover-bg: #1E40AF; --bs-btn-hover-border-color: #1E40AF;
  --bs-btn-active-bg: #1E3A8A; --bs-btn-active-border-color: #1E3A8A;
  --bs-btn-disabled-bg: var(--codex-blue); --bs-btn-disabled-border-color: var(--codex-blue);
}
.btn-accent {
  --bs-btn-color: var(--codex-navy); --bs-btn-bg: #fff; --bs-btn-border-color: #CBD5E1;
  --bs-btn-hover-color: var(--codex-navy); --bs-btn-hover-bg: #F1F5F9; --bs-btn-hover-border-color: #CBD5E1;
}
.btn-outline-primary {
  --bs-btn-color: var(--codex-blue); --bs-btn-border-color: #BFCCF5;
  --bs-btn-hover-bg: var(--codex-blue); --bs-btn-hover-border-color: var(--codex-blue);
}

/* Forms */
.form-control, .form-select { border-color: #CBD5E1; }
.form-control:focus, .form-select:focus { border-color: var(--codex-blue); box-shadow: 0 0 0 .2rem rgba(29,78,216,.15); }
.form-label { font-weight: 500; font-size: .92rem; }

/* Panels */
.codex-auth { max-width: 440px; margin: 3rem auto; }
.codex-panel { background: var(--codex-surface); border: 1px solid var(--codex-line); border-radius: .75rem; padding: 2rem; box-shadow: 0 1px 3px rgba(15,37,64,.06); }

/* Hero */
.codex-hero { background: var(--codex-navy); color: #fff; padding: 3.5rem 0; }
.codex-hero h1 { color: #fff; font-size: clamp(2rem, 5vw, 2.8rem); font-weight: 700; }
.codex-hero h1 span { color: #93C5FD; }
.codex-hero p { color: rgba(255,255,255,.75); font-size: 1.05rem; }

/* Book cards */
.cover { position: relative; aspect-ratio: 2 / 3; display: grid; place-items: center; overflow: hidden; background: #E2E8F0; }
.cover .cover-initial { font-size: 3.5rem; font-weight: 700; color: #94A3B8; }
.cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.book-card { background: var(--codex-surface); border: 1px solid var(--codex-line); border-radius: .6rem; overflow: hidden; height: 100%; display: flex; flex-direction: column; box-shadow: 0 1px 2px rgba(15,37,64,.05); }
.book-card:hover { border-color: #94A3B8; }
.book-card .book-body { padding: .9rem 1rem 1rem; display: flex; flex-direction: column; flex: 1; }
.book-card .book-title { font-size: 1rem; margin-bottom: .1rem; }
.book-card .book-title a { color: var(--codex-navy); text-decoration: none; }
.book-card .book-title a:hover { color: var(--codex-blue); }
.book-card .book-author { color: var(--codex-muted); font-size: .88rem; margin-bottom: .6rem; }
.book-card .book-meta { margin-top: auto; display: flex; justify-content: space-between; align-items: center; font-size: .86rem; }
.rating { color: #B45309; font-weight: 600; }
.copies-ok { color: #15803D; }
.copies-none { color: #B91C1C; }
.cover-lg { border-radius: .6rem; border: 1px solid var(--codex-line); max-width: 300px; box-shadow: 0 6px 20px rgba(15,37,64,.12); }

/* Tables */
.codex-table { --bs-table-bg: #fff; --bs-table-hover-bg: #F8FAFC; border: 1px solid var(--codex-line); }
.codex-table thead th { background: #F1F5F9; color: #475569; font-weight: 600; font-size: .85rem; border-bottom: 1px solid var(--codex-line); }

/* Footer */
.codex-footer { background: #fff; border-top: 1px solid var(--codex-line); color: var(--codex-muted); font-size: .9rem; }

/* Accessibility */
a:focus-visible, .btn:focus-visible, .nav-link:focus-visible { outline: 3px solid #93C5FD; outline-offset: 2px; }
@media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
	</style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg codex-nav" data-bs-theme="dark">
	<div class="container">
		<a class="navbar-brand" href="home.php">Nova<span class="brand-accent">Shelf</span><small>Electronic Library</small></a>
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
						<?php if ($isAdmin): ?><span class="badge text-bg-light ms-1">Admin</span><?php endif; ?>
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
<?php if (!$book_data): ?>
	<div class="alert alert-warning">This book could not be found. <a href="list_books.php">Back to books</a></div>
<?php else: ?>
	<div class="row g-5">
		<div class="col-md-4">
			<div class="cover cover-lg">
				<span class="cover-initial"><?= e(mb_strtoupper(mb_substr($book_data['book_name'], 0, 1))) ?></span>
				<?php $src = book_img($book_data['book_img'] ?? ''); if ($src !== ''): ?>
					<img src="<?= e($src) ?>" alt="Cover of <?= e($book_data['book_name']) ?>" onerror="this.remove()">
				<?php endif; ?>
			</div>
		</div>
		<div class="col-md-8">
			<h1 class="h2"><?= e($book_data['book_name']) ?></h1>
			<p class="text-muted mb-2">by <?= e($book_data['book_author']) ?></p>
			<p class="rating mb-3">&#9733; <?= e($book_data['book_rating']) ?> / 5</p>
			<p><?= nl2br(e($book_data['book_desc'])) ?></p>
			<p class="<?= $book_data['book_quantity'] > 0 ? 'copies-ok' : 'copies-none' ?>">
				<?= $book_data['book_quantity'] > 0 ? e($book_data['book_quantity']) . ' copies available' : 'No copies available right now' ?>
			</p>

			<div class="codex-panel mt-4">
				<h2 class="h4 mb-3">Request a borrowing</h2>
				<?php if (empty($_SESSION['username'])): ?>
					<p class="mb-0"><a href="login.php">Log in</a> or <a href="index.php">create an account</a> to borrow this book.</p>
				<?php else: ?>
					<form action="borrow.php" method="post">
						<div class="row g-3">
							<div class="col-sm-4">
								<label for="nr_tickets" class="form-label">Number of copies</label>
								<input type="number" class="form-control" id="nr_tickets" name="nr_tickets" min="1" max="<?= max(1, (int)$book_data['book_quantity']) ?>" value="1" required>
							</div>
							<div class="col-sm-4">
								<label for="date" class="form-label">Pick-up date</label>
								<input type="date" class="form-control" id="date" name="date" min="<?= date('Y-m-d') ?>" required>
							</div>
							<div class="col-sm-4">
								<label for="time" class="form-label">Pick-up time</label>
								<input type="time" class="form-control" id="time" name="time" required>
							</div>
						</div>
						<button type="submit" class="btn btn-primary mt-3" <?= $book_data['book_quantity'] > 0 ? '' : 'disabled' ?>>Send request</button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
<?php endif; ?>
</div>

</main>

<footer class="codex-footer mt-5 py-4">
	<div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
		<span>&copy; <?= date('Y') ?> NovaShelf Electronic Library</span>
		<span>Browse and borrow books online.</span>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>