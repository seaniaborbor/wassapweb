<?php
use CodeIgniter\HTTP\URI;
$config = new \Config\App();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Page Not Found</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #FAF7F0;
            color: #2C2A28;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .wrap {
            max-width: 600px;
            text-align: center;
            padding: 40px;
            background: #FFFFFF;
            border: 1px solid #d8cdbd;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4rem;
            color: #243447;
            margin: 0 0 10px 0;
        }
        .ornament {
            color: #B08D57;
            font-size: 1.2rem;
            letter-spacing: 8px;
            margin: 10px 0;
        }
        p {
            font-size: 1.1rem;
            color: #6c757d;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #243447;
            color: #FAF7F0;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 20px;
            border: 1px solid #243447;
        }
        .btn:hover {
            background: #3A4F63;
            border-color: #3A4F63;
            transform: translateY(-2px);
        }
        .divider {
            color: #B08D57;
            font-size: 0.8rem;
            letter-spacing: 6px;
            margin: 15px 0;
            opacity: 0.4;
        }
        .text-muted {
            color: #8B6F47;
            font-size: 0.85rem;
            font-family: 'Source Sans Pro', sans-serif;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="ornament">◆ ◇ ◆</div>
        <h1>404</h1>
        <div class="divider">━━━━━━━━━━━━</div>
        
        <p>
            <?php if (ENVIRONMENT !== 'production' && isset($message)): ?>
                <?= nl2br(esc($message)) ?>
            <?php else: ?>
                <?= lang('Errors.sorryCannotFind') ?>
            <?php endif; ?>
        </p>
        
        <div class="divider">◆ ◇ ◆</div>
        <p class="text-muted">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
        
        <a href="<?= base_url() ?>" class="btn">Return to Home</a>
    </div>
</body>
</html>