<?php 
 /*
  We will include config.php for connection with database.
  We will fetch all datas from books in database and show them.
  */
	
   include_once('config.php');

   $sql = "SELECT * FROM books";
   $selectBooks = $conn->prepare($sql);
   $selectBooks->execute();
   $books_data = $selectBooks->fetchAll();



 ?>
<?php $pageTitle = "Home";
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
//Finds the cover image value of a book row, whatever the column is called (book_img, book_image, image, photo, cover...)
function row_img($row) {
	foreach ($row as $key => $value) {
		if (is_string($key) && preg_match('/(img|image|photo|picture|pic|cover)/i', $key)) {
			return (string)$value;
		}
	}
	return '';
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
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lora:ital,wght@0,400;0,500;1,400&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
:root {
  --wood-dark: #2A1B12; --wood: #5B3A1F; --paper: #EFE4CC; --paper-light: #FBF5E6; --paper-line: #DCCCA8;
  --burgundy: #7A1F2B; --forest: #1F4D3A; --gold: #C79A3B; --gold-soft: #E8C77A; --ink: #2B1D14; --muted: #7A6A58;
  --bs-body-bg: var(--paper); --bs-body-color: var(--ink);
  --bs-body-font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  --bs-heading-color: var(--wood-dark);
  --bs-link-color: var(--burgundy); --bs-link-hover-color: var(--wood-dark);
  --bs-border-color: var(--paper-line); --bs-border-radius: .4rem;
}
body { line-height: 1.65;
  background-color: var(--paper);
  background-image: radial-gradient(circle at 20% 0%, rgba(199,154,59,.10), transparent 40%), repeating-linear-gradient(0deg, rgba(91,58,31,.025) 0 2px, transparent 2px 6px); }
h1, h2, h3, h4, h5 { font-family: "Playfair Display", Georgia, serif; font-weight: 700; }
p { max-width: 70ch; }

/* Navbar */
.codex-nav { background: var(--wood-dark); border-bottom: 3px solid var(--gold); }
.codex-nav .navbar-brand { font-family: "Playfair Display", Georgia, serif; font-size: 1.5rem; font-weight: 700; color: #fff; display: flex; align-items: center; gap: .55rem; }
.codex-nav .navbar-brand .brand-accent { color: var(--gold-soft); }
.codex-nav .navbar-brand small { font-family: "Inter", sans-serif; color: rgba(255,255,255,.5); font-weight: 400; font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; margin-left: .3rem; }
.codex-nav .nav-link { color: rgba(255,255,255,.72); }
.codex-nav .nav-link:hover, .codex-nav .nav-link.active { color: #fff; }
.codex-nav .nav-link.active { box-shadow: inset 0 -2px 0 var(--gold); }

/* Buttons */
.btn-primary {
  --bs-btn-bg: var(--burgundy); --bs-btn-border-color: var(--burgundy);
  --bs-btn-hover-bg: #5a1620; --bs-btn-hover-border-color: #5a1620;
  --bs-btn-active-bg: #5a1620; --bs-btn-active-border-color: #5a1620;
  --bs-btn-disabled-bg: var(--burgundy); --bs-btn-disabled-border-color: var(--burgundy);
}
.btn-accent {
  --bs-btn-color: var(--wood-dark); --bs-btn-bg: var(--gold); --bs-btn-border-color: var(--gold);
  --bs-btn-hover-color: var(--wood-dark); --bs-btn-hover-bg: var(--gold-soft); --bs-btn-hover-border-color: var(--gold-soft); font-weight: 600;
}
.btn-outline-primary {
  --bs-btn-color: var(--burgundy); --bs-btn-border-color: var(--burgundy);
  --bs-btn-hover-bg: var(--burgundy); --bs-btn-hover-border-color: var(--burgundy);
}
.btn-outline-danger { --bs-btn-color: var(--burgundy); --bs-btn-border-color: var(--burgundy); --bs-btn-hover-bg: var(--burgundy); --bs-btn-hover-border-color: var(--burgundy); }

/* Forms */
.form-control, .form-select { background: #fff; border-color: #D8C9A8; }
.form-control:focus, .form-select:focus { border-color: var(--burgundy); box-shadow: 0 0 0 .2rem rgba(122,31,43,.18); }
.form-label { font-weight: 500; font-size: .92rem; }

/* Paper panels (login, register, forms) */
.codex-auth { max-width: 460px; margin: 3rem auto; }
.codex-panel { background: var(--paper-light); border: 1px solid var(--paper-line); border-radius: .4rem; padding: 2.2rem; position: relative;
  box-shadow: 0 10px 30px rgba(43,29,20,.12); outline: 1px solid var(--paper-line); outline-offset: -9px; }
.codex-panel h1, .codex-panel h2 { text-align: center; }
.codex-panel::before { content: ""; position: absolute; top: -1px; left: 14%; right: 14%; height: 4px; background: var(--gold); border-radius: 0 0 4px 4px; }

/* Hero with a shelf of books */
.codex-hero { background: radial-gradient(900px 400px at 80% 100%, rgba(199,154,59,.22), transparent 60%), linear-gradient(180deg, #2A1B12, #3a2516); color: #fff; padding: 3.5rem 0 0; overflow: hidden; }
.codex-hero h1 { color: #fff; font-size: clamp(2.2rem, 5vw, 3.3rem); line-height: 1.15; }
.codex-hero h1 span { color: var(--gold-soft); font-style: italic; }
.codex-hero p.lead-text { color: rgba(255,255,255,.75); font-size: 1.08rem; }
.shelf { overflow: hidden; display: flex; align-items: flex-end; gap: 3px; padding: 0 1.2rem; min-height: 230px; }
.bk { position: relative; width: var(--w); height: var(--h); flex: none; border-radius: 3px 3px 1px 1px;
  background: linear-gradient(90deg, rgba(0,0,0,.35), rgba(255,255,255,.14) 28%, rgba(0,0,0,.05) 60%, rgba(0,0,0,.3)), var(--c); box-shadow: 2px 0 4px rgba(0,0,0,.35); }
.bk::before, .bk::after { content: ""; position: absolute; left: 0; right: 0; height: 3px; background: var(--gold-soft); opacity: .8; }
.bk::before { top: 16px; box-shadow: 0 7px 0 rgba(232,199,122,.55); }
.bk::after { bottom: 16px; }
.bk.lean { transform: rotate(9deg); transform-origin: bottom left; margin-left: 14px; margin-right: 22px; }
.plank { height: 18px; background: linear-gradient(#9a6a3c, #5B3A1F); border-radius: 2px; box-shadow: 0 10px 18px rgba(0,0,0,.45); }

/* Section titles with a gold rule */
.section-title { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.8rem; }
.section-title::before, .section-title::after { content: ""; flex: 1; height: 1px; background: linear-gradient(90deg, transparent, var(--gold)); }
.section-title::after { background: linear-gradient(270deg, transparent, var(--gold)); }
.section-title span { font-family: "Playfair Display", Georgia, serif; font-size: 1.9rem; font-weight: 700; color: var(--wood-dark); }

/* Book cards: covers look like real books */
.cover { position: relative; aspect-ratio: 2 / 3; display: grid; place-items: center; overflow: hidden; border-radius: 3px 8px 8px 3px;
  background: linear-gradient(145deg, #7A1F2B, #4a1119); box-shadow: 4px 6px 14px rgba(43,29,20,.35); }
.cover .cover-initial { font-family: "Playfair Display", serif; font-size: 4rem; font-weight: 700; color: rgba(232,199,122,.7); }
.cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; }
.cover.has-img { background: #E9DCC0; }
.cover.has-img .cover-initial { visibility: hidden; }
.cover.has-img::after { display: none; }
.cover-lg.has-img { aspect-ratio: auto; background: transparent; box-shadow: none; overflow: visible; }
.cover-lg.has-img img { position: static; width: 100%; height: auto; display: block; border-radius: 4px; box-shadow: 6px 10px 26px rgba(43,29,20,.4); }
.shelf-slot { position: relative; padding-bottom: 12px; }
.shelf-slot::after { content: ""; position: absolute; left: -6px; right: -6px; bottom: 0; height: 12px; border-radius: 2px; background: linear-gradient(#9a6a3c, #5B3A1F); box-shadow: 0 5px 8px rgba(0,0,0,.3); }
.shelf-strip { display: flex; align-items: flex-end; justify-content: center; gap: 3px; height: 74px; overflow: hidden; padding: 0 1rem; background: linear-gradient(180deg, #3a2516, #2A1B12); border-bottom: 11px solid #5B3A1F; box-shadow: 0 6px 12px rgba(0,0,0,.25); }
.shelf-strip .bk::before { top: 9px; box-shadow: 0 5px 0 rgba(232,199,122,.55); }
.shelf-strip .bk::after { bottom: 9px; }
.stack { display: block; margin: -.3rem auto .9rem; }
.feature { text-align: center; padding: 1.6rem 1.2rem; background: var(--paper-light); border: 1px solid var(--paper-line); border-radius: .5rem; height: 100%; }
.feature svg { width: 46px; height: 46px; stroke: var(--burgundy); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; margin-bottom: .8rem; }
.feature h3 { font-size: 1.15rem; }
.feature p { color: var(--muted); margin: 0 auto; font-size: .94rem; }
.quote-band { background: linear-gradient(180deg, #3a2516, #2A1B12); color: #fff; text-align: center; padding: 3.2rem 1rem; border-top: 3px solid var(--gold); margin-top: 3rem; }
.quote-band blockquote { font-family: "Playfair Display", Georgia, serif; font-style: italic; font-size: clamp(1.3rem, 3vw, 1.9rem); max-width: 28ch; margin: 0 auto .8rem; }
.quote-band blockquote::before { content: "\201C"; display: block; font-size: 3.4rem; line-height: .6; color: var(--gold); }
.quote-band cite { color: var(--gold-soft); font-style: normal; font-size: .9rem; letter-spacing: .1em; text-transform: uppercase; }
.cover::after { content: ""; position: absolute; inset: 0; pointer-events: none;
  background: linear-gradient(90deg, rgba(0,0,0,.35) 0, rgba(255,255,255,.18) 4%, rgba(0,0,0,.10) 7%, transparent 14%); }
.col:nth-child(4n+2) .cover { background: linear-gradient(145deg, #1F4D3A, #12291f); }
.col:nth-child(4n+3) .cover { background: linear-gradient(145deg, #1E3A5F, #101f33); }
.col:nth-child(4n+4) .cover { background: linear-gradient(145deg, #8a5a1c, #4f3210); }
.book-card { height: 100%; display: flex; flex-direction: column; padding: 1rem 1rem 1.1rem; background: var(--paper-light); border: 1px solid var(--paper-line); border-radius: .5rem; transition: box-shadow .2s, transform .2s; }
.book-card:hover { box-shadow: 0 12px 26px rgba(43,29,20,.18); transform: translateY(-3px); }
.book-card .book-body { padding-top: 1rem; display: flex; flex-direction: column; flex: 1; }
.book-card .book-title { font-size: 1.08rem; margin-bottom: .1rem; line-height: 1.25; }
.book-card .book-title a { color: var(--wood-dark); text-decoration: none; }
.book-card .book-title a:hover { color: var(--burgundy); }
.book-card .book-author { color: var(--muted); font-size: .88rem; font-style: italic; margin-bottom: .7rem; }
.book-card .book-meta { margin-top: auto; padding-top: .6rem; border-top: 1px dashed var(--paper-line); display: flex; justify-content: space-between; align-items: center; font-size: .86rem; }
.rating { color: #B7791F; font-weight: 600; }
.copies-ok { color: #2f6f4f; font-weight: 500; }
.copies-none { color: var(--burgundy); font-weight: 500; }
.cover-lg { max-width: 300px; }
.book-story { font-family: "Lora", Georgia, serif; font-size: 1.08rem; line-height: 1.8; border-left: 3px solid var(--gold); padding-left: 1.1rem; color: #3b2b1f; }

/* Tables */
.codex-table { --bs-table-bg: var(--paper-light); --bs-table-hover-bg: #F6EBD3; --bs-table-border-color: var(--paper-line); border: 1px solid var(--paper-line); }
.codex-table thead th { background: var(--wood-dark); color: var(--gold-soft); font-family: "Playfair Display", serif; font-weight: 600; border: 0; }

/* Footer */
.codex-footer { background: var(--wood-dark); color: rgba(255,255,255,.6); border-top: 3px solid var(--gold); font-size: .9rem; }
.codex-footer .brand-mini { font-family: "Playfair Display", serif; color: var(--gold-soft); }

/* Accessibility */
a:focus-visible, .btn:focus-visible, .nav-link:focus-visible { outline: 3px solid var(--gold); outline-offset: 2px; }
@media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
	</style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg codex-nav" data-bs-theme="dark">
	<div class="container">
		<a class="navbar-brand" href="home.php"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#E8C77A" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 5.5C4.5 4 8 4 12 6c4-2 7.5-2 10-.5V19c-2.5-1.5-6-1.5-10 .5-4-2-7.5-2-10-.5z"/><path d="M12 6v13.5"/></svg><span>Nova<span class="brand-accent">Shelf</span></span><small>Electronic Library</small></a>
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

<section class="codex-hero">
	<div class="container">
		<div class="row align-items-end g-4">
			<div class="col-lg-6 pb-lg-5">
				<h1>Your library, <span>open</span> day and night.</h1>
				<p class="lead-text mb-4">Browse the NovaShelf collection, see which books are on the shelf and request a borrowing in a few clicks.</p>
				<?php if (empty($_SESSION['username'])): ?>
					<a href="index.php" class="btn btn-accent btn-lg">Create a free account</a>
					<a href="login.php" class="btn btn-outline-light btn-lg ms-2">Log in</a>
				<?php else: ?>
					<a href="list_books.php" class="btn btn-accent btn-lg">Browse books</a>
					<a href="borrowings.php" class="btn btn-outline-light btn-lg ms-2">My borrowings</a>
				<?php endif; ?>
			</div>
			<div class="col-lg-6">
				<div class="shelf" aria-hidden="true" style="min-height:190px"><span class="bk" style="--w:38px;--h:108px;--c:#1F4D3A"></span><span class="bk" style="--w:32px;--h:160px;--c:#1F4D3A"></span><span class="bk" style="--w:25px;--h:139px;--c:#8a5a1c"></span><span class="bk" style="--w:38px;--h:136px;--c:#B4533A"></span><span class="bk" style="--w:35px;--h:102px;--c:#E4D7BC"></span><span class="bk" style="--w:35px;--h:121px;--c:#8a5a1c"></span><span class="bk lean" style="--w:27px;--h:163px;--c:#7A1F2B"></span><span class="bk" style="--w:30px;--h:136px;--c:#1E3A5F"></span><span class="bk" style="--w:31px;--h:150px;--c:#B4533A"></span><span class="bk" style="--w:39px;--h:110px;--c:#1E3A5F"></span><span class="bk" style="--w:38px;--h:151px;--c:#4a3a22"></span><span class="bk" style="--w:32px;--h:117px;--c:#B4533A"></span><span class="bk" style="--w:41px;--h:135px;--c:#B4533A"></span><span class="bk" style="--w:35px;--h:148px;--c:#C79A3B"></span></div><div class="plank"></div><div class="shelf" aria-hidden="true" style="min-height:190px"><span class="bk" style="--w:28px;--h:110px;--c:#1E3A5F"></span><span class="bk" style="--w:28px;--h:129px;--c:#C79A3B"></span><span class="bk" style="--w:24px;--h:162px;--c:#8a5a1c"></span><span class="bk" style="--w:29px;--h:133px;--c:#5B2A4E"></span><span class="bk" style="--w:24px;--h:118px;--c:#B4533A"></span><span class="bk" style="--w:41px;--h:147px;--c:#8a5a1c"></span><span class="bk" style="--w:42px;--h:140px;--c:#1E3A5F"></span><span class="bk" style="--w:40px;--h:106px;--c:#E4D7BC"></span><span class="bk" style="--w:41px;--h:150px;--c:#B4533A"></span><span class="bk" style="--w:36px;--h:150px;--c:#1F4D3A"></span><span class="bk" style="--w:39px;--h:151px;--c:#7A1F2B"></span><span class="bk" style="--w:30px;--h:108px;--c:#C79A3B"></span><span class="bk" style="--w:38px;--h:120px;--c:#1F4D3A"></span><span class="bk" style="--w:34px;--h:106px;--c:#1F4D3A"></span></div>
			</div>
		</div>
	</div>
	<div class="plank"></div>
</section>

<div class="container mt-5">
	<div class="row g-4">
		<div class="col-md-4"><div class="feature">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 5.5C4.5 4 8 4 12 6c4-2 7.5-2 10-.5V19c-2.5-1.5-6-1.5-10 .5-4-2-7.5-2-10-.5z"/><path d="M12 6v13.5"/></svg>
			<h3>Browse the shelves</h3><p>Look through every title, author and rating in the collection.</p>
		</div></div>
		<div class="col-md-4"><div class="feature">
			<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h6M7 14h4"/><circle cx="17" cy="11" r="1.6"/></svg>
			<h3>Request a borrowing</h3><p>Pick the book, the number of copies and the day you want to collect it.</p>
		</div></div>
		<div class="col-md-4"><div class="feature">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-6-4-6 4z"/></svg>
			<h3>Collect and read</h3><p>Once the librarian approves, your book is waiting for you.</p>
		</div></div>
	</div>
</div>

<div class="container my-5">
	<h2 class="section-title"><span>From our shelves</span></h2>
	<?php if (empty($books_data)): ?>
		<div class="alert alert-info">No books have been added yet.</div>
	<?php else: ?>
	<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
		<?php foreach ($books_data as $book): ?>
			<div class="col">
				<article class="book-card">
					<a href="details.php?id=<?= row_id($book) ?>" aria-label="<?= e($book['book_name']) ?>">
						<?php $src = book_img(row_img($book)); ?>
						<div class="shelf-slot">
							<div class="cover<?= $src !== '' ? ' has-img' : '' ?>">
								<span class="cover-initial"><?= e(mb_strtoupper(mb_substr($book['book_name'], 0, 1))) ?></span>
								<?php if ($src !== ''): ?>
									<img src="<?= e($src) ?>" alt="Cover of <?= e($book['book_name']) ?>" loading="lazy" onerror="this.parentNode.classList.remove('has-img');this.remove()">
								<?php endif; ?>
							</div>
						</div>
					</a>
					<div class="book-body">
						<h3 class="book-title"><a href="details.php?id=<?= row_id($book) ?>"><?= e($book['book_name']) ?></a></h3>
						<div class="book-author"><?= e($book['book_author']) ?></div>
						<div class="book-meta">
							<span class="rating">&#9733; <?= e($book['book_rating']) ?></span>
							<span class="<?= $book['book_quantity'] > 0 ? 'copies-ok' : 'copies-none' ?>">
								<?= $book['book_quantity'] > 0 ? e($book['book_quantity']) . ' available' : 'Unavailable' ?>
							</span>
						</div>
						
					</div>
				</article>
			</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>

<section class="quote-band">
	<blockquote>A room without books is like a body without a soul.</blockquote>
	<cite>Attributed to Cicero</cite>
</section>

</main>

<footer class="codex-footer mt-5 py-4">
	<div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
		<span><span class="brand-mini">NovaShelf</span> &middot; &copy; <?= date('Y') ?> Electronic Library</span>
		<span>Browse and borrow books online.</span>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>