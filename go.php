<?php
require 'config.php';

$code = trim($_GET['c'] ?? '');

if ($code === '') {
    http_response_code(400);
    die("Kode tidak ditemukan.");
}

/*
|--------------------------------------------------------------------------
| CARI SHORTLINK
|--------------------------------------------------------------------------
*/
$stmt = $conn->prepare(
    "SELECT id, original_url, title
     FROM links
     WHERE code = ?
     LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);
    die("Terjadi kesalahan database.");
}

$stmt->bind_param("s", $code);
$stmt->execute();
$result = $stmt->get_result();
$link = $result->fetch_assoc();
$stmt->close();

if (!$link) {
    http_response_code(404);
    die("Link tidak ditemukan.");
}

/*
|--------------------------------------------------------------------------
| TAMBAH VIEW SHORTLINK
|--------------------------------------------------------------------------
*/
$viewStmt = $conn->prepare(
    "UPDATE links
     SET views = views + 1
     WHERE id = ?"
);

if ($viewStmt) {
    $viewStmt->bind_param("i", $link['id']);
    $viewStmt->execute();
    $viewStmt->close();
}

/*
|--------------------------------------------------------------------------
| PILIH ARTIKEL SECARA RANDOM DARI TABEL ARTICLES
|--------------------------------------------------------------------------
*/
$articleStmt = $conn->prepare(
    "SELECT id, title, article_content, article_image
     FROM articles
     ORDER BY RAND()
     LIMIT 1"
);

if (!$articleStmt) {
    http_response_code(500);
    die("Tidak dapat mengambil artikel.");
}

$articleStmt->execute();
$articleResult = $articleStmt->get_result();
$article = $articleResult->fetch_assoc();
$articleStmt->close();

if (!$article) {
    http_response_code(500);
    die("Belum ada artikel tersedia.");
}

/*
|--------------------------------------------------------------------------
| DATA ARTIKEL
|--------------------------------------------------------------------------
*/
$article_title   = $article['title'] ?: 'Artikel Menarik';
$article_content = $article['article_content'] ?: '<p>Artikel tidak tersedia.</p>';
$article_image   = $article['article_image'] ?: 'https://picsum.photos/1200/630';

/*
|--------------------------------------------------------------------------
| METADATA ARTIKEL
|--------------------------------------------------------------------------
*/
$authors = [
    ['name' => 'Alya Putri',     'role' => 'Senior Writer',   'avatar' => 'https://i.pravatar.cc/150?img=5'],
    ['name' => 'Rafi Pratama',   'role' => 'Editor',          'avatar' => 'https://i.pravatar.cc/150?img=12'],
    ['name' => 'Sinta Dewi',     'role' => 'Content Creator', 'avatar' => 'https://i.pravatar.cc/150?img=9'],
    ['name' => 'Bima Nugraha',   'role' => 'Journalist',      'avatar' => 'https://i.pravatar.cc/150?img=15'],
    ['name' => 'Maya Anggraini', 'role' => 'Staff Writer',    'avatar' => 'https://i.pravatar.cc/150?img=25'],
];

$author = $authors[array_rand($authors)];

$days_ago = rand(1, 30);
$publish_date = date('d M Y', strtotime("-{$days_ago} days"));

$word_count = str_word_count(strip_tags($article_content));
$reading_time = max(1, ceil($word_count / 200));

$target_url = $link['original_url'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article_title, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($article_title, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #eff6ff;
            --text: #0f172a;
            --text-secondary: #334155;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --card: #ffffff;
            --radius: 16px;
            --shadow: 0 1px 3px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.06);
            --shadow-hover: 0 4px 12px rgba(0,0,0,.08), 0 16px 40px rgba(0,0,0,.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 13px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            text-decoration: none;
            color: var(--text);
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .logo span { color: var(--primary); }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-muted);
            background: #f8fafc;
            border: 1px solid var(--border);
            padding: 5px 13px;
            border-radius: 999px;
        }

        .badge::before {
            content: '';
            width: 7px;
            height: 7px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(34,197,94,.2);
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 36px 20px 56px;
            flex: 1;
            width: 100%;
        }

        .article-card {
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            transition: box-shadow .3s ease;
        }

        .article-card:hover { box-shadow: var(--shadow-hover); }

        .featured-image-wrapper {
            position: relative;
            width: 100%;
            height: 420px;
            overflow: hidden;
            background: #e2e8f0;
        }

        .featured-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .6s ease;
        }

        .article-card:hover .featured-image { transform: scale(1.04); }

        .article-body { padding: 36px 44px 40px; }

        .meta-top {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .category {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            background: var(--primary-light);
            color: var(--primary);
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .meta-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .meta-item svg { width: 14px; height: 14px; opacity: .7; }

        .article-title {
            font-size: 2.1rem;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -0.035em;
            color: var(--text);
            margin-bottom: 24px;
        }

        .author-box {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            margin-bottom: 28px;
        }

        .author-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
        }

        .author-info { display: flex; flex-direction: column; gap: 2px; }

        .author-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text);
        }

        .author-role {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .author-meta {
            margin-left: auto;
            text-align: right;
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.5;
        }

        .article-content {
            color: var(--text-secondary);
            font-size: 1.075rem;
            line-height: 1.8;
        }

        .article-content h1,
        .article-content h2,
        .article-content h3 {
            color: var(--text);
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .article-content h1 { font-size: 1.75rem; margin: 28px 0 14px; }
        .article-content h2 { font-size: 1.4rem; margin: 32px 0 12px; }
        .article-content h3 { font-size: 1.15rem; margin: 24px 0 10px; }
        .article-content p { margin-bottom: 18px; }
        .article-content img { max-width: 100%; border-radius: 12px; margin: 24px 0; }
        .article-content a { color: var(--primary); text-decoration: underline; text-underline-offset: 3px; }
        .article-content ul,
        .article-content ol { margin: 16px 0 16px 24px; }
        .article-content li { margin-bottom: 8px; }

        .redirect-box {
            margin-top: 28px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 36px 28px;
            text-align: center;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .redirect-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), #60a5fa);
        }

        .redirect-box h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .redirect-box > p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .countdown {
            font-size: 3.2rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
            margin: 10px 0 18px;
            letter-spacing: -0.04em;
            font-variant-numeric: tabular-nums;
        }

        .progress {
            width: 100%;
            max-width: 260px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin: 0 auto 26px;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--primary), #60a5fa);
            border-radius: 999px;
            transition: width 1s linear;
        }

        .btn-continue {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            background: var(--primary);
            color: #fff;
            padding: 15px 36px;
            border-radius: 12px;
            font-size: 0.98rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all .2s ease;
            box-shadow: 0 4px 16px rgba(37,99,235,.35);
        }

        .btn-continue:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37,99,235,.4);
        }

        .btn-continue:active { transform: translateY(0); }

        .btn-continue svg {
            width: 18px;
            height: 18px;
            transition: transform .2s ease;
        }

        .btn-continue:hover svg { transform: translateX(4px); }

        .footer {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.8rem;
            padding: 22px 20px;
            border-top: 1px solid var(--border);
            background: var(--card);
        }

        .footer a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .footer a:hover { color: var(--primary); }

        @media (max-width: 720px) {
            .navbar-inner { padding: 12px 16px; }
            .container { padding: 20px 14px 48px; }
            .featured-image-wrapper { height: 240px; }
            .article-body { padding: 24px 20px 28px; }
            .article-title { font-size: 1.55rem; }
            .author-box { flex-wrap: wrap; gap: 12px; }
            .author-meta {
                margin-left: 0;
                width: 100%;
                text-align: left;
                padding-left: 62px;
            }
            .article-content { font-size: 1rem; }
            .redirect-box { padding: 28px 18px; }
            .countdown { font-size: 2.6rem; }
            .btn-continue { width: 100%; padding: 15px 24px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="https://therulss.com/" class="logo">
            The <span>RuLss</span>
        </a>
        <div class="badge">Protected Link</div>
    </div>
</nav>

<main class="container">

    <article class="article-card">
        <div class="featured-image-wrapper">
            <img
                src="<?= htmlspecialchars($article_image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($article_title, ENT_QUOTES, 'UTF-8') ?>"
                class="featured-image"
                onerror="this.src='https://picsum.photos/1200/630'"
                loading="eager"
            >
        </div>

        <div class="article-body">

            <div class="meta-top">
                <span class="category">Artikel</span>
                <span class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <?= $reading_time ?> menit baca
                </span>
                <span class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                    <?= $publish_date ?>
                </span>
            </div>

            <h1 class="article-title">
                <?= htmlspecialchars($article_title, ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <div class="author-box">
                <img
                    src="<?= htmlspecialchars($author['avatar'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8') ?>"
                    class="author-avatar"
                    onerror="this.src='https://i.pravatar.cc/150?u=default'"
                >
                <div class="author-info">
                    <div class="author-name"><?= htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="author-role"><?= htmlspecialchars($author['role'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="author-meta">
                    Dipublikasikan<br>
                    <strong style="color:#0f172a"><?= $publish_date ?></strong>
                </div>
            </div>

            <div class="article-content">
                <?= $article_content ?>
            </div>

        </div>
    </article>

    <div class="redirect-box">
        <h3>Continue to your destination</h3>
        <p>You will be redirected automatically in</p>
        <div class="countdown" id="countdown">1</div>
        <div class="progress">
            <div class="progress-bar" id="progress"></div>
        </div>
        <button class="btn-continue" onclick="redirectNow()">
            Continue Now
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </button>
    </div>

</main>

<footer class="footer">
    &copy; <?= date('Y') ?> <a href="https://therulss.com/">The RuLss</a> · All rights reserved
</footer>

<script>
const targetUrl = <?= json_encode($target_url, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
const redirectTime = 1;
let timeLeft = redirectTime;

const countdownEl = document.getElementById('countdown');
const progressEl  = document.getElementById('progress');

progressEl.style.width = '100%';

const timer = setInterval(() => {
    timeLeft--;
    countdownEl.textContent = timeLeft;

    if (timeLeft <= 0) {
        clearInterval(timer);
        window.location.href = targetUrl;
    }
}, 1000);

function redirectNow() {
    clearInterval(timer);
    window.location.href = targetUrl;
}
</script>

</body>
</html>