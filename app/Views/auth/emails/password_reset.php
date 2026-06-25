<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request</title>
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
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #333;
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
            background: #fcb69f;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Password Reset Request</h1>
    </div>
    
    <div class="content">
        <h2>Hello <?= $name ?? 'User' ?>!</h2>
        
        <p>We received a request to reset your password for your account.</p>
        
        <p>To reset your password, click the button below:</p>
        
        <p style="text-align: center;">
            <a href="<?= base_url('reset-password/' . $token) ?>" class="button">Reset Password</a>
        </p>
        
        <p>Or copy and paste this link into your browser:</p>
        <p><code style="word-break: break-all; background: #e9ecef; padding: 10px; display: block; border-radius: 5px;">
            <?= base_url('reset-password/' . $token) ?>
        </code></p>
        
        <div class="warning">
            <strong>⚠️ Important:</strong> This link will expire in 1 hour for security reasons.
            If you did not request a password reset, please ignore this email.
        </div>
        
        <p>For security purposes, here are some tips:</p>
        <ul>
            <li>Use a strong, unique password</li>
            <li>Never share your password with anyone</li>
            <li>Enable two-factor authentication if available</li>
        </ul>
        
        <p>Best regards,<br>
        <strong>The Organization Team</strong></p>
    </div>
    
    <div class="footer">
        <p>&copy; <?= date('Y') ?> Organization. All rights reserved.</p>
        <p>This email was sent to <?= $email ?? '' ?></p>
    </div>
</body>
</html>