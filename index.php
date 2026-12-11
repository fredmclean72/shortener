<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeLink - Smart URL Shortener</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #030712;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Background efek halus */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(ellipse at 20% 50%, rgba(16, 185, 129, 0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(59, 130, 246, 0.06) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero {
            text-align: center;
            position: relative;
            z-index: 1;
            padding: 20px;
        }

        .logo-box {
            width: 72px;
            height: 72px;
            background: #064e3b;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 0 0 1px rgba(16, 185, 129, 0.2),
                        0 8px 32px rgba(0, 0, 0, 0.4);
        }

        .logo-box svg {
            width: 36px;
            height: 36px;
            color: #34d399;
        }

        h1 {
            font-size: 36px;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 15px;
            color: #94a3b8;
            font-weight: 400;
        }

        /* Responsive */
        @media (max-width: 480px) {
            h1 {
                font-size: 28px;
            }
            .logo-box {
                width: 64px;
                height: 64px;
            }
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="logo-box">
            <!-- Icon Link -->
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
            </svg>
        </div>
        <h1>SafeLink</h1>
        <p class="subtitle">Smart URL Shortener & Safelink</p>
    </div>
</body>
</html>