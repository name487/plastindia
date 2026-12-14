<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .greeting {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .password-box {
            background-color: #f0f0f0;
            border: 2px solid #2E7D32;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            text-align: center;
        }
        .password-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .password-text {
            color: #2E7D32;
            font-size: 24px;
            font-weight: bold;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            font-size: 14px;
        }
        .footer {
            border-top: 1px solid #eee;
            margin-top: 30px;
            padding-top: 20px;
            font-size: 14px;
            color: #999;
        }
        .footer-text {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
            <p style="color: #999; margin: 0;">Password Reset</p>
        </div>

        <p class="greeting">Hi {{ $user->name }},</p>

        <p class="greeting">
            Your password has been successfully reset. Your new password is shown below:
        </p>

        <div class="password-box">
            <p class="password-label">Your New Password:</p>
            <p class="password-text">{{ $newPassword }}</p>
        </div>

        <div class="warning">
            ⚠️ <strong>Important:</strong> Please save this password in a secure location. We recommend changing it immediately after logging in for your security.
        </div>

        <p class="greeting">
            To login with your new password:
        </p>

        <ol class="greeting" style="margin-left: 20px;">
            <li>Visit our app or website</li>
            <li>Use your email: <strong>{{ $user->email }}</strong></li>
            <li>Use your new password: <strong>{{ $newPassword }}</strong></li>
            <li>After logging in, go to "My Profile" and change your password to something you'll remember</li>
        </ol>

        <div class="footer">
            <p class="footer-text">
                If you did not request a password reset, please contact our support team immediately.
            </p>
            <p class="footer-text">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
