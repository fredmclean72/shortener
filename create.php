<?php

session_start();
require 'config.php';


/*
|--------------------------------------------------------------------------
| PENGATURAN LOGIN ADMIN
|--------------------------------------------------------------------------
|
| 🔴 GANTI USERNAME DI SINI
|
*/

$ADMIN_USERNAME = "admin";


/*
|--------------------------------------------------------------------------
| 🔴 GANTI PASSWORD DI SINI
|--------------------------------------------------------------------------
|
| Contoh:
| $ADMIN_PASSWORD = "Admin@2.0";
|
*/

$ADMIN_PASSWORD = "Admin@2.0";


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

if (isset($_GET['logout'])) {

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: create.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

$login_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';


    if (
        $username === $ADMIN_USERNAME &&
        $password === $ADMIN_PASSWORD
    ) {

        session_regenerate_id(true);

        $_SESSION['admin_logged_in'] = true;

        header("Location: create.php");

        exit;

    } else {

        $login_error = "Username atau password salah.";

    }
}


/*
|--------------------------------------------------------------------------
| CEK LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true
) {

?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Admin - The RuLss</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body {
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                background: #0f172a;
                font-family: 'Inter', system-ui, sans-serif;
                color: #e2e8f0;
            }
            .login-box {
                width: 100%;
                max-width: 400px;
                margin: 20px;
                padding: 36px 32px;
                background: #111827;
                border: 1px solid #1e293b;
                border-radius: 16px;
                box-shadow: 0 20px 50px rgba(0,0,0,.45);
            }
            .logo {
                text-align: center;
                font-size: 1.6rem;
                font-weight: 800;
                letter-spacing: -0.03em;
                margin-bottom: 6px;
            }
            .logo span { color: #3b82f6; }
            .subtitle {
                text-align: center;
                color: #94a3b8;
                font-size: 0.9rem;
                margin-bottom: 28px;
            }
            label {
                display: block;
                margin-bottom: 7px;
                font-size: 0.85rem;
                font-weight: 500;
                color: #cbd5e1;
            }
            input {
                width: 100%;
                padding: 13px 14px;
                margin-bottom: 18px;
                border: 1px solid #334155;
                border-radius: 10px;
                background: #0f172a;
                color: #fff;
                font-size: 0.95rem;
                font-family: inherit;
                transition: border-color .2s;
            }
            input:focus {
                outline: none;
                border-color: #3b82f6;
            }
            button {
                width: 100%;
                padding: 14px;
                border: none;
                border-radius: 10px;
                background: #2563eb;
                color: #fff;
                font-size: 0.95rem;
                font-weight: 700;
                font-family: inherit;
                cursor: pointer;
                transition: background .2s;
            }
            button:hover { background: #1d4ed8; }
            .error {
                padding: 12px;
                margin-bottom: 18px;
                border-radius: 10px;
                background: #7f1d1d;
                color: #fecaca;
                text-align: center;
                font-size: 0.875rem;
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <div class="logo">The <span>RuLss</span></div>
            <div class="subtitle">Admin Shortlink</div>

            <?php if ($login_error): ?>
                <div class="error"><?= htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST">
                <label>Username</label>
                <input type="text" name="username" placeholder="Username" autocomplete="username" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>

                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

/*
|--------------------------------------------------------------------------
| SISTEM SHORTLINK
|--------------------------------------------------------------------------
*/
$message   = '';
$short_url = '';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['create_link'])
) {
    $original_url = trim($_POST['url'] ?? '');
    $title        = trim($_POST['title'] ?? '');

    if ($title === '') {
        $title = 'Halaman Tujuan';
    }

    if (
        !filter_var($original_url, FILTER_VALIDATE_URL) ||
        !preg_match('#^https?://#i', $original_url)
    ) {
        $message = 'URL tidak valid. Gunakan URL yang diawali http:// atau https://.';
    } else {
        $created = false;
        $empty   = '';

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'), 0, 6);

            $stmt = $conn->prepare(
                "INSERT INTO links 
                (code, original_url, title, article_title, article_content, article_image) 
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                $message = 'Database error: ' . $conn->error;
                break;
            }

            $stmt->bind_param('ssssss', $code, $original_url, $title, $empty, $empty, $empty);

            if ($stmt->execute()) {
                $created = true;
                $stmt->close();
                break;
            }

            $error_number = $stmt->errno;
            $stmt->close();

            if ($error_number == 1062) {
                continue;
            }

            $message = 'Gagal memasukkan data. Error: ' . $error_number;
            break;
        }

        if ($created) {
            $short_url = 'https://therulss.com/' . rawurlencode($code);
            $message   = 'Shortlink berhasil dibuat!';
        } elseif ($message === '') {
            $message = 'Gagal membuat shortlink.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Shortlink - The RuLss</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            background: #0f172a;
            color: #e2e8f0;
            font-family: 'Inter', system-ui, sans-serif;
        }
        .container {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        .logo {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #fff;
        }
        .logo span { color: #3b82f6; }
        .logout {
            padding: 8px 14px;
            background: #7f1d1d;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: background .2s;
        }
        .logout:hover { background: #991b1b; }
        .box {
            background: #111827;
            border: 1px solid #1e293b;
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 15px 40px rgba(0,0,0,.3);
        }
        h1 {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #fff;
            margin-bottom: 6px;
        }
        .subtitle {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-bottom: 28px;
        }
        label {
            display: block;
            margin-bottom: 7px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #cbd5e1;
        }
        input {
            width: 100%;
            padding: 13px 14px;
            margin-bottom: 18px;
            border: 1px solid #334155;
            border-radius: 10px;
            background: #0f172a;
            color: #fff;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color .2s;
        }
        input:focus {
            outline: none;
            border-color: #3b82f6;
        }
        button[type="submit"] {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, transform .15s;
        }
        button[type="submit"]:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }
        .message {
            margin-bottom: 20px;
            padding: 13px 15px;
            border-radius: 10px;
            background: #1e293b;
            font-size: 0.9rem;
            border-left: 4px solid #3b82f6;
        }
        .message.success {
            border-left-color: #22c55e;
        }
        .result {
            margin-bottom: 22px;
            padding: 16px;
            background: #1e293b;
            border-radius: 10px;
            font-size: 0.9rem;
        }
        .result-label {
            font-weight: 600;
            margin-bottom: 10px;
            color: #e2e8f0;
        }
        .result-row {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .result-url {
            flex: 1;
            word-break: break-all;
            color: #60a5fa;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 12px;
            background: #0f172a;
            border-radius: 8px;
            border: 1px solid #334155;
        }
        .result-url:hover {
            text-decoration: underline;
        }
        .btn-copy {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #22c55e;
            color: #fff;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s, transform .15s;
        }
        .btn-copy:hover {
            background: #16a34a;
            transform: translateY(-1px);
        }
        .btn-copy.copied {
            background: #15803d;
        }
        .btn-copy svg {
            width: 16px;
            height: 16px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div class="logo">The <span>RuLss</span></div>
        <a href="create.php?logout=1" class="logout">Logout</a>
    </div>

    <div class="box">
        <h1>Buat Shortlink</h1>
        <div class="subtitle">
            Artikel akan diambil secara otomatis dari database.
        </div>

        <?php if ($message): ?>
            <div class="message <?= $short_url ? 'success' : '' ?>">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($short_url): ?>
            <div class="result">
                <div class="result-label">Shortlink berhasil dibuat:</div>
                <div class="result-row">
                    <a 
                        href="<?= htmlspecialchars($short_url, ENT_QUOTES, 'UTF-8') ?>" 
                        target="_blank" 
                        rel="noopener"
                        class="result-url"
                        id="shortUrl"
                    >
                        <?= htmlspecialchars($short_url, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                    <button type="button" class="btn-copy" id="btnCopy" onclick="copyShortUrl()">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <span id="copyText">Salin</span>
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label>URL Tujuan</label>
            <input type="url" name="url" placeholder="https://contoh.com" required>

            <label>Judul Shortlink (opsional)</label>
            <input type="text" name="title" placeholder="Contoh: Link Menarik">

            <button type="submit" name="create_link">Buat Shortlink</button>
        </form>
    </div>
</div>

<script>
function copyShortUrl() {
    const url = document.getElementById('shortUrl').textContent.trim();
    const btn = document.getElementById('btnCopy');
    const text = document.getElementById('copyText');

    navigator.clipboard.writeText(url).then(() => {
        text.textContent = 'Tersalin!';
        btn.classList.add('copied');

        setTimeout(() => {
            text.textContent = 'Salin';
            btn.classList.remove('copied');
        }, 2000);
    }).catch(() => {
        // Fallback untuk browser lama
        const temp = document.createElement('textarea');
        temp.value = url;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);

        text.textContent = 'Tersalin!';
        btn.classList.add('copied');

        setTimeout(() => {
            text.textContent = 'Salin';
            btn.classList.remove('copied');
        }, 2000);
    });
}
</script>
</body>
</html>