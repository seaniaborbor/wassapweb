<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Organization</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome to Our Organization</h1>
    </div>
    
    <div class="content">
        <h2>Hello <?= $name ?? 'User' ?>!</h2>
        
        <p>Thank you for registering with our organization. We're excited to have you on board!</p>
        
        <p>Your account has been successfully created with the following email:</p>
        <p><strong><?= $email ?? '' ?></strong></p>
        
        <p>You can now:</p>
        <ul>
            <li>Access members-only content</li>
            <li>Participate in our events</li>
            <li>Receive updates and newsletters</li>
            <li>Connect with other members</li>
        </ul>
        
        <p style="text-align: center;">
            <a href="<?= base_url('login') ?>" class="button">Login to Your Account</a>
        </p>
        
        <p>If you have any questions, please don't hesitate to contact us.</p>
        
        <p>Best regards,<br>
        <strong>The Organization Team</strong></p>
    </div>
    
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Organization. All rights reserved.</p>
        <p>This email was sent to <?= $email ?? '' ?></p>
    </div>
</body>
</html>