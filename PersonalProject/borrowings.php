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

//Make sure the borrowings table has the columns this page needs (status, returned_qty) and that the returns table exists
ensure_borrowing_schema($conn);

/*
Return form (the modal on this page): the user says how many copies he brings back,
the number of books in stock goes up by that amount and the return is saved in book_returns.
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'return') {
    $borrowing_id = (int)($_POST['borrowing_id'] ?? 0);
    $qty = (int)($_POST['qty'] ?? 0);
    $condition = $_POST['condition'] ?? 'Good';
    if (!in_array($condition, ['Good', 'Worn', 'Damaged'], true)) {
        $condition = 'Good';
    }
    $note = mb_substr(trim($_POST['note'] ?? ''), 0, 500);
    $return_error = null;

    try {
        $conn->beginTransaction();

        //Lock the borrowing (it has to be the user's own and approved)
        $lock = $conn->prepare("SELECT id, book_id, nr_borrowings, returned_qty, status FROM borrowings WHERE id = :id AND user_id = :uid FOR UPDATE");
        $lock->bindValue(':id', $borrowing_id, PDO::PARAM_INT);
        $lock->bindValue(':uid', $user_id, PDO::PARAM_INT);
        $lock->execute();
        $b = $lock->fetch();

        if (!$b || $b['status'] !== 'approved') {
            $return_error = "This borrowing cannot be returned.";
        } else {
            $left = (int)$b['nr_borrowings'] - (int)$b['returned_qty'];
            if ($qty < 1 || $qty > $left) {
                $return_error = "You can return between 1 and " . $left . " copies.";
            }
        }

        if ($return_error === null) {
            $book_pk = (int)$b['book_id'];

            //Save what the user filled in
            $log = $conn->prepare("INSERT INTO book_returns(borrowing_id, user_id, book_id, qty, book_condition, note) VALUES (:bid, :uid, :book, :qty, :cond, :note)");
            $log->bindValue(':bid', $borrowing_id, PDO::PARAM_INT);
            $log->bindValue(':uid', $user_id, PDO::PARAM_INT);
            $log->bindValue(':book', $book_pk, PDO::PARAM_INT);
            $log->bindValue(':qty', $qty, PDO::PARAM_INT);
            $log->bindValue(':cond', $condition);
            $log->bindValue(':note', $note);
            $log->execute();

            //The user has fewer books to return
            $mark = $conn->prepare("UPDATE borrowings SET returned_qty = returned_qty + :qty WHERE id = :id");
            $mark->bindValue(':qty', $qty, PDO::PARAM_INT);
            $mark->bindValue(':id', $borrowing_id, PDO::PARAM_INT);
            $mark->execute();

            //The number of books left goes up by what was returned
            $stock = $conn->prepare("UPDATE books SET book_quantity = book_quantity + :qty WHERE id = :book");
            $stock->bindValue(':qty', $qty, PDO::PARAM_INT);
            $stock->bindValue(':book', $book_pk, PDO::PARAM_INT);
            $stock->execute();
        }

        if ($return_error === null) {
            $conn->commit();
            $_SESSION['flash_ok'] = "Thank you! You returned " . $qty . ($qty === 1 ? " copy." : " copies.");
        } else {
            $conn->rollBack();
            $_SESSION['flash_err'] = $return_error;
        }
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log($e->getMessage());
        $_SESSION['flash_err'] = "The return could not be saved. Please try again.";
    }

    header("Location: borrowings.php");
    exit;
}


/*
If the user is admin we fetch all borrowings and show an option to approve or decline each one
(links to approve.php and decline.php). If the user is not admin we only fetch their own borrowings.
*/
if ($is_admin) {
    $sql = "SELECT books.book_name, books.book_author, users.email, borrowings.id, borrowings.nr_borrowings,
                   borrowings.date, borrowings.is_approved, borrowings.time, borrowings.book_id, borrowings.status, borrowings.returned_qty, users.name
            FROM books
            INNER JOIN borrowings ON books.id = borrowings.book_id
            INNER JOIN users ON users.id = borrowings.user_id
            ORDER BY borrowings.date DESC";

    $selectBorrowings = $conn->prepare($sql);
    $selectBorrowings->execute();
    $borrowings_data = $selectBorrowings->fetchAll();
} else {
    $sql = "SELECT books.book_name, books.book_author, users.email, borrowings.id, borrowings.nr_borrowings,
                   borrowings.date, borrowings.is_approved, borrowings.time, borrowings.book_id, borrowings.status, borrowings.returned_qty, users.name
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


/* Borrowing feed */
.feed-item { display: flex; flex-wrap: wrap; gap: 1.1rem; align-items: flex-start; background: var(--paper-light); border: 1px solid var(--paper-line); border-radius: .5rem; padding: 1.1rem; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(43,29,20,.08); }
.feed-cover { width: 66px; flex: none; }
.feed-cover .cover { border-radius: 2px 5px 5px 2px; box-shadow: 3px 4px 8px rgba(43,29,20,.3); }
.feed-cover .cover-initial { font-size: 1.7rem; }
.feed-main { flex: 1; min-width: 220px; }
.feed-main h2 a { color: var(--wood-dark); text-decoration: none; }
.feed-main h2 a:hover { color: var(--burgundy); }
.feed-stats { display: flex; flex-wrap: wrap; gap: .4rem 1.4rem; font-size: .92rem; color: var(--muted); }
.feed-stats strong { color: var(--wood-dark); }
.feed-action { align-self: center; }
.progress { background: #E4D7BC; }
.progress-bar { background: var(--burgundy); }
.modal-content { background: var(--paper-light); border: 1px solid var(--paper-line); }
.modal-header, .modal-footer { border-color: var(--paper-line); }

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
<div class="shelf-strip" aria-hidden="true"><span class="bk" style="--w:34px;--h:38px;--c:#B4533A"></span><span class="bk" style="--w:44px;--h:35px;--c:#1F4D3A"></span><span class="bk" style="--w:41px;--h:37px;--c:#2F6F73"></span><span class="bk" style="--w:42px;--h:35px;--c:#4a3a22"></span><span class="bk" style="--w:30px;--h:35px;--c:#1F4D3A"></span><span class="bk" style="--w:37px;--h:47px;--c:#1F4D3A"></span><span class="bk" style="--w:31px;--h:36px;--c:#4a3a22"></span><span class="bk" style="--w:37px;--h:35px;--c:#8a5a1c"></span><span class="bk" style="--w:27px;--h:41px;--c:#8a5a1c"></span><span class="bk" style="--w:25px;--h:52px;--c:#8a5a1c"></span><span class="bk" style="--w:36px;--h:35px;--c:#C79A3B"></span><span class="bk" style="--w:25px;--h:51px;--c:#1E3A5F"></span><span class="bk" style="--w:33px;--h:47px;--c:#1E3A5F"></span><span class="bk" style="--w:41px;--h:37px;--c:#8a5a1c"></span><span class="bk" style="--w:33px;--h:51px;--c:#1E3A5F"></span><span class="bk" style="--w:27px;--h:52px;--c:#8a5a1c"></span><span class="bk" style="--w:44px;--h:40px;--c:#2F6F73"></span><span class="bk" style="--w:27px;--h:51px;--c:#1F4D3A"></span><span class="bk" style="--w:42px;--h:35px;--c:#8a5a1c"></span><span class="bk" style="--w:30px;--h:49px;--c:#4a3a22"></span><span class="bk" style="--w:37px;--h:58px;--c:#2F6F73"></span><span class="bk" style="--w:38px;--h:52px;--c:#E4D7BC"></span><span class="bk" style="--w:35px;--h:43px;--c:#C79A3B"></span><span class="bk" style="--w:29px;--h:56px;--c:#C79A3B"></span><span class="bk" style="--w:26px;--h:52px;--c:#5B2A4E"></span><span class="bk" style="--w:40px;--h:49px;--c:#2F6F73"></span><span class="bk" style="--w:38px;--h:43px;--c:#8a5a1c"></span><span class="bk" style="--w:26px;--h:37px;--c:#4a3a22"></span><span class="bk" style="--w:37px;--h:39px;--c:#2F6F73"></span><span class="bk" style="--w:28px;--h:49px;--c:#B4533A"></span><span class="bk" style="--w:25px;--h:55px;--c:#1F4D3A"></span><span class="bk" style="--w:41px;--h:52px;--c:#2F6F73"></span><span class="bk" style="--w:34px;--h:56px;--c:#2F6F73"></span><span class="bk" style="--w:43px;--h:49px;--c:#8a5a1c"></span></div>
<main class="flex-grow-1">

<?php
//Book covers for the feed, and one-time messages from approve / decline / return
$booksById = [];
foreach ($conn->query("SELECT * FROM books")->fetchAll() as $bk) {
	$booksById[row_id($bk)] = $bk;
}
$flashOk  = $_SESSION['flash_ok'] ?? null;
$flashErr = $_SESSION['flash_err'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
?>
<div class="container my-5">
	<h1 class="h2 mb-4"><?= $is_admin ? 'All borrowings' : 'My borrowings' ?></h1>

	<?php if ($flashOk): ?><div class="alert alert-success" role="alert"><?= e($flashOk) ?></div><?php endif; ?>
	<?php if ($flashErr): ?><div class="alert alert-danger" role="alert"><?= e($flashErr) ?></div><?php endif; ?>

	<?php if (empty($borrowings_data)): ?>
		<div class="alert alert-info">No borrowings yet. <a href="list_books.php">Browse the books</a> to make a request.</div>

	<?php elseif ($is_admin): ?>
	<div class="table-responsive">
		<table class="table codex-table align-middle mb-0">
			<thead>
				<tr>
					<th>Book</th>
					<th>User</th>
					<th>Copies</th>
					<th>Pick-up</th>
					<th>Returned</th>
					<th class="text-end">Request</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($borrowings_data as $b):
					$st  = $b['status'] ?? 'pending';
					$nr  = (int)$b['nr_borrowings'];
					$ret = (int)($b['returned_qty'] ?? 0);
				?>
					<tr>
						<td><?= e($b['book_name']) ?></td>
						<td><?= e($b['name']) ?><div class="small text-muted"><?= e($b['email']) ?></div></td>
						<td><?= $nr ?></td>
						<td><?= e($b['date']) ?> <span class="text-muted"><?= e($b['time']) ?></span></td>
						<td>
							<?php if ($st === 'approved'): ?>
								<?= $ret ?> / <?= $nr ?>
								<?php if ($ret >= $nr): ?><span class="badge text-bg-secondary ms-1">All returned</span><?php endif; ?>
							<?php else: ?>
								&mdash;
							<?php endif; ?>
						</td>
						<td class="text-end">
							<?php if ($st === 'approved'): ?>
								<button type="button" class="btn btn-success btn-sm" disabled>Accepted</button>
							<?php elseif ($st === 'declined'): ?>
								<button type="button" class="btn btn-danger btn-sm" disabled>Declined</button>
							<?php else: ?>
								<form action="approve.php" method="post" class="d-inline">
									<input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
									<button type="submit" class="btn btn-primary btn-sm">Approve</button>
								</form>
								<form action="decline.php" method="post" class="d-inline">
									<input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
									<button type="submit" class="btn btn-outline-danger btn-sm">Decline</button>
								</form>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<?php else: ?>
	<div class="feed">
		<?php foreach ($borrowings_data as $b):
			$st   = $b['status'] ?? 'pending';
			$nr   = (int)$b['nr_borrowings'];
			$ret  = (int)($b['returned_qty'] ?? 0);
			$left = max(0, $nr - $ret);
			$pct  = $nr > 0 ? (int)round($ret / $nr * 100) : 0;
			$bk   = $booksById[(int)$b['book_id']] ?? null;
			$src  = $bk ? book_img(row_img($bk)) : '';
		?>
			<article class="feed-item">
				<div class="feed-cover">
					<div class="cover<?= $src !== '' ? ' has-img' : '' ?>">
						<span class="cover-initial"><?= e(mb_strtoupper(mb_substr($b['book_name'], 0, 1))) ?></span>
						<?php if ($src !== ''): ?>
							<img src="<?= e($src) ?>" alt="Cover of <?= e($b['book_name']) ?>" loading="lazy" onerror="this.parentNode.classList.remove('has-img');this.remove()">
						<?php endif; ?>
					</div>
				</div>

				<div class="feed-main">
					<div class="d-flex flex-wrap align-items-center gap-2">
						<h2 class="h5 mb-0"><a href="details.php?id=<?= (int)$b['book_id'] ?>"><?= e($b['book_name']) ?></a></h2>
						<?php if ($st === 'pending'): ?>
							<span class="badge text-bg-warning">Waiting for approval</span>
						<?php elseif ($st === 'declined'): ?>
							<span class="badge text-bg-danger">Declined</span>
						<?php elseif ($left === 0): ?>
							<span class="badge text-bg-secondary">Returned</span>
						<?php else: ?>
							<span class="badge text-bg-success">Approved</span>
						<?php endif; ?>
					</div>
					<div class="text-muted small mb-2"><?= e($b['book_author'] ?? '') ?></div>

					<?php if ($st === 'approved'): ?>
						<div class="feed-stats">
							<span>Borrowed <strong><?= $nr ?></strong></span>
							<span>Returned <strong><?= $ret ?></strong></span>
							<span>Still with you <strong><?= $left ?></strong></span>
						</div>
						<div class="progress mt-2" role="progressbar" aria-label="Returned" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" style="height: 6px;">
							<div class="progress-bar" style="width: <?= $pct ?>%"></div>
						</div>
					<?php else: ?>
						<div class="feed-stats"><span>Requested <strong><?= $nr ?></strong> <?= $nr === 1 ? 'copy' : 'copies' ?></span></div>
					<?php endif; ?>
					<div class="small text-muted mt-2">Pick-up: <?= e($b['date']) ?> at <?= e($b['time']) ?></div>
				</div>

				<?php if ($st === 'approved' && $left > 0): ?>
					<div class="feed-action">
						<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#returnModal"
							data-id="<?= (int)$b['id'] ?>" data-title="<?= e($b['book_name']) ?>" data-max="<?= $left ?>">Return books</button>
					</div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>
	</div>

	<!-- Return form -->
	<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<form class="modal-content" action="borrowings.php" method="post">
				<input type="hidden" name="action" value="return">
				<input type="hidden" name="borrowing_id" id="ret_id" value="">
				<div class="modal-header">
					<h2 class="modal-title h5" id="returnModalLabel">Return books</h2>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<p class="mb-3">Book: <strong id="ret_title"></strong></p>
					<div class="mb-3">
						<label for="ret_qty" class="form-label">How many copies are you returning? <span class="text-muted">(up to <span id="ret_max">1</span>)</span></label>
						<input type="number" class="form-control" id="ret_qty" name="qty" min="1" value="1" required>
					</div>
					<div class="mb-3">
						<label for="ret_cond" class="form-label">Condition of the books</label>
						<select class="form-select" id="ret_cond" name="condition">
							<option value="Good">Good</option>
							<option value="Worn">Worn</option>
							<option value="Damaged">Damaged</option>
						</select>
					</div>
					<div class="mb-1">
						<label for="ret_note" class="form-label">Note for the librarian <span class="text-muted">(optional)</span></label>
						<textarea class="form-control" id="ret_note" name="note" rows="3" maxlength="500"></textarea>
					</div>
					<div class="form-text">Return date: <?= date('d.m.Y') ?></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Confirm return</button>
				</div>
			</form>
		</div>
	</div>
	<script>
		document.getElementById('returnModal').addEventListener('show.bs.modal', function (ev) {
			var btn = ev.relatedTarget;
			document.getElementById('ret_id').value = btn.dataset.id;
			document.getElementById('ret_title').textContent = btn.dataset.title;
			document.getElementById('ret_max').textContent = btn.dataset.max;
			var qty = document.getElementById('ret_qty');
			qty.max = btn.dataset.max;
			qty.value = btn.dataset.max;
		});
	</script>
	<?php endif; ?>
</div>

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