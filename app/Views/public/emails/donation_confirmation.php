<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Received</title>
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
        .content .donation-details {
            background: #F7F3EA;
            padding: 20px;
            margin: 20px 0;
            border-left: 3px solid #C2A878;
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
        <h2>Thank You, <?= $name ?? 'Donor' ?>!</h2>
        
        <p>Thank you for your generous donation to Heritage Trust. Your support makes a real difference in the lives of communities around the world.</p>
        
        <div class="donation-details">
            <p><strong>Donation Details:</strong></p>
            <p><strong>Amount:</strong> $<?= $amount ?? '0.00' ?></p>
            <p><strong>Payment Method:</strong> <?= $payment_method ?? 'N/A' ?></p>
            <p><strong>Date:</strong> <?= $date ?? date('F d, Y H:i:s') ?></p>
            <p><strong>Status:</strong> Pending Verification</p>
        </div>
        
        <p>Your donation will be verified within 24-48 hours. Once verified, you will receive an official receipt for your records.</p>
        
        <p style="text-align: center;">
            <a href="<?= base_url() ?>" class="btn">Visit Our Website</a>
        </p>
        
        <p>With gratitude,<br>
        <strong>The Heritage Trust Team</strong></p>
    </div>
    
    <div class="footer">
        <div class="ornament">◆ ◇ ◆</div>
        <p>&copy; <?= date('Y') ?> Heritage Trust. All rights reserved.</p>
        <p>You received this email because you made a donation through our website.</p>
    </div>
</body>
</html>