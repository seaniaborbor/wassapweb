<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Application Received</title>
    <style>
        body {
            font-family: 'Inter', Arial, sans-serif;
            line-height: 1.6;
            color: #1F1F1F;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #FAF8F2;
        }
        .header {
            background: #223A5E;
            color: #FAF8F2;
            padding: 30px;
            text-align: center;
            border-bottom: 3px solid #C2A878;
        }
        .header h1 {
            font-family: 'Cormorant Garamond', serif;
            margin: 0;
            font-weight: 700;
        }
        .header .ornament {
            color: #C2A878;
            font-size: 0.8rem;
            letter-spacing: 8px;
        }
        .content {
            background: white;
            padding: 30px;
            border: 1px solid #ded7c9;
            border-top: none;
        }
        .content h2 {
            font-family: 'Cormorant Garamond', serif;
            color: #223A5E;
        }
        .content .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #223A5E;
            color: white;
            text-decoration: none;
            margin: 15px 0;
            border-radius: 0;
            font-family: 'Source Sans Pro', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.85rem;
        }
        .content .btn:hover {
            background: #C2A878;
            color: #223A5E;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #8B6A4D;
            font-size: 0.8rem;
            font-family: 'Source Sans Pro', sans-serif;
        }
        .footer .ornament {
            color: #C2A878;
            letter-spacing: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="ornament">◆ ◇ ◆</div>
        <h1>Heritage Trust</h1>
        <div style="font-size: 0.9rem; opacity: 0.8;">Empowering Communities</div>
    </div>
    
    <div class="content">
        <h2>Hello <?= $name ?? 'there' ?>!</h2>
        
        <p>Thank you for applying to become a member of Heritage Trust. We are thrilled to have you join our community of change-makers.</p>
        
        <p><strong>Your application details:</strong></p>
        <ul>
            <li><strong>Name:</strong> <?= $name ?? 'N/A' ?></li>
            <li><strong>Email:</strong> <?= $email ?? 'N/A' ?></li>
            <li><strong>Status:</strong> Pending Review</li>
        </ul>
        
        <p>Our team will review your application and get back to you within 2-3 business days.</p>
        
        <p>In the meantime, here are some ways to learn more about our work:</p>
        <ul>
            <li><a href="<?= base_url('about') ?>" style="color: #223A5E;">Learn about our mission</a></li>
            <li><a href="<?= base_url('news') ?>" style="color: #223A5E;">Read our latest news</a></li>
            <li><a href="<?= base_url('gallery') ?>" style="color: #223A5E;">View our gallery</a></li>
        </ul>
        
        <p style="text-align: center;">
            <a href="<?= base_url() ?>" class="btn">Visit Our Website</a>
        </p>
        
        <p>Best regards,<br>
        <strong>The Heritage Trust Team</strong></p>
    </div>
    
    <div class="footer">
        <div class="ornament">◆ ◇ ◆</div>
        <p>&copy; <?= date('Y') ?> Heritage Trust. All rights reserved.</p>
        <p>You received this email because you applied for membership.</p>
    </div>
</body>
</html>